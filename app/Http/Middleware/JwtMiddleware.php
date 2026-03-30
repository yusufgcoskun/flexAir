<?php

namespace App\Http\Middleware;

use Closure;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Illuminate\Support\Facades\Log;

class JwtMiddleware
{
    public function handle($request, Closure $next)
    {

    Log::info("Midleware",[$request->headers->all(), $request->cookies->all()]);
        $token = $request->bearerToken() ?: $request->cookie('token');

        if (!$token) {
            $token = $this->getTokenFromCookieHeader($request->header('cookie'));
        }

        if (!$token) {
            Log::warning('JWT Token bulunamadı');
            return redirect()->route('login');
        }

        try {
            $user = JWTAuth::setToken($token)->authenticate();
            Log::info('JWT Token:', [$token]);
            Log::info('JWT User:', [$user]);

            if (!$user) {
                Log::warning('JWT User null döndü');
                return redirect()->route('login');
            }

            $request->merge(['user' => $user]);
        } catch (JWTException $e) {
            Log::error('JWT Exception: '.$e->getMessage());
            return redirect()->route('login');
        }

        return $next($request);
    }

    private function getTokenFromCookieHeader(?string $cookieHeader): ?string
    {
        if (!$cookieHeader) {
            return null;
        }

        foreach (explode(';', $cookieHeader) as $cookie) {
            [$name, $value] = array_map('trim', explode('=', $cookie, 2) + [1 => '']);

            if ($name === 'token') {
                return urldecode($value);
            }
        }

        return null;
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class JwtMiddleware
{
    public function handle($request, Closure $next)
    {

        $token = $request->bearerToken() ?: $request->cookie('token');

        if (!$token) {
            $token = $this->getTokenFromCookieHeader($request->header('cookie'));
        }

        if (!$token) {
            return redirect()->route('login');
        }

        try {
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                return redirect()->route('login');
            }

            $request->merge(['user' => $user]);
        } catch (JWTException $e) {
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

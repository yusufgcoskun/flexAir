<?php

namespace App\Http\Middleware;

use Closure;
use Tymon\JWTAuth\Exceptions\JWTException;

class CustomerAuth
{
    public function handle($request, Closure $next)
    {
        $token = $request->bearerToken() ?: $request->cookie('customer_token');

        if (! $token) {
            return $this->unauthenticated();
        }

        try {
            $guard = auth('customer');
            $guard->setToken($token);

            // Admin token'ı müşteri tarafında geçersiz (aynı secret ile imzalanıyor)
            if ($guard->getPayload()->get('role') !== 'customer') {
                return $this->unauthenticated();
            }

            $customer = $guard->user();

            if (! $customer || ! $customer->is_active) {
                return $this->unauthenticated();
            }
        } catch (JWTException $e) {
            return $this->unauthenticated();
        }

        return $next($request);
    }

    private function unauthenticated()
    {
        return response()->json(['message' => 'Unauthenticated.'], 401);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;
use App\Models\Customer;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Exceptions\JWTException;

class ShopController extends Controller
{
    public function index(Request $request, ?string $locale = null)
    {
        $resolvedLocale = $locale ?: 'en';
        App::setLocale($resolvedLocale);

        $googleCustomerId = $request->session()->pull('google_authenticated_customer_id');
        $customer = $this->customerFromRequest($request);
        $token = null;

        if (! $customer && $googleCustomerId) {
            $customer = Customer::whereKey($googleCustomerId)
                ->where('is_active', true)
                ->first();

            if ($customer) {
                $ttl = (int) config('jwt.customer_google_ttl');
                auth('customer')->setTTL($ttl);
                $token = auth('customer')->login($customer);
            }
        }

        if (! $customer) {
            return redirect($this->loginPath($locale))
                ->withCookie(cookie()->forget('customer_token'));
        }

        $response = response()->view('shop.index', [
            'customer'      => $customer,
            'currentLocale' => $locale ?: 'en',
        ]);

        if ($token) {
            $response->cookie(CustomerAuthController::tokenCookie($token, $ttl));
        }

        return $response;
    }

    public function login(Request $request, ?string $locale = null)
    {
        $resolvedLocale = $locale ?: 'en';
        App::setLocale($resolvedLocale);
        $shopPath = $this->shopPath($locale);
        $next = $this->safeShopPath($request->query('next'), $shopPath);
        $customer = $this->customerFromRequest($request);

        if ($customer) {
            return redirect($next);
        }

        return view('shop.login', [
            'currentLocale' => $locale ?: 'en',
            'next'          => $next,
        ]);
    }

    public function account(Request $request, ?string $locale = null)
    {
        $resolvedLocale = $locale ?: 'en';
        App::setLocale($resolvedLocale);

        $customer = $this->customerFromRequest($request);

        if (! $customer) {
            $next = $this->accountPath($locale);
            return redirect($this->loginPath($locale) . '?next=' . urlencode($next))
                ->withCookie(cookie()->forget('customer_token'));
        }

        return view('shop.account', [
            'customer'      => $customer,
            'currentLocale' => $resolvedLocale,
        ]);
    }

    private function customerFromRequest(Request $request): ?Customer
    {
        $token = $request->bearerToken() ?: $request->cookie('customer_token');

        if (! $token) {
            return null;
        }

        try {
            $guard = auth('customer');
            $guard->setToken($token);

            if ($guard->getPayload()->get('role') !== 'customer') {
                return null;
            }

            $customer = $guard->user();

            return $customer && $customer->is_active ? $customer : null;
        } catch (JWTException $e) {
            return null;
        }
    }

    private function shopPath(?string $locale): string
    {
        return $locale && $locale !== 'en' ? "/{$locale}/shop" : '/shop';
    }

    private function loginPath(?string $locale): string
    {
        return $locale && $locale !== 'en' ? "/{$locale}/shop/login" : '/shop/login';
    }

    private function accountPath(?string $locale): string
    {
        return $locale && $locale !== 'en' ? "/{$locale}/shop/account" : '/shop/account';
    }

    private function safeShopPath($path, string $fallback): string
    {
        if (! is_string($path)) {
            return $fallback;
        }

        return preg_match('#^/(?:[a-z]{2}/)?shop(?:/account)?$#', $path) === 1 ? $path : $fallback;
    }
}

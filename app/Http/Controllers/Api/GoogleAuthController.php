<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    // GET /auth/google?next=/shop  → Google'a yönlendirir
    public function redirect(Request $request)
    {
        $request->session()->put('google_next', $this->safePath($request->query('next')));

        return Socialite::driver('google')->scopes(['openid', 'email', 'profile'])->redirect();
    }

    // GET /auth/google/callback  → Google geri döner
    public function callback(Request $request)
    {
        $next = $this->safePath($request->session()->pull('google_next'));

        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);

            return $this->fail('google_failed', $next);
        }

        $email = strtolower(trim((string) $google->getEmail()));

        // Google e-postayı doğrulamadıysa hesap açılmaz veya bağlanmaz
        if ($email === '' || ! ($google->user['email_verified'] ?? false)) {
            return $this->fail('google_email', $next);
        }

        $customer = $this->findCustomer($google->getId(), $email);

        if ($customer && $customer->trashed()) {
            return $this->fail('account_unavailable', $next);
        }

        if ($customer && ! $customer->is_active) {
            return $this->fail('account_inactive', $next);
        }

        if (! $customer) {
            try {
                $customer = new Customer([
                    'name'      => $google->getName() ?: Str::before($email, '@'),
                    'email'     => $email,
                    'google_id' => $google->getId(),
                    'is_active' => true,
                ]);
                $customer->email_verified_at = now();
                $customer->save();
            } catch (UniqueConstraintViolationException $e) {
                $customer = $this->findCustomer($google->getId(), $email);
            }
        } elseif (! $customer->google_id) {
            // E-postayla açılmış hesap: Google e-postayı doğruladığı için güvenle bağlanır
            $customer->google_id = $google->getId();
            $customer->email_verified_at = $customer->email_verified_at ?: now();
            $customer->save();
        } elseif ($customer->google_id !== $google->getId()) {
            return $this->fail('google_failed', $next);
        }

        if (! $customer || ! $customer->is_active) {
            return $this->fail('google_failed', $next);
        }

        $ttl = (int) config('jwt.customer_google_ttl');
        auth('customer')->setTTL($ttl);
        $token = auth('customer')->login($customer);
        $request->session()->put('google_authenticated_customer_id', $customer->getKey());

        return redirect($next)->cookie(CustomerAuthController::tokenCookie($token, $ttl));
    }

    private function findCustomer(string $googleId, string $email): ?Customer
    {
        return Customer::withTrashed()->where('google_id', $googleId)->first()
            ?: Customer::withTrashed()->where('email', $email)->first();
    }

    private function fail(string $reason, string $next)
    {
        $loginPath = preg_replace('#/shop$#', '/shop/login', $next) ?: '/shop/login';

        return redirect($loginPath . '?' . http_build_query([
            'auth_error' => $reason,
            'next'       => $next,
        ]));
    }

    // Sadece site içi yollar kabul edilir (açık yönlendirme / open redirect saldırısını önler):
    // "/shop" evet, "//evil.com", "https://evil.com", "\evil" hayır
    private function safePath($path): string
    {
        $path = is_string($path) ? $path : '';

        return (str_starts_with($path, '/') && $path !== '/' && ! str_starts_with($path, '//') && ! str_contains($path, '\\'))
            ? $path
            : '/shop';
    }
}
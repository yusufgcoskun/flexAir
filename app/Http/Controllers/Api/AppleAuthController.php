<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AppleAuthController extends Controller
{
    // GET /auth/apple?next=/shop → Apple'a yönlendirir
    public function redirect(Request $request)
    {
        $next  = $this->safePath($request->query('next'));
        $state = Str::random(40);

        // Apple cross-site POST döndüğü için SameSite=Lax session yerine tek kullanımlık Cache state kullanılır
        Cache::put("apple_oauth_state:{$state}", $next, now()->addMinutes(10));

        $query = http_build_query([
            'client_id'     => config('services.apple.client_id'),
            'redirect_uri'  => config('services.apple.redirect'),
            'response_type' => 'code',
            'response_mode' => 'form_post',
            'scope'         => 'name email',
            'state'         => $state,
        ]);

        return redirect()->away('https://appleid.apple.com/auth/authorize?' . $query);
    }

    // POST /auth/apple/callback → Apple form_post ile geri döner
    public function callback(Request $request)
    {
        $state = (string) $request->input('state', '');
        $next  = $state !== '' ? Cache::pull("apple_oauth_state:{$state}") : null;

        if (! is_string($next)) {
            return $this->fail('apple_failed', '/shop');
        }

        if ($request->filled('error') || ! $request->filled('code')) {
            return $this->fail('apple_failed', $next);
        }

        try {
            $tokenResponse = Http::asForm()->timeout(10)->post('https://appleid.apple.com/auth/token', [
                'client_id'     => config('services.apple.client_id'),
                'client_secret' => $this->generateClientSecret(),
                'code'          => (string) $request->input('code'),
                'grant_type'    => 'authorization_code',
                'redirect_uri'  => config('services.apple.redirect'),
            ]);

            if (! $tokenResponse->successful()) {
                return $this->fail('apple_failed', $next);
            }

            $idToken = (string) $tokenResponse->json('id_token', '');
            $claims  = $this->verifyIdentityToken($idToken);
        } catch (\Throwable $e) {
            report($e);

            return $this->fail('apple_failed', $next);
        }

        $appleId = trim((string) ($claims->sub ?? ''));
        if ($appleId === '') {
            return $this->fail('apple_failed', $next);
        }

        // Apple ad-soyad bilgisini YALNIZCA ilk girişte 'user' JSON alanında gönderir
        $rawUser  = json_decode((string) $request->input('user', ''), true) ?: [];
        $fullName = trim(($rawUser['name']['firstName'] ?? '') . ' ' . ($rawUser['name']['lastName'] ?? ''));
        $email    = strtolower(trim((string) ($claims->email ?? ($rawUser['email'] ?? ''))));

        // 1. Önce apple_id ile eşleşen mevcut müşteriyi ara (sonraki girişler için)
        $customer = Customer::withTrashed()->where('apple_id', $appleId)->first();

        // 2. İlk kez Apple ile geliyorsa doğrulanmış e-posta zorunludur
        if (! $customer) {
            $emailVerified = filter_var($claims->email_verified ?? false, FILTER_VALIDATE_BOOLEAN);
            if ($email === '' || ! $emailVerified) {
                return $this->fail('apple_email', $next);
            }

            $customer = Customer::withTrashed()->where('email', $email)->first();
        }

        if ($customer && $customer->trashed()) {
            return $this->fail('account_unavailable', $next);
        }

        if ($customer && ! $customer->is_active) {
            return $this->fail('account_inactive', $next);
        }

        if (! $customer) {
            try {
                $customer = new Customer([
                    'name'      => $fullName !== '' ? $fullName : Str::before($email, '@'),
                    'email'     => $email,
                    'apple_id'  => $appleId,
                    'is_active' => true,
                ]);
                $customer->email_verified_at = now();
                $customer->save();
            } catch (UniqueConstraintViolationException $e) {
                $customer = Customer::withTrashed()->where('apple_id', $appleId)->first()
                    ?: Customer::withTrashed()->where('email', $email)->first();
            }
        } elseif (! $customer->apple_id) {
            // Aynı e-posta ile (normal veya Google ile) açılmış hesaba Apple kimliğini bağla
            $customer->apple_id = $appleId;
            $customer->email_verified_at = $customer->email_verified_at ?: now();
            $customer->save();
        } elseif ($customer->apple_id !== $appleId) {
            return $this->fail('apple_failed', $next);
        }

        if (! $customer || ! $customer->is_active) {
            return $this->fail('apple_failed', $next);
        }

        $ttl = (int) config('jwt.customer_google_ttl');
        auth('customer')->setTTL($ttl);
        $token = auth('customer')->login($customer);

        return redirect($next)->cookie(CustomerAuthController::tokenCookie($token, $ttl));
    }

    // .p8 özel anahtarı ile Apple için anlık ES256 client_secret üretir (6 ay sınırına takılmaz)
    private function generateClientSecret(): string
    {
        $keyPath    = (string) config('services.apple.private_key_path', '');
        $resolved   = $keyPath !== '' && ! file_exists($keyPath) ? base_path($keyPath) : $keyPath;
        $privateKey = ($resolved !== '' && is_file($resolved))
            ? (string) file_get_contents($resolved)
            : str_replace('\n', "\n", (string) config('services.apple.private_key', ''));

        if (trim($privateKey) === '') {
            throw new \RuntimeException('Apple private key (.p8) bulunamadı.');
        }

        $now = time();
        $payload = [
            'iss' => (string) config('services.apple.team_id'),
            'iat' => $now,
            'exp' => $now + 300,
            'aud' => 'https://appleid.apple.com',
            'sub' => (string) config('services.apple.client_id'),
        ];

        return JWT::encode($payload, $privateKey, 'ES256', (string) config('services.apple.key_id'));
    }

    // Apple'ın açık JWKS anahtarlarıyla id_token imzasını doğrular
    private function verifyIdentityToken(string $idToken): object
    {
        if ($idToken === '') {
            throw new \RuntimeException('Apple id_token boş döndü.');
        }

        try {
            $jwks = Cache::remember('apple_auth_jwks', 43200, fn () => Http::timeout(10)->get('https://appleid.apple.com/auth/keys')->throw()->json());
            $claims = JWT::decode($idToken, JWK::parseKeySet($jwks));
        } catch (\UnexpectedValueException $e) {
            // Apple anahtarlarını yenilediyse önbelleği temizleyip bir kez daha dene
            Cache::forget('apple_auth_jwks');
            $jwks = Cache::remember('apple_auth_jwks', 43200, fn () => Http::timeout(10)->get('https://appleid.apple.com/auth/keys')->throw()->json());
            $claims = JWT::decode($idToken, JWK::parseKeySet($jwks));
        }

        if (($claims->iss ?? '') !== 'https://appleid.apple.com' || ($claims->aud ?? '') !== config('services.apple.client_id')) {
            throw new \RuntimeException('Apple id_token iss/aud doğrulaması başarısız.');
        }

        return $claims;
    }

    private function fail(string $reason, string $next)
    {
        $loginPath = preg_replace('#/shop(?:/account)?$#', '/shop/login', $next) ?: '/shop/login';

        return redirect($loginPath . '?' . http_build_query([
            'auth_error' => $reason,
            'next'       => $next,
        ]));
    }

    private function safePath($path): string
    {
        $path = is_string($path) ? $path : '';

        return (str_starts_with($path, '/') && $path !== '/' && ! str_starts_with($path, '//') && ! str_contains($path, '\\'))
            ? $path
            : '/shop';
    }
}
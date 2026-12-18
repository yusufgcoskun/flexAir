<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\CustomerVerificationCode;
use App\Models\Customer;
use App\Models\CustomerEmailVerification;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;

class CustomerAuthController extends Controller
{
    /* ════════════════════════════════════════════════════
     |  KAYIT — 1. adım: e-postaya 6 haneli doğrulama kodu gönder
     ════════════════════════════════════════════════════ */
    public function registerStart(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
        ]);

        $email = $this->normalizeEmail($validated['email']);

        if ($this->emailTaken($email)) {
            return response()->json(['message' => 'This email is already registered. Please log in.'], 422);
        }

        // Aynı e-postaya: 60 saniyede 1, saatte en fazla 5 kod
        $cooldownKey = "customer-code-cd:{$email}";
        $hourlyKey   = "customer-code-hr:{$email}";

        foreach ([$cooldownKey => 1, $hourlyKey => 5] as $key => $max) {
            if (RateLimiter::tooManyAttempts($key, $max)) {
                return response()->json([
                    'message'     => 'Too many code requests. Please try again later.',
                    'retry_after' => RateLimiter::availableIn($key),
                ], 429);
            }
        }

        RateLimiter::hit($cooldownKey, 60);
        RateLimiter::hit($hourlyKey, 3600);

        $code = CustomerEmailVerification::issue($email);

        try {
            Mail::to($email)->send(new CustomerVerificationCode($code, CustomerEmailVerification::CODE_TTL_MINUTES));
        } catch (\Throwable $e) {
            report($e);
            CustomerEmailVerification::where('email', $email)->delete();

            return response()->json(['message' => 'We could not send the email. Please try again.'], 503);
        }

        return response()->json([
            'message'            => 'A verification code has been sent to your email.',
            'expires_in_minutes' => CustomerEmailVerification::CODE_TTL_MINUTES,
        ]);
    }

    /* ════════════════════════════════════════════════════
     |  KAYIT — 2. adım: kodu gir, ad ve şifreyi belirle, kaydı tamamla
     |  (şifre kod doğrulandıktan SONRA belirlendiği için, başkası senin
     |   e-postanla önceden hesap açıp şifre koyamaz)
     ════════════════════════════════════════════════════ */
    public function registerComplete(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email:rfc', 'max:255'],
            'code'     => ['required', 'digits:6'],
            'name'     => ['required', 'string', 'max:255', 'not_regex:/<[^>]*>/'],
            'phone'    => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\s()\-]+$/'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $email = $this->normalizeEmail($validated['email']);

        if ($this->emailTaken($email)) {
            return response()->json(['message' => 'This email is already registered. Please log in.'], 422);
        }

        if (! CustomerEmailVerification::consume($email, $validated['code'])) {
            return response()->json(['message' => 'The code is invalid or has expired.'], 422);
        }

        try {
            $customer = new Customer([
                'name'     => $validated['name'],
                'email'    => $email,
                'phone'    => $validated['phone'] ?? null,
                'password' => $validated['password'],   // 'hashed' cast ile otomatik hash'lenir
            ]);
            $customer->email_verified_at = now();
            $customer->save();
        } catch (UniqueConstraintViolationException $e) {
            // Aynı anda iki istek gelirse
            return response()->json(['message' => 'This email is already registered. Please log in.'], 422);
        }

        $token = auth('customer')->login($customer);

        return $this->authResponse($customer, $token, 201, 'Registration successful.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credentials['email'] = $this->normalizeEmail($credentials['email']);

        if (! $token = auth('customer')->attempt($credentials)) {
            return response()->json(['message' => 'Incorrect email or password.'], 401);
        }

        $customer = auth('customer')->user();

        if (! $customer->is_active) {
            auth('customer')->logout();

            return response()->json(['message' => 'Your account is inactive.'], 403);
        }

        return $this->authResponse($customer, $token);
    }

    public function me()
    {
        return response()->json(auth('customer')->user());
    }

    public function logout()
    {
        auth('customer')->logout();   // token geçersiz kılınır

        return response()
            ->json(['message' => 'Logged out.'])
            ->withoutCookie('customer_token');
    }

    /* ════════════════════════════════════════════════════
     |  Yardımcılar
     ════════════════════════════════════════════════════ */

    // Silinmiş (soft delete) hesaplar da sayılır, benzersiz kısıt onları da kapsar
    private function emailTaken(string $email): bool
    {
        return Customer::withTrashed()->where('email', $email)->exists();
    }

    private function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    // Token hem JSON içinde (Postman / mobil için) hem HttpOnly cookie olarak döner.
    // HttpOnly: tarayıcıdaki JavaScript token'ı okuyamaz (XSS'e karşı koruma).
    private function authResponse(Customer $customer, string $token, int $status = 200, ?string $message = null)
    {
        $body = ['customer' => $customer, 'token' => $token];

        if ($message) {
            $body = ['message' => $message] + $body;
        }

        return response()->json($body, $status)->cookie(
            'customer_token',
            $token,
            (int) config('jwt.ttl'),   // dakika (JWT ömrü ile aynı)
            '/',
            null,
            request()->isSecure(),
            true,    // httpOnly
            false,
            'lax'
        );
    }
}
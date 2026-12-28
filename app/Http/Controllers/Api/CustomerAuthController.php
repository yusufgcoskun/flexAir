<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\CustomerVerificationCode;
use App\Models\Customer;
use App\Models\CustomerEmailVerification;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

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

        if ($limited = $this->claimCodeSlot($email)) {
            return $limited;
        }

        if (! $this->sendCode($email, 'register')) {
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

    /* ════════════════════════════════════════════════════
     |  GİRİŞ / ÇIKIŞ / PROFİL
     ════════════════════════════════════════════════════ */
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

    public function updateProfile(Request $request)
    {
        $customer = auth('customer')->user();

        $validated = $request->validate([
            'name'  => ['sometimes', 'required', 'string', 'max:255', 'not_regex:/<[^>]*>/'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+\s()\-]+$/'],
        ]);

        $customer->update($validated);

        return response()->json([
            'message'  => 'Profile updated.',
            'customer' => $customer->fresh(),
        ]);
    }

    // Şifre değiştirmek için müşterinin kayıtlı e-postasına 6 haneli doğrulama kodu gönderir.
    public function sendPasswordCode()
    {
        $customer = auth('customer')->user();
        $email    = $this->normalizeEmail($customer->email);

        if ($limited = $this->claimCodeSlot($email)) {
            return $limited;
        }

        if (! $this->sendCode($email, 'password_change')) {
            return response()->json(['message' => 'We could not send the verification email. Please try again.'], 503);
        }

        return response()->json([
            'message'            => 'A 6-digit verification code has been sent to ' . $email . '.',
            'expires_in_minutes' => CustomerEmailVerification::CODE_TTL_MINUTES,
        ]);
    }

    // E-postaya gönderilen 6 haneli doğrulama kodu ile yeni şifreyi kaydeder.
    public function changePassword(Request $request)
    {
        $customer = auth('customer')->user();
        $email    = $this->normalizeEmail($customer->email);

        $validated = $request->validate([
            'code'     => ['required', 'digits:6'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        if (! CustomerEmailVerification::consume($email, $validated['code'])) {
            return response()->json(['message' => 'The verification code is invalid or has expired.'], 422);
        }

        $customer->password = $validated['password'];   // 'hashed' cast
        if (! $customer->email_verified_at) {
            $customer->email_verified_at = now();
        }
        $customer->save();

        return response()->json(['message' => 'Your password has been updated successfully.']);
    }

    public function logout()
    {
        auth('customer')->logout();   // token geçersiz kılınır

        return response()
            ->json(['message' => 'Logged out.'])
            ->withoutCookie('customer_token');
    }

    /* ════════════════════════════════════════════════════
     |  ŞİFREMİ UNUTTUM
     |  1) e-postaya kod gider  2) kod + yeni şifre ile sıfırlanır
     |  Hesap var mı yok mu belli edilmez (hep aynı cevap).
     ════════════════════════════════════════════════════ */
    public function passwordForgot(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
        ]);

        $email = $this->normalizeEmail($validated['email']);

        if ($limited = $this->claimCodeSlot($email)) {
            return $limited;
        }

        $customer = Customer::where('email', $email)->where('is_active', true)->first();

        if ($customer && ! $this->sendCode($email, 'reset')) {
            return response()->json(['message' => 'We could not send the email. Please try again.'], 503);
        }

        return response()->json([
            'message'            => 'If an account exists for this email, a reset code has been sent.',
            'expires_in_minutes' => CustomerEmailVerification::CODE_TTL_MINUTES,
        ]);
    }

    public function passwordReset(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required', 'email:rfc', 'max:255'],
            'code'     => ['required', 'digits:6'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $email    = $this->normalizeEmail($validated['email']);
        $customer = Customer::where('email', $email)->where('is_active', true)->first();

        if (! $customer || ! CustomerEmailVerification::consume($email, $validated['code'])) {
            return response()->json(['message' => 'The code is invalid or has expired.'], 422);
        }

        $customer->password = $validated['password'];   // 'hashed' cast

        if (! $customer->email_verified_at) {
            $customer->email_verified_at = now();       // kod e-postaya ait olduğunu kanıtlar
        }

        $customer->save();

        $token = auth('customer')->login($customer);

        return $this->authResponse($customer, $token, 200, 'Your password has been updated.');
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

    // Aynı e-postaya: 60 saniyede 1, saatte en fazla 5 kod. Sınır aşıldıysa 429 yanıtı döner.
    private function claimCodeSlot(string $email)
    {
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

        return null;
    }

    private function sendCode(string $email, string $purpose): bool
    {
        $code = CustomerEmailVerification::issue($email);

        try {
            Mail::to($email)->send(new CustomerVerificationCode($code, CustomerEmailVerification::CODE_TTL_MINUTES, $purpose));

            return true;
        } catch (\Throwable $e) {
            report($e);
            CustomerEmailVerification::where('email', $email)->delete();

            return false;
        }
    }

    // Token hem JSON içinde (Postman / mobil için) hem HttpOnly cookie olarak döner.
    private function authResponse(Customer $customer, string $token, int $status = 200, ?string $message = null)
    {
        $body = ['customer' => $customer, 'token' => $token];

        if ($message) {
            $body = ['message' => $message] + $body;
        }

        return response()->json($body, $status)->cookie(self::tokenCookie($token));
    }

    // HttpOnly: tarayıcıdaki JavaScript token'ı okuyamaz (XSS'e karşı koruma).
    // Google girişi de aynı cookie'yi kullanır.
    public static function tokenCookie(string $token, ?int $ttl = null)
    {
        return cookie(
            'customer_token',
            $token,
            $ttl ?? (int) config('jwt.ttl'),   // dakika (JWT ömrü ile aynı)
            '/',
            null,
            request()->isSecure(),
            true,    // httpOnly
            false,
            'lax'
        );
    }
}
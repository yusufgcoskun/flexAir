<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerEmailVerification extends Model
{
    public const CODE_TTL_MINUTES = 15;
    public const MAX_ATTEMPTS     = 5;

    protected $fillable = ['email', 'code_hash', 'attempts', 'expires_at'];

    protected $casts = [
        'expires_at' => 'datetime',
    ];

    // Yeni 6 haneli kod üretir (varsa eskisini geçersiz kılar).
    // Kodu düz metin döner (e-postaya gider), veritabanında sadece hash'i durur.
    public static function issue(string $email): string
    {
        $code = (string) random_int(100000, 999999);

        static::updateOrCreate(
            ['email' => $email],
            [
                'code_hash'  => static::hashCode($email, $code),
                'attempts'   => 0,
                'expires_at' => now()->addMinutes(self::CODE_TTL_MINUTES),
            ]
        );

        return $code;
    }

    // Kodu doğrular. Başarılıysa kaydı siler (kod tek kullanımlıktır).
    // Yanlış denemeler sayılır, MAX_ATTEMPTS aşılırsa yeni kod istenmesi gerekir.
    public static function consume(string $email, string $code): bool
    {
        $record = static::where('email', $email)->first();

        if (! $record || $record->expires_at->isPast() || $record->attempts >= self::MAX_ATTEMPTS) {
            return false;
        }

        if (! hash_equals($record->code_hash, static::hashCode($email, $code))) {
            $record->increment('attempts');

            return false;
        }

        $record->delete();

        return true;
    }

    private static function hashCode(string $email, string $code): string
    {
        return hash_hmac('sha256', strtolower($email) . '|' . $code, (string) config('app.key'));
    }
}
<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class CustomerVerificationCode extends Mailable
{
    // $purpose: 'register' (kayıt doğrulama) veya 'reset' (şifre sıfırlama)
    public function __construct(public string $code, public int $minutes, public string $purpose = 'register')
    {
    }

    public function envelope(): Envelope
    {
        $subject = match ($this->purpose) {
            'reset'           => 'Your password reset code',
            'password_change' => 'Your password change verification code',
            default           => 'Your verification code',
        };

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.customer-verification-code');
    }
}
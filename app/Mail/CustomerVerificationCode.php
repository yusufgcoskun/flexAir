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
        return new Envelope(
            subject: $this->purpose === 'reset' ? 'Your password reset code' : 'Your verification code'
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.customer-verification-code');
    }
}
<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $token,
        public string $resetUrl,
        public int $expireMinutes = 60
    ) {
    }

    public function envelope(): Envelope
    {
        $appName = config('mail.from.name');
        if (empty($appName) || $appName === 'Akuntansiku') {
            $appName = config('app.name');
        }
        if (empty($appName) || $appName === 'Akuntansiku') {
            $appName = 'Akuntansiku';
        }

        $fromAddress = config('mail.from.address', 'noreplyprio@dayanatura.com');

        return new Envelope(
            from: new \Illuminate\Mail\Mailables\Address($fromAddress, $appName),
            subject: '[' . $appName . '] Kode & Tautan Reset Kata Sandi Anda',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reset-password',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerifyEmailCode extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $code, public int $minutes = 10) {}

    public function build()
    {
        return $this->subject('Kode Verifikasi Pakebareng: ' . $this->code)
            ->view('emails.verify-email-code')
            ->with([
                'code'    => (string) $this->code,
                'minutes' => $this->minutes,
                'appName' => (string) config('app.name'),
            ]);
    }
}

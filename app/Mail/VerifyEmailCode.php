<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerifyEmailCode extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public string $code) {}

    public function build()
    {
        $app = config('app.name');
        $logoUrl = config('app.email_logo_url') ?? asset('images/logo/email-logo.png'); // pakai URL absolut dari public/

        return $this->subject("Kode Verifikasi $app")
            ->view('emails.verify-email-code')
            ->with([
                'code'    => $this->code,
                'minutes' => 10,
                'app'     => $app,
                'logoUrl' => $logoUrl,
            ]);
    }
}

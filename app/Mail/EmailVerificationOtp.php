<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmailVerificationOtp extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $name,
        public string $emailAddress, // pass the user's email to the view
        public string $otp
    ) {}

    public function build() {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Your email verification code')
            ->view('emails.verify-otp')
            ->with([
                'name'  => $this->name,
                'email' => $this->emailAddress,
                'otp'   => $this->otp,
            ]);
    }
}
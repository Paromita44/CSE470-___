<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class WeeklySafetyAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Collection $areas,
        public string $weekRangeText,
        public ?string $recipientName = null
    ) {}

    public function build()
    {
        return $this->subject('Weekly Safety Alerts: High-Risk Areas')
                    ->markdown('emails.weekly_alert');
    }
}
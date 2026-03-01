<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class Cre8HubQuoteSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $payload) {}

    public function build()
    {
        return $this->subject('New Quote Request — Cre8Hub')
            ->view('emails.cre8hub-quote-submitted');
    }
}
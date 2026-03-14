<?php

namespace App\Mail;

use App\Models\Outage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OutageAlert extends Mailable
{
    use Queueable, SerializesModels;

    public $outage;

    public function __construct(Outage $outage)
    {
        $this->outage = $outage;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Power Outage Reported in ' . $this->outage->area,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.outage_alert',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
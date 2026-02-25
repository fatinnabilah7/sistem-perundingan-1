<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatusPermohonanUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $details;

    public function __construct($details)
    {
        $this->details = $details;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kemaskini Status Permohonan: ' . $this->details['status_baru'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.status-permohonan-updated',
        );
    }
}
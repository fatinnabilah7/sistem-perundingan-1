<?php

namespace App\Mail;

use App\Models\SppPermohonan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MaklumanPermohonanBaruKePMO extends Mailable
{
    use Queueable, SerializesModels;

    public $permohonan;

    public function __construct(SppPermohonan $permohonan)
    {
        $this->permohonan = $permohonan;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'TINDAKAN: Permohonan Baru Diterima - ' . $this->permohonan->tajuk,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.makluman-pmo-baru',
        );
    }
}
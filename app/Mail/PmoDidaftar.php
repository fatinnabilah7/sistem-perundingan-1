<?php

namespace App\Mail;

use App\Models\SppPmo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PmoDidaftar extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * The PMO user instance.
     *
     * @var \App\Models\SppPmo
     */
    public $pmo;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(SppPmo $pmo)
    {
        $this->pmo = $pmo;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Pengaktifan Akaun PMO Sistem Perkhidmatan Perundingan',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        // We will pass the activation link to the view
        $activationLink = route('pmo.activate', ['token' => $this->pmo->activation_token]);

        return new Content(
            view: 'emails.pmo-didaftar',
            with: [
                'activationLink' => $activationLink,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}

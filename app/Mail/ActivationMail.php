<?php

namespace App\Mail;

use App\Models\SppPengguna;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ActivationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct(SppPengguna $user)
    {
        $this->user = $user;
    }

    public function build()
    {
        $activationLink = url('/activate?token=' . $this->user->activation_token);

        return $this->subject('Pengaktifan Akaun Sistem Perkhidmatan Perundingan')
            ->view('emails.activation')
            ->with([
                'name' => $this->user->nama_penuh,
                'email' => $this->user->email,
                'activationLink' => $activationLink,
            ]);
    }
}

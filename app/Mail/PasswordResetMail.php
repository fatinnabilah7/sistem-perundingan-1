<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $resetLink;

    public function __construct($resetLink)
    {
        $this->resetLink = $resetLink;
    }

    public function build()
    {
        return $this->from('adminsso@jdn.gov.my', 'Pentadbir Sistem Perkhidmatan Perundingan')
                    ->subject('Pengemaskinian Semula Kata Laluan Sistem Perkhidmatan Perundingan (SPP)')
                    ->markdown('emails.password_reset');
    }
}

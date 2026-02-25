<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;

class CustomVerifyEmail extends Notification
{
    use Queueable;

    public function via($notifiable)
    {
        return ['mail'];
    }

public function toMail($notifiable)
{
    // Panggil fungsi verificationUrl yang menggunakan activation_token
    $url = $this->verificationUrl($notifiable);

    return (new MailMessage)
        ->subject('Sahkan Emel Anda')
        ->greeting('Hai ' . $notifiable->nama_penuh . ',')
        ->line('Sila klik butang di bawah untuk mengesahkan emel anda.')
        ->action('Sahkan Emel', $url)
        ->line('Jika anda tidak membuat pendaftaran, sila abaikan emel ini.');
}

protected function verificationUrl($notifiable)
{
    // Menghasilkan pautan: http://127.0.0.1:8000/verify-email/TOKEN_INI
    return url('/verify-email/' . $notifiable->activation_token);
}

}

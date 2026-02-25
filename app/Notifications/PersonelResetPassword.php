<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class PersonelResetPassword extends Notification
{
    use Queueable;

    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        // THIS IS THE KEY FIX:
        // We manually generate the URL using the 'personel.password.reset' route
        // and we ensure we append the domain to the email so the form works.
        $url = route('personel.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->EmelPer . '@jdn.gov.my', 
        ]);

        return (new MailMessage)
            ->subject('Set Semula Kata Laluan Personel') // Custom Subject
            ->line('Anda menerima e-mel ini kerana kami menerima permintaan set semula kata laluan untuk akaun anda.')
            ->action('Set Semula Kata Laluan Personel', $url) // This button now points to the correct link
            ->line('Jika anda tidak meminta set semula kata laluan, tiada tindakan lanjut diperlukan.');
    }
}
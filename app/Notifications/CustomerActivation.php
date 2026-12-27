<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomerActivation extends Notification
{
    public function __construct(private string $url, private int $minutes) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)->subject('Aktivasi akun undangan')
            ->greeting('Halo, '.$notifiable->name)->line('Buat kata sandi untuk mengaktifkan akun undangan Anda.')
            ->action('Aktifkan akun', $this->url)
            ->line("Tautan berlaku selama {$this->minutes} menit. Jika Anda tidak memesan undangan, abaikan email ini.");
    }
}

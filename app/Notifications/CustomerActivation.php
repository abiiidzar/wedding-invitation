<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomerActivation extends Notification
{
    public function __construct(private string $url, private ?int $minutes, private string $service) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->greeting('Halo, '.$notifiable->name)
            ->line($this->service === 'self_service'
                ? 'Buat Sendiri: lengkapi isi undangan dan terbitkan dari ruang kerja Anda.'
                : 'Terima Beres: tinjau hasil dari admin, minta revisi atau setujui penerbitan.');
        if ($this->minutes === null) {
            return $mail->subject('Ruang kerja undangan Anda')->action('Buka ruang kerja', $this->url);
        }

        return $mail->subject('Aktivasi akun undangan')
            ->line('Buat kata sandi untuk mengaktifkan akun undangan Anda.')
            ->action('Aktifkan akun', $this->url)
            ->line("Tautan berlaku selama {$this->minutes} menit. Jika Anda tidak memesan undangan, abaikan email ini.");
    }
}

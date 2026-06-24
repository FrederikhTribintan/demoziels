<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PaymentStatusUpdatedNotification extends Notification
{
    use Queueable;

    public $pendaftaran;
    public $status;

    public function __construct($pendaftaran, $status)
    {
        $this->pendaftaran = $pendaftaran;
        $this->status = $status;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
                    ->subject('Pembaruan Status Pembayaran Kelas')
                    ->greeting('Halo,')
                    ->line('Status pendaftaran dan pembayaran Anda baru saja diperbarui menjadi: **' . $this->status . '**.')
                    ->action('Lihat Detail Dasbor', url('/pendaftaran/status'))
                    ->line('Terima kasih telah mempercayai Ziels Bahasa sebagai partner belajar Anda!');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'payment_status_updated',
            'pendaftaran_id' => $this->pendaftaran->id,
            'status' => $this->status,
            'message' => 'Status pendaftaran dan pembayaran Anda telah diperbarui menjadi: ' . $this->status,
            'url' => url('/pendaftaran/status')
        ];
    }
}

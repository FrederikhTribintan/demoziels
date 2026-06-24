<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PaymentUploadedNotification extends Notification
{
    use Queueable;

    public $pendaftaran;
    public $user;

    public function __construct($pendaftaran, $user)
    {
        $this->pendaftaran = $pendaftaran;
        $this->user = $user;
    }

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
                    ->subject('Validasi Pembayaran Baru')
                    ->greeting('Halo Admin,')
                    ->line('Peserta dengan nama **' . $this->user->name . '** telah mengunggah bukti pembayaran kelas.')
                    ->action('Tinjau Bukti Bayar', url('/admin/peserta'))
                    ->line('Harap segera periksa dan verifikasi pembayaran tersebut.');
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'type' => 'payment_uploaded',
            'pendaftaran_id' => $this->pendaftaran->id,
            'message' => 'Peserta ' . $this->user->name . ' telah mengunggah bukti pembayaran kelas.',
            'url' => url('/admin/peserta')
        ];
    }
}

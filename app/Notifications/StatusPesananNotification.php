<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// BAB 13 (Latihan 3): email khusus saat pesanan diterima / ditolak
class StatusPesananNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Order $order)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mobil = $this->order->car->nama_lengkap;
        $mail = (new MailMessage)->greeting('Halo, '.$notifiable->name.'!');

        if ($this->order->status === 'Accepted') {
            return $mail->subject('Pesanan Diterima: '.$mobil)
                ->line("Kabar baik! Pesanan Anda untuk {$mobil} telah DITERIMA.")
                ->line('Tim kami akan menghubungi Anda di nomor '.$this->order->phone.' untuk jadwal survei dan pembayaran.')
                ->action('Lihat Pesanan Saya', route('buyer.orders.index'));
        }

        return $mail->subject('Pesanan Ditolak: '.$mobil)
            ->line("Mohon maaf, pesanan Anda untuk {$mobil} belum dapat kami proses.")
            ->line('Silakan pilih mobil lain yang tersedia di katalog kami.')
            ->action('Lihat Katalog', route('home'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'pesan'    => 'Pesanan '.$this->order->car->nama_lengkap.' '.strtolower($this->order->status_indo),
            'url'      => route('buyer.orders.index'),
        ];
    }
}

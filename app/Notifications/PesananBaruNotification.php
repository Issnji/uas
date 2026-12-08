<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// BAB 13: notifikasi ke admin saat ada pesanan baru (email + database)
class PesananBaruNotification extends Notification implements ShouldQueue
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
        return (new MailMessage)
            ->subject('Pesanan Baru: '.$this->order->car->nama_lengkap)
            ->greeting('Halo, '.$notifiable->name.'!')
            ->line('Ada pesanan baru untuk mobil: '.$this->order->car->nama_lengkap)
            ->line('Pembeli : '.$this->order->user->name.' ('.$this->order->phone.')')
            ->line('Harga   : '.rupiah($this->order->car->price))
            ->action('Lihat Pesanan', route('admin.orders.index', ['car' => $this->order->car_id]));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'pesan'    => 'Pesanan baru dari '.$this->order->user->name.' untuk '.$this->order->car->nama_lengkap,
            'url'      => route('admin.orders.index', ['car' => $this->order->car_id]),
        ];
    }
}

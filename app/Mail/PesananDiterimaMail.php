<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

// BAB 13: Mailable konfirmasi pesanan untuk buyer
class PesananDiterimaMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pesanan Anda untuk '.$this->order->car->nama_lengkap.' Sudah Kami Terima',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.pesanan_diterima',
            with: ['order' => $this->order->load('car.brand', 'user')],
        );
    }
}

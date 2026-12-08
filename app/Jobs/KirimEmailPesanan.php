<?php

namespace App\Jobs;

use App\Mail\PesananDiterimaMail;
use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

// BAB 13: email konfirmasi pesanan dikirim di background oleh queue worker
class KirimEmailPesanan implements ShouldQueue
{
    use Queueable;

    public $tries = 3;

    public function __construct(public Order $order)
    {
    }

    public function handle(): void
    {
        Mail::to($this->order->user->email)->send(new PesananDiterimaMail($this->order));
    }
}

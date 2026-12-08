<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pesanan Diterima</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Halo {{ $order->user->name }},</h2>
    <p>Terima kasih telah memesan <b>{{ $order->car->nama_lengkap }} ({{ $order->car->year }})</b>
       seharga <b>{{ rupiah($order->car->price) }}</b>.</p>
    <p>Pesanan Anda sudah kami terima dan sedang diperiksa oleh tim kami.
       Kami akan menghubungi Anda di nomor <b>{{ $order->phone }}</b>.</p>
    <p>
        <a href="{{ route('buyer.orders.index') }}"
           style="background:#0d6efd;color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none;">
           Lihat Status Pesanan
        </a>
    </p>
    <br>
    <p>Salam,</p>
    <p><b>Tim {{ config('app.name') }}</b></p>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Halo {{ $user->name }},</h2>
    <p>Terima kasih telah mendaftar di <b>{{ config('app.name') }}</b>
       (<b>{{ $user->email }}</b>).</p>
    <p>Sekarang Anda bisa melihat katalog dan memesan mobil impian Anda.</p>
    <p>
        <a href="{{ route('home') }}"
           style="background:#0d6efd;color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none;">
           Lihat Katalog Mobil
        </a>
    </p>
    <br>
    <p>Salam,</p>
    <p><b>Tim {{ config('app.name') }}</b></p>
</body>
</html>

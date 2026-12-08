{{-- BAB 2 (Blade): layout utama, halaman lain memakai @extends('layouts.app') --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- BAB 12 (SEO): judul & deskripsi halaman bisa diisi per halaman --}}
    <title>@yield('title', 'Katalog Mobil') · {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'Jual beli mobil bekas berkualitas dengan harga terbaik.')">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    @stack('styles')
    <style>
        .card-img-top { aspect-ratio: 3 / 2; object-fit: cover; }
        .thumb { aspect-ratio: 3 / 2; object-fit: cover; width: 100%; }
        .thumb-sm { width: 80px; aspect-ratio: 3 / 2; object-fit: cover; }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">
    @include('partials.navbar')

    <main class="container py-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="border-top bg-white py-3 text-center text-muted small">
        {{ config('app.name') }} &middot; Proyek contoh Praktikum Pemrograman Web Lanjut {{ date('Y') }}
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

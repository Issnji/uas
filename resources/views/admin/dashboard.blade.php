@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
@include('partials.flash')

<h3 class="mb-3">Dashboard Admin</h3>

<div class="row g-3 mb-4">
    @foreach ([
        ['Total mobil', $statistik['mobil'], 'bi-car-front', 'primary', route('admin.cars.index')],
        ['Mobil tersedia', $statistik['tersedia'], 'bi-check-circle', 'success', route('admin.cars.index', ['status' => 'tersedia'])],
        ['Pesanan menunggu', $statistik['pesanan_baru'], 'bi-hourglass-split', 'warning', route('admin.orders.index', ['status' => 'Pending'])],
        ['Jumlah buyer', $statistik['buyer'], 'bi-people', 'info', route('admin.users.index', ['role' => 'buyer'])],
        ['Total Nilai Mobil Tersedia', rupiah($statistik['nilai_tersedia']), 'bi-cash-stack', 'danger', route('admin.cars.index', ['status' => 'tersedia'])]
    ] as [$label, $nilai, $ikon, $warna, $url])
        <div class="col-6 col-lg-3">
            <a href="{{ $url }}" class="card border-0 shadow-sm text-decoration-none h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="bi {{ $ikon }} fs-2 text-{{ $warna }}"></i>
                    <div>
                        <div class="fs-4 fw-semibold text-body">{{ $nilai }}</div>
                        <div class="small text-muted">{{ $label }}</div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between">
                <strong>Pesanan terbaru</strong>
                <a href="{{ route('admin.orders.index') }}" class="small">Lihat semua</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($pesananTerbaru as $order)
                    <li class="list-group-item d-flex justify-content-between">
                        <span><strong>{{ $order->user->name }}</strong> &rarr; {{ $order->car->nama_lengkap }}</span>
                        <span class="badge bg-{{ $order->warna_status }}">{{ $order->status_indo }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada pesanan.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-5">
        @include('partials.notifikasi')
    </div>
</div>
<div class="row g-4 mt-1">
    <div class="col-lg-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white d-flex justify-content-between">
                <strong>Mobil Tersedia</strong>
                <a href="{{ route('admin.orders.index') }}" class="small">Lihat semua</a>
            </div>
            <ul class="list-group list-group-flush">
               @forelse ($cars as $car)
        <div class="col-sm-6 col-lg-3">
            <div class="card h-100 shadow-sm border-0">
                <a href="{{ route('cars.show', $car) }}">
                    <img src="{{ $car->photo_url }}" class="card-img-top" alt="{{ $car->nama_lengkap }}" loading="lazy">
                </a>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <h5 class="card-title mb-1">{{ $car->nama_lengkap }}</h5>
                        @include('partials.status-mobil', ['status' => $car->status])
                    </div>
                    <p class="text-muted small mb-2">
                        {{ $car->year }} &middot; {{ number_format($car->mileage, 0, ',', '.') }} km &middot; {{ $car->transmission }} &middot; {{ $car->fuel }}
                    </p>
                    {{-- BAB 6: format rupiah memakai helper rupiah() --}}
                    <h5 class="text-primary mb-0">{{ rupiah($car->price) }}</h5>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('cars.show', $car) }}" class="btn btn-outline-primary w-100">Lihat Detail</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">Mobil yang Anda cari tidak ditemukan.</div>
        </div>
    @endforelse 
            </ul>
        </div>
    </div>
</div>

@endsection

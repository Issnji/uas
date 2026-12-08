@extends('layouts.app')

@section('title', 'Pesanan Saya')

@section('content')
@include('partials.flash')

<h3 class="mb-3">Pesanan Saya</h3>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Mobil</th><th>Harga</th><th>Tanggal</th><th>Status</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('cars.show', $order->car) }}" class="d-flex align-items-center gap-2 text-decoration-none">
                                        <img src="{{ $order->car->photo_url }}" class="rounded thumb-sm" alt="">
                                        {{ $order->car->nama_lengkap }} ({{ $order->car->year }})
                                    </a>
                                </td>
                                <td>{{ rupiah($order->car->price) }}</td>
                                <td>{{ tanggal($order->created_at) }}</td>
                                <td><span class="badge bg-{{ $order->warna_status }}">{{ $order->status_indo }}</span></td>
                                <td class="text-end">
                                    @if ($order->status === 'Pending')
                                        <form action="{{ route('buyer.orders.destroy', $order) }}" method="POST"
                                              onsubmit="return confirm('Batalkan pesanan ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">Batalkan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">
                                Belum ada pesanan. <a href="{{ route('home') }}">Lihat katalog</a>
                            </td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $orders->links() }}</div>
    </div>

    <div class="col-lg-4">
        @include('partials.notifikasi')
    </div>
</div>
@endsection

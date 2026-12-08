@extends('layouts.app')

@section('title', 'Pesanan')

@section('content')
@include('partials.flash')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Daftar Pesanan</h3>
    {{-- BAB 11: export Excel, ikut filter yang sedang dipakai --}}
    <a href="{{ route('admin.orders.export', request()->only('car', 'status')) }}" class="btn btn-success">
        <i class="bi bi-file-earmark-excel"></i> Export Excel
    </a>
</div>

<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <select name="car" class="form-select w-auto">
        <option value="">Semua mobil</option>
        @foreach ($cars as $c)
            <option value="{{ $c->id }}" @selected(request('car') == $c->id)>{{ $c->nama_lengkap }} ({{ $c->year }})</option>
        @endforeach
    </select>
    <select name="status" class="form-select w-auto">
        <option value="">Semua status</option>
        @foreach (\App\Models\Order::STATUS as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary">Filter</button>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Pembeli</th><th>Mobil</th><th>Tanggal</th><th>KTP</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>
                            <strong>{{ $order->user->name }}</strong>
                            <div class="small text-muted">{{ $order->user->email }} &middot; {{ $order->phone }}</div>
                            @if ($order->note) <div class="small fst-italic">"{{ $order->note }}"</div> @endif
                        </td>
                        <td>
                            <a href="{{ route('cars.show', $order->car) }}" target="_blank">{{ $order->car->nama_lengkap }}</a>
                            <div class="small text-muted">{{ rupiah($order->car->price) }}</div>
                        </td>
                        <td class="small">{{ $order->created_at->translatedFormat('j M Y H:i') }}</td>
                        <td><a href="{{ route('admin.orders.document', $order) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-download"></i> KTP</a></td>
                        <td><span class="badge bg-{{ $order->warna_status }}">{{ $order->status_indo }}</span></td>
                        <td class="text-end text-nowrap">
                            @if ($order->status === 'Pending')
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="Accepted">
                                    <button class="btn btn-sm btn-success">Terima</button>
                                </form>
                                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="d-inline">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="status" value="Rejected">
                                    <button class="btn btn-sm btn-danger">Tolak</button>
                                </form>
                            @else
                                <span class="text-muted small">Sudah diproses</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection

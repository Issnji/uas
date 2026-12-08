@extends('layouts.app')

@section('title', 'Data Mobil')

@section('content')
@include('partials.flash')

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h3 class="mb-0">Data Mobil</h3>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-success" data-bs-toggle="collapse" data-bs-target="#formImport">
            <i class="bi bi-file-earmark-excel"></i> Import Excel
        </button>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Mobil</a>
    </div>
</div>

{{-- BAB 11: import data mobil dari Excel --}}
<div class="collapse mb-3 @if($errors->has('file')) show @endif" id="formImport">
    <div class="card card-body border-success">
        @error('file') <div class="alert alert-danger py-2">{{ $message }}</div> @enderror
        <form action="{{ route('admin.cars.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
            @csrf
            <input type="file" name="file" class="form-control w-auto" accept=".xlsx,.csv" required>
            <button class="btn btn-success">Import</button>
            <a href="{{ route('admin.cars.template') }}" class="ms-auto small"><i class="bi bi-download"></i> Unduh template Excel</a>
        </form>
        <small class="text-muted mt-2">Kolom: merek, nama, tahun, harga, kilometer, transmisi, bahan_bakar, warna, deskripsi.
            Merek baru dibuat otomatis. Foto ditambahkan lewat tombol Edit setelah import.</small>
    </div>
</div>

<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari nama / merek...">
    <select name="status" class="form-select w-auto">
        <option value="">Semua status</option>
        @foreach (\App\Models\Car::STATUS as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary">Cari</button>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Foto</th><th>Mobil</th><th>Tahun</th><th>Harga</th><th>Status</th><th>Pesanan</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($cars as $car)
                    <tr>
                        <td><img src="{{ $car->photo_url }}" class="rounded thumb-sm" alt=""></td>
                        <td>
                            <a href="{{ route('cars.show', $car) }}" target="_blank">{{ $car->nama_lengkap }}</a>
                            <div class="small text-muted">{{ $car->transmission }} &middot; {{ number_format($car->mileage, 0, ',', '.') }} km</div>
                        </td>
                        <td>{{ $car->year }}</td>
                        <td>{{ rupiah($car->price) }}</td>
                        <td>@include('partials.status-mobil', ['status' => $car->status])</td>
                        <td>
                            @if ($car->orders_count)
                                <a href="{{ route('admin.orders.index', ['car' => $car->id]) }}">{{ $car->orders_count }} pesanan</a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                            <form action="{{ route('admin.cars.destroy', $car) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus {{ $car->nama_lengkap }} beserta foto & pesanannya?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Data mobil tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $cars->links() }}</div>
@endsection

@extends('layouts.app')

@section('title', 'Edit '.$car->nama_lengkap)

@section('content')
@include('partials.flash')

<div class="d-flex justify-content-between align-items-center">
    <h3>Edit Mobil</h3>
    <a href="{{ route('cars.show', $car) }}" target="_blank" class="small">Lihat halaman publik <i class="bi bi-box-arrow-up-right"></i></a>
</div>
<p class="text-muted small">URL SEO: <code>{{ route('cars.show', $car) }}</code></p>
@include('partials.errors')

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.cars._form')
            <div class="mt-4">
                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.cars.index') }}" class="btn btn-link">Kembali</a>
            </div>
        </form>
    </div>
</div>

{{-- BAB 12: kelola galeri foto --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-white"><strong>Galeri Foto ({{ $car->photos->count() }})</strong></div>
    <div class="card-body">
        <form action="{{ route('admin.cars.photos.store', $car) }}" method="POST" enctype="multipart/form-data" class="row g-2 mb-3">
            @csrf
            <div class="col-md-5">
                <input type="file" name="photos[]" accept="image/*" class="form-control" multiple required>
                <small class="text-muted">Boleh pilih beberapa foto sekaligus (maks 10, @ 2 MB)</small>
            </div>
            <div class="col-md-5">
                <input type="text" name="caption" class="form-control" placeholder="Keterangan, misal: Interior depan">
            </div>
            <div class="col-md-2"><button class="btn btn-success w-100">Unggah</button></div>
        </form>

        <div class="row g-3">
            @forelse ($car->photos as $photo)
                <div class="col-6 col-md-3">
                    <img src="{{ $photo->url }}" class="rounded thumb" alt="">
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <small class="text-muted text-truncate">{{ $photo->caption ?? '-' }}</small>
                        <form action="{{ route('admin.photos.destroy', $photo) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">Belum ada foto galeri.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

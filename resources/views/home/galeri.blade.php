@extends('layouts.app')

@section('title', 'Galeri Mobil')

@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/lightbox2@2.11.5/dist/css/lightbox.min.css" rel="stylesheet">
@endpush
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/lightbox2@2.11.5/dist/js/lightbox-plus-jquery.min.js"></script>
@endpush

@section('content')
@include('partials.flash')

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
    <div>
        <h3 class="mb-0">Galeri Mobil</h3>
        <p class="text-muted mb-0">Klik foto untuk memperbesar.</p>
    </div>
    <form method="GET" class="d-flex gap-2">
        <select name="merek" class="form-select" onchange="this.form.submit()">
            <option value="">Semua merek</option>
            @foreach ($brands as $brand)
                <option value="{{ $brand->slug }}" @selected(request('merek') === $brand->slug)>{{ $brand->name }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="row g-3">
    @forelse ($photos as $photo)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <a href="{{ $photo->url }}" data-lightbox="galeri" data-title="{{ $photo->car->nama_lengkap }}{{ $photo->caption ? ' – '.$photo->caption : '' }}">
                    <img src="{{ $photo->url }}" class="card-img-top" alt="{{ $photo->caption }}" loading="lazy">
                </a>
                <div class="card-body p-2 small">
                    <a href="{{ route('cars.show', $photo->car) }}" class="fw-semibold text-decoration-none">{{ $photo->car->nama_lengkap }}</a>
                    <div class="text-muted">{{ $photo->caption }}</div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Belum ada foto di galeri.</div></div>
    @endforelse
</div>

<div class="mt-4">{{ $photos->links() }}</div>
@endsection

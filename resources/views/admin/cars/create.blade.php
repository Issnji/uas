@extends('layouts.app')

@section('title', 'Tambah Mobil')

@section('content')
@include('partials.flash')

<h3>Tambah Mobil</h3>
@include('partials.errors')

<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.cars._form')
            <div class="mt-4">
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.cars.index') }}" class="btn btn-link">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

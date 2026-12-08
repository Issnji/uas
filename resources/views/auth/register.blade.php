@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
@include('partials.flash')

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="mb-1 text-center">Daftar Akun Pembeli</h4>
                <p class="text-muted text-center mb-4">Gratis, hanya butuh 1 menit</p>

                @include('partials.errors')

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP <small class="text-muted">(opsional)</small></label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <small class="text-muted">(min. 8 karakter)</small></label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ulangi password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Daftar</button>
                </form>

                @if (config('services.google.client_id'))
                    <div class="text-center text-muted my-3 small">atau</div>
                    <a href="{{ route('google.redirect') }}" class="btn btn-outline-dark w-100">Daftar dengan Google</a>
                @endif

                <p class="text-center mt-4 mb-0 small">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Login')

@section('content')
@include('partials.flash')

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="mb-1 text-center">Masuk ke {{ config('app.name') }}</h4>
                <p class="text-muted text-center mb-4">Login untuk memesan mobil</p>

                @include('partials.errors')

                {{-- BAB 8: login dengan email & password --}}
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label for="remember" class="form-check-label">Ingat saya</label>
                    </div>
                    <button class="btn btn-primary w-100">Login</button>
                </form>

                {{-- BAB XIII: login SSO Google (tampil jika GOOGLE_CLIENT_ID sudah diisi di .env) --}}
                @if (config('services.google.client_id'))
                    <div class="text-center text-muted my-3 small">atau</div>
                    <a href="{{ route('google.redirect') }}"
                       class="btn btn-outline-dark w-100 d-flex align-items-center justify-content-center gap-2">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" width="20" alt="Google">
                        Login dengan Google
                    </a>
                @endif

                <p class="text-center mt-4 mb-0 small">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
@include('partials.flash')

<div class="row justify-content-center">
    <div class="col-md-6">
        <h3>{{ $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h3>
        @include('partials.errors')

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}">
                    @csrf
                    @if ($user->exists) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. HP</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Peran</label>
                        <select name="role" class="form-select">
                            @foreach (\App\Models\User::ROLES as $r)
                                <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ $r }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password {{ $user->exists ? '(kosongkan jika tidak diganti)' : '' }}</label>
                        <input type="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }}>
                    </div>
                    <button class="btn btn-primary">Simpan</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-link">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

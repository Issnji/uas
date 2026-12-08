@extends('layouts.app')

@section('title', 'Pengguna')

@section('content')
@include('partials.flash')

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Pengguna</h3>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> Tambah Pengguna</a>
</div>

<form method="GET" class="d-flex flex-wrap gap-2 mb-3">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control w-auto" placeholder="Cari nama / email...">
    <select name="role" class="form-select w-auto">
        <option value="">Semua peran</option>
        @foreach (\App\Models\User::ROLES as $r)
            <option value="{{ $r }}" @selected(request('role') === $r)>{{ $r }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-primary">Cari</button>
</form>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Login via</th><th>Pesanan</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge bg-{{ $user->isAdmin() ? 'danger' : 'secondary' }}">{{ $user->role }}</span></td>
                        <td class="small">{{ $user->google_id ? 'Google' : 'Email' }}</td>
                        <td>{{ $user->orders_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                            @unless ($user->is(auth()->user()))
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Pengguna tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection

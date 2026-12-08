{{-- BAB 13: notifikasi yang tersimpan di database --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <strong><i class="bi bi-bell"></i> Notifikasi</strong>
        @if (auth()->user()->unreadNotifications()->count())
            <form action="{{ route('notifikasi.baca') }}" method="POST">
                @csrf
                <button class="btn btn-sm btn-outline-primary">Tandai semua dibaca</button>
            </form>
        @endif
    </div>
    <ul class="list-group list-group-flush">
        @forelse ($notifikasi as $n)
            <li class="list-group-item d-flex justify-content-between gap-2 {{ $n->read_at ? 'text-muted' : 'fw-semibold' }}">
                <span>
                    @if (! empty($n->data['url']))
                        <a href="{{ $n->data['url'] }}" class="text-reset">{{ $n->data['pesan'] }}</a>
                    @else
                        {{ $n->data['pesan'] }}
                    @endif
                </span>
                <small class="text-muted text-nowrap">{{ $n->created_at->diffForHumans() }}</small>
            </li>
        @empty
            <li class="list-group-item text-muted">Belum ada notifikasi.</li>
        @endforelse
    </ul>
</div>

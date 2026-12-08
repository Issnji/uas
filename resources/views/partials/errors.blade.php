{{-- BAB 6: daftar pesan error validasi (Bahasa Indonesia, lihat lang/id/validation.php) --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali isian Anda:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

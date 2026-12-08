<?php

// BAB 1 (Fungsi PHP) + BAB 6 (format data): fungsi bantu yang bisa dipanggil di mana saja,
// termasuk di Blade. File ini didaftarkan di composer.json bagian "autoload" -> "files".

if (! function_exists('rupiah')) {
    // 250000000 -> "Rp 250.000.000"
    function rupiah(int|float|null $angka): string
    {
        return 'Rp '.number_format((float) $angka, 0, ',', '.');
    }
}

if (! function_exists('tanggal')) {
    // 2026-12-08 -> "8 Desember 2026"
    function tanggal($tanggal): string
    {
        return $tanggal ? \Illuminate\Support\Carbon::parse($tanggal)->translatedFormat('j F Y') : '-';
    }
}

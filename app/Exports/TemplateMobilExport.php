<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

// BAB 11 (Latihan 8): template import yang bisa diunduh admin
class TemplateMobilExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function headings(): array
    {
        return ['merek', 'nama', 'tahun', 'harga', 'kilometer', 'transmisi', 'bahan_bakar', 'warna', 'deskripsi'];
    }

    public function array(): array
    {
        return [
            ['Toyota', 'Avanza 1.3 G', 2021, 195000000, 35000, 'Manual', 'Bensin', 'Putih', 'Contoh baris, hapus sebelum import'],
        ];
    }
}

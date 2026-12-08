<?php

namespace App\Imports;

use App\Models\Brand;
use App\Models\Car;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

// BAB 11: import data mobil dari Excel.
// WithHeadingRow -> baris pertama dibaca sebagai nama kolom (merek, nama, tahun, ...)
class CarsImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public int $jumlah = 0;

    public function model(array $row): Model|array|null
    {
        if (empty($row['merek']) || empty($row['nama'])) {
            return null;   // baris tidak lengkap dilewati
        }

        $brand = Brand::firstOrCreate(['name' => trim($row['merek'])]);
        $this->jumlah++;

        return new Car([
            'brand_id'     => $brand->id,
            'name'         => trim($row['nama']),
            'year'         => (int) ($row['tahun'] ?? date('Y')),
            'price'        => (int) preg_replace('/\D/', '', (string) ($row['harga'] ?? 0)),
            'mileage'      => (int) preg_replace('/\D/', '', (string) ($row['kilometer'] ?? 0)),
            'transmission' => in_array($row['transmisi'] ?? '', Car::TRANSMISI) ? $row['transmisi'] : 'Manual',
            'fuel'         => in_array($row['bahan_bakar'] ?? '', Car::BAHAN_BAKAR) ? $row['bahan_bakar'] : 'Bensin',
            'color'        => $row['warna'] ?? null,
            'description'  => $row['deskripsi'] ?? null,
            'status'       => 'tersedia',
            'listed_at'    => now(),
        ]);
    }
}

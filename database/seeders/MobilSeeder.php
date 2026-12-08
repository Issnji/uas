<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Car;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

// BAB 4: mengisi data contoh merek, mobil, dan galeri foto
class MobilSeeder extends Seeder
{
    public function run(): void
    {
        // [merek, nama, tahun, harga, km, transmisi, bahan bakar, warna, status, file gambar]
        $data = [
            ['Toyota', 'Avanza 1.3 G', 2021, 195000000, 35000, 'Manual', 'Bensin', 'Silver', 'tersedia', 'toyota-avanza'],
            ['Toyota', 'Fortuner 2.4 VRZ', 2019, 425000000, 68000, 'Otomatis', 'Diesel', 'Hitam', 'tersedia', 'toyota-fortuner'],
            ['Honda', 'Brio Satya E', 2022, 148000000, 18000, 'Manual', 'Bensin', 'Merah', 'tersedia', 'honda-brio'],
            ['Honda', 'HR-V 1.5 SE', 2020, 289000000, 41000, 'Otomatis', 'Bensin', 'Biru', 'dipesan', 'honda-hrv'],
            ['Suzuki', 'Ertiga GX', 2021, 199000000, 30000, 'Otomatis', 'Bensin', 'Abu-abu', 'tersedia', 'suzuki-ertiga'],
            ['Suzuki', 'Jimny 1.5', 2023, 455000000, 9000, 'Manual', 'Bensin', 'Hijau', 'tersedia', 'suzuki-jimny'],
            ['Daihatsu', 'Xenia 1.3 R', 2020, 165000000, 52000, 'Manual', 'Bensin', 'Putih', 'terjual', 'daihatsu-xenia'],
            ['Daihatsu', 'Terios X', 2018, 158000000, 87000, 'Manual', 'Bensin', 'Cokelat', 'tersedia', 'daihatsu-terios'],
            ['Mitsubishi', 'Xpander Ultimate', 2022, 268000000, 22000, 'Otomatis', 'Bensin', 'Abu-abu', 'tersedia', 'mitsubishi-xpander'],
            ['Mitsubishi', 'Pajero Sport Dakar', 2019, 435000000, 74000, 'Otomatis', 'Diesel', 'Putih', 'tersedia', 'mitsubishi-pajero'],
            ['Hyundai', 'Creta Prime', 2023, 345000000, 12000, 'Otomatis', 'Bensin', 'Oranye', 'tersedia', 'hyundai-creta'],
            ['Hyundai', 'Ioniq 5 Signature', 2024, 735000000, 6000, 'Otomatis', 'Listrik', 'Biru muda', 'tersedia', 'hyundai-ioniq5'],
        ];

        $sumber = database_path('seeders/images');
        $disk = Storage::disk('public');

        foreach ($data as $i => [$merek, $nama, $tahun, $harga, $km, $transmisi, $bbm, $warna, $status, $gambar]) {
            $brand = Brand::firstOrCreate(['name' => $merek]);

            // Salin gambar contoh ke storage/app/public agar bisa diakses lewat /storage/...
            $disk->put("cars/{$gambar}.jpg", file_get_contents("{$sumber}/{$gambar}.jpg"));

            $car = Car::updateOrCreate(
                ['brand_id' => $brand->id, 'name' => $nama, 'year' => $tahun],
                [
                    'price'        => $harga,
                    'mileage'      => $km,
                    'transmission' => $transmisi,
                    'fuel'         => $bbm,
                    'color'        => $warna,
                    'status'       => $status,
                    'photo'        => "cars/{$gambar}.jpg",
                    'listed_at'    => now()->subDays(40 - $i * 3),
                    'description'  => "{$merek} {$nama} tahun {$tahun}, warna {$warna}, transmisi {$transmisi}.\n"
                        ."Kondisi terawat, servis rutin di bengkel resmi, pajak hidup, surat-surat lengkap.\n"
                        .'Harga masih bisa dinegosiasikan. Silakan pesan untuk jadwal survei.',
                ]
            );

            $car->photos()->delete();
            foreach ([2 => 'Tampak samping', 3 => 'Interior'] as $no => $keterangan) {
                $disk->put("galeri/{$gambar}-{$no}.jpg", file_get_contents("{$sumber}/{$gambar}-{$no}.jpg"));
                $car->photos()->create(['path' => "galeri/{$gambar}-{$no}.jpg", 'caption' => $keterangan]);
            }
        }
    }
}

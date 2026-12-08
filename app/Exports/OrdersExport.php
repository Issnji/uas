<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

// BAB 11: export daftar pesanan ke Excel, bisa difilter per mobil / status
class OrdersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private $carId = null, private $status = null)
    {
    }

    public function collection(): Enumerable
    {
        return Order::with('user', 'car.brand')
            ->when($this->carId, fn ($q) => $q->where('car_id', $this->carId))
            ->when($this->status, fn ($q) => $q->where('status', $this->status))
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return ['No', 'Tanggal Pesan', 'Nama Pembeli', 'Email', 'No. HP', 'Mobil', 'Tahun', 'Harga', 'Catatan', 'Status'];
    }

    // Mengatur isi setiap baris Excel
    public function map(mixed $order): array
    {
        static $no = 0;

        return [
            ++$no,
            $order->created_at->format('d/m/Y H:i'),
            $order->user->name,
            $order->user->email,
            $order->phone,
            $order->car->nama_lengkap,
            $order->car->year,
            $order->car->price,
            $order->note,
            $order->status_indo,
        ];
    }
}

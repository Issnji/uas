<?php

namespace App\Http\Controllers\Admin;

use App\Exports\OrdersExport;
use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Order;
use App\Notifications\StatusPesananNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

// BAB 11: admin melihat daftar pemesan, menerima/menolak, unduh KTP, export Excel
// BAB 13: buyer mendapat email + notifikasi saat status berubah
class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with('user', 'car.brand')
            ->when($request->car, fn ($q, $id) => $q->where('car_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $cars = Car::with('brand')->whereHas('orders')->orderBy('name')->get();

        return view('admin.orders.index', compact('orders', 'cars'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate(['status' => ['required', Rule::in(['Accepted', 'Rejected'])]]);

        $order->update($data);

        // Pesanan diterima -> mobil ditandai "dipesan" agar tidak dipesan orang lain
        if ($order->status === 'Accepted') {
            $order->car->update(['status' => 'dipesan']);
        }

        $order->user->notify(new StatusPesananNotification($order));

        return back()->with('success', "Pesanan {$order->user->name} ditandai {$order->status_indo}.");
    }

    // KTP disimpan privat, jadi diunduh lewat controller (hanya admin)
    public function document(Order $order)
    {
        abort_unless(Storage::disk('local')->exists($order->document), 404);

        return Storage::disk('local')->download(
            $order->document,
            'KTP-'.str($order->user->name)->slug().'.'.pathinfo($order->document, PATHINFO_EXTENSION)
        );
    }

    public function export(Request $request)
    {
        $nama = 'pesanan-'.now()->format('Ymd-His').'.xlsx';

        return Excel::download(new OrdersExport($request->car, $request->status), $nama);
    }
}

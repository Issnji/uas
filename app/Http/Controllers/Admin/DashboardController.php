<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Car;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $statistik = [
            'mobil'          => Car::count(),
            'tersedia'       => Car::where('status', 'tersedia')->count(),
            'pesanan_baru'   => Order::where('status', 'Pending')->count(),
            'buyer'          => User::where('role', 'buyer')->count(),
            'nilai_tersedia' => Car::where('status', 'tersedia')->sum('price'),
        ];

        $pesananTerbaru = Order::with('user', 'car.brand')->latest()->take(5)->get();
        $notifikasi = $request->user()->notifications()->latest()->take(8)->get();
        $cars = Car::with('brand')
            ->cari($request->q)
            ->when($request->merek, fn ($q, $slug) => $q->whereHas('brand', fn ($b) => $b->where('slug', $slug)))
            ->when($request->transmisi, fn ($q, $t) => $q->where('transmission', $t))
            ->orderByRaw("CASE WHEN status = 'tersedia' THEN 0 ELSE 1 END")
            ->latest()
            ->paginate(9);

        $brands = Brand::orderBy('name')->get();

        return view('admin.dashboard', compact('statistik', 'pesananTerbaru', 'notifikasi', 'cars', 'brands'));
    }
}

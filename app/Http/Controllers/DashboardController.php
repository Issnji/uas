<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// /dashboard mengarahkan user ke dashboard sesuai perannya
class DashboardController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('buyer.orders.index');
    }

    public function bacaSemua(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}

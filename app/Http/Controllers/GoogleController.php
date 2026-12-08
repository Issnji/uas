<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailSelamatDatang;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // 1) Arahkan user ke halaman login Google
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // 2) Google mengembalikan user ke sini setelah login berhasil
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        // 3) Cari user berdasarkan google_id, atau email (jika dulu daftar manual)
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        $userBaru = false;

        if (! $user) {
            // 4a) Belum terdaftar -> buat akun baru sebagai buyer
            $user = User::create([
                'name'              => $googleUser->getName(),
                'email'             => $googleUser->getEmail(),
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'role'              => 'buyer',
                'email_verified_at' => now(),
            ]);
            $userBaru = true;
        } else {
            // 4b) Sudah terdaftar -> perbarui data Google-nya
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
        }

        // 5) Login-kan user ke aplikasi Laravel
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        // 6) Khusus user baru: kirim email & notifikasi lewat queue
        if ($userBaru) {
            KirimEmailSelamatDatang::dispatch($user);

            Notification::send(User::where('role', 'admin')->get(), new UserBaruNotification($user));
        }

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, '.$user->name.'!');
    }
}

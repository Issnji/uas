<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// BAB 7 & 9: fitur pemesanan hanya untuk buyer (admin tidak ikut memesan)
class IsBuyer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->isBuyer()) {
            return $next($request);
        }

        return redirect()->route('home')->with('error', 'Fitur ini khusus untuk pembeli.');
    }
}

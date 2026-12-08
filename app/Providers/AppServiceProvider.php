<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // BAB 6: pagination memakai tampilan Bootstrap 5
        Paginator::useBootstrapFive();

        // BAB 6: nama bulan/hari dalam Bahasa Indonesia (Desember, Senin, ...)
        Carbon::setLocale(config('app.locale'));
    }
}

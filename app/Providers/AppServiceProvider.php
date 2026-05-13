<?php

namespace App\Providers;

use App\Models\SubjekMateri;
use Illuminate\Support\Carbon;
use App\Models\InformasiMagang;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // 👈 TAMBAHKAN INI

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         // 👇 PAKSA HTTPS SAAT LOCAL + NGROK
        if (app()->environment('local')) {
            URL::forceScheme('https');
        }

        View::composer('*', function ($view) {
            $view->with('semua_subjek_materi', SubjekMateri::all());
        });
        Paginator::useBootstrapFive();
        Carbon::setLocale('id');
    }


}

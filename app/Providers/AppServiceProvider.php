<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Content;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // No bindings needed
    }
public function boot(): void
{
    // Solo ejecutamos la consulta si la tabla existe y no estamos en la consola (migrando)
    if (!app()->runningInConsole() && \Illuminate\Support\Facades\Schema::hasTable('contents')) {
        $config = Content::where('section_id', 29)->first();

        View::share('siteLogo', $config?->icon);
        View::share('siteWssp', $config?->wssp);
        View::share('siteFacebook', $config?->title3);
        View::share('sitePinterest', $config?->title4);
        View::share('siteLinkedin', $config?->title5);
        View::share('siteInstagram', $config?->title6);
    }
}
}

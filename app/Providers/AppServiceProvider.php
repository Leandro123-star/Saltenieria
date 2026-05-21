<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        Blade::if('permiso', function (string $permiso) {
            return auth()->check() && auth()->user()->tienePermiso($permiso);
        });

        Blade::if('permisoCualquiera', function (...$permisos) {
            if (!auth()->check()) return false;
            foreach ($permisos as $p) {
                if (auth()->user()->tienePermiso($p)) return true;
            }
            return false;
        });
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;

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
        Blade::if('canAccess', function (...$params) {

            if (!Auth::check()) {
                return false;
            }

            /** @var \App\Models\User $user */
            $user = Auth::user();

            // Tidak ada parameter
            if (empty($params)) {
                return true;
            }

            $allowedLevels = [];
            $permissions  = [];

            // Pisahkan level & permission
            foreach ($params as $param) {

                if (is_numeric($param)) {
                    $allowedLevels[] = (int) $param;
                } else {
                    $permissions[] = $param;
                }
            }

            // Cek level
            if (!empty($allowedLevels)) {

                if (in_array((int) $user->level, $allowedLevels)) {
                    return true;
                }
            }

            // Cek permission
            foreach ($permissions as $permission) {

                if ($user->hasPermission($permission)) {
                    return true;
                }
            }

            return false;
        });
    }
}

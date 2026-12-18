<?php

namespace App\Providers;

use App\Models\AcademicYear;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view) {
            $year = AcademicYear::where('is_active', true)->first();

            $view->with([
                'activeAcademicYear' => $year,
            ]);
        });
    }
}

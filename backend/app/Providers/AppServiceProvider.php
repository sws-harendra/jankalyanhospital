<?php

namespace App\Providers;

use App\Models\Speciality;
use App\Services\HospitalCacheService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(HospitalCacheService $cacheService): void
    {
        Paginator::useTailwind();

        View::composer('*', function ($view) use ($cacheService) {
            $navSpecialities = Schema::hasTable('specialities')
                ? Speciality::published()->take(8)->get(['id', 'name', 'slug'])
                : collect();

            $view->with([
                'hospital' => $cacheService->settings(),
                'navSpecialities' => $navSpecialities,
            ]);
        });
    }
}

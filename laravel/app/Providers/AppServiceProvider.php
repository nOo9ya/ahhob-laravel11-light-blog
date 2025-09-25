<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Services\Ahhob\LocaleService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // LocaleService 등록
        $this->app->singleton(LocaleService::class, function ($app) {
            return new LocaleService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 모든 뷰에 LocaleService 공유
        View::composer('*', function ($view) {
            $localeService = app(LocaleService::class);
            $view->with('localeService', $localeService);
        });
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Ahhob\AnalyticsService;

/**
 * 분석 서비스 프로바이더
 */
class AnalyticsServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(AnalyticsService::class, function ($app) {
            return new AnalyticsService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}

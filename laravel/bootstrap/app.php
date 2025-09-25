<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__."/../routes/web.php",
        commands: __DIR__."/../routes/console.php",
        then: function () {
            Route::middleware("web")
                ->group(base_path("routes/ahhob.php"));

            // 다국어 라우팅 추가 (테스트용 비활성화)
            // Route::middleware("web")
            //     ->group(base_path("routes/multilingual.php"));
        },
        health: "/up",
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->redirectGuestsTo("/admin/login");
        
        // 다국어 미들웨어 등록
        $middleware->append(\App\Http\Middleware\SetLocale::class);
        
        // 분석 추적 미들웨어 등록 (웹 요청에만)

        // 2FA 미들웨어 등록 (별칭으로 등록)
        $middleware->alias([
            'two-factor' => \App\Http\Middleware\TwoFactorAuthenticate::class,
        ]);
        $middleware->web(\App\Http\Middleware\AnalyticsTracking::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();

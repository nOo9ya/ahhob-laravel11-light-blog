<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Session-based Multilingual Routes
|--------------------------------------------------------------------------
|
| 세션 기반 다국어 지원을 위한 라우트들입니다.
| URL에 언어 prefix 없이 세션으로만 언어를 관리합니다.
|
*/

// 메인 블로그 페이지 (세션 기반 다국어)
Route::get('/', function() {
    $currentLocale = app()->getLocale();
    
    return response()->view('analytics-test', [
        'locale' => $currentLocale,
        'current_app_locale' => $currentLocale,
        'message' => 'Session-based multilingual analytics tracking'
    ]);
})->name('blog.home')->middleware('web');

// 언어 변경 라우트 (AJAX)
Route::post('/language/change', [App\Http\Controllers\Ahhob\LanguageController::class, 'change'])
    ->name('language.change')
    ->middleware('web');

// 현재 언어 정보 API
Route::get('/language/current', [App\Http\Controllers\Ahhob\LanguageController::class, 'current'])
    ->name('language.current')
    ->middleware('web');

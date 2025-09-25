<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\Ahhob\LocaleService;

/**
 * 관리자 패널 언어 관리 컨트롤러
 */
class LanguageController extends AhhobController
{
    protected LocaleService $localeService;

    public function __construct(LocaleService $localeService)
    {
        parent::__construct();
        $this->localeService = $localeService;
    }

    /**
     * 언어 변경
     */
    public function change(Request $request): JsonResponse
    {
        $request->validate([
            'locale' => 'required|string|in:ko,en'
        ]);

        $locale = $request->input('locale');
        
        // 언어 설정 변경
        if ($this->localeService->setLocale($locale)) {
            return $this->successResponse(
                ['locale' => $locale],
                __('Language changed successfully')
            );
        }

        return $this->errorResponse(
            __('Failed to change language'),
            null,
            400
        );
    }

    /**
     * 현재 언어 정보 반환
     */
    public function current(): JsonResponse
    {
        $currentLocale = $this->localeService->getCurrentLocale();
        $localeInfo = $this->localeService->getLocaleInfo($currentLocale);
        
        return $this->successResponse([
            'current_locale' => $currentLocale,
            'locale_info' => $localeInfo,
            'supported_locales' => $this->localeService->getSupportedLocales()
        ]);
    }

    /**
     * 지원하는 언어 목록 반환
     */
    public function supported(): JsonResponse
    {
        return $this->successResponse([
            'supported_locales' => $this->localeService->getSupportedLocales()
        ]);
    }
}

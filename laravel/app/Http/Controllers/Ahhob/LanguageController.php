<?php

namespace App\Http\Controllers\Ahhob;

use App\Http\Controllers\Controller;
use App\Services\Ahhob\LocaleService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

/**
 * 공개 블로그 언어 변경 컨트롤러
 * 
 * 공개 웹사이트에서의 언어 변경 기능을 처리합니다.
 * 세션 기반 언어 저장과 URL 리다이렉트를 지원합니다.
 */
class LanguageController extends Controller
{
    protected LocaleService $localeService;

    public function __construct(LocaleService $localeService)
    {
        $this->localeService = $localeService;
    }

    /**
     * 언어 변경 처리
     * 
     * @param Request $request
     * @return JsonResponse|RedirectResponse
     */
    public function change(Request $request)
    {
        $locale = $request->input('locale');
        $currentUrl = $request->input('current_url', url()->previous());
        
        // 지원되는 언어인지 확인
        if (!$this->localeService->isSupported($locale)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unsupported language'
                ], 400);
            }
            
            return redirect()->back()->with('error', '지원하지 않는 언어입니다.');
        }
        
        // 세션에 언어 저장
        session(['locale' => $locale]);
        
        // 애플리케이션 언어 설정
        app()->setLocale($locale);
        
        // 현재 URL을 새로운 언어로 변환
        
        
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'locale' => $locale,
                'redirect_url' => $newUrl
            ]);
        }
        
        return redirect()->back()->with('success', '언어가 변경되었습니다.');
    }
    
    /**
     * 현재 언어 정보 반환
     * 
     * @return JsonResponse
     */
    public function current(): JsonResponse
    {
        return response()->json([
            'current_locale' => app()->getLocale(),
            'supported_locales' => $this->localeService->getSupportedLocales()
        ]);
    }
    
    /**
     * 지원되는 언어 목록 반환
     * 
     * @return JsonResponse
     */
    public function supported(): JsonResponse
    {
        return response()->json([
            'supported_locales' => $this->localeService->getSupportedLocales()
        ]);
    }
}

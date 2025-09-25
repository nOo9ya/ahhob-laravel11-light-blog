<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // 로그인된 사용자가 없으면 로그인 페이지로 리다이렉트
        if (!$user) {
            return redirect()->route('admin.login');
        }

        // 2FA가 활성화되지 않은 경우 정상 진행
        if (!$user->hasTwoFactorEnabled()) {
            return $next($request);
        }

        // 2FA 인증이 완료된 경우 정상 진행
        if (session('two_factor_authenticated')) {
            return $next($request);
        }

        // 2FA 인증이 필요한 경우 2FA 챌린지로 리다이렉트
        // 단, 2FA 관련 경로는 제외
        $exemptRoutes = [
            'admin.two-factor.challenge',
            'admin.two-factor.challenge.store',
            'admin.logout',
        ];

        if (!in_array($request->route()->getName(), $exemptRoutes)) {
            // 현재 URL을 intended로 저장
            session(['url.intended' => $request->fullUrl()]);
            
            return redirect()->route('admin.two-factor.challenge');
        }

        return $next($request);
    }
}

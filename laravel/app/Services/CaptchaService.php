<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;

/**
 * CAPTCHA 서비스 클래스
 * 간단한 수학 문제 기반 CAPTCHA 시스템 구현
 * 브루트포스 공격 방지 및 봇 차단 목적
 */
class CaptchaService
{
    /**
     * CAPTCHA 키 생성 및 세션에 저장
     * 
     * @return array ['question': 문제, 'key': 세션키]
     */
    public function generate(): array
    {
        // 1. 랜덤한 두 숫자 생성 (1~20 사이)
        $num1 = rand(1, 20);
        $num2 = rand(1, 20);
        
        // 2. 연산자 랜덤 선택 (덧셈, 뺄셈만 사용 - 사용자 편의성)
        $operations = ['+', '-'];
        $operator = $operations[array_rand($operations)];

        // 3. 정답 계산
        $answer = match($operator) {
            '+' => $num1 + $num2,
            '-' => max($num1, $num2) - min($num1, $num2), // 항상 양수가 되도록
        };

        // 4. 음수 방지를 위한 숫자 순서 조정 (뺄셈의 경우)
        if ($operator === '-' && $num1 < $num2) {
            [$num1, $num2] = [$num2, $num1]; // 큰 수에서 작은 수를 빼도록 변경
        }
        
        // 5. 고유한 CAPTCHA 키 생성
        $captchaKey = 'captcha_' . Str::random(10);
        
        // 6. 세션에 정답과 생성 시간 저장 (5분 만료)
        Session::put($captchaKey, [
            'answer' => $answer,
            'expires_at' => now()->addMinutes(5),
            'attempts' => 0 // 시도 횟수 추적
        ]);
        
        // 7. 사용자에게 보여줄 문제와 키 반환
        return [
            'question' => "{$num1} {$operator} {$num2} = ?",
            'key' => $captchaKey,
            'expires_in' => 5 * 60 // 5분 (초 단위)
        ];
    }
    
    /**
     * CAPTCHA 답안 검증
     * 
     * @param string $key 세션 키
     * @param string $userAnswer 사용자 입력 답안
     * @return bool 검증 결과
     */
    public function verify(string $key, string $userAnswer): bool
    {
        // 1. 세션에서 CAPTCHA 데이터 조회
        $captchaData = Session::get($key);
        
        // 2. 세션 데이터가 없거나 만료된 경우
        if (!$captchaData) {
            return false;
        }
        
        // 3. 만료 시간 검증
        if (now()->isAfter($captchaData['expires_at'])) {
            Session::forget($key); // 만료된 데이터 삭제
            return false;
        }
        
        // 4. 시도 횟수 증가 (최대 3번까지 허용)
        $captchaData['attempts']++;
        
        // 5. 최대 시도 횟수 초과 시 차단
        if ($captchaData['attempts'] > 3) {
            Session::forget($key);
            return false;
        }
        
        // 6. 답안 검증 (정확한 숫자 비교)
        $isCorrect = (int)trim($userAnswer) === (int)$captchaData['answer'];
        
        // 7. 정답인 경우 세션에서 제거, 오답인 경우 시도 횟수 업데이트
        if ($isCorrect) {
            Session::forget($key); // 성공 시 세션 정리
        } else {
            Session::put($key, $captchaData); // 실패 시 시도 횟수 업데이트
        }
        
        return $isCorrect;
    }
    
    /**
     * IP 기반 브루트포스 공격 감지 및 차단
     * 
     * @param string $ip IP 주소
     * @return bool 차단 여부 (true: 차단됨, false: 정상)
     */
    public function isBlocked(string $ip): bool
    {
        // 1. IP별 실패 횟수 확인 (Redis 캐시 사용)
        $failureKey = 'login_failures_' . $ip;
        $failures = Cache::get($failureKey, 0);
        
        // 2. 5회 이상 실패 시 30분 차단
        if ($failures >= 5) {
            return true;
        }
        
        return false;
    }
    
    /**
     * 로그인 실패 횟수 기록
     * 
     * @param string $ip IP 주소
     * @return void
     */
    public function recordFailure(string $ip): void
    {
        // 1. IP별 실패 횟수 키 생성
        $failureKey = 'login_failures_' . $ip;
        
        // 2. 현재 실패 횟수 조회 후 증가
        $currentFailures = Cache::get($failureKey, 0);
        $newFailures = $currentFailures + 1;
        
        // 3. 실패 횟수 저장 (30분 TTL)
        Cache::put($failureKey, $newFailures, now()->addMinutes(30));
        
        // 4. 로그 기록 (향후 보안 모니터링용)
        logger()->warning('로그인 실패 기록', [
            'ip' => $ip,
            'failures' => $newFailures,
            'timestamp' => now()->toDateTimeString()
        ]);
    }
    
    /**
     * 로그인 성공 시 실패 기록 초기화
     * 
     * @param string $ip IP 주소
     * @return void
     */
    public function clearFailures(string $ip): void
    {
        // 1. IP별 실패 기록 완전 삭제
        $failureKey = 'login_failures_' . $ip;
        Cache::forget($failureKey);
        
        // 2. 성공 로그 기록
        logger()->info('로그인 성공 - 실패 기록 초기화', [
            'ip' => $ip,
            'timestamp' => now()->toDateTimeString()
        ]);
    }
    
    /**
     * CAPTCHA 필요 여부 판단
     * IP별 실패 횟수가 3회 이상이면 CAPTCHA 활성화
     * 
     * @param string $ip IP 주소
     * @return bool CAPTCHA 필요 여부
     */
    public function shouldShowCaptcha(string $ip): bool
    {
        // 1. IP별 실패 횟수 확인
        $failureKey = 'login_failures_' . $ip;
        $failures = Cache::get($failureKey, 0);
        
        // 2. 3회 이상 실패 시 CAPTCHA 표시
        return $failures >= 3;
    }
}

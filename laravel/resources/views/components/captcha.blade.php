{{--
CAPTCHA 컴포넌트
간단한 수학 문제 기반 CAPTCHA UI 컴포넌트
--}}

@props([
    'required' => true,
    'placeholder' => '답을 입력하세요',
    'class' => ''
])

@php
    // CAPTCHA 서비스를 통해 문제 생성
    $captchaService = app(\App\Services\CaptchaService::class);
    $captcha = $captchaService->generate();
@endphp

<div class="captcha-container space-y-3">
    {{-- CAPTCHA 문제 표시 영역 --}}
    <div class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg p-4">
        <div class="flex items-center space-x-3">
            {{-- 보안 아이콘 --}}
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
            </div>
            
            {{-- 문제 텍스트 --}}
            <div class="flex-1">
                <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                    🔒 보안 확인 (Security Verification)
                </p>
                <p class="text-lg font-mono font-bold text-gray-900 dark:text-white">
                    {{ $captcha['question'] }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    간단한 계산 문제를 풀어주세요 ({{ floor($captcha['expires_in'] / 60) }}분 내)
                </p>
            </div>
            
            {{-- 새로고침 버튼 --}}
            <div class="flex-shrink-0">
                <button type="button"
                        onclick="refreshCaptcha()"
                        class="p-2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors duration-200"
                        title="새로운 문제 (New Question)">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- CAPTCHA 답안 입력 필드 --}}
    <div>
        <label for="captcha_answer" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            답안 입력 (Your Answer)
        </label>
        
        <div class="relative">
            {{-- 숨겨진 CAPTCHA 키 필드 --}}
            <input type="hidden" 
                   name="captcha_key" 
                   id="captcha_key"
                   value="{{ $captcha['key'] }}">
            
            {{-- 답안 입력 필드 --}}
            <input type="number"
                   name="captcha_answer"
                   id="captcha_answer"
                   placeholder="{{ $placeholder }}"
                   class="block w-full px-4 py-3 pr-12 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-center text-xl font-mono {{ $class }}"
                   autocomplete="off"
                   inputmode="numeric"
                   @if($required) required @endif>
            
            {{-- 입력 확인 아이콘 --}}
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
            </div>
        </div>
        
        {{-- 에러 메시지 표시 영역 --}}
        @error('captcha_answer')
            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
        @enderror
        
        {{-- 도움말 텍스트 --}}
        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
            💡 팁: 브라우저 자동완성이 꺼져 있습니다. 직접 계산해서 숫자만 입력해주세요.
        </p>
    </div>
</div>

{{-- CAPTCHA 관련 JavaScript --}}
<script>
/**
 * CAPTCHA 새로고침 함수
 * 페이지 새로고침 없이 새로운 CAPTCHA 문제 생성
 */
function refreshCaptcha() {
    // 현재 폼의 action URL 가져오기
    const form = document.querySelector('form');
    const currentUrl = form ? form.action : window.location.href;
    
    // CAPTCHA 새로고침 요청
    fetch(currentUrl + '?refresh_captcha=1', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if (response.ok) {
            // 페이지 새로고침으로 새로운 CAPTCHA 로드
            window.location.reload();
        }
    })
    .catch(error => {
        console.error('CAPTCHA 새로고침 실패:', error);
        // 실패 시 페이지 새로고침
        window.location.reload();
    });
}

/**
 * CAPTCHA 입력 필드 이벤트 처리
 */
document.addEventListener('DOMContentLoaded', function() {
    const answerInput = document.getElementById('captcha_answer');
    
    if (answerInput) {
        // 숫자만 입력 허용
        answerInput.addEventListener('input', function(e) {
            // 숫자가 아닌 문자 제거
            e.target.value = e.target.value.replace(/[^0-9-]/g, '');
        });
        
        // Enter 키로 폼 제출
        answerInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && e.target.value.trim() !== '') {
                e.target.form.submit();
            }
        });
        
        // 자동 포커스 (사용자 편의성)
        setTimeout(() => answerInput.focus(), 100);
    }
});
</script>

{{-- CAPTCHA 관련 스타일 --}}
<style>
.captcha-container input[type="number"]::-webkit-outer-spin-button,
.captcha-container input[type="number"]::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.captcha-container input[type="number"] {
    -moz-appearance: textfield;
}

/* CAPTCHA 컨테이너 애니메이션 */
.captcha-container {
    animation: slideInUp 0.3s ease-out;
}

@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

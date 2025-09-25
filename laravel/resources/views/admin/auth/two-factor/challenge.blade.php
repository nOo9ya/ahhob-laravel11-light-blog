@extends('admin.layouts.app')

@section('title', 'Two-Factor Authentication')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-white">
                이중 인증 (Two-Factor Authentication)
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
                로그인을 완료하려면 인증 코드를 입력해주세요
            </p>
        </div>

        <form method="POST" action="{{ route('admin.two-factor.challenge') }}" class="mt-8 space-y-6">
            @csrf

            <div id="code-section">
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        📱 Google Authenticator 코드 (6자리)
                    </label>
                    <input type="text"
                           name="code"
                           id="code"
                           maxlength="6"
                           pattern="[0-9]{6}"
                           placeholder="123456"
                           class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 dark:border-gray-600 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white dark:bg-gray-700 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-lg text-center font-mono tracking-widest @error('code') border-red-300 @enderror"
                           autocomplete="one-time-code"
                           inputmode="numeric">
                    @error('code')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-4">
                    <div class="flex items-center">
                        <input id="trust-device"
                               name="trust_device"
                               type="checkbox"
                               class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 dark:border-gray-600 rounded dark:bg-gray-700">
                        <label for="trust-device" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">
                            이 기기를 30일 동안 신뢰할 수 있는 기기로 저장
                            <span class="text-xs text-gray-500 dark:text-gray-400 block">
                                (다음 로그인 시 2FA 코드를 요구하지 않습니다)
                            </span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- 백업 복구 코드 섹션 -->
            <div id="recovery-section" class="hidden">
                <div>
                    <label for="recovery_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        🔑 백업 복구 코드 (Backup Recovery Code)
                    </label>
                    <input type="text"
                           name="recovery_code"
                           id="recovery_code"
                           placeholder="예: abcd-efgh-ijkl"
                           class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 dark:border-gray-600 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white dark:bg-gray-700 focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-lg text-center font-mono"
                           autocomplete="off">
                    <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                        휴대폰을 분실한 경우 사용할 수 있는 일회용 백업 코드입니다.
                    </p>
                </div>
            </div>

            <div>
                <button type="submit"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-200">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-blue-500 group-hover:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </span>
                    로그인 완료 (Complete Login)
                </button>
            </div>

            <div class="text-center space-y-2">
                <button type="button"
                        id="toggle-recovery"
                        class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">
                    <span id="recovery-toggle-text">백업 복구 코드 사용 (Use Recovery Code)</span>
                </button>
                <br>
                <a href="{{ route('admin.login') }}" 
                   class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white font-medium">
                    ← 로그인 페이지로 돌아가기 (Back to Login)
                </a>
            </div>
        </form>

        <!-- 도움말 섹션 -->
        <div class="mt-8 bg-gray-50 dark:bg-gray-800 rounded-lg p-4">
            <details class="group">
                <summary class="flex items-center justify-between cursor-pointer text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                    <span class="text-sm font-medium">❓ 도움이 필요하신가요?</span>
                    <svg class="w-4 h-4 group-open:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </summary>
                <div class="mt-3 space-y-2 text-xs text-gray-600 dark:text-gray-400">
                    <div class="p-2 bg-white dark:bg-gray-700 rounded">
                        <strong>Q: 코드가 작동하지 않아요</strong><br>
                        A: 휴대폰과 서버의 시간이 동기화되어 있는지 확인해주세요.
                    </div>
                    <div class="p-2 bg-white dark:bg-gray-700 rounded">
                        <strong>Q: 휴대폰을 분실했어요</strong><br>
                        A: "백업 복구 코드 사용" 버튼을 클릭하여 백업 코드로 로그인하세요.
                    </div>
                    <div class="p-2 bg-white dark:bg-gray-700 rounded">
                        <strong>Q: 백업 코드도 없어요</strong><br>
                        A: 시스템 관리자에게 연락하여 계정 복구를 요청하세요.
                    </div>
                </div>
            </details>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const codeInput = document.getElementById('code');
    const recoveryInput = document.getElementById('recovery_code');
    const codeSection = document.getElementById('code-section');
    const recoverySection = document.getElementById('recovery-section');
    const toggleButton = document.getElementById('toggle-recovery');
    const toggleText = document.getElementById('recovery-toggle-text');
    
    let showingRecovery = false;

    // 코드 입력 필드 - 숫자만 허용
    if (codeInput) {
        codeInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
            
            // 6자리 입력 시 자동 제출 준비
            if (e.target.value.length === 6) {
                e.target.classList.add('bg-green-50', 'dark:bg-green-900/20', 'border-green-500');
            } else {
                e.target.classList.remove('bg-green-50', 'dark:bg-green-900/20', 'border-green-500');
            }
        });

        // Enter 키로 폼 제출
        codeInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && e.target.value.length === 6) {
                e.target.form.submit();
            }
        });
    }

    // 복구 코드/일반 코드 전환
    if (toggleButton) {
        toggleButton.addEventListener('click', function() {
            showingRecovery = !showingRecovery;
            
            if (showingRecovery) {
                codeSection.classList.add('hidden');
                recoverySection.classList.remove('hidden');
                toggleText.textContent = 'Google Authenticator 코드 사용 (Use Authenticator Code)';
                recoveryInput.focus();
                
                // 코드 입력 필드 초기화
                if (codeInput) codeInput.value = '';
            } else {
                recoverySection.classList.add('hidden');
                codeSection.classList.remove('hidden');
                toggleText.textContent = '백업 복구 코드 사용 (Use Recovery Code)';
                codeInput.focus();
                
                // 복구 코드 입력 필드 초기화
                recoveryInput.value = '';
            }
        });
    }

    // 페이지 로드 시 코드 입력 필드에 포커스
    if (codeInput && !showingRecovery) {
        codeInput.focus();
    }
});
</script>
@endsection

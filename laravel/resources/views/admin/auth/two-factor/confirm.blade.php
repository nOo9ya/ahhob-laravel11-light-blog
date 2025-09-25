@extends('admin.layouts.app')

@section('title', 'Setup Two-Factor Authentication')

@section('content')
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-8">
                <!-- 헤더 -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                        2FA 설정 완료 (Complete Two-Factor Authentication Setup)
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        Google Authenticator 앱에서 QR 코드를 스캔하고 6자리 코드를 입력해주세요.
                    </p>
                </div>

                <!-- 단계 표시 -->
                <div class="mb-8">
                    <div class="flex items-center">
                        <div class="flex items-center text-blue-600 dark:text-blue-400">
                            <div class="flex items-center justify-center w-8 h-8 bg-blue-600 text-white rounded-full text-sm font-medium mr-3">
                                1
                            </div>
                            <span class="text-sm font-medium">2FA 활성화</span>
                        </div>
                        <div class="flex-1 h-px bg-blue-600 mx-4"></div>
                        <div class="flex items-center text-blue-600 dark:text-blue-400">
                            <div class="flex items-center justify-center w-8 h-8 bg-blue-600 text-white rounded-full text-sm font-medium mr-3">
                                2
                            </div>
                            <span class="text-sm font-medium">QR 코드 스캔</span>
                        </div>
                        <div class="flex-1 h-px bg-gray-300 dark:bg-gray-600 mx-4"></div>
                        <div class="flex items-center text-gray-400 dark:text-gray-500">
                            <div class="flex items-center justify-center w-8 h-8 bg-gray-300 dark:bg-gray-600 text-gray-600 dark:text-gray-400 rounded-full text-sm font-medium mr-3">
                                3
                            </div>
                            <span class="text-sm font-medium">설정 완료</span>
                        </div>
                    </div>
                </div>

                <!-- QR 코드 및 수동 입력 정보 -->
                <div class="grid md:grid-cols-2 gap-8 mb-8">
                    <!-- QR 코드 -->
                    <div class="text-center">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                            QR 코드 스캔 (Scan QR Code)
                        </h3>
                        <div class="bg-white p-6 rounded-lg border border-gray-200 dark:border-gray-600 inline-block">
                            <div id="qr-code-container" class="flex items-center justify-center w-48 h-48">
                                {!! $qrCode !!}
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-4">
                            Google Authenticator 앱에서 이 QR 코드를 스캔하세요.
                        </p>
                    </div>

                    <!-- 수동 입력 정보 -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                            수동 입력 (Manual Entry)
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    계정명 (Account Name)
                                </label>
                                <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded border">
                                    <code class="text-sm text-gray-900 dark:text-white">{{ auth()->user()->email }}</code>
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    시크릿 키 (Secret Key)
                                </label>
                                <div class="bg-gray-50 dark:bg-gray-700 p-3 rounded border">
                                    <code class="text-sm text-gray-900 dark:text-white font-mono">{{ $secret }}</code>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                            <h4 class="text-sm font-medium text-blue-900 dark:text-blue-100 mb-2">
                                📱 Google Authenticator 앱 다운로드
                            </h4>
                            <div class="space-y-2 text-sm">
                                <a href="https://apps.apple.com/app/google-authenticator/id388497605"
                                   target="_blank"
                                   class="block text-blue-600 dark:text-blue-400 hover:underline">
                                    📱 iOS App Store
                                </a>
                                <a href="https://play.google.com/store/apps/details?id=com.google.android.apps.authenticator2"
                                   target="_blank"
                                   class="block text-blue-600 dark:text-blue-400 hover:underline">
                                    🤖 Google Play Store
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 검증 폼 -->
                <form method="POST" action="{{ route('admin.two-factor.confirm') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            인증 코드 입력 (Enter Verification Code)
                        </label>
                        <div class="relative">
                            <input type="text"
                                   name="code"
                                   id="code"
                                   maxlength="6"
                                   pattern="[0-9]{6}"
                                   placeholder="123456"
                                   class="block w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-center text-2xl font-mono tracking-widest @error('code') border-red-300 @enderror"
                                   required>
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                        </div>
                        @error('code')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            Google Authenticator 앱에서 생성된 6자리 숫자를 입력해주세요.
                        </p>
                    </div>

                    <!-- 백업 복구 코드 정보 -->
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">
                                    중요: 백업 복구 코드
                                </h3>
                                <p class="mt-1 text-sm text-yellow-700 dark:text-yellow-300">
                                    2FA 설정이 완료되면 백업 복구 코드가 제공됩니다. 이 코드들을 안전한 곳에 보관해주세요.
                                    휴대폰을 분실했을 때 계정에 접근하는 유일한 방법입니다.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- 액션 버튼 -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-600">
                        <a href="{{ route('admin.two-factor.manage') }}"
                           class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white font-medium">
                            ← 이전으로 (Back)
                        </a>

                        <div class="flex space-x-3">
                            <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-6 rounded-md transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                                <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                2FA 활성화 완료 (Complete Setup)
                            </button>
                        </div>
                    </div>
                </form>

                <!-- 도움말 섹션 -->
                <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-600">
                    <details class="group">
                        <summary class="flex items-center justify-between cursor-pointer text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white">
                            <span class="font-medium">❓ 도움이 필요하신가요? (Need Help?)</span>
                            <svg class="w-5 h-5 group-open:rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </summary>
                        <div class="mt-4 space-y-3 text-sm text-gray-600 dark:text-gray-400">
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                <strong>Q: QR 코드가 보이지 않아요</strong><br>
                                A: 페이지를 새로고침하거나 수동 입력을 사용해보세요.
                            </div>
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                <strong>Q: 인증 코드가 맞지 않아요</strong><br>
                                A: 휴대폰과 서버의 시간이 동기화되어 있는지 확인해주세요. 30초마다 새로운 코드가 생성됩니다.
                            </div>
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                <strong>Q: Google Authenticator가 없어요</strong><br>
                                A: Authy, Microsoft Authenticator 등 다른 TOTP 앱도 사용 가능합니다.
                            </div>
                        </div>
                    </details>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const codeInput = document.getElementById('code');

    // 숫자만 입력 허용
    codeInput.addEventListener('input', function(e) {
        e.target.value = e.target.value.replace(/\D/g, '');

        // 6자리가 입력되면 자동으로 폼 제출 준비
        if (e.target.value.length === 6) {
            e.target.classList.add('bg-green-50', 'dark:bg-green-900/20', 'border-green-300', 'dark:border-green-600');
        } else {
            e.target.classList.remove('bg-green-50', 'dark:bg-green-900/20', 'border-green-300', 'dark:border-green-600');
        }
    });

    // Enter 키로 폼 제출
    codeInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && e.target.value.length === 6) {
            e.target.form.submit();
        }
    });
});
</script>
@endsection

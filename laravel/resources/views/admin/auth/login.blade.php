<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>관리자 로그인 | {{ config('app.name', 'Laravel Blog') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="min-h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8">
        <div class="sm:mx-auto sm:w-full sm:max-w-md">
            <!-- 로고 및 타이틀 -->
            <div class="text-center">
                <div class="mx-auto h-12 w-12 bg-blue-600 rounded-xl flex items-center justify-center">
                    <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                </div>
                <h2 class="mt-6 text-3xl font-bold tracking-tight text-gray-900">
                    관리자 로그인
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    블로그 관리 시스템에 접속하세요
                </p>
                {{-- 보안 알림 메시지 (CAPTCHA 필요 시 표시) --}}
                @if(isset($failureCount))
                    <div class="mt-3 p-3 bg-amber-50 border border-amber-200 rounded-lg">
                        <div class="flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <p class="text-sm text-amber-800 font-medium">{{ $failureCount }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-white py-8 px-4 shadow-xl ring-1 ring-gray-900/5 sm:rounded-lg sm:px-10">
                <!-- 로그인 폼 -->
                <form class="space-y-6" action="{{ route('admin.login') }}" method="POST">
                    @csrf

                    <!-- 이메일 필드 -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-900">
                            이메일 주소
                        </label>
                        <div class="mt-2">
                            <input id="email"
                                   name="email"
                                   type="email"
                                   autocomplete="email"
                                   required
                                   value="{{ old('email') }}"
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6 @error('email') ring-red-500 @enderror"
                                   placeholder="admin@example.com">
                        </div>
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 비밀번호 필드 -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-900">
                            비밀번호
                        </label>
                        <div class="mt-2">
                            <input id="password"
                                   name="password"
                                   type="password"
                                   autocomplete="current-password"
                                   required
                                   class="block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-blue-600 sm:text-sm sm:leading-6 @error('password') ring-red-500 @enderror"
                                   placeholder="••••••••">
                        </div>
                        @error('password')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- CAPTCHA 시스템 통합 (IP별 실패 횟수에 따라 조건부 표시) --}}
                    @if(isset($showCaptcha) && $showCaptcha)
                        <div class="captcha-section">
                            {{-- CAPTCHA 섹션 제목 --}}
                            <div class="flex items-center space-x-2 mb-3">
                                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                                <h3 class="text-sm font-medium text-gray-900">보안 인증</h3>
                            </div>
                            
                            {{-- CAPTCHA 컴포넌트 포함 --}}
                            <x-captcha />
                        </div>
                    @endif

                    <!-- 로그인 유지 체크박스 -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember"
                                   name="remember"
                                   type="checkbox"
                                   class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-600">
                            <label for="remember" class="ml-2 block text-sm text-gray-900">
                                로그인 상태 유지
                            </label>
                        </div>

                        <div class="text-sm">
                            <a href="#" class="font-medium text-blue-600 hover:text-blue-500">
                                비밀번호를 잊으셨나요?
                            </a>
                        </div>
                    </div>

                    <!-- 로그인 버튼 -->
                    <div>
                        <button type="submit"
                                class="flex w-full justify-center rounded-md bg-blue-600 px-3 py-1.5 text-sm font-semibold leading-6 text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-colors duration-200">
                            로그인
                        </button>
                    </div>
                </form>

                <!-- 소셜 로그인 구분선 -->
                <div class="mt-6">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-gray-500">또는 소셜 계정으로 로그인</span>
                        </div>
                    </div>
                </div>

                <!-- 소셜 로그인 버튼들 -->
                <div class="mt-6 grid grid-cols-1 gap-3">
                    <!-- 구글 로그인 버튼 -->
                    <a href="{{ route('admin.social.redirect', 'google') }}"
                       class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Google로 계속하기
                    </a>

                    <!-- 카카오 로그인 버튼 -->
                    <a href="{{ route('admin.social.redirect', 'kakao') }}"
                       class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-yellow-400 text-sm font-medium text-gray-900 hover:bg-yellow-500 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="#000">
                            <path d="M12 3C7.03 3 3 6.14 3 10.1c0 2.53 1.73 4.77 4.33 6.06l-.93 3.44c-.05.19.13.37.31.31l4.16-2.39c.38.04.77.07 1.16.07 4.97 0 8.97-3.14 8.97-7.1S16.97 3 12 3z"/>
                        </svg>
                        카카오로 계속하기
                    </a>

                    <!-- 네이버 로그인 버튼 -->
                    <a href="{{ route('admin.social.redirect', 'naver') }}"
                       class="w-full inline-flex justify-center items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm bg-green-500 text-sm font-medium text-white hover:bg-green-600 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="#fff">
                            <path d="M16.273 12.845L7.376 0H0v24h7.727V11.155L16.624 24H24V0h-7.727v12.845z"/>
                        </svg>
                        네이버로 계속하기
                    </a>
                </div>

                <!-- 에러 메시지 표시 -->
                @if (session('error'))
                    <div class="mt-4 rounded-md bg-red-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-red-800">
                                    {{ session('error') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 성공 메시지 표시 -->
                @if (session('success'))
                    <div class="mt-4 rounded-md bg-green-50 p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.236 4.53L8.107 10.5a.75.75 0 00-1.214.882l2.5 3.5a.75.75 0 001.214 0l4-5.6z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-green-800">
                                    {{ session('success') }}
                                </h3>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- 푸터 정보 -->
            <div class="mt-8 text-center">
                <p class="text-xs text-gray-500">
                    {{ config('app.name') }} Admin Panel v1.0
                </p>
                <p class="mt-1 text-xs text-gray-400">
                    보안을 위해 개인 정보를 안전하게 관리하세요
                </p>
            </div>
        </div>
    </div>

    {{-- 향상된 JavaScript 인터랙션 (CAPTCHA 포함) --}}
    <script>
        // 폼 검증 (CAPTCHA 검증 포함)
        document.querySelector('form').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // 기본 필드 검증
            if (!email || !password) {
                e.preventDefault();
                alert('이메일과 비밀번호를 모두 입력해주세요.');
                return;
            }

            // 이메일 형식 검증
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                e.preventDefault();
                alert('올바른 이메일 형식을 입력해주세요.');
                return;
            }

            // CAPTCHA 검증 (CAPTCHA가 표시된 경우에만)
            const captchaAnswer = document.getElementById('captcha_answer');
            if (captchaAnswer) {
                if (!captchaAnswer.value) {
                    e.preventDefault();
                    alert('보안 문제의 답을 입력해주세요.');
                    captchaAnswer.focus();
                    return;
                }

                // 숫자만 입력했는지 검증
                if (!/^\d+$/.test(captchaAnswer.value)) {
                    e.preventDefault();
                    alert('보안 문제의 답은 숫자만 입력 가능합니다.');
                    captchaAnswer.focus();
                    return;
                }
            }
        });

        // Enter 키로 폼 제출
        document.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const activeElement = document.activeElement;
                // CAPTCHA refresh 버튼이 포커스된 상태가 아닐 때만 폼 제출
                if (!activeElement.classList.contains('captcha-refresh')) {
                    const form = document.querySelector('form');
                    form.dispatchEvent(new Event('submit', {bubbles: true}));
                }
            }
        });

        // 포커스 시 에러 스타일 제거
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('focus', function() {
                this.classList.remove('ring-red-500');
                const errorMsg = this.parentElement.nextElementSibling;
                if (errorMsg && errorMsg.classList.contains('text-red-600')) {
                    errorMsg.style.display = 'none';
                }
            });
        });

        // CAPTCHA refresh 기능 향상
        document.addEventListener('DOMContentLoaded', function() {
            const refreshBtn = document.querySelector('.captcha-refresh');
            if (refreshBtn) {
                refreshBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // 버튼 비활성화 및 로딩 상태 표시
                    this.disabled = true;
                    this.innerHTML = '<svg class="animate-spin h-4 w-4 text-gray-600" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';
                    
                    // 페이지 새로고침으로 새로운 CAPTCHA 생성
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                });
            }
        });
    </script>
</body>
</html>

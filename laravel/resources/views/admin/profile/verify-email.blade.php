@extends('admin.layouts.app')

@section('title', '이메일 변경 인증(Email Change Verification)')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div class="text-center">
            <!-- 아이콘 -->
            <div class="mx-auto h-20 w-20 flex items-center justify-center bg-blue-100 rounded-full">
                <svg class="h-10 w-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                </svg>
            </div>

            <!-- 제목 -->
            <h2 class="mt-6 text-3xl font-extrabold text-gray-900">
                이메일 변경 인증
            </h2>
            <p class="mt-2 text-sm text-gray-600">
                새 이메일 주소로 변경을 완료하려면<br>
                아래 정보를 입력해주세요
            </p>
        </div>

        <!-- 알림 메시지 -->
        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        <!-- 인증 폼 -->
        <form method="POST" action="{{ route('admin.profile.verify-email') }}" class="mt-8 space-y-6">
            @csrf

            <!-- 인증 토큰 (URL에서 자동 설정) -->
            <input type="hidden" name="token" value="{{ request('token') }}">

            <div class="space-y-6">
                <!-- 새 이메일 주소 -->
                <div>
                    <label for="new_email" class="block text-sm font-medium text-gray-700 mb-2">
                        새 이메일 주소 *
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                            </svg>
                        </div>
                        <input type="email"
                               name="new_email"
                               id="new_email"
                               value="{{ old('new_email') }}"
                               required
                               maxlength="255"
                               placeholder="새로운 이메일 주소를 입력하세요"
                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    @error('new_email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">
                        인증 메일을 받은 새 이메일 주소를 정확히 입력해주세요
                    </p>
                </div>

                <!-- 현재 패스워드 (보안 확인) -->
                <div>
                    <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">
                        현재 패스워드 *
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <input type="password"
                               name="current_password"
                               id="current_password"
                               required
                               placeholder="보안 확인을 위한 현재 패스워드"
                               autocomplete="current-password"
                               class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    @error('current_password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-500">
                        보안을 위해 현재 패스워드를 입력해주세요
                    </p>
                </div>

                <!-- 토큰 입력 (디버깅용, 실제로는 URL에서 자동 설정) -->
                @if(!request('token'))
                    <div>
                        <label for="token_manual" class="block text-sm font-medium text-gray-700 mb-2">
                            인증 토큰
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                                </svg>
                            </div>
                            <input type="text"
                                   name="token"
                                   id="token_manual"
                                   value="{{ old('token') }}"
                                   required
                                   maxlength="60"
                                   placeholder="이메일에서 받은 인증 토큰을 입력하세요"
                                   class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg shadow-sm placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 font-mono text-sm">
                        </div>
                        @error('token')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">
                            이메일로 발송된 60자 인증 토큰을 입력해주세요
                        </p>
                    </div>
                @endif
            </div>

            <!-- 제출 버튼 -->
            <div>
                <button type="submit"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-blue-500 group-hover:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                    이메일 변경 완료하기
                </button>
            </div>

            <!-- 도움말 링크 -->
            <div class="text-center">
                <div class="text-sm space-y-2">
                    <p class="text-gray-600">
                        인증 메일을 받지 못하셨나요?
                        <a href="{{ route('admin.profile.index') }}" class="font-medium text-blue-600 hover:text-blue-500">
                            프로필 관리로 돌아가기
                        </a>
                    </p>
                    <p class="text-gray-500 text-xs">
                        인증 링크는 1시간 동안 유효합니다
                    </p>
                </div>
            </div>
        </form>

        <!-- 보안 주의사항 -->
        <div class="mt-8 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">보안 주의사항</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <ul class="list-disc pl-5 space-y-1">
                            <li>본인이 요청하지 않은 이메일 변경이라면 즉시 관리자에게 문의하세요</li>
                            <li>인증 링크나 토큰을 다른 사람과 공유하지 마세요</li>
                            <li>이메일 변경 후 새 이메일 주소로 로그인하실 수 있습니다</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 폼 제출 시 버튼 비활성화 (중복 제출 방지)
    const form = document.querySelector('form');
    const submitButton = document.querySelector('button[type="submit"]');

    if (form && submitButton) {
        form.addEventListener('submit', function() {
            submitButton.disabled = true;
            submitButton.innerHTML = `
                <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                    <svg class="animate-spin h-5 w-5 text-blue-500" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </span>
                처리 중...
            `;

            // 5초 후 다시 활성화 (에러 발생 시 대비)
            setTimeout(() => {
                submitButton.disabled = false;
                submitButton.innerHTML = `
                    <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                        <svg class="h-5 w-5 text-blue-500 group-hover:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                        </svg>
                    </span>
                    이메일 변경 완료하기
                `;
            }, 5000);
        });
    }

    // 토큰 입력 필드 자동 포맷팅 (대문자 변환, 공백 제거)
    const tokenInput = document.getElementById('token_manual');
    if (tokenInput) {
        tokenInput.addEventListener('input', function(e) {
            this.value = this.value.toUpperCase().replace(/\s/g, '');
        });
    }
});
</script>
@endsection
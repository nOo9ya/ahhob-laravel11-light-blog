@extends('admin.layouts.app')

@section('title', '프로필 관리(Profile Management)')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- 페이지 헤더 -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">프로필 관리</h1>
                <p class="mt-2 text-gray-600">계정 정보, 보안 설정 및 개인정보를 관리하세요</p>
            </div>
            <div class="flex items-center space-x-3">
                @if($user->hasTwoFactorEnabled())
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        2FA 활성화됨
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        2FA 미설정
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- 알림 메시지 -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                </svg>
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                </svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 왼쪽 열: 프로필 정보 -->
        <div class="lg:col-span-2 space-y-6">

            <!-- 기본 프로필 정보 수정 -->
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">기본 정보</h2>
                    <p class="text-sm text-gray-600">이름, 이메일, 자기소개 등을 수정할 수 있습니다</p>
                </div>
                <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="p-6">
                    @csrf
                    @method('PUT')

                    <!-- 아바타 업로드 -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">프로필 사진</label>
                        <div class="flex items-center space-x-6">
                            <div class="shrink-0">
                                <img class="h-16 w-16 object-cover rounded-full border-2 border-gray-300"
                                     src="{{ $user->avatar_url }}"
                                     alt="{{ $user->name }}"
                                     id="avatar-preview">
                            </div>
                            <div class="flex-1">
                                <input type="file"
                                       name="avatar"
                                       id="avatar"
                                       accept="image/jpeg,image/jpg,image/png,image/webp"
                                       class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                <p class="mt-1 text-xs text-gray-500">JPG, PNG, WebP 형식. 최대 2MB. 최소 100x100px.</p>
                                @error('avatar')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- 이름 -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">이름 *</label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $user->name) }}"
                               required
                               maxlength="255"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 이메일 -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">이메일 *</label>
                        <input type="email"
                               name="email"
                               id="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               maxlength="255"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <p class="mt-1 text-xs text-gray-500">이메일 변경 시 인증 메일이 발송됩니다.</p>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 자기소개 -->
                    <div class="mb-6">
                        <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">자기소개</label>
                        <textarea name="bio"
                                  id="bio"
                                  rows="4"
                                  maxlength="1000"
                                  placeholder="간단한 자기소개를 작성해주세요..."
                                  class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ old('bio', $user->bio) }}</textarea>
                        <div class="flex justify-between mt-1">
                            <span class="text-xs text-gray-500">선택사항</span>
                            <span class="text-xs text-gray-500" id="bio-count">{{ strlen($user->bio ?? '') }}/1000</span>
                        </div>
                        @error('bio')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 제출 버튼 -->
                    <div class="flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-medium text-sm text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            정보 업데이트
                        </button>
                    </div>
                </form>
            </div>

            <!-- 패스워드 변경 -->
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">패스워드 변경</h2>
                    <p class="text-sm text-gray-600">보안을 위해 주기적으로 패스워드를 변경해주세요</p>
                </div>
                <form method="POST" action="{{ route('admin.profile.change-password') }}" class="p-6">
                    @csrf

                    <!-- 현재 패스워드 -->
                    <div class="mb-6">
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">현재 패스워드 *</label>
                        <input type="password"
                               name="current_password"
                               id="current_password"
                               required
                               autocomplete="current-password"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 새 패스워드 -->
                    <div class="mb-6">
                        <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">새 패스워드 *</label>
                        <input type="password"
                               name="new_password"
                               id="new_password"
                               required
                               autocomplete="new-password"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <p class="mt-1 text-xs text-gray-500">최소 8자, 대소문자/숫자/특수문자 포함</p>
                        @error('new_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 새 패스워드 확인 -->
                    <div class="mb-6">
                        <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">새 패스워드 확인 *</label>
                        <input type="password"
                               name="new_password_confirmation"
                               id="new_password_confirmation"
                               required
                               autocomplete="new-password"
                               class="block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        @error('new_password_confirmation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 제출 버튼 -->
                    <div class="flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-lg font-medium text-sm text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                            패스워드 변경
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 오른쪽 열: 보안 정보 및 활동 내역 -->
        <div class="space-y-6">

            <!-- 계정 정보 요약 -->
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">계정 정보</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">역할</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">가입일</span>
                        <span class="text-sm text-gray-900">{{ $user->created_at->format('Y-m-d') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">최근 로그인</span>
                        <span class="text-sm text-gray-900">
                            {{ $user->last_login_at ? $user->last_login_at->format('Y-m-d H:i') : '없음' }}
                        </span>
                    </div>
                    @if($user->isSocialUser())
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">소셜 로그인</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                {{ ucfirst($user->provider) }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- 보안 설정 -->
            <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-900">보안 설정</h2>
                </div>
                <div class="p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">2단계 인증</p>
                            <p class="text-xs text-gray-600">Google Authenticator</p>
                        </div>
                        @if($user->hasTwoFactorEnabled())
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                활성화됨
                            </span>
                        @else
                            <a href="{{ route('admin.two-factor.show') }}"
                               class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-800 hover:bg-yellow-200 transition-colors">
                                설정하기
                            </a>
                        @endif
                    </div>

                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">신뢰 기기</p>
                            <p class="text-xs text-gray-600">{{ $trustedDevices->count() }}개 등록됨</p>
                        </div>
                        @if($trustedDevices->count() > 0)
                            <button type="button"
                                    onclick="toggleTrustedDevices()"
                                    class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-medium bg-blue-100 text-blue-800 hover:bg-blue-200 transition-colors">
                                관리하기
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 신뢰 기기 목록 (토글) -->
            @if($trustedDevices->count() > 0)
                <div id="trusted-devices-list" class="hidden bg-white shadow-sm border border-gray-200 rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-md font-semibold text-gray-900">신뢰 기기 목록</h3>
                    </div>
                    <div class="p-6">
                        @foreach($trustedDevices as $device)
                            <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">{{ $device->device_name }}</p>
                                    <p class="text-xs text-gray-500">{{ $device->created_at->format('Y-m-d H:i') }}</p>
                                    <p class="text-xs text-gray-400">만료: {{ $device->expires_at->format('Y-m-d') }}</p>
                                </div>
                                <form method="POST" action="{{ route('admin.profile.remove-trusted-device', $device->id) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('이 신뢰 기기를 삭제하시겠습니까?')"
                                            class="text-red-600 hover:text-red-800 text-xs">
                                        삭제
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- 최근 활동 내역 -->
            @if($recentChanges->count() > 0)
                <div class="bg-white shadow-sm border border-gray-200 rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900">최근 활동</h2>
                    </div>
                    <div class="p-6">
                        @foreach($recentChanges->take(5) as $log)
                            <div class="flex items-start space-x-3 py-3 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                                <div class="flex-shrink-0">
                                    @if($log->event_type === 'profile_updated')
                                        <div class="w-2 h-2 bg-blue-400 rounded-full mt-2"></div>
                                    @elseif($log->event_type === 'password_changed')
                                        <div class="w-2 h-2 bg-red-400 rounded-full mt-2"></div>
                                    @elseif($log->event_type === 'email_change_requested')
                                        <div class="w-2 h-2 bg-yellow-400 rounded-full mt-2"></div>
                                    @else
                                        <div class="w-2 h-2 bg-gray-400 rounded-full mt-2"></div>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-900">{{ $log->description }}</p>
                                    <p class="text-xs text-gray-500">{{ $log->created_at->format('Y-m-d H:i:s') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 아바타 이미지 미리보기
    const avatarInput = document.getElementById('avatar');
    const avatarPreview = document.getElementById('avatar-preview');

    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // bio 글자 수 카운터
    const bioTextarea = document.getElementById('bio');
    const bioCount = document.getElementById('bio-count');

    if (bioTextarea && bioCount) {
        bioTextarea.addEventListener('input', function() {
            const count = this.value.length;
            bioCount.textContent = count + '/1000';

            if (count > 1000) {
                bioCount.classList.add('text-red-500');
                bioCount.classList.remove('text-gray-500');
            } else {
                bioCount.classList.add('text-gray-500');
                bioCount.classList.remove('text-red-500');
            }
        });
    }
});

// 신뢰 기기 목록 토글
function toggleTrustedDevices() {
    const list = document.getElementById('trusted-devices-list');
    if (list) {
        list.classList.toggle('hidden');
    }
}
</script>
@endsection
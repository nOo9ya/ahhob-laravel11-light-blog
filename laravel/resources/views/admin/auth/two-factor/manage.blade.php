@extends('admin.layouts.app')

@section('title', 'Two-Factor Authentication Management')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-8">
                <!-- 헤더 -->
                <div class="mb-8">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                        2FA 보안 관리 (Two-Factor Authentication Management)
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        계정 보안을 위한 이중 인증 설정을 관리하세요.
                    </p>
                </div>

                <!-- 2FA 상태 카드 -->
                @if(auth()->user()->hasTwoFactorEnabled())
                    <!-- 2FA 활성화 상태 -->
                    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-lg p-6 mb-8">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-lg font-semibold text-green-900 dark:text-green-100">
                                    ✅ 2FA 활성화됨 (Two-Factor Authentication Enabled)
                                </h3>
                                <p class="mt-1 text-green-700 dark:text-green-300">
                                    계정이 이중 인증으로 보호되고 있습니다. 
                                    활성화 날짜: {{ auth()->user()->two_factor_confirmed_at->format('Y년 m월 d일 H:i') }}
                                </p>
                                <div class="mt-4 flex space-x-3">
                                    <button type="button"
                                            onclick="showRecoveryCodes()"
                                            class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-4 rounded-md transition duration-200">
                                        <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.029 5.912c-.563-.097-1.159-.026-1.563.43L10.5 17.25H8v2.25H5.5v2.25H3v-5.478c0-.463.228-.897.595-1.207L16.5 7.5z"></path>
                                        </svg>
                                        백업 코드 보기 (View Recovery Codes)
                                    </button>
                                    <button type="button"
                                            onclick="regenerateRecoveryCodes()"
                                            class="bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium py-2 px-4 rounded-md transition duration-200">
                                        <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                        새 백업 코드 생성 (Regenerate Codes)
                                    </button>
                                    <button type="button"
                                            onclick="confirmDisable2FA()"
                                            class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 px-4 rounded-md transition duration-200">
                                        <svg class="inline w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                        2FA 비활성화 (Disable 2FA)
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- 2FA 비활성화 상태 -->
                    <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-lg p-6 mb-8">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.966-.833-2.732 0L3.084 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                </svg>
                            </div>
                            <div class="ml-4 flex-1">
                                <h3 class="text-lg font-semibold text-yellow-900 dark:text-yellow-100">
                                    ⚠️ 2FA 비활성화됨 (Two-Factor Authentication Disabled)
                                </h3>
                                <p class="mt-1 text-yellow-700 dark:text-yellow-300">
                                    계정 보안을 위해 이중 인증을 활성화하는 것을 강력히 권장합니다.
                                    이중 인증은 비밀번호가 유출되어도 계정을 안전하게 보호합니다.
                                </p>
                                <div class="mt-4">
                                    <a href="{{ route('admin.two-factor.enable') }}"
                                       class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-4 rounded-md transition duration-200 inline-flex items-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                        </svg>
                                        2FA 활성화하기 (Enable Two-Factor Authentication)
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- 신뢰할 수 있는 기기 관리 섹션 -->
                <div class="mb-8">
                    <div class="border border-gray-200 dark:border-gray-600 rounded-lg">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                신뢰할 수 있는 기기 (Trusted Devices)
                            </h2>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                30일 동안 2FA 코드 입력 없이 로그인할 수 있는 기기들입니다.
                            </p>
                        </div>
                        <div class="px-6 py-4">
                            @if(auth()->user()->trustedDevices()->valid()->count() > 0)
                                <div class="space-y-4">
                                    @foreach(auth()->user()->trustedDevices()->valid()->latest()->get() as $device)
                                        <div class="flex items-center justify-between p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                            <div class="flex items-center space-x-4">
                                                <div class="flex-shrink-0">
                                                    @if(str_contains(strtolower($device->user_agent), 'mobile'))
                                                        <svg class="h-6 w-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a1 1 0 001-1V4a1 1 0 00-1-1H8a1 1 0 00-1 1v16a1 1 0 001 1z"></path>
                                                        </svg>
                                                    @else
                                                        <svg class="h-6 w-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                        </svg>
                                                    @endif
                                                </div>
                                                <div>
                                                    <h3 class="text-sm font-medium text-gray-900 dark:text-white">
                                                        {{ $device->device_name ?? 'Unknown Device' }}
                                                    </h3>
                                                    <p class="text-xs text-gray-600 dark:text-gray-400">
                                                        IP: {{ $device->ip_address }} | 
                                                        마지막 사용: {{ $device->last_used_at->diffForHumans() }} |
                                                        만료: {{ $device->expires_at->format('m/d H:i') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <button type="button"
                                                    onclick="removeTrustedDevice({{ $device->id }})"
                                                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
                                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-600">
                                    <button type="button"
                                            onclick="clearAllTrustedDevices()"
                                            class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 text-sm font-medium">
                                        모든 신뢰할 수 있는 기기 제거 (Remove All Trusted Devices)
                                    </button>
                                </div>
                            @else
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">
                                        신뢰할 수 있는 기기가 없습니다
                                    </h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        로그인 시 "신뢰할 수 있는 기기로 저장" 옵션을 선택하면 여기에 표시됩니다.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 보안 활동 로그 -->
                <div class="border border-gray-200 dark:border-gray-600 rounded-lg">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-600">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                            최근 보안 활동 (Recent Security Activity)
                        </h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                            최근 7일간의 로그인 및 보안 관련 활동 기록입니다.
                        </p>
                    </div>
                    <div class="px-6 py-4">
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">
                                보안 로그 기능 준비 중
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                곧 로그인 기록과 보안 활동을 확인할 수 있습니다.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 백업 복구 코드 모달 -->
<div id="recovery-codes-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                백업 복구 코드 (Recovery Codes)
            </h3>
            <button onclick="hideRecoveryCodes()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        <div class="mb-4">
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                이 코드들을 안전한 곳에 저장하세요. 각 코드는 한 번만 사용할 수 있습니다.
            </p>
            <div id="recovery-codes-list" class="bg-gray-50 dark:bg-gray-700 p-4 rounded font-mono text-sm">
                <!-- 복구 코드들이 여기에 표시됩니다 -->
            </div>
        </div>
        <div class="flex space-x-3">
            <button onclick="downloadRecoveryCodes()" 
                    class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-4 rounded-md transition duration-200">
                다운로드 (Download)
            </button>
            <button onclick="printRecoveryCodes()" 
                    class="bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium py-2 px-4 rounded-md transition duration-200">
                인쇄 (Print)
            </button>
        </div>
    </div>
</div>

<!-- 2FA 비활성화 확인 모달 -->
<div id="disable-2fa-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full mx-4">
        <div class="flex items-center mb-4">
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.966-.833-2.732 0L3.084 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                </svg>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-900 dark:text-white">
                2FA 비활성화 확인
            </h3>
        </div>
        <div class="mb-6">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                정말로 이중 인증을 비활성화하시겠습니까? 이 작업은 계정 보안을 약화시킬 수 있습니다.
            </p>
        </div>
        <div class="flex space-x-3">
            <form method="POST" action="{{ route('admin.two-factor.disable') }}" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="bg-red-600 hover:bg-red-700 text-white text-sm font-medium py-2 px-4 rounded-md transition duration-200">
                    비활성화 (Disable)
                </button>
            </form>
            <button onclick="hideDisable2FAModal()"
                    class="bg-gray-300 hover:bg-gray-400 text-gray-700 text-sm font-medium py-2 px-4 rounded-md transition duration-200">
                취소 (Cancel)
            </button>
        </div>
    </div>
</div>

<script>
function showRecoveryCodes() {
    fetch('{{ route("admin.two-factor.recovery-codes") }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.recovery_codes) {
            document.getElementById('recovery-codes-list').innerHTML = 
                data.recovery_codes.map(code => `<div>${code}</div>`).join('');
            document.getElementById('recovery-codes-modal').classList.remove('hidden');
            document.getElementById('recovery-codes-modal').classList.add('flex');
        }
    });
}

function hideRecoveryCodes() {
    document.getElementById('recovery-codes-modal').classList.add('hidden');
    document.getElementById('recovery-codes-modal').classList.remove('flex');
}

function regenerateRecoveryCodes() {
    if (confirm('새로운 백업 코드를 생성하시겠습니까? 기존 코드는 모두 무효화됩니다.')) {
        fetch('{{ route("admin.two-factor.recovery-codes") }}', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.recovery_codes) {
                document.getElementById('recovery-codes-list').innerHTML = 
                    data.recovery_codes.map(code => `<div>${code}</div>`).join('');
                document.getElementById('recovery-codes-modal').classList.remove('hidden');
                document.getElementById('recovery-codes-modal').classList.add('flex');
                alert('새로운 백업 코드가 생성되었습니다.');
            }
        });
    }
}

function confirmDisable2FA() {
    document.getElementById('disable-2fa-modal').classList.remove('hidden');
    document.getElementById('disable-2fa-modal').classList.add('flex');
}

function hideDisable2FAModal() {
    document.getElementById('disable-2fa-modal').classList.add('hidden');
    document.getElementById('disable-2fa-modal').classList.remove('flex');
}

function removeTrustedDevice(deviceId) {
    if (confirm('이 신뢰할 수 있는 기기를 제거하시겠습니까?')) {
        fetch(`/admin/trusted-devices/${deviceId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(() => {
            location.reload();
        });
    }
}

function clearAllTrustedDevices() {
    if (confirm('모든 신뢰할 수 있는 기기를 제거하시겠습니까?')) {
        fetch('{{ route("admin.trusted-devices.clear") }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(() => {
            location.reload();
        });
    }
}

function downloadRecoveryCodes() {
    const codes = document.getElementById('recovery-codes-list').innerText;
    const blob = new Blob([codes], { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'backup-recovery-codes.txt';
    document.body.appendChild(a);
    a.click();
    window.URL.revokeObjectURL(url);
    document.body.removeChild(a);
}

function printRecoveryCodes() {
    const codes = document.getElementById('recovery-codes-list').innerHTML;
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
            <head><title>백업 복구 코드</title></head>
            <body>
                <h2>백업 복구 코드</h2>
                <p>이 코드들을 안전한 곳에 보관하세요.</p>
                <div style="font-family: monospace; white-space: pre-line;">${codes}</div>
            </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}
</script>
@endsection

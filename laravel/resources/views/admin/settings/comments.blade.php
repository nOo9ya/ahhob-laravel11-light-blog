@extends('admin.layouts.app')

@section('title', '댓글 설정(Comment Settings)')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
    <!-- 헤더 -->
    <div class="md:flex md:items-center md:justify-between mb-6">
        <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:text-3xl sm:truncate">
                댓글 설정(Comment Settings)
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                블로그 댓글 시스템의 동작 방식을 설정합니다.
            </p>
        </div>
        <div class="mt-4 flex space-x-3 md:mt-0 md:ml-4">
            <button onclick="testSettings()" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                <svg class="-ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                설정 테스트(Test Settings)
            </button>
            <button onclick="resetSettings()" class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                <svg class="-ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                초기화(Reset)
            </button>
        </div>
    </div>

    <!-- 설정 폼 -->
    <form id="comment-settings-form" class="space-y-6">
        @csrf

        <!-- 기본 설정 -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">기본 설정(Basic Settings)</h3>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- 댓글 기능 활성화 -->
                    <div class="flex items-center">
                        <input type="checkbox"
                               id="enabled"
                               name="enabled"
                               {{ $commentSettings['enabled'] ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="enabled" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            댓글 기능 활성화(Enable Comments)
                        </label>
                    </div>

                    <!-- 익명 댓글 허용 -->
                    <div class="flex items-center">
                        <input type="checkbox"
                               id="allow_anonymous"
                               name="allow_anonymous"
                               {{ $commentSettings['allow_anonymous'] ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="allow_anonymous" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            익명 댓글 허용(Allow Anonymous Comments)
                        </label>
                    </div>

                    <!-- 승인 필요 -->
                    <div class="flex items-center">
                        <input type="checkbox"
                               id="require_approval"
                               name="require_approval"
                               {{ $commentSettings['require_approval'] ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="require_approval" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            댓글 승인 필요(Require Approval)
                        </label>
                    </div>

                    <!-- 등록 사용자 자동 승인 -->
                    <div class="flex items-center">
                        <input type="checkbox"
                               id="auto_approve_registered"
                               name="auto_approve_registered"
                               {{ $commentSettings['auto_approve_registered'] ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="auto_approve_registered" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            등록 사용자 자동 승인(Auto-approve Registered Users)
                        </label>
                    </div>
                </div>

                <!-- 대댓글 깊이 -->
                <div class="mt-6">
                    <label for="max_depth" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        대댓글 최대 깊이(Max Reply Depth)
                    </label>
                    <select id="max_depth" name="max_depth"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @for($i = 0; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ $commentSettings['max_depth'] == $i ? 'selected' : '' }}>
                            {{ $i }}단계 {{ $i == 0 ? '(대댓글 금지)' : '' }}
                        </option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>

        <!-- 스팸 및 보안 설정 -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">스팸 및 보안(Spam & Security)</h3>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- 스팸 필터 강도 -->
                    <div>
                        <label for="spam_filter_level" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            스팸 필터 강도(Spam Filter Level)
                        </label>
                        <select id="spam_filter_level" name="spam_filter_level"
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="low" {{ $commentSettings['spam_filter_level'] == 'low' ? 'selected' : '' }}>약함(Low)</option>
                            <option value="medium" {{ $commentSettings['spam_filter_level'] == 'medium' ? 'selected' : '' }}>보통(Medium)</option>
                            <option value="high" {{ $commentSettings['spam_filter_level'] == 'high' ? 'selected' : '' }}>강함(High)</option>
                        </select>
                    </div>

                    <!-- 댓글 최대 길이 -->
                    <div>
                        <label for="max_comment_length" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            댓글 최대 길이(Max Comment Length)
                        </label>
                        <input type="number"
                               id="max_comment_length"
                               name="max_comment_length"
                               value="{{ $commentSettings['max_comment_length'] }}"
                               min="100" max="5000"
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>

                <!-- 금지 단어 -->
                <div class="mt-6">
                    <label for="blocked_words" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        금지 단어(Blocked Words)
                    </label>
                    <textarea id="blocked_words"
                              name="blocked_words"
                              rows="3"
                              placeholder="쉼표로 구분하여 입력 (예: 스팸, spam, 광고)"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">{{ is_array($commentSettings['blocked_words']) ? implode(', ', $commentSettings['blocked_words']) : $commentSettings['blocked_words'] }}</textarea>
                </div>
            </div>
        </div>

        <!-- 표시 설정 -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">표시 설정(Display Settings)</h3>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <!-- 이메일 표시 -->
                    <div class="flex items-center">
                        <input type="checkbox"
                               id="show_email"
                               name="show_email"
                               {{ $commentSettings['show_email'] ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="show_email" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            작성자 이메일 표시(Show Author Email)
                        </label>
                    </div>

                    <!-- 웹사이트 표시 -->
                    <div class="flex items-center">
                        <input type="checkbox"
                               id="show_website"
                               name="show_website"
                               {{ $commentSettings['show_website'] ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="show_website" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            웹사이트 URL 표시(Show Website URL)
                        </label>
                    </div>

                    <!-- HTML 허용 -->
                    <div class="flex items-center">
                        <input type="checkbox"
                               id="allow_html"
                               name="allow_html"
                               {{ $commentSettings['allow_html'] ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="allow_html" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            HTML 태그 허용(Allow HTML Tags)
                        </label>
                    </div>

                    <!-- 이메일 알림 -->
                    <div class="flex items-center">
                        <input type="checkbox"
                               id="notification_email"
                               name="notification_email"
                               {{ $commentSettings['notification_email'] ? 'checked' : '' }}
                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                        <label for="notification_email" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">
                            새 댓글 이메일 알림(Email Notifications)
                        </label>
                    </div>
                </div>

                <!-- 허용 HTML 태그 -->
                <div class="mt-6" id="html-tags-section" style="{{ $commentSettings['allow_html'] ? '' : 'display: none;' }}">
                    <label for="allowed_html_tags" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        허용 HTML 태그(Allowed HTML Tags)
                    </label>
                    <input type="text"
                           id="allowed_html_tags"
                           name="allowed_html_tags"
                           value="{{ $commentSettings['allowed_html_tags'] }}"
                           placeholder="예: <b><i><u><em><strong><a>"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        허용할 HTML 태그를 입력하세요. 보안상 script, iframe 등은 권장하지 않습니다.
                    </p>
                </div>

                <!-- 자동 닫기 설정 -->
                <div class="mt-6">
                    <label for="auto_close_days" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        댓글 자동 닫기(Auto-close Comments)
                    </label>
                    <div class="mt-1 flex items-center space-x-2">
                        <input type="number"
                               id="auto_close_days"
                               name="auto_close_days"
                               value="{{ $commentSettings['auto_close_days'] }}"
                               min="0" max="365"
                               class="block w-24 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        <span class="text-sm text-gray-700 dark:text-gray-300">일 후 댓글 닫기 (0 = 비활성화)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 저장 버튼 -->
        <div class="flex justify-end space-x-3">
            <button type="button" onclick="window.history.back()"
                    class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-700">
                취소(Cancel)
            </button>
            <button type="submit"
                    class="bg-indigo-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                저장(Save Settings)
            </button>
        </div>
    </form>
</div>

<script>
// HTML 허용 체크박스 변경시 태그 입력 필드 표시/숨김
document.getElementById('allow_html').addEventListener('change', function() {
    const htmlTagsSection = document.getElementById('html-tags-section');
    if (this.checked) {
        htmlTagsSection.style.display = 'block';
    } else {
        htmlTagsSection.style.display = 'none';
    }
});

// 폼 제출 처리
document.getElementById('comment-settings-form').addEventListener('submit', function(e) {
    e.preventDefault();

    const formData = new FormData(this);
    const data = {};

    // 체크박스 처리
    const checkboxes = ['enabled', 'allow_anonymous', 'require_approval', 'auto_approve_registered', 'show_email', 'show_website', 'allow_html', 'notification_email'];
    checkboxes.forEach(name => {
        data[name] = document.getElementById(name).checked;
    });

    // 일반 필드 처리
    data.max_depth = parseInt(document.getElementById('max_depth').value);
    data.spam_filter_level = document.getElementById('spam_filter_level').value;
    data.max_comment_length = parseInt(document.getElementById('max_comment_length').value);
    data.allowed_html_tags = document.getElementById('allowed_html_tags').value;
    data.auto_close_days = parseInt(document.getElementById('auto_close_days').value);

    // 금지 단어 배열로 변환
    const blockedWords = document.getElementById('blocked_words').value;
    data.blocked_words = blockedWords ? blockedWords.split(',').map(word => word.trim()).filter(word => word) : [];

    // AJAX 요청
    fetch('/admin/settings/comments', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('댓글 설정이 성공적으로 저장되었습니다.');
        } else {
            alert('저장 중 오류가 발생했습니다: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('저장 중 오류가 발생했습니다.');
    });
});

// 설정 테스트
function testSettings() {
    const formData = getFormData();

    fetch('/admin/settings/comments/test', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(formData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let message = `설정 테스트 완료!\n점수: ${data.score}/100`;
            if (data.issues.length > 0) {
                message += '\n\n주의사항:\n' + data.issues.join('\n');
            }
            alert(message);
        } else {
            alert('테스트 중 오류가 발생했습니다: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('테스트 중 오류가 발생했습니다.');
    });
}

// 설정 초기화
function resetSettings() {
    if (!confirm('모든 설정을 기본값으로 초기화하시겠습니까?')) {
        return;
    }

    fetch('/admin/settings/comments/reset', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('설정이 기본값으로 초기화되었습니다.');
            window.location.reload();
        } else {
            alert('초기화 중 오류가 발생했습니다: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('초기화 중 오류가 발생했습니다.');
    });
}

// 폼 데이터 수집 헬퍼 함수
function getFormData() {
    const data = {};

    const checkboxes = ['enabled', 'allow_anonymous', 'require_approval', 'auto_approve_registered', 'show_email', 'show_website', 'allow_html', 'notification_email'];
    checkboxes.forEach(name => {
        data[name] = document.getElementById(name).checked;
    });

    data.max_depth = parseInt(document.getElementById('max_depth').value);
    data.spam_filter_level = document.getElementById('spam_filter_level').value;
    data.max_comment_length = parseInt(document.getElementById('max_comment_length').value);
    data.allowed_html_tags = document.getElementById('allowed_html_tags').value;
    data.auto_close_days = parseInt(document.getElementById('auto_close_days').value);

    const blockedWords = document.getElementById('blocked_words').value;
    data.blocked_words = blockedWords ? blockedWords.split(',').map(word => word.trim()).filter(word => word) : [];

    return data;
}
</script>
@endsection
@extends('admin.layouts.app')

@section('title', '댓글 관리 (Comments)')

@section('breadcrumb')
<nav class="flex" aria-label="Breadcrumb">
    <ol class="flex items-center space-x-4">
        <li>
            <div>
                <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-gray-500 transition-colors">
                    <svg class="h-5 w-5 flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 011.414 0l7 7A1 1 0 0117 10h-1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-3a1 1 0 00-1-1H9a1 1 0 00-1 1v3a1 1 0 01-1 1H3a1 1 0 01-1-1v-6H1a1 1 0 01-.707-1.707l7-7z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">대시보드</span>
                </a>
            </div>
        </li>
        <li>
            <div class="flex items-center">
                <svg class="h-5 w-5 flex-shrink-0 text-gray-300" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd"></path>
                </svg>
                <span class="ml-4 text-sm font-medium text-gray-500 dark:text-gray-400">댓글 관리</span>
            </div>
        </li>
    </ol>
</nav>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="md:flex md:items-center md:justify-between">
        <div class="flex-1 min-w-0">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:text-3xl sm:truncate">
                댓글 관리 (Comments)
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                블로그 댓글을 관리하고 승인, 거부, 스팸 처리를 할 수 있습니다.
            </p>
        </div>
        <div class="mt-4 flex md:mt-0 md:ml-4">
            <div class="flex items-center space-x-2">
                <!-- 댓글 통계 -->
                <div class="hidden sm:flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                    <span class="flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                        승인됨: {{ $comments->where('status', 'approved')->count() }}
                    </span>
                    <span class="flex items-center">
                        <span class="w-2 h-2 bg-yellow-500 rounded-full mr-2"></span>
                        대기 중: {{ $comments->where('status', 'pending')->count() }}
                    </span>
                    <span class="flex items-center">
                        <span class="w-2 h-2 bg-red-500 rounded-full mr-2"></span>
                        스팸: {{ $comments->where('status', 'spam')->count() }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- 필터 및 검색 -->
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-4">
        <form method="GET" class="flex flex-col sm:flex-row gap-4">
            <!-- 상태 필터 -->
            <div class="flex-1">
                <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">상태</label>
                <select name="status" id="status" class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm">
                    <option value="">모든 상태</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>승인 대기</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>승인됨</option>
                    <option value="spam" {{ request('status') === 'spam' ? 'selected' : '' }}>스팸</option>
                    <option value="trash" {{ request('status') === 'trash' ? 'selected' : '' }}>휴지통</option>
                </select>
            </div>

            <!-- 포스트 필터 -->
            <div class="flex-1">
                <label for="post_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">포스트</label>
                <select name="post_id" id="post_id" class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm">
                    <option value="">모든 포스트</option>
                    @foreach($posts as $post)
                        <option value="{{ $post->id }}" {{ request('post_id') == $post->id ? 'selected' : '' }}>
                            {{ Str::limit($post->title, 50) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- 검색 -->
            <div class="flex-2">
                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">검색</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                       placeholder="댓글 내용, 작성자명, 이메일..."
                       class="block w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm">
            </div>

            <!-- 필터 버튼 -->
            <div class="flex items-end">
                <button type="submit" class="px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    필터 적용
                </button>
            </div>
        </form>
    </div>

    @if($comments->count() > 0)
        <!-- 댓글 목록 -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <!-- 대량 작업 헤더 -->
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" id="select-all" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <label for="select-all" class="ml-2 text-sm text-gray-700 dark:text-gray-300">전체 선택</label>
                    </div>
                    <div class="flex items-center space-x-2">
                        <select id="bulk-action" class="rounded-md border-gray-300 dark:border-gray-600 text-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                            <option value="">대량 작업 선택</option>
                            <option value="approve">승인</option>
                            <option value="pending">승인 대기로 변경</option>
                            <option value="spam">스팸으로 표시</option>
                            <option value="trash">휴지통으로 이동</option>
                            <option value="delete">완전 삭제</option>
                        </select>
                        <button type="button" onclick="executeBulkAction()" class="px-3 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            실행
                        </button>
                    </div>
                </div>
            </div>

            <!-- 댓글 목록 -->
            <div class="divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($comments as $comment)
                    <div class="p-6 comment-item" data-comment-id="{{ $comment->id }}">
                        <div class="flex items-start space-x-4">
                            <!-- 체크박스 -->
                            <div class="flex-shrink-0 pt-1">
                                <input type="checkbox" class="comment-checkbox h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" value="{{ $comment->id }}">
                            </div>

                            <!-- Gravatar -->
                            <div class="flex-shrink-0">
                                <img class="h-10 w-10 rounded-full" src="{{ $comment->gravatar_url }}" alt="{{ $comment->author_name }}">
                            </div>

                            <!-- 댓글 내용 -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ $comment->author_name }}
                                        </p>
                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $comment->author_email }}
                                        </span>
                                        @if($comment->author_website)
                                            <a href="{{ $comment->formatted_website }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-500">
                                                웹사이트
                                            </a>
                                        @endif
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <!-- 상태 배지 -->
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @if($comment->status === 'approved') bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100
                                            @elseif($comment->status === 'pending') bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100
                                            @elseif($comment->status === 'spam') bg-red-100 text-red-800 dark:bg-red-800 dark:text-red-100
                                            @else bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-100
                                            @endif">
                                            @if($comment->status === 'approved') 승인됨
                                            @elseif($comment->status === 'pending') 승인 대기
                                            @elseif($comment->status === 'spam') 스팸
                                            @else 휴지통
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- 댓글 내용 -->
                                <div class="mt-2">
                                    <p class="text-sm text-gray-700 dark:text-gray-300">{!! $comment->formatted_content !!}</p>
                                </div>

                                <!-- 메타 정보 -->
                                <div class="mt-2 flex items-center space-x-4 text-xs text-gray-500 dark:text-gray-400">
                                    <span>{{ $comment->created_at->diffForHumans() }}</span>
                                    <a href="{{ route('blog.post', $comment->post->slug) }}#comment-{{ $comment->id }}" target="_blank" class="hover:text-gray-700 dark:hover:text-gray-300">
                                        {{ Str::limit($comment->post->title, 50) }}
                                    </a>
                                    @if($comment->isReply())
                                        <span>대댓글 (깊이: {{ $comment->depth }})</span>
                                    @endif
                                    <span>IP: {{ $comment->author_ip ?? 'N/A' }}</span>
                                </div>

                                <!-- 액션 버튼 -->
                                <div class="mt-3 flex items-center space-x-2">
                                    @if($comment->status !== 'approved')
                                        <button type="button" onclick="updateCommentStatus({{ $comment->id }}, 'approve')"
                                                class="text-green-600 hover:text-green-500 text-sm font-medium">
                                            승인
                                        </button>
                                    @endif

                                    @if($comment->status !== 'pending')
                                        <button type="button" onclick="updateCommentStatus({{ $comment->id }}, 'pending')"
                                                class="text-yellow-600 hover:text-yellow-500 text-sm font-medium">
                                            대기
                                        </button>
                                    @endif

                                    @if($comment->status !== 'spam')
                                        <button type="button" onclick="updateCommentStatus({{ $comment->id }}, 'spam')"
                                                class="text-red-600 hover:text-red-500 text-sm font-medium">
                                            스팸
                                        </button>
                                    @endif

                                    <button type="button" onclick="editComment({{ $comment->id }})"
                                            class="text-blue-600 hover:text-blue-500 text-sm font-medium">
                                        수정
                                    </button>

                                    <button type="button" onclick="deleteComment({{ $comment->id }})"
                                            class="text-red-600 hover:text-red-500 text-sm font-medium">
                                        삭제
                                    </button>

                                    <a href="{{ route('admin.comments.show', $comment) }}"
                                       class="text-gray-600 hover:text-gray-500 text-sm font-medium">
                                        상세
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- 페이지네이션 -->
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                {{ $comments->links() }}
            </div>
        </div>
    @else
        <!-- 댓글 없음 -->
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">댓글이 없습니다</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    아직 댓글이 작성되지 않았거나 검색 조건과 일치하는 댓글이 없습니다.
                </p>
            </div>
        </div>
    @endif
</div>

<script>
// 전체 선택 체크박스
document.getElementById('select-all').addEventListener('change', function() {
    const checkboxes = document.querySelectorAll('.comment-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
    });
});

// 댓글 상태 업데이트
async function updateCommentStatus(commentId, action) {
    try {
        const response = await fetch(`/admin/comments/${commentId}/${action}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        const result = await response.json();

        if (result.success) {
            // 성공 메시지 표시
            showAlert(result.message, 'success');
            // 페이지 새로고침
            window.location.reload();
        } else {
            showAlert(result.message || '작업에 실패했습니다.', 'error');
        }
    } catch (error) {
        showAlert('네트워크 오류가 발생했습니다.', 'error');
    }
}

// 댓글 삭제
async function deleteComment(commentId) {
    if (!confirm('정말로 이 댓글을 삭제하시겠습니까? 이 작업은 되돌릴 수 없습니다.')) {
        return;
    }

    try {
        const response = await fetch(`/admin/comments/${commentId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });

        const result = await response.json();

        if (result.success) {
            showAlert(result.message, 'success');
            window.location.reload();
        } else {
            showAlert(result.message || '삭제에 실패했습니다.', 'error');
        }
    } catch (error) {
        showAlert('네트워크 오류가 발생했습니다.', 'error');
    }
}

// 대량 작업 실행
async function executeBulkAction() {
    const selectedCheckboxes = document.querySelectorAll('.comment-checkbox:checked');
    const action = document.getElementById('bulk-action').value;

    if (selectedCheckboxes.length === 0) {
        showAlert('선택된 댓글이 없습니다.', 'warning');
        return;
    }

    if (!action) {
        showAlert('작업을 선택해주세요.', 'warning');
        return;
    }

    if (!confirm(`선택된 ${selectedCheckboxes.length}개의 댓글에 대해 "${action}" 작업을 실행하시겠습니까?`)) {
        return;
    }

    const commentIds = Array.from(selectedCheckboxes).map(cb => parseInt(cb.value));

    try {
        const response = await fetch('/admin/comments/bulk-action', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                action: action,
                comment_ids: commentIds
            })
        });

        const result = await response.json();

        if (result.success) {
            showAlert(result.message, 'success');
            window.location.reload();
        } else {
            showAlert(result.message || '작업에 실패했습니다.', 'error');
        }
    } catch (error) {
        showAlert('네트워크 오류가 발생했습니다.', 'error');
    }
}

// 댓글 수정
function editComment(commentId) {
    // 간단한 프롬프트로 구현 (향후 모달로 개선 가능)
    const newContent = prompt('댓글 내용을 수정하세요:');
    if (newContent === null || newContent.trim() === '') return;

    updateCommentContent(commentId, newContent.trim());
}

// 댓글 내용 업데이트
async function updateCommentContent(commentId, content) {
    try {
        const response = await fetch(`/admin/comments/${commentId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ content: content })
        });

        const result = await response.json();

        if (result.success) {
            showAlert(result.message, 'success');
            window.location.reload();
        } else {
            showAlert(result.message || '수정에 실패했습니다.', 'error');
        }
    } catch (error) {
        showAlert('네트워크 오류가 발생했습니다.', 'error');
    }
}

// 알림 메시지 표시
function showAlert(message, type = 'info') {
    // 간단한 alert로 구현 (향후 토스트 알림으로 개선 가능)
    alert(message);
}
</script>
@endsection
@extends("blog.themes.default.layouts.app")

@section("title", $post->title . " - " . config("app.name"))
@section("meta_description", $post->meta_description ?: $post->excerpt)
@section("meta_keywords", $post->meta_keywords)

{{-- Open Graph --}}
@section("og_title", $post->og_title ?: $post->title)
@section("og_description", $post->og_description ?: $post->excerpt)
@section("og_image", $post->getOgImageUrl())

{{-- Twitter Card --}}
@section("twitter_title", $post->twitter_title ?: $post->title)
@section("twitter_description", $post->twitter_description ?: $post->excerpt)
@section("twitter_image", $post->getTwitterImageUrl())

@section("content")
<div class="min-h-screen bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="lg:flex lg:gap-8">
            {{-- 메인 컨텐츠 영역 --}}
            <article class="lg:flex-1 lg:max-w-4xl">
        {{-- Post Header --}}
        <header class="mb-8">
            {{-- Breadcrumb --}}
            <nav class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ route("blog.home") }}" class="hover:text-gray-700 dark:hover:text-gray-200">홈</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li><a href="{{ route("blog.posts") }}" class="hover:text-gray-700 dark:hover:text-gray-200">포스트</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li><a href="{{ route("blog.categories.show", $post->category->slug) }}" class="hover:text-gray-700 dark:hover:text-gray-200">{{ $post->category->name }}</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li class="text-gray-400 dark:text-gray-500 truncate">{{ $post->title }}</li>
                </ol>
            </nav>

            {{-- Category Badge --}}
            <div class="mb-4">
                <a href="{{ route("blog.categories.show", $post->category->slug) }}" 
                   class="inline-flex items-center px-3 py-1 text-sm font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 rounded-full hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors">
                    {{ $post->category->name }}
                </a>
            </div>

            {{-- Title --}}
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-bold text-gray-900 dark:text-white mb-6 leading-tight">
                {{ $post->title }}
            </h1>

            {{-- Meta Info --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-sm text-gray-600 dark:text-gray-400 mb-8">
                <div class="flex items-center space-x-4 mb-4 sm:mb-0">
                    @if($themeSettings["blog"]["show_author"] ?? true)
                    <div class="flex items-center">
                        <div class="w-8 h-8 bg-gray-300 dark:bg-gray-600 rounded-full flex items-center justify-center mr-2">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                {{ substr($post->author->name, 0, 1) }}
                            </span>
                        </div>
                        <span>{{ $post->author->name }}</span>
                    </div>
                    @endif

                    <time datetime="{{ $post->published_at->format("Y-m-d") }}">
                        {{ $post->published_at->format("Y년 m월 d일") }}
                    </time>

                    @if($themeSettings["blog"]["show_reading_time"] ?? true)
                    <span>{{ $post->reading_time }}분 읽기</span>
                    @endif
                </div>

                {{-- Share Buttons --}}
                @if($themeSettings["blog"]["show_share_buttons"] ?? true)
                <div class="flex items-center space-x-3">
                    <span class="text-sm">공유:</span>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($post->title) }}" 
                       target="_blank" 
                       class="text-gray-400 hover:text-blue-500 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                        </svg>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" 
                       target="_blank" 
                       class="text-gray-400 hover:text-blue-600 transition-colors">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <button onclick="copyToClipboard()" 
                            class="text-gray-400 hover:text-gray-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </button>
                </div>
                @endif
            </div>
        </header>

        {{-- Featured Image --}}
        @if($post->featured_image)
        <div class="mb-8">
            <img src="{{ $post->getFeaturedImageUrl() }}" 
                 alt="{{ $post->title }}"
                 class="w-full h-64 md:h-96 object-cover rounded-lg shadow-lg">
        </div>
        @endif

        {{-- 모바일 TOC (lg 이하 화면에서만 표시) --}}
        <div class="lg:hidden mb-8">
            <x-blog.table-of-contents />
        </div>

        {{-- Post Content --}}
        <div class="prose prose-lg dark:prose-invert max-w-none mb-12" id="post-content">
            {!! $post->content_html !!}
        </div>

        {{-- Tags --}}
        @if($themeSettings["blog"]["show_tags"] ?? true && $post->tags->count() > 0)
        <div class="border-t border-gray-200 dark:border-gray-700 pt-8 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">태그</h3>
            <div class="flex flex-wrap gap-2">
                @foreach($post->tags as $tag)
                <a href="{{ route("blog.tags.show", $tag->slug) }}" 
                   class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full transition-colors hover:opacity-80"
                   style="background-color: {{ $tag->color }}20; color: {{ $tag->color }}; border: 1px solid {{ $tag->color }}40;">
                    {{ $tag->name }}
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Author Bio --}}
        @if($themeSettings["blog"]["show_author"] ?? true && $post->author->bio)
        <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-6 mb-8">
            <div class="flex items-start space-x-4">
                <div class="w-16 h-16 bg-gray-300 dark:bg-gray-600 rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="text-xl font-bold text-gray-700 dark:text-gray-300">
                        {{ substr($post->author->name, 0, 1) }}
                    </span>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                        {{ $post->author->name }}
                    </h3>
                    <p class="text-gray-600 dark:text-gray-300 text-sm">
                        {{ $post->author->bio }}
                    </p>
                </div>
            </div>
        </div>
        @endif

        {{-- Navigation --}}
        @if($previousPost || $nextPost)
        <nav class="border-t border-gray-200 dark:border-gray-700 pt-8 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @if($previousPost)
                <div class="text-left">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">이전 포스트</p>
                    <a href="{{ route("blog.posts.show", $previousPost->slug) }}" 
                       class="text-lg font-medium text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                        {{ $previousPost->title }}
                    </a>
                </div>
                @endif

                @if($nextPost)
                <div class="{{ $previousPost ? "text-right" : "text-left" }}">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">다음 포스트</p>
                    <a href="{{ route("blog.posts.show", $nextPost->slug) }}" 
                       class="text-lg font-medium text-gray-900 dark:text-white hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                        {{ $nextPost->title }}
                    </a>
                </div>
                @endif
            </div>
        </nav>
        @endif

        {{-- Related Posts --}}
        @if($relatedPosts && $relatedPosts->count() > 0)
        <section class="border-t border-gray-200 dark:border-gray-700 pt-8 mb-8">
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">관련 포스트</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($relatedPosts as $relatedPost)
                <article class="bg-gray-50 dark:bg-gray-800 rounded-lg overflow-hidden hover:shadow-lg transition-shadow">
                    @if($relatedPost->featured_image)
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="{{ $relatedPost->getFeaturedImageUrl() }}"
                             alt="{{ $relatedPost->title }}"
                             class="w-full h-32 object-cover">
                    </div>
                    @endif

                    <div class="p-4">
                        <div class="text-xs text-gray-500 dark:text-gray-400 mb-2">
                            {{ $relatedPost->published_at->format("Y년 m월 d일") }}
                        </div>

                        <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                            <a href="{{ route("blog.posts.show", $relatedPost->slug) }}"
                               class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                {{ $relatedPost->title }}
                            </a>
                        </h4>

                        <p class="text-gray-600 dark:text-gray-300 text-sm line-clamp-2">
                            {{ $relatedPost->excerpt }}
                        </p>
                    </div>
                </article>
                @endforeach
            </div>
        </section>
        @endif

        {{-- Comments Section --}}
        <section id="comments-section" class="border-t border-gray-200 dark:border-gray-700 pt-8">
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">
                    댓글 <span id="comments-count" class="text-gray-500 dark:text-gray-400 text-lg font-normal">(0)</span>
                </h3>

                {{-- Loading State --}}
                <div id="comments-loading" class="text-center py-8">
                    <div class="inline-flex items-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-gray-600 dark:text-gray-400">댓글을 불러오는 중...</span>
                    </div>
                </div>

                {{-- Comments Disabled Message --}}
                <div id="comments-disabled" class="hidden text-center py-8">
                    <p class="text-gray-500 dark:text-gray-400">댓글 기능이 비활성화되어 있습니다.</p>
                </div>

                {{-- Comment Form --}}
                <div id="comment-form-container" class="hidden mb-8">
                    <form id="comment-form" class="bg-gray-50 dark:bg-gray-800 rounded-lg p-6">
                        <input type="hidden" id="parent_id" name="parent_id" value="">

                        {{-- Anonymous User Fields --}}
                        <div id="anonymous-fields" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <label for="author_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    이름 <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="author_name" name="author_name" required
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label for="author_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    이메일 <span class="text-red-500">*</span>
                                </label>
                                <input type="email" id="author_email" name="author_email" required
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            </div>
                            <div>
                                <label for="author_website" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    웹사이트
                                </label>
                                <input type="url" id="author_website" name="author_website"
                                       class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white">
                            </div>
                        </div>

                        {{-- Comment Content --}}
                        <div class="mb-4">
                            <label for="content" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                댓글 내용 <span class="text-red-500">*</span>
                            </label>
                            <textarea id="content" name="content" rows="4" required
                                      placeholder="댓글을 작성해주세요..."
                                      class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white resize-vertical"></textarea>
                            <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                <span id="char-count">0</span> / <span id="max-length">1000</span> 자
                            </div>
                        </div>

                        {{-- Reply Info --}}
                        <div id="reply-info" class="hidden mb-4 p-3 bg-blue-50 dark:bg-blue-900 rounded-md">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-blue-700 dark:text-blue-300">
                                    <span id="reply-to-name"></span>님에게 답글을 작성 중입니다.
                                </span>
                                <button type="button" onclick="cancelReply()" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200">
                                    취소
                                </button>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="flex justify-end">
                            <button type="submit" id="submit-btn"
                                    class="px-6 py-2 bg-blue-600 text-white font-medium rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                댓글 작성
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Comments List --}}
                <div id="comments-list" class="hidden space-y-6">
                    <!-- Comments will be loaded here -->
                </div>

                {{-- No Comments Message --}}
                <div id="no-comments" class="hidden text-center py-8">
                    <p class="text-gray-500 dark:text-gray-400">아직 댓글이 없습니다. 첫 번째 댓글을 작성해보세요!</p>
                </div>
            </div>
        </section>
            </article>

            {{-- TOC 사이드바 (PC 화면에서만 표시) --}}
            <aside class="hidden lg:block lg:w-80 lg:flex-shrink-0">
                <x-blog.table-of-contents />
            </aside>
        </div>
    </div>
</div>

{{-- Scripts --}}
@push("scripts")
<script>
    function copyToClipboard() {
        navigator.clipboard.writeText(window.location.href).then(function() {
            // 간단한 알림 표시
            const button = event.target.closest("button");
            const originalTitle = button.title;
            button.title = "링크가 복사되었습니다!";

            setTimeout(() => {
                button.title = originalTitle;
            }, 2000);
        });
    }

    // 조회수 증가 (AJAX)
    fetch("{{ route("blog.posts.view", $post->id) }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector("meta[name=csrf-token]").content,
            "Content-Type": "application/json",
        }
    });

    // 댓글 관련 변수
    let commentSettings = {};
    let isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};

    // 페이지 로드시 댓글 로드
    document.addEventListener('DOMContentLoaded', function() {
        loadComments();
        setupCommentForm();
        setupCharacterCount();
    });

    // 댓글 로드
    async function loadComments() {
        try {
            const response = await fetch('/api/comments/posts/{{ $post->id }}');
            const data = await response.json();

            if (data.success) {
                commentSettings = data.settings;
                displayComments(data.comments);
                updateCommentsCount(data.total);
                setupCommentForm();
            } else {
                showCommentsDisabled();
            }
        } catch (error) {
            console.error('댓글 로드 오류:', error);
            showCommentsError();
        } finally {
            hideLoading();
        }
    }

    // 댓글 표시
    function displayComments(comments) {
        const commentsList = document.getElementById('comments-list');
        const noComments = document.getElementById('no-comments');

        if (comments.length === 0) {
            noComments.classList.remove('hidden');
            commentsList.classList.add('hidden');
        } else {
            noComments.classList.add('hidden');
            commentsList.classList.remove('hidden');
            commentsList.innerHTML = comments.map(comment => renderComment(comment)).join('');
        }
    }

    // 댓글 렌더링
    function renderComment(comment, depth = 0) {
        const marginClass = depth > 0 ? `ml-${Math.min(depth * 8, 16)}` : '';
        const replyButtonVisible = depth < commentSettings.max_depth;

        return `
            <div class="comment-item ${marginClass}" data-comment-id="${comment.id}">
                <div class="flex items-start space-x-3">
                    <img class="w-10 h-10 rounded-full" src="${comment.gravatar_url}" alt="${comment.author_name}">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="font-medium text-gray-900 dark:text-white">${comment.author_name}</span>
                            ${comment.author_website ? `<a href="${comment.author_website}" target="_blank" class="text-blue-600 dark:text-blue-400 text-sm hover:underline">웹사이트</a>` : ''}
                            <span class="text-gray-500 dark:text-gray-400 text-sm">${comment.created_at}</span>
                        </div>
                        <div class="prose prose-sm dark:prose-invert max-w-none mb-3">
                            ${comment.content}
                        </div>
                        ${replyButtonVisible ? `
                            <button onclick="replyToComment(${comment.id}, '${comment.author_name}')"
                                    class="text-blue-600 dark:text-blue-400 text-sm hover:underline">
                                답글
                            </button>
                        ` : ''}
                        ${comment.replies.length > 0 ? `
                            <div class="mt-4 space-y-4">
                                ${comment.replies.map(reply => renderComment(reply, depth + 1)).join('')}
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
    }

    // 댓글 수 업데이트
    function updateCommentsCount(count) {
        document.getElementById('comments-count').textContent = `(${count})`;
    }

    // 댓글 폼 설정
    function setupCommentForm() {
        const formContainer = document.getElementById('comment-form-container');

        if (!commentSettings.enabled) {
            return;
        }

        // 익명 댓글 허용 여부에 따른 폼 표시
        if (!commentSettings.allow_anonymous && !isAuthenticated) {
            showLoginRequired();
            return;
        }

        formContainer.classList.remove('hidden');

        // 로그인된 사용자인 경우 익명 필드 숨김
        if (isAuthenticated) {
            document.getElementById('anonymous-fields').classList.add('hidden');
        }

        // 최대 길이 설정
        document.getElementById('max-length').textContent = commentSettings.max_comment_length || 1000;
    }

    // 문자 수 카운터 설정
    function setupCharacterCount() {
        const textarea = document.getElementById('content');
        const charCount = document.getElementById('char-count');

        textarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
    }

    // 댓글 폼 제출
    document.getElementById('comment-form').addEventListener('submit', async function(e) {
        e.preventDefault();

        const submitBtn = document.getElementById('submit-btn');
        const formData = new FormData(this);

        // 버튼 비활성화
        submitBtn.disabled = true;
        submitBtn.textContent = '작성 중...';

        try {
            const response = await fetch('/api/comments/posts/{{ $post->id }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(Object.fromEntries(formData))
            });

            const data = await response.json();

            if (data.success) {
                showSuccess(data.message);
                this.reset();
                cancelReply();
                loadComments(); // 댓글 목록 새로고침
            } else {
                showError(data.message);
            }
        } catch (error) {
            console.error('댓글 작성 오류:', error);
            showError('댓글 작성 중 오류가 발생했습니다.');
        } finally {
            // 버튼 활성화
            submitBtn.disabled = false;
            submitBtn.textContent = '댓글 작성';
        }
    });

    // 답글 작성
    function replyToComment(commentId, authorName) {
        document.getElementById('parent_id').value = commentId;
        document.getElementById('reply-to-name').textContent = authorName;
        document.getElementById('reply-info').classList.remove('hidden');

        // 댓글 폼으로 스크롤
        document.getElementById('comment-form').scrollIntoView({ behavior: 'smooth' });
        document.getElementById('content').focus();
    }

    // 답글 취소
    function cancelReply() {
        document.getElementById('parent_id').value = '';
        document.getElementById('reply-info').classList.add('hidden');
    }

    // 상태 표시 함수들
    function hideLoading() {
        document.getElementById('comments-loading').classList.add('hidden');
    }

    function showCommentsDisabled() {
        document.getElementById('comments-disabled').classList.remove('hidden');
    }

    function showCommentsError() {
        const loading = document.getElementById('comments-loading');
        loading.innerHTML = '<p class="text-red-500 dark:text-red-400">댓글을 불러오는 중 오류가 발생했습니다.</p>';
    }

    function showLoginRequired() {
        const formContainer = document.getElementById('comment-form-container');
        formContainer.innerHTML = `
            <div class="text-center py-8 bg-gray-50 dark:bg-gray-800 rounded-lg">
                <p class="text-gray-600 dark:text-gray-400 mb-4">댓글을 작성하려면 로그인이 필요합니다.</p>
                <a href="/admin/login" class="text-blue-600 dark:text-blue-400 hover:underline">로그인하기</a>
            </div>
        `;
        formContainer.classList.remove('hidden');
    }

    function showSuccess(message) {
        showNotification(message, 'success');
    }

    function showError(message) {
        showNotification(message, 'error');
    }

    function showNotification(message, type) {
        // 간단한 알림 (실제로는 토스트 알림 라이브러리를 사용하는 것이 좋음)
        alert(message);
    }
</script>
@endpush
@endsection

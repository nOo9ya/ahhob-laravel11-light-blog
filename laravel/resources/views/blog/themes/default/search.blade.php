@extends('blog.themes.default.layouts.app')

@section('title', '검색 결과')

@section('meta')
    @if($query)
        <meta name="description" content="{{ $query }}에 대한 검색 결과입니다.">
        <meta property="og:title" content="{{ $query }} 검색 결과">
        <meta property="og:description" content="{{ $query }}에 대한 검색 결과입니다.">
        <meta name="twitter:title" content="{{ $query }} 검색 결과">
        <meta name="twitter:description" content="{{ $query }}에 대한 검색 결과입니다.">
    @else
        <meta name="description" content="블로그에서 원하는 콘텐츠를 검색해보세요.">
        <meta property="og:title" content="블로그 검색">
        <meta property="og:description" content="블로그에서 원하는 콘텐츠를 검색해보세요.">
        <meta name="twitter:title" content="블로그 검색">
        <meta name="twitter:description" content="블로그에서 원하는 콘텐츠를 검색해보세요.">
    @endif
@endsection

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- 검색 헤더 -->
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
            @if($query)
                "{{ $query }}" 검색 결과
            @else
                블로그 검색
            @endif
        </h1>

        @if($query && $results['total'] > 0)
            <p class="text-gray-600 dark:text-gray-400">
                총 {{ number_format($results['total']) }}개의 결과를 찾았습니다.
            </p>
        @elseif($query)
            <p class="text-gray-600 dark:text-gray-400">
                검색 결과가 없습니다.
            </p>
        @else
            <p class="text-gray-600 dark:text-gray-400">
                원하는 콘텐츠를 검색해보세요.
            </p>
        @endif
    </div>

    <!-- 검색 폼 -->
    <div class="mb-8">
        <form action="{{ route('blog.search') }}" method="GET" class="relative">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input
                    type="text"
                    name="q"
                    value="{{ $query }}"
                    placeholder="검색어를 입력하세요..."
                    class="block w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-gray-600 rounded-lg leading-5 bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                    autocomplete="off"
                    id="search-input">

                <!-- 자동완성 드롭다운 -->
                <div id="autocomplete-dropdown" class="absolute z-10 mt-1 w-full bg-white dark:bg-gray-800 shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm hidden">
                    <!-- JavaScript로 동적 생성 -->
                </div>
            </div>

            <!-- 검색 타입 필터 -->
            <div class="mt-4 flex flex-wrap gap-2">
                <input type="hidden" name="type" id="search-type" value="{{ $type }}">

                <button type="button" onclick="setSearchType('all')"
                        class="search-type-btn {{ $type === 'all' ? 'active' : '' }}" data-type="all">
                    전체
                </button>
                <button type="button" onclick="setSearchType('posts')"
                        class="search-type-btn {{ $type === 'posts' ? 'active' : '' }}" data-type="posts">
                    포스트
                </button>
                <button type="button" onclick="setSearchType('categories')"
                        class="search-type-btn {{ $type === 'categories' ? 'active' : '' }}" data-type="categories">
                    카테고리
                </button>
                <button type="button" onclick="setSearchType('tags')"
                        class="search-type-btn {{ $type === 'tags' ? 'active' : '' }}" data-type="tags">
                    태그
                </button>
            </div>

            <button type="submit" class="mt-4 w-full sm:w-auto px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                검색
            </button>
        </form>
    </div>

    @if($query && $results['total'] > 0)
        <!-- 검색 결과 -->
        <div class="space-y-8">
            @if($type === 'all' || $type === 'posts')
                @if($results['posts']->count() > 0)
                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                            <svg class="h-5 w-5 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            포스트 ({{ $results['posts']->count() }})
                        </h2>

                        <div class="grid gap-6 md:grid-cols-2">
                            @foreach($results['posts'] as $post)
                                <article class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow duration-200">
                                    <div class="p-6">
                                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-2">
                                            <time datetime="{{ $post->created_at->toISOString() }}">
                                                {{ $post->created_at->format('Y.m.d') }}
                                            </time>
                                            @if($post->category)
                                                <span class="mx-2">•</span>
                                                <a href="{{ route('blog.category', $post->category->slug) }}"
                                                   class="text-blue-600 dark:text-blue-400 hover:underline">
                                                    {{ $post->category->name }}
                                                </a>
                                            @endif
                                        </div>

                                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">
                                            <a href="{{ route('blog.post', $post->slug) }}"
                                               class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200">
                                                @if(isset($post->highlighted_title))
                                                    {!! $post->highlighted_title !!}
                                                @else
                                                    {{ $post->title }}
                                                @endif
                                            </a>
                                        </h3>

                                        @if(isset($post->highlighted_excerpt))
                                            <div class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-3 search-excerpt">
                                                {!! $post->highlighted_excerpt !!}
                                            </div>
                                        @elseif($post->excerpt)
                                            <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-3">
                                                {{ $post->excerpt }}
                                            </p>
                                        @endif

                                        @if($post->tags->count() > 0)
                                            <div class="flex flex-wrap gap-2">
                                                @foreach($post->tags as $tag)
                                                    <a href="{{ route('blog.tag', $tag->slug) }}"
                                                       class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors duration-200">
                                                        {{ $tag->name }}
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        @if($type === 'posts' && method_exists($results['posts'], 'links'))
                            <div class="mt-6">
                                {{ $results['posts']->appends(request()->query())->links() }}
                            </div>
                        @endif
                    </section>
                @endif
            @endif

            @if($type === 'all' || $type === 'categories')
                @if($results['categories']->count() > 0)
                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                            <svg class="h-5 w-5 mr-2 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            카테고리 ({{ $results['categories']->count() }})
                        </h2>

                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($results['categories'] as $category)
                                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-4 hover:shadow-md transition-shadow duration-200">
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
                                        <a href="{{ route('blog.category', $category->slug) }}"
                                           class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200">
                                            @if(isset($category->highlighted_name))
                                                {!! $category->highlighted_name !!}
                                            @else
                                                {{ $category->name }}
                                            @endif
                                        </a>
                                    </h3>

                                    @if(isset($category->highlighted_description))
                                        <div class="text-gray-600 dark:text-gray-300 text-sm mb-2 search-excerpt">
                                            {!! $category->highlighted_description !!}
                                        </div>
                                    @elseif($category->description)
                                        <p class="text-gray-600 dark:text-gray-300 text-sm mb-2">
                                            {{ Str::limit($category->description, 100) }}
                                        </p>
                                    @endif

                                    <div class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $category->posts_count }}개의 포스트
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if($type === 'categories' && method_exists($results['categories'], 'links'))
                            <div class="mt-6">
                                {{ $results['categories']->appends(request()->query())->links() }}
                            </div>
                        @endif
                    </section>
                @endif
            @endif

            @if($type === 'all' || $type === 'tags')
                @if($results['tags']->count() > 0)
                    <section>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4 flex items-center">
                            <svg class="h-5 w-5 mr-2 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            태그 ({{ $results['tags']->count() }})
                        </h2>

                        <div class="flex flex-wrap gap-3">
                            @foreach($results['tags'] as $tag)
                                <a href="{{ route('blog.tag', $tag->slug) }}"
                                   class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:border-gray-300 dark:hover:border-gray-600 transition-colors duration-200">
                                    <svg class="h-4 w-4 mr-2 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    @if(isset($tag->highlighted_name))
                                        {!! $tag->highlighted_name !!}
                                    @else
                                        {{ $tag->name }}
                                    @endif
                                    <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">
                                        ({{ $tag->posts_count }})
                                    </span>
                                </a>
                            @endforeach
                        </div>

                        @if($type === 'tags' && method_exists($results['tags'], 'links'))
                            <div class="mt-6">
                                {{ $results['tags']->appends(request()->query())->links() }}
                            </div>
                        @endif
                    </section>
                @endif
            @endif
        </div>
    @elseif($query)
        <!-- 검색 결과 없음 -->
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900 dark:text-white">검색 결과가 없습니다</h3>
            <p class="mt-2 text-gray-500 dark:text-gray-400">
                "{{ $query }}"에 대한 검색 결과를 찾을 수 없습니다.<br>
                다른 검색어를 시도해보세요.
            </p>

            <!-- 인기 검색어 제안 -->
            <div class="mt-6">
                <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-3">인기 검색어</h4>
                <div class="flex flex-wrap justify-center gap-2" id="popular-queries">
                    <!-- JavaScript로 동적 로드 -->
                </div>
            </div>
        </div>
    @else
        <!-- 초기 검색 화면 -->
        <div class="text-center py-12">
            <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <h3 class="mt-4 text-xl font-medium text-gray-900 dark:text-white">블로그 검색</h3>
            <p class="mt-2 text-gray-500 dark:text-gray-400">
                원하는 포스트, 카테고리, 태그를 검색해보세요.
            </p>

            <!-- 인기 검색어 -->
            <div class="mt-8">
                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">인기 검색어</h4>
                <div class="flex flex-wrap justify-center gap-2" id="popular-queries">
                    <!-- JavaScript로 동적 로드 -->
                </div>
            </div>
        </div>
    @endif
</div>

<style>
.search-type-btn {
    @apply px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200;
}

.search-type-btn.active {
    @apply bg-blue-600 border-blue-600 text-white hover:bg-blue-700;
}

/* 검색어 하이라이팅 스타일 */
mark.search-highlight {
    background-color: #fef3c7 !important;
    color: #92400e !important;
    padding: 2px 4px !important;
    border-radius: 4px !important;
    font-weight: 600 !important;
    transition: all 0.3s ease;
}

.dark mark.search-highlight {
    background-color: #451a03 !important;
    color: #fed7aa !important;
}

mark.search-highlight:hover {
    background-color: #fbbf24 !important;
    transform: scale(1.05);
    cursor: pointer;
}

.dark mark.search-highlight:hover {
    background-color: #92400e !important;
}

/* 하이라이트 애니메이션 */
@keyframes highlight-fade-in {
    0% {
        background-color: #fbbf24;
        transform: scale(1.05);
    }
    50% {
        background-color: #f59e0b;
    }
    100% {
        background-color: #fef3c7;
        transform: scale(1);
    }
}

.highlight-fade-in {
    animation: highlight-fade-in 0.8s ease-out;
}

.dark .highlight-fade-in {
    animation: highlight-fade-in-dark 0.8s ease-out;
}

@keyframes highlight-fade-in-dark {
    0% {
        background-color: #92400e;
        transform: scale(1.05);
    }
    50% {
        background-color: #b45309;
    }
    100% {
        background-color: #451a03;
        transform: scale(1);
    }
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<script>
// 검색 타입 설정
function setSearchType(type) {
    document.getElementById('search-type').value = type;

    // 버튼 상태 업데이트
    document.querySelectorAll('.search-type-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector(`[data-type="${type}"]`).classList.add('active');
}

// 자동완성 기능
let autocompleteTimeout;
const searchInput = document.getElementById('search-input');
const autocompleteDropdown = document.getElementById('autocomplete-dropdown');

searchInput.addEventListener('input', function() {
    clearTimeout(autocompleteTimeout);
    const query = this.value.trim();

    if (query.length < 2) {
        hideAutocomplete();
        return;
    }

    autocompleteTimeout = setTimeout(() => {
        fetchAutocomplete(query);
    }, 300);
});

searchInput.addEventListener('blur', function() {
    // 드롭다운 클릭을 위해 약간의 지연
    setTimeout(() => {
        hideAutocomplete();
    }, 200);
});

async function fetchAutocomplete(query) {
    try {
        const response = await fetch(`{{ route('blog.search.autocomplete') }}?q=${encodeURIComponent(query)}`);
        const suggestions = await response.json();

        if (suggestions.length > 0) {
            showAutocomplete(suggestions);
        } else {
            hideAutocomplete();
        }
    } catch (error) {
        console.error('자동완성 오류:', error);
        hideAutocomplete();
    }
}

function showAutocomplete(suggestions) {
    const html = suggestions.map(item => `
        <div class="autocomplete-item px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700 cursor-pointer flex items-center"
             onclick="selectSuggestion('${item.title}', '${item.url}')">
            <span class="mr-2">${item.icon}</span>
            <span class="flex-1">${item.title}</span>
            <span class="text-xs text-gray-500 dark:text-gray-400">${item.type}</span>
        </div>
    `).join('');

    autocompleteDropdown.innerHTML = html;
    autocompleteDropdown.classList.remove('hidden');
}

function hideAutocomplete() {
    autocompleteDropdown.classList.add('hidden');
}

function selectSuggestion(title, url) {
    if (url) {
        window.location.href = url;
    } else {
        searchInput.value = title;
        hideAutocomplete();
        searchInput.form.submit();
    }
}

// 인기 검색어 로드
async function loadPopularQueries() {
    try {
        const response = await fetch('{{ route('blog.search.popular') }}');
        const queries = await response.json();

        const container = document.getElementById('popular-queries');
        const html = queries.map(query => `
            <button type="button"
                    onclick="searchForQuery('${query}')"
                    class="px-3 py-1 text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors duration-200">
                ${query}
            </button>
        `).join('');

        container.innerHTML = html;
    } catch (error) {
        console.error('인기 검색어 로드 오류:', error);
    }
}

function searchForQuery(query) {
    searchInput.value = query;
    searchInput.form.submit();
}

// 페이지 로드 시 인기 검색어 로드 및 하이라이팅 초기화
document.addEventListener('DOMContentLoaded', function() {
    loadPopularQueries();

    // 하이라이트된 요소에 애니메이션 추가
    const highlightElements = document.querySelectorAll('mark.search-highlight');
    highlightElements.forEach((element, index) => {
        element.style.animationDelay = `${index * 0.1}s`;
        element.classList.add('highlight-fade-in');
    });

    // 검색 결과 수 강조
    const totalResults = {{ $results['total'] ?? 0 }};
    if (totalResults > 0) {
        const highlightCount = highlightElements.length;
        if (highlightCount > 0) {
            console.log(`검색어 하이라이트: ${highlightCount}개 발견`);
        }
    }

    // 검색어 하이라이트 클릭 이벤트
    highlightElements.forEach(element => {
        element.addEventListener('click', function() {
            // 하이라이트된 단어 클릭 시 효과
            this.style.animation = 'none';
            this.offsetHeight; // trigger reflow
            this.style.animation = 'highlight-fade-in 0.5s ease-out';
        });
    });

    // 검색 결과 스크롤 시 하이라이트 강조
    function highlightOnScroll() {
        const highlights = document.querySelectorAll('mark.search-highlight');
        const windowHeight = window.innerHeight;

        highlights.forEach(highlight => {
            const rect = highlight.getBoundingClientRect();
            if (rect.top >= 0 && rect.bottom <= windowHeight) {
                highlight.style.boxShadow = '0 0 10px rgba(251, 191, 36, 0.5)';
            } else {
                highlight.style.boxShadow = 'none';
            }
        });
    }

    window.addEventListener('scroll', highlightOnScroll);
    window.addEventListener('resize', highlightOnScroll);
});

// 검색 폼 제출 시 빈 검색어 방지
searchInput.form.addEventListener('submit', function(e) {
    if (!searchInput.value.trim()) {
        e.preventDefault();
        searchInput.focus();
    }
});
</script>
@endsection
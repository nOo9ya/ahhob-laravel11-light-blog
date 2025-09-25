@extends("blog.themes.default.layouts.app")

@section("title", $pageTitle . " - " . config("app.name"))
@section("meta_description", $pageDescription)

@section("content")
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        {{-- Header --}}
        <div class="text-center mb-12">
            {{-- Breadcrumb --}}
            <nav class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                <ol class="flex items-center justify-center space-x-2">
                    <li><a href="{{ route("blog.home") }}" class="hover:text-gray-700 dark:hover:text-gray-200">홈</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li><a href="{{ route("blog.posts") }}" class="hover:text-gray-700 dark:hover:text-gray-200">포스트</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li class="text-gray-400 dark:text-gray-500">{{ $archiveType === "category" ? "카테고리" : "태그" }}</li>
                    <li><span class="mx-2">/</span></li>
                    <li class="text-gray-400 dark:text-gray-500">{{ $archiveItem->name }}</li>
                </ol>
            </nav>

            {{-- Archive Info --}}
            @if($archiveType === "category")
            <div class="inline-flex items-center px-4 py-2 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full mb-4">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                카테고리
            </div>
            @else
            <div class="inline-flex items-center px-4 py-2 text-white rounded-full mb-4"
                 style="background-color: {{ $archiveItem->color }};">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                태그
            </div>
            @endif

            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
                {{ $archiveItem->name }}
            </h1>

            @if($archiveItem->description)
            <p class="text-xl text-gray-600 dark:text-gray-300 mb-6 max-w-3xl mx-auto">
                {{ $archiveItem->description }}
            </p>
            @endif

            <div class="text-lg text-gray-500 dark:text-gray-400">
                총 {{ $posts->total() }}개의 포스트
            </div>
        </div>

        {{-- Search & Sort --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 mb-8 shadow-sm">
            <form method="GET" class="flex flex-col md:flex-row md:items-center md:space-x-4 space-y-4 md:space-y-0">
                {{-- Search --}}
                <div class="flex-1">
                    <input type="text" 
                           name="search" 
                           value="{{ request("search") }}"
                           placeholder="이 {{ $archiveType === "category" ? "카테고리" : "태그" }}에서 검색..."
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                </div>

                {{-- Sort --}}
                <div class="md:w-40">
                    <select name="sort" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                        <option value="latest" {{ request("sort", "latest") === "latest" ? "selected" : "" }}>최신순</option>
                        <option value="oldest" {{ request("sort") === "oldest" ? "selected" : "" }}>오래된순</option>
                        <option value="popular" {{ request("sort") === "popular" ? "selected" : "" }}>인기순</option>
                        <option value="title" {{ request("sort") === "title" ? "selected" : "" }}>제목순</option>
                    </select>
                </div>

                {{-- Submit --}}
                <button type="submit" 
                        class="w-full md:w-auto px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    검색
                </button>

                {{-- Clear --}}
                @if(request()->hasAny(["search", "sort"]))
                <a href="{{ $archiveType === "category" ? route("blog.categories.show", $archiveItem->slug) : route("blog.tags.show", $archiveItem->slug) }}" 
                   class="w-full md:w-auto px-6 py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors text-center block">
                    초기화
                </a>
                @endif
            </form>
        </div>

        {{-- Active Search --}}
        @if(request("search"))
        <div class="mb-6">
            <div class="flex items-center gap-2">
                <span class="text-sm text-gray-600 dark:text-gray-400">검색 결과:</span>
                <span class="inline-flex items-center px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-sm rounded-full">
                    "{{ request("search") }}"
                    <a href="{{ request()->fullUrlWithQuery(["search" => null]) }}" class="ml-1 text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200">
                        ×
                    </a>
                </span>
            </div>
        </div>
        @endif

        {{-- Posts --}}
        @if($posts->count() > 0)
        <div class="space-y-8 mb-12">
            @foreach($posts as $post)
            <article class="bg-white dark:bg-gray-800 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex flex-col lg:flex-row lg:items-center gap-6">
                    {{-- Featured Image --}}
                    @if($post->featured_image)
                    <div class="lg:w-64 flex-shrink-0">
                        <img src="{{ $post->getFeaturedImageUrl() }}" 
                             alt="{{ $post->title }}"
                             class="w-full h-48 lg:h-36 object-cover rounded-lg">
                    </div>
                    @endif
                    
                    <div class="flex-1">
                        {{-- Meta Info --}}
                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3">
                            @if($archiveType === "tag")
                            <a href="{{ route("blog.categories.show", $post->category->slug) }}" 
                               class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200 font-medium">
                                {{ $post->category->name }}
                            </a>
                            <span class="mx-2">•</span>
                            @endif
                            <time datetime="{{ $post->published_at->format("Y-m-d") }}">
                                {{ $post->published_at->format("Y년 m월 d일") }}
                            </time>
                            @if($themeSettings["blog"]["show_reading_time"] ?? true)
                            <span class="mx-2">•</span>
                            <span>{{ $post->reading_time }}분 읽기</span>
                            @endif
                            @if($themeSettings["blog"]["show_author"] ?? true)
                            <span class="mx-2">•</span>
                            <span>{{ $post->author->name }}</span>
                            @endif
                        </div>
                        
                        {{-- Title --}}
                        <h2 class="text-2xl font-semibold text-gray-900 dark:text-white mb-3">
                            <a href="{{ route("blog.posts.show", $post->slug) }}" 
                               class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                {{ $post->title }}
                            </a>
                        </h2>
                        
                        {{-- Excerpt --}}
                        @if($themeSettings["blog"]["show_excerpt"] ?? true)
                        <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2">
                            {{ $post->excerpt }}
                        </p>
                        @endif

                        {{-- Tags (for category archive) or Category (for tag archive) --}}
                        @if($archiveType === "category" && $themeSettings["blog"]["show_tags"] ?? true && $post->tags->count() > 0)
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($post->tags->take(3) as $tag)
                            <a href="{{ route("blog.tags.show", $tag->slug) }}"
                               class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full transition-colors hover:opacity-80"
                               style="background-color: {{ $tag->color }}20; color: {{ $tag->color }}; border: 1px solid {{ $tag->color }}40;">
                                {{ $tag->name }}
                            </a>
                            @endforeach
                            @if($post->tags->count() > 3)
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-full">
                                +{{ $post->tags->count() - 3 }}
                            </span>
                            @endif
                        </div>
                        @endif

                        {{-- Read More --}}
                        <a href="{{ route("blog.posts.show", $post->slug) }}" 
                           class="inline-flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200 font-medium">
                            자세히 읽기
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="flex justify-center">
            {{ $posts->appends(request()->query())->links() }}
        </div>

        @else
        {{-- No Posts Found --}}
        <div class="text-center py-16">
            <div class="max-w-md mx-auto">
                <svg class="mx-auto h-24 w-24 text-gray-400 dark:text-gray-600 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
                    포스트를 찾을 수 없습니다
                </h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6">
                    @if(request("search"))
                        "{{ request("search") }}" 검색어에 맞는 포스트가 이 {{ $archiveType === "category" ? "카테고리" : "태그" }}에 없습니다.
                    @else
                        이 {{ $archiveType === "category" ? "카테고리" : "태그" }}에는 아직 포스트가 없습니다.
                    @endif
                </p>
                <a href="{{ route("blog.posts") }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    모든 포스트 보기
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Sidebar --}}
@if($archiveType === "category" && isset($relatedCategories) && $relatedCategories->count() > 0)
<aside class="fixed top-1/2 right-4 transform -translate-y-1/2 hidden xl:block">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 w-64">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">관련 카테고리</h3>
        <div class="space-y-2">
            @foreach($relatedCategories as $category)
            <a href="{{ route("blog.categories.show", $category->slug) }}" 
               class="flex items-center justify-between p-2 text-sm text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-50 dark:hover:bg-gray-700 rounded transition-colors {{ $category->slug === $archiveItem->slug ? "bg-blue-50 dark:bg-blue-900/50 text-blue-600 dark:text-blue-400" : "" }}">
                <span>{{ $category->name }}</span>
                <span class="text-xs bg-gray-200 dark:bg-gray-600 px-2 py-1 rounded-full">
                    {{ $category->posts_count }}
                </span>
            </a>
            @endforeach
        </div>
    </div>
</aside>
@endif

@if($archiveType === "tag" && isset($relatedTags) && $relatedTags->count() > 0)
<aside class="fixed top-1/2 right-4 transform -translate-y-1/2 hidden xl:block">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 w-64">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">관련 태그</h3>
        <div class="flex flex-wrap gap-2">
            @foreach($relatedTags as $tag)
            <a href="{{ route("blog.tags.show", $tag->slug) }}" 
               class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full transition-colors hover:opacity-80 {{ $tag->slug === $archiveItem->slug ? "ring-2 ring-offset-2 ring-offset-white dark:ring-offset-gray-800" : "" }}"
               style="background-color: {{ $tag->color }}20; color: {{ $tag->color }}; border: 1px solid {{ $tag->color }}40; {{ $tag->slug === $archiveItem->slug ? "ring-color: " . $tag->color . ";" : "" }}">
                {{ $tag->name }}
                <span class="ml-1 text-xs opacity-75">{{ $tag->posts_count }}</span>
            </a>
            @endforeach
        </div>
    </div>
</aside>
@endif
@endsection

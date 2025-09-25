@extends("blog.themes.default.layouts.app")

@section("title", "포스트 - " . config("app.name"))
@section("meta_description", "Ahhob 블로그의 모든 포스트를 확인하세요.")

@section("content")
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        {{-- Header --}}
        <div class="text-center mb-12">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
                모든 포스트
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-300">
                총 {{ $posts->total() }}개의 포스트가 있습니다
            </p>
        </div>

        {{-- Search & Filter --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg p-6 mb-8 shadow-sm">
            <form method="GET" action="{{ route("blog.posts") }}" class="space-y-4 md:space-y-0 md:flex md:items-center md:space-x-4">
                {{-- Search --}}
                <div class="flex-1">
                    <input type="text" 
                           name="search" 
                           value="{{ request("search") }}"
                           placeholder="포스트 검색..."
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                </div>

                {{-- Category Filter --}}
                <div class="md:w-48">
                    <select name="category" 
                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white">
                        <option value="">모든 카테고리</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->slug }}" {{ request("category") === $category->slug ? "selected" : "" }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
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
                @if(request()->hasAny(["search", "category", "sort"]))
                <a href="{{ route("blog.posts") }}" 
                   class="w-full md:w-auto px-6 py-2 bg-gray-200 dark:bg-gray-600 text-gray-700 dark:text-gray-300 font-medium rounded-lg hover:bg-gray-300 dark:hover:bg-gray-500 transition-colors text-center block">
                    초기화
                </a>
                @endif
            </form>
        </div>

        {{-- Active Filters --}}
        @if(request()->hasAny(["search", "category"]))
        <div class="mb-6">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-sm text-gray-600 dark:text-gray-400">적용된 필터:</span>
                
                @if(request("search"))
                <span class="inline-flex items-center px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 text-sm rounded-full">
                    검색: "{{ request("search") }}"
                    <a href="{{ request()->fullUrlWithQuery(["search" => null]) }}" class="ml-1 text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200">
                        ×
                    </a>
                </span>
                @endif

                @if(request("category"))
                @php $selectedCategory = $categories->where("slug", request("category"))->first() @endphp
                @if($selectedCategory)
                <span class="inline-flex items-center px-3 py-1 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 text-sm rounded-full">
                    카테고리: {{ $selectedCategory->name }}
                    <a href="{{ request()->fullUrlWithQuery(["category" => null]) }}" class="ml-1 text-green-600 dark:text-green-400 hover:text-green-800 dark:hover:text-green-200">
                        ×
                    </a>
                </span>
                @endif
                @endif
            </div>
        </div>
        @endif

        {{-- Posts Grid --}}
        @if($posts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
            @foreach($posts as $post)
            <article class="bg-white dark:bg-gray-800 rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                @if($post->featured_image)
                <div class="aspect-w-16 aspect-h-9">
                    <img src="{{ $post->getFeaturedImageUrl() }}" 
                         alt="{{ $post->title }}"
                         class="w-full h-48 object-cover">
                </div>
                @endif
                
                <div class="p-6">
                    {{-- Meta Info --}}
                    <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3">
                        <a href="{{ route("blog.categories.show", $post->category->slug) }}" 
                           class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200 font-medium">
                            {{ $post->category->name }}
                        </a>
                        <span class="mx-2">•</span>
                        <time datetime="{{ $post->published_at->format("Y-m-d") }}">
                            {{ $post->published_at->format("Y년 m월 d일") }}
                        </time>
                        @if($themeSettings["blog"]["show_reading_time"] ?? true)
                        <span class="mx-2">•</span>
                        <span>{{ $post->reading_time }}분</span>
                        @endif
                    </div>
                    
                    {{-- Title --}}
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">
                        <a href="{{ route("blog.posts.show", $post->slug) }}" 
                           class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            {{ $post->title }}
                        </a>
                    </h2>
                    
                    {{-- Excerpt --}}
                    @if($themeSettings["blog"]["show_excerpt"] ?? true)
                    <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-3">
                        {{ $post->excerpt }}
                    </p>
                    @endif

                    {{-- Footer --}}
                    <div class="flex items-center justify-between">
                        {{-- Author --}}
                        @if($themeSettings["blog"]["show_author"] ?? true)
                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                            <div class="w-6 h-6 bg-gray-300 dark:bg-gray-600 rounded-full flex items-center justify-center mr-2">
                                <span class="text-xs font-medium text-gray-700 dark:text-gray-300">
                                    {{ substr($post->author->name, 0, 1) }}
                                </span>
                            </div>
                            <span>{{ $post->author->name }}</span>
                        </div>
                        @endif

                        {{-- Tags --}}
                        @if($themeSettings["blog"]["show_tags"] ?? true && $post->tags->count() > 0)
                        <div class="flex flex-wrap gap-1">
                            @foreach($post->tags->take(2) as $tag)
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full"
                                  style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                {{ $tag->name }}
                            </span>
                            @endforeach
                            @if($post->tags->count() > 2)
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-full">
                                +{{ $post->tags->count() - 2 }}
                            </span>
                            @endif
                        </div>
                        @endif
                    </div>

                    {{-- Read More --}}
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route("blog.posts.show", $post->slug) }}" 
                           class="inline-flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200 font-medium text-sm">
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
                    @if(request()->hasAny(["search", "category"]))
                        검색 조건에 맞는 포스트가 없습니다. 다른 검색어나 카테고리를 시도해보세요.
                    @else
                        아직 작성된 포스트가 없습니다.
                    @endif
                </p>
                @if(request()->hasAny(["search", "category"]))
                <a href="{{ route("blog.posts") }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    모든 포스트 보기
                </a>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Popular Categories Sidebar --}}
@if($popularCategories->count() > 0)
<aside class="fixed top-1/2 right-4 transform -translate-y-1/2 hidden xl:block">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-4 w-64">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">인기 카테고리</h3>
        <div class="space-y-2">
            @foreach($popularCategories as $category)
            <a href="{{ route("blog.categories.show", $category->slug) }}" 
               class="flex items-center justify-between p-2 text-sm text-gray-600 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 hover:bg-gray-50 dark:hover:bg-gray-700 rounded transition-colors">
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
@endsection

@extends("blog.themes.default.layouts.app")

@section("title", "홈 - " . config("app.name"))
@section("meta_description", "Ahhob 블로그에서 최신 개발 기술과 정보를 확인하세요.")

@section("content")
<div class="relative">
    {{-- Hero Section --}}
    <section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    안녕하세요! 👋
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-blue-100">
                    개발과 기술에 대한 이야기를 공유하는 블로그입니다
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route("blog.posts") }}" 
                       class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-gray-100 transition-colors">
                        포스트 보기
                        <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="{{ route("blog.about") }}" 
                       class="inline-flex items-center px-6 py-3 border-2 border-white text-white font-semibold rounded-lg hover:bg-white hover:text-blue-600 transition-colors">
                        소개 보기
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured Posts Section --}}
    @if($featuredPosts->count() > 0)
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                    주요 포스트
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-300">
                    최근 인기 있는 포스트들을 확인해보세요
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredPosts as $post)
                <article class="bg-gray-50 dark:bg-gray-800 rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-shadow">
                    @if($post->featured_image)
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="{{ $post->getFeaturedImageUrl() }}" 
                             alt="{{ $post->title }}"
                             class="w-full h-48 object-cover">
                    </div>
                    @endif
                    
                    <div class="p-6">
                        <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-3">
                            <time datetime="{{ $post->published_at->format("Y-m-d") }}">
                                {{ $post->published_at->format("Y년 m월 d일") }}
                            </time>
                            @if($themeSettings["blog"]["show_reading_time"] ?? true)
                            <span class="mx-2">•</span>
                            <span>{{ $post->reading_time }}분 읽기</span>
                            @endif
                        </div>
                        
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">
                            <a href="{{ route("blog.post", $post->slug) }}" 
                               class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                {{ $post->title }}
                            </a>
                        </h3>
                        
                        @if($themeSettings["blog"]["show_excerpt"] ?? true)
                        <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-3">
                            {{ $post->excerpt }}
                        </p>
                        @endif

                        <div class="flex items-center justify-between">
                            @if($themeSettings["blog"]["show_author"] ?? true)
                            <div class="flex items-center text-sm text-gray-500 dark:text-gray-400">
                                <span>{{ $post->author->name }}</span>
                            </div>
                            @endif

                            @if($themeSettings["blog"]["show_tags"] ?? true && $post->tags->count() > 0)
                            <div class="flex flex-wrap gap-1">
                                @foreach($post->tags->take(2) as $tag)
                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full"
                                      style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                    {{ $tag->name }}
                                </span>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Recent Posts Section --}}
    @if($recentPosts->count() > 0)
    <section class="py-16 bg-gray-50 dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                        최근 포스트
                    </h2>
                    <p class="text-lg text-gray-600 dark:text-gray-300">
                        최신 업데이트된 포스트들
                    </p>
                </div>
                <a href="{{ route("blog.posts") }}" 
                   class="inline-flex items-center text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-200 font-medium">
                    전체 보기
                    <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>

            <div class="space-y-6">
                @foreach($recentPosts as $post)
                <article class="bg-white dark:bg-gray-900 rounded-lg p-6 shadow-sm hover:shadow-md transition-shadow">
                    <div class="flex flex-col md:flex-row md:items-center gap-6">
                        @if($post->featured_image)
                        <div class="md:w-48 flex-shrink-0">
                            <img src="{{ $post->getFeaturedImageUrl() }}" 
                                 alt="{{ $post->title }}"
                                 class="w-full h-32 md:h-24 object-cover rounded-lg">
                        </div>
                        @endif
                        
                        <div class="flex-1">
                            <div class="flex items-center text-sm text-gray-500 dark:text-gray-400 mb-2">
                                <time datetime="{{ $post->published_at->format("Y-m-d") }}">
                                    {{ $post->published_at->format("Y년 m월 d일") }}
                                </time>
                                <span class="mx-2">•</span>
                                <span>{{ $post->category?->name ?? '미분류' }}</span>
                                @if($themeSettings["blog"]["show_reading_time"] ?? true)
                                <span class="mx-2">•</span>
                                <span>{{ $post->reading_time }}분 읽기</span>
                                @endif
                            </div>
                            
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-3">
                                <a href="{{ route("blog.post", $post->slug) }}" 
                                   class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            
                            @if($themeSettings["blog"]["show_excerpt"] ?? true)
                            <p class="text-gray-600 dark:text-gray-300 mb-4 line-clamp-2">
                                {{ $post->excerpt }}
                            </p>
                            @endif

                            @if($themeSettings["blog"]["show_tags"] ?? true && $post->tags->count() > 0)
                            <div class="flex flex-wrap gap-2">
                                @foreach($post->tags->take(3) as $tag)
                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium rounded-full"
                                      style="background-color: {{ $tag->color }}20; color: {{ $tag->color }};">
                                    {{ $tag->name }}
                                </span>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Categories Section --}}
    @if($categories->count() > 0)
    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                    카테고리
                </h2>
                <p class="text-lg text-gray-600 dark:text-gray-300">
                    관심 있는 주제를 선택해보세요
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($categories as $category)
                <a href="{{ url('/' . $category->slug) }}" 
                   class="group block p-6 bg-gray-50 dark:bg-gray-800 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    <div class="text-center">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                            {{ $category->name }}
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">
                            {{ $category->description }}
                        </p>
                        <div class="text-sm text-gray-500 dark:text-gray-400">
                            {{ $category->published_posts_count }}개 포스트
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Newsletter Section (if enabled) --}}
    @if($themeSettings["features"]["newsletter"] ?? false)
    <section class="py-16 bg-blue-50 dark:bg-blue-900/20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-4">
                새로운 포스트 알림 받기
            </h2>
            <p class="text-lg text-gray-600 dark:text-gray-300 mb-8">
                최신 포스트와 업데이트를 이메일로 받아보세요
            </p>
            
            <form class="max-w-md mx-auto flex gap-3">
                <input type="email" 
                       placeholder="이메일 주소를 입력하세요"
                       class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-800 dark:text-white">
                <button type="submit" 
                        class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                    구독하기
                </button>
            </form>
        </div>
    </section>
    @endif
</div>
@endsection

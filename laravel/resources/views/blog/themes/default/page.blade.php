@extends('blog.themes.default.layouts.app')

@section('title', $page->getSeoTitle())

@section('meta')
    <meta name="description" content="{{ $page->getSeoDescription() }}">

    @if($page->meta_title)
        <meta property="og:title" content="{{ $page->meta_title }}">
    @endif

    @foreach($page->getOgTags() as $property => $content)
        <meta property="{{ $property }}" content="{{ $content }}">
    @endforeach

    <link rel="canonical" href="{{ $page->getUrl() }}">
@endsection

@section('content')
<article class="max-w-4xl mx-auto px-4 py-8">
    {{-- 페이지 헤더 --}}
    <header class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">
            {{ $page->title }}
        </h1>

        @if($page->featured_image)
            <div class="mb-6">
                <img src="{{ asset('storage/' . $page->featured_image) }}"
                     alt="{{ $page->title }}"
                     class="w-full h-64 object-cover rounded-lg shadow-lg">
            </div>
        @endif

        {{-- 페이지 메타 정보 --}}
        <div class="flex items-center text-sm text-gray-600 mb-4">
            <time datetime="{{ $page->updated_at->toISOString() }}">
                최종 수정: {{ $page->updated_at->format('Y년 m월 d일') }}
            </time>

            @if($page->template !== 'default')
                <span class="ml-4 px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs">
                    {{ $page->getTemplateName() }}
                </span>
            @endif
        </div>
    </header>

    {{-- 페이지 콘텐츠 --}}
    <div class="prose prose-lg max-w-none">
        {{-- HTML 캐시가 있으면 사용, 없으면 마크다운 변환 --}}
        @if($page->content_html)
            {!! $page->content_html !!}
        @else
            {!! app('App\Services\Ahhob\PageService')->convertMarkdownToHtml($page->content) !!}
        @endif
    </div>

    {{-- 페이지 푸터 --}}
    <footer class="mt-12 pt-8 border-t border-gray-200">
        <div class="flex justify-between items-center">
            {{-- 공유 버튼 --}}
            <div class="flex space-x-4">
                <span class="text-gray-600 font-medium">공유하기:</span>

                {{-- 트위터 공유 --}}
                <a href="https://twitter.com/intent/tweet?url={{ urlencode($page->getUrl()) }}&text={{ urlencode($page->title) }}"
                   target="_blank"
                   rel="noopener"
                   class="text-blue-500 hover:text-blue-600 transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                    </svg>
                </a>

                {{-- 페이스북 공유 --}}
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($page->getUrl()) }}"
                   target="_blank"
                   rel="noopener"
                   class="text-blue-600 hover:text-blue-700 transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                </a>

                {{-- 카카오톡 공유 --}}
                <a href="https://story.kakao.com/share?url={{ urlencode($page->getUrl()) }}"
                   target="_blank"
                   rel="noopener"
                   class="text-yellow-500 hover:text-yellow-600 transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3C6.477 3 2 6.477 2 10.5c0 2.442 1.519 4.637 3.927 6.097-.164 1.329-.668 3.22-.668 3.22s1.818-.706 2.756-1.256c.515.099 1.043.149 1.577.149 5.523 0 10-3.477 10-7.5S17.523 3 12 3z"/>
                    </svg>
                </a>
            </div>

            {{-- 맨 위로 버튼 --}}
            <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors">
                맨 위로
            </button>
        </div>
    </footer>
</article>

{{-- 구조화된 데이터 (JSON-LD) --}}
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "{{ $page->title }}",
    "description": "{{ $page->getSeoDescription() }}",
    "url": "{{ $page->getUrl() }}",
    "dateModified": "{{ $page->updated_at->toISOString() }}",
    "author": {
        "@type": "Organization",
        "name": "{{ config('app.name') }}"
    },
    "publisher": {
        "@type": "Organization",
        "name": "{{ config('app.name') }}"
    }
}
</script>
@endsection
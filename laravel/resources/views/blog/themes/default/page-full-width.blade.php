@extends('blog.themes.default.layouts.app')

@section('title', $page->getSeoTitle())

@section('meta')
    <meta name="description" content="{{ $page->getSeoDescription() }}">

    @foreach($page->getOgTags() as $property => $content)
        <meta property="{{ $property }}" content="{{ $content }}">
    @endforeach

    <link rel="canonical" href="{{ $page->getUrl() }}">
@endsection

@section('content')
{{-- 전체 너비 히어로 섹션 --}}
<section class="relative min-h-screen bg-gradient-to-br from-indigo-900 via-purple-900 to-pink-900 overflow-hidden">
    {{-- 배경 패턴 --}}
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="1"%3E%3Cpath d="m36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>

    {{-- 메인 콘텐츠 --}}
    <div class="relative z-10 flex items-center justify-center min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="text-center">
                {{-- 제목 --}}
                <h1 class="text-5xl md:text-7xl font-bold text-white mb-8 leading-tight">
                    {{ $page->title }}
                </h1>

                {{-- 설명 --}}
                @if($page->meta_description)
                    <p class="text-xl md:text-2xl text-indigo-200 max-w-4xl mx-auto mb-12 leading-relaxed">
                        {{ $page->getSeoDescription() }}
                    </p>
                @endif

                {{-- 대표 이미지 --}}
                @if($page->featured_image)
                    <div class="mb-12">
                        <img src="{{ asset('storage/' . $page->featured_image) }}"
                             alt="{{ $page->title }}"
                             class="max-w-3xl mx-auto rounded-2xl shadow-2xl">
                    </div>
                @endif

                {{-- CTA 버튼들 --}}
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="#content"
                       class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-medium rounded-xl text-indigo-900 bg-white hover:bg-indigo-50 transition-all duration-300 transform hover:scale-105 shadow-lg">
                        자세히 보기
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                        </svg>
                    </a>

                    @if(App\Models\Ahhob\Page::where('slug', 'contact')->published()->exists())
                        <a href="{{ route('page.show', 'contact') }}"
                           class="inline-flex items-center justify-center px-8 py-4 border-2 border-white text-lg font-medium rounded-xl text-white hover:bg-white hover:text-indigo-900 transition-all duration-300 transform hover:scale-105">
                            연락하기
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- 스크롤 인디케이터 --}}
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2">
        <div class="animate-bounce">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
            </svg>
        </div>
    </div>
</section>

{{-- 전체 너비 콘텐츠 섹션 --}}
<section id="content" class="py-20 bg-white">
    <div class="max-w-none">
        {{-- 콘텐츠 영역 --}}
        <div class="prose prose-xl max-w-none full-width-content">
            @if($page->content_html)
                {!! $page->content_html !!}
            @else
                {!! app('App\Services\Ahhob\PageService')->convertMarkdownToHtml($page->content) !!}
            @endif
        </div>
    </div>
</section>

{{-- 통계/특징 섹션 (전체 너비) --}}
<section class="py-20 bg-gray-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">숫자로 보는 성과</h2>
            <p class="text-xl text-gray-300">데이터가 말해주는 우리의 이야기</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            {{-- 통계 카드 1 --}}
            <div class="text-center">
                <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-8 shadow-xl">
                    <div class="text-4xl font-bold mb-2">{{ \App\Models\Ahhob\Post::published()->count() }}+</div>
                    <div class="text-blue-100">Published Posts</div>
                </div>
            </div>

            {{-- 통계 카드 2 --}}
            <div class="text-center">
                <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-8 shadow-xl">
                    <div class="text-4xl font-bold mb-2">{{ \App\Models\Ahhob\Category::count() }}+</div>
                    <div class="text-green-100">Categories</div>
                </div>
            </div>

            {{-- 통계 카드 3 --}}
            <div class="text-center">
                <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-8 shadow-xl">
                    <div class="text-4xl font-bold mb-2">{{ \App\Models\Ahhob\Tag::count() }}+</div>
                    <div class="text-purple-100">Tags</div>
                </div>
            </div>

            {{-- 통계 카드 4 --}}
            <div class="text-center">
                <div class="bg-gradient-to-br from-pink-500 to-pink-600 rounded-2xl p-8 shadow-xl">
                    <div class="text-4xl font-bold mb-2">{{ now()->year - 2020 }}+</div>
                    <div class="text-pink-100">Years Experience</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 파트너/클라이언트 섹션 (전체 너비) --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4">믿고 함께하는 파트너들</h2>
            <p class="text-xl text-gray-600">다양한 분야의 전문가들과 협업하고 있습니다</p>
        </div>

        {{-- 로고 그리드 --}}
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-8 items-center opacity-60">
            @for($i = 1; $i <= 6; $i++)
                <div class="bg-white rounded-lg p-6 shadow-sm hover:shadow-lg transition-shadow">
                    <div class="h-16 bg-gray-200 rounded flex items-center justify-center">
                        <span class="text-gray-400 font-semibold">Logo {{ $i }}</span>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</section>

{{-- CTA 섹션 (전체 너비) --}}
<section class="py-20 bg-gradient-to-r from-indigo-600 to-purple-600">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-4xl font-bold text-white mb-8">
            함께 시작해보세요
        </h2>
        <p class="text-xl text-indigo-100 mb-12 leading-relaxed">
            더 나은 미래를 위한 여정에 동참하실 준비가 되셨나요?
            지금 시작하면 특별한 혜택을 받으실 수 있습니다.
        </p>

        <div class="flex flex-col sm:flex-row gap-6 justify-center">
            @if(App\Models\Ahhob\Page::where('slug', 'contact')->published()->exists())
                <a href="{{ route('page.show', 'contact') }}"
                   class="inline-flex items-center justify-center px-8 py-4 border border-transparent text-lg font-medium rounded-xl text-indigo-600 bg-white hover:bg-indigo-50 transition-all duration-300 transform hover:scale-105 shadow-lg">
                    지금 시작하기
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            @endif

            <a href="{{ route('home') }}"
               class="inline-flex items-center justify-center px-8 py-4 border-2 border-white text-lg font-medium rounded-xl text-white hover:bg-white hover:text-indigo-600 transition-all duration-300 transform hover:scale-105">
                더 알아보기
            </a>
        </div>
    </div>
</section>

{{-- 전체 너비 콘텐츠 스타일 --}}
<style>
.full-width-content {
    padding: 0;
}

.full-width-content > * {
    max-width: 65ch;
    margin-left: auto;
    margin-right: auto;
    padding-left: 1rem;
    padding-right: 1rem;
}

.full-width-content > .full-width,
.full-width-content > .w-full,
.full-width-content > figure,
.full-width-content > .image-full,
.full-width-content > blockquote.full-width {
    max-width: none;
    width: 100vw;
    margin-left: 50%;
    transform: translateX(-50%);
    padding-left: 0;
    padding-right: 0;
}

.full-width-content img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

.full-width-content blockquote {
    border-left: 4px solid #6366f1;
    background: linear-gradient(135deg, #f8faff 0%, #f1f5ff 100%);
    padding: 2rem;
    margin: 2rem 0;
    border-radius: 0.75rem;
    font-style: italic;
    position: relative;
}

.full-width-content blockquote::before {
    content: '"';
    font-size: 4rem;
    color: #6366f1;
    position: absolute;
    top: -1rem;
    left: 1rem;
    font-family: serif;
    line-height: 1;
    opacity: 0.3;
}

.full-width-content h2 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-top: 3rem;
    margin-bottom: 1.5rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-align: center;
}

.full-width-content h3 {
    font-size: 1.875rem;
    font-weight: 600;
    margin-top: 2rem;
    margin-bottom: 1rem;
    color: #374151;
}

.full-width-content p {
    font-size: 1.125rem;
    line-height: 1.8;
    margin-bottom: 1.5rem;
    color: #4b5563;
}

/* 부드러운 스크롤 */
html {
    scroll-behavior: smooth;
}

/* 애니메이션 */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out;
}

/* 뷰포트에 들어올 때 애니메이션 실행 */
.fade-in-on-scroll {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.6s ease-out;
}

.fade-in-on-scroll.in-view {
    opacity: 1;
    transform: translateY(0);
}
</style>

{{-- 스크롤 애니메이션 JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 부드러운 앵커 스크롤
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // 스크롤 시 요소 페이드인 애니메이션
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
            }
        });
    }, observerOptions);

    // 애니메이션을 적용할 요소들 관찰
    document.querySelectorAll('.fade-in-on-scroll').forEach(el => {
        observer.observe(el);
    });

    // 통계 카드들에 애니메이션 클래스 추가
    document.querySelectorAll('section:nth-of-type(3) .grid > div').forEach(el => {
        el.classList.add('fade-in-on-scroll');
    });
});
</script>

{{-- 구조화된 데이터 --}}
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
    },
    "mainEntity": {
        "@type": "Article",
        "headline": "{{ $page->title }}",
        "description": "{{ $page->getSeoDescription() }}",
        "image": @if($page->featured_image)"{{ asset('storage/' . $page->featured_image) }}"@else null @endif
    }
}
</script>
@endsection
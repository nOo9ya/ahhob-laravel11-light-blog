@extends('blog.themes.default.layouts.app')

@section('title', $seoData['title'])
@section('meta-description', $seoData['description'])

@push('meta')
<!-- SEO Meta Tags -->
<meta property="og:title" content="{{ $seoData['title'] }}">
<meta property="og:description" content="{{ $seoData['description'] }}">
<meta property="og:type" content="{{ $seoData['type'] }}">
<meta property="og:url" content="{{ $seoData['url'] }}">
@if($seoData['image'])
<meta property="og:image" content="{{ $seoData['image'] }}">
@endif

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seoData['title'] }}">
<meta name="twitter:description" content="{{ $seoData['description'] }}">
@if($seoData['image'])
<meta name="twitter:image" content="{{ $seoData['image'] }}">
@endif

<!-- JSON-LD Structured Data -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "{{ $seoData['title'] }}",
  "description": "{{ $seoData['description'] }}",
  "url": "{{ $seoData['url'] }}",
  "author": {
    "@type": "Organization",
    "name": "{{ $seoData['author'] }}"
  },
  "datePublished": "{{ $seoData['published_time'] }}",
  "dateModified": "{{ $seoData['modified_time'] }}"
}
</script>
@endpush

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- 헤더 영역 -->
    <div class="bg-white shadow-sm">
        <div class="max-w-4xl mx-auto px-6 py-8">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    {{ $page->title }}
                </h1>

                @if($page->meta_description)
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        {{ $page->meta_description }}
                    </p>
                @endif

                <!-- 페이지 메타 정보 -->
                <div class="mt-6 flex items-center justify-center space-x-4 text-sm text-gray-500">
                    @if($page->is_featured)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            특별 페이지
                        </span>
                    @endif

                    <span>최종 수정: {{ $page->updated_at?->format('Y년 m월 d일') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 메인 콘텐츠 영역 -->
    <div class="max-w-4xl mx-auto px-6 py-12">
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="px-8 py-10">
                <!-- 페이지 콘텐츠 -->
                <div class="prose prose-lg max-w-none">
                    {!! $page->content_html !!}
                </div>

                <!-- 페이지 푸터 -->
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-500">
                            페이지 작성일: {{ $page->created_at?->format('Y년 m월 d일') }}
                        </div>

                        <!-- 소셜 공유 버튼 -->
                        <div class="flex items-center space-x-3">
                            <span class="text-sm text-gray-500 mr-2">공유하기:</span>

                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($seoData['url']) }}"
                               target="_blank"
                               class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                Facebook
                            </a>

                            <a href="https://twitter.com/intent/tweet?url={{ urlencode($seoData['url']) }}&text={{ urlencode($seoData['title']) }}"
                               target="_blank"
                               class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                                Twitter
                            </a>

                            <button onclick="copyToClipboard('{{ $seoData['url'] }}')"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                                링크 복사
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 관련 페이지 또는 네비게이션 -->
        @if(isset($relatedPages) && $relatedPages->count() > 0)
            <div class="mt-12">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">관련 페이지</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($relatedPages as $relatedPage)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200">
                            <div class="p-6">
                                <h4 class="text-lg font-medium text-gray-900 mb-2">
                                    <a href="{{ $relatedPage->url }}" class="hover:text-blue-600 transition-colors duration-200">
                                        {{ $relatedPage->title }}
                                    </a>
                                </h4>
                                <p class="text-gray-600 text-sm">
                                    {{ $relatedPage->excerpt }}
                                </p>
                                <div class="mt-4">
                                    <a href="{{ $relatedPage->url }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        자세히 보기 →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
// 링크 복사 기능
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // 임시 알림 표시
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-md shadow-lg z-50';
        notification.textContent = '링크가 복사되었습니다!';
        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }).catch(function(err) {
        console.error('링크 복사 실패:', err);
        alert('링크 복사에 실패했습니다.');
    });
}

// 부드러운 스크롤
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
</script>
@endpush

@push('styles')
<style>
/* 추가 Prose 스타일링 */
.prose {
    color: #374151;
}

.prose h1,
.prose h2,
.prose h3,
.prose h4,
.prose h5,
.prose h6 {
    color: #111827;
    font-weight: 600;
}

.prose h1 { font-size: 2.25rem; }
.prose h2 { font-size: 1.875rem; }
.prose h3 { font-size: 1.5rem; }
.prose h4 { font-size: 1.25rem; }

.prose a {
    color: #2563eb;
    text-decoration: none;
}

.prose a:hover {
    color: #1d4ed8;
    text-decoration: underline;
}

.prose code {
    background-color: #f3f4f6;
    color: #db2777;
    padding: 0.125rem 0.25rem;
    border-radius: 0.25rem;
    font-weight: 500;
}

.prose pre {
    background-color: #1f2937;
    color: #f9fafb;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
}

.prose pre code {
    background: none;
    color: inherit;
    padding: 0;
}

.prose blockquote {
    border-left: 4px solid #3b82f6;
    padding-left: 1rem;
    font-style: italic;
    color: #6b7280;
}

.prose img {
    border-radius: 0.5rem;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

.prose table {
    border-collapse: collapse;
    width: 100%;
}

.prose th,
.prose td {
    border: 1px solid #d1d5db;
    padding: 0.75rem;
    text-align: left;
}

.prose th {
    background-color: #f9fafb;
    font-weight: 600;
}
</style>
@endpush
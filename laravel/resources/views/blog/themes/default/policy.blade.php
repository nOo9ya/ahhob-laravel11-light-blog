@extends('blog.themes.default.layouts.app')

@section('title', $page->getSeoTitle())

@section('meta')
    <meta name="description" content="{{ $page->getSeoDescription() }}">
    <meta name="robots" content="index, follow">

    @foreach($page->getOgTags() as $property => $content)
        <meta property="{{ $property }}" content="{{ $content }}">
    @endforeach

    <link rel="canonical" href="{{ $page->getUrl() }}">
@endsection

@section('content')
<div class="min-h-screen bg-gray-50">
    {{-- 헤더 섹션 --}}
    <section class="bg-white border-b border-gray-200">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="text-center">
                <h1 class="text-4xl font-bold text-gray-900 mb-4">
                    {{ $page->title }}
                </h1>
                <p class="text-lg text-gray-600 mb-4">
                    {{ $page->getSeoDescription() }}
                </p>
                <p class="text-sm text-gray-500">
                    최종 업데이트: {{ $page->updated_at->format('Y년 m월 d일') }}
                </p>
            </div>
        </div>
    </section>

    {{-- 목차 섹션 --}}
    <section class="py-8 bg-blue-50 border-b border-blue-100">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">목차 (Table of Contents)</h2>
                <nav class="space-y-2">
                    <a href="#section-1" class="block text-blue-600 hover:text-blue-800 transition-colors">
                        1. 개인정보의 처리목적
                    </a>
                    <a href="#section-2" class="block text-blue-600 hover:text-blue-800 transition-colors">
                        2. 처리하는 개인정보의 항목
                    </a>
                    <a href="#section-3" class="block text-blue-600 hover:text-blue-800 transition-colors">
                        3. 개인정보의 처리 및 보유기간
                    </a>
                    <a href="#section-4" class="block text-blue-600 hover:text-blue-800 transition-colors">
                        4. 개인정보의 제3자 제공
                    </a>
                    <a href="#section-5" class="block text-blue-600 hover:text-blue-800 transition-colors">
                        5. 개인정보처리의 위탁
                    </a>
                    <a href="#section-6" class="block text-blue-600 hover:text-blue-800 transition-colors">
                        6. 정보주체의 권리·의무
                    </a>
                    <a href="#section-7" class="block text-blue-600 hover:text-blue-800 transition-colors">
                        7. 개인정보의 파기
                    </a>
                    <a href="#section-8" class="block text-blue-600 hover:text-blue-800 transition-colors">
                        8. 개인정보 보호책임자
                    </a>
                </nav>
            </div>
        </div>
    </section>

    {{-- 메인 콘텐츠 --}}
    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <article class="bg-white rounded-lg shadow-sm overflow-hidden">
                <div class="p-8 md:p-12">
                    {{-- 페이지 콘텐츠 --}}
                    <div class="prose prose-lg max-w-none policy-content">
                        @if($page->content_html)
                            {!! $page->content_html !!}
                        @else
                            {!! app('App\Services\Ahhob\PageService')->convertMarkdownToHtml($page->content) !!}
                        @endif
                    </div>

                    {{-- 기본 정책 내용 (콘텐츠가 비어있을 경우) --}}
                    @if(empty(trim($page->content)))
                        <div class="prose prose-lg max-w-none">
                            <section id="section-1" class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b-2 border-blue-200 pb-2">
                                    1. 개인정보의 처리목적
                                </h2>
                                <p class="text-gray-700 leading-relaxed">
                                    본 웹사이트는 다음과 같은 목적을 위해 개인정보를 처리합니다:
                                </p>
                                <ul class="list-disc list-inside text-gray-700 mt-4 space-y-2">
                                    <li>웹사이트 서비스 제공 및 운영</li>
                                    <li>사용자 문의 및 고객 지원</li>
                                    <li>서비스 개선을 위한 통계 분석</li>
                                    <li>법적 의무 이행</li>
                                </ul>
                            </section>

                            <section id="section-2" class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b-2 border-blue-200 pb-2">
                                    2. 처리하는 개인정보의 항목
                                </h2>
                                <div class="bg-gray-50 rounded-lg p-6">
                                    <h3 class="font-semibold text-gray-900 mb-3">수집하는 개인정보</h3>
                                    <ul class="list-disc list-inside text-gray-700 space-y-1">
                                        <li>이름, 이메일 주소 (연락처 폼 작성 시)</li>
                                        <li>IP 주소, 접속 로그 (자동 수집)</li>
                                        <li>쿠키 및 브라우저 정보</li>
                                    </ul>
                                </div>
                            </section>

                            <section id="section-3" class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b-2 border-blue-200 pb-2">
                                    3. 개인정보의 처리 및 보유기간
                                </h2>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full border border-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-900 border-b">항목</th>
                                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-900 border-b">보유기간</th>
                                                <th class="px-4 py-3 text-left text-sm font-medium text-gray-900 border-b">근거</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                            <tr>
                                                <td class="px-4 py-3 text-sm text-gray-700">연락처 정보</td>
                                                <td class="px-4 py-3 text-sm text-gray-700">3년</td>
                                                <td class="px-4 py-3 text-sm text-gray-700">고객 지원 목적</td>
                                            </tr>
                                            <tr>
                                                <td class="px-4 py-3 text-sm text-gray-700">접속 로그</td>
                                                <td class="px-4 py-3 text-sm text-gray-700">1년</td>
                                                <td class="px-4 py-3 text-sm text-gray-700">서비스 개선</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </section>

                            <section id="section-4" class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b-2 border-blue-200 pb-2">
                                    4. 개인정보의 제3자 제공
                                </h2>
                                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                                    <p class="text-gray-700">
                                        본 웹사이트는 원칙적으로 개인정보를 제3자에게 제공하지 않습니다.
                                        다만, 법령에 의한 요구가 있는 경우에는 관계 법령에 따라 제공할 수 있습니다.
                                    </p>
                                </div>
                            </section>

                            <section id="section-5" class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b-2 border-blue-200 pb-2">
                                    5. 개인정보처리의 위탁
                                </h2>
                                <p class="text-gray-700">
                                    현재 개인정보 처리를 위탁하는 업무는 없습니다.
                                    향후 위탁이 필요한 경우 개인정보보호법에 따라 위탁계약 체결 및 관리·감독을 실시하겠습니다.
                                </p>
                            </section>

                            <section id="section-6" class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b-2 border-blue-200 pb-2">
                                    6. 정보주체의 권리·의무
                                </h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="bg-blue-50 rounded-lg p-6">
                                        <h3 class="font-semibold text-gray-900 mb-3">정보주체의 권리</h3>
                                        <ul class="list-disc list-inside text-gray-700 space-y-1 text-sm">
                                            <li>개인정보 처리현황 통지 요구</li>
                                            <li>개인정보 열람 요구</li>
                                            <li>개인정보 정정·삭제 요구</li>
                                            <li>개인정보 처리정지 요구</li>
                                        </ul>
                                    </div>
                                    <div class="bg-green-50 rounded-lg p-6">
                                        <h3 class="font-semibold text-gray-900 mb-3">권리 행사 방법</h3>
                                        <p class="text-gray-700 text-sm">
                                            아래 연락처로 서면, 전화, 이메일 등을 통해 권리를 행사하실 수 있습니다.
                                        </p>
                                        <div class="mt-3 text-sm text-gray-600">
                                            <p>이메일: privacy@example.com</p>
                                            <p>처리기간: 지체없이 처리</p>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            <section id="section-7" class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b-2 border-blue-200 pb-2">
                                    7. 개인정보의 파기
                                </h2>
                                <div class="space-y-4">
                                    <div>
                                        <h3 class="font-semibold text-gray-900 mb-2">파기절차</h3>
                                        <p class="text-gray-700">
                                            개인정보는 목적 달성 후 지체없이 파기됩니다.
                                            파기 시에는 복구 불가능한 방법으로 완전 삭제합니다.
                                        </p>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-900 mb-2">파기방법</h3>
                                        <ul class="list-disc list-inside text-gray-700 space-y-1">
                                            <li>전자파일: 복구 불가능한 방법으로 영구삭제</li>
                                            <li>종이문서: 분쇄 또는 소각</li>
                                        </ul>
                                    </div>
                                </div>
                            </section>

                            <section id="section-8" class="mb-8">
                                <h2 class="text-2xl font-bold text-gray-900 mb-4 border-b-2 border-blue-200 pb-2">
                                    8. 개인정보 보호책임자
                                </h2>
                                <div class="bg-gray-50 rounded-lg p-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <h3 class="font-semibold text-gray-900 mb-3">개인정보 보호책임자</h3>
                                            <div class="text-gray-700 space-y-1">
                                                <p>성명: 홍길동</p>
                                                <p>직책: 관리자</p>
                                                <p>이메일: privacy@example.com</p>
                                            </div>
                                        </div>
                                        <div>
                                            <h3 class="font-semibold text-gray-900 mb-3">개인정보 보호 담당부서</h3>
                                            <div class="text-gray-700 space-y-1">
                                                <p>부서명: 운영팀</p>
                                                <p>담당자: 홍길동</p>
                                                <p>이메일: support@example.com</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>

                            {{-- 정책 변경 안내 --}}
                            <section class="mt-12 p-6 bg-blue-50 rounded-lg">
                                <h3 class="font-semibold text-gray-900 mb-3">개인정보처리방침 변경</h3>
                                <p class="text-gray-700 text-sm">
                                    본 개인정보처리방침은 시행일로부터 적용되며, 법령 및 방침에 따른 변경내용의 추가, 삭제 및 정정이 있는 경우에는 변경사항의 시행 7일 전부터 공지사항을 통하여 고지할 것입니다.
                                </p>
                                <div class="mt-4 text-sm text-gray-600">
                                    <p><strong>시행일자:</strong> {{ now()->format('Y년 m월 d일') }}</p>
                                </div>
                            </section>
                        </div>
                    @endif
                </div>
            </article>

            {{-- 관련 링크 --}}
            <div class="mt-8 bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">관련 페이지</h3>
                <div class="flex flex-wrap gap-4">
                    @if(App\Models\Ahhob\Page::where('slug', 'terms')->published()->exists())
                        <a href="{{ route('page.show', 'terms') }}"
                           class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 rounded-lg hover:bg-blue-200 transition-colors">
                            이용약관
                        </a>
                    @endif

                    @if(App\Models\Ahhob\Page::where('slug', 'contact')->published()->exists())
                        <a href="{{ route('page.show', 'contact') }}"
                           class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 rounded-lg hover:bg-green-200 transition-colors">
                            문의하기
                        </a>
                    @endif

                    <a href="{{ route('home') }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-800 rounded-lg hover:bg-gray-200 transition-colors">
                        홈으로 돌아가기
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

{{-- 스크롤 스파이 JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 스크롤 시 목차 하이라이트
    const sections = document.querySelectorAll('section[id^="section-"]');
    const navLinks = document.querySelectorAll('nav a[href^="#section-"]');

    function highlightNavigation() {
        let current = '';
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            if (pageYOffset >= sectionTop - 60) {
                current = section.getAttribute('id');
            }
        });

        navLinks.forEach(link => {
            link.classList.remove('text-blue-800', 'font-semibold');
            link.classList.add('text-blue-600');
            if (link.getAttribute('href') === '#' + current) {
                link.classList.remove('text-blue-600');
                link.classList.add('text-blue-800', 'font-semibold');
            }
        });
    }

    window.addEventListener('scroll', highlightNavigation);

    // 부드러운 스크롤
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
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
    "mainEntity": {
        "@type": "Article",
        "headline": "{{ $page->title }}",
        "author": {
            "@type": "Organization",
            "name": "{{ config('app.name') }}"
        },
        "publisher": {
            "@type": "Organization",
            "name": "{{ config('app.name') }}"
        }
    }
}
</script>

{{-- 정책 페이지 전용 스타일 --}}
<style>
.policy-content h2 {
    @apply text-2xl font-bold text-gray-900 mb-4 border-b-2 border-blue-200 pb-2;
}

.policy-content h3 {
    @apply text-lg font-semibold text-gray-900 mb-3;
}

.policy-content p {
    @apply text-gray-700 leading-relaxed mb-4;
}

.policy-content ul {
    @apply list-disc list-inside text-gray-700 space-y-1 mb-4;
}

.policy-content table {
    @apply w-full border border-gray-200 mb-6;
}

.policy-content th {
    @apply px-4 py-3 text-left text-sm font-medium text-gray-900 border-b bg-gray-50;
}

.policy-content td {
    @apply px-4 py-3 text-sm text-gray-700 border-b;
}
</style>
@endsection
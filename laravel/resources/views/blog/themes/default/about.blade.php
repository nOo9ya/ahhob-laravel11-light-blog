@extends('blog.themes.default.layouts.app')

@section('title', 'About - PersonalBlog')
@section('meta_description', '개인 블로그 소개 - 금융, 부동산, IT, 과학 분야의 정보와 인사이트를 공유합니다.')

@section('content')
<div class="min-h-screen bg-white">
    {{-- 헤로 섹션 --}}
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center">
                <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-6">
                    <span class="text-3xl font-bold">P</span>
                </div>
                <h1 class="text-4xl md:text-5xl font-bold mb-4">About PersonalBlog</h1>
                <p class="text-xl md:text-2xl opacity-90 leading-relaxed">
                    금융, 부동산, IT, 과학 분야의<br>
                    실용적인 정보와 인사이트를 공유합니다
                </p>
            </div>
        </div>
    </div>

    {{-- 메인 콘텐츠 --}}
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

        {{-- 블로그 소개 --}}
        <section class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">블로그 소개</h2>

            <div class="prose prose-lg max-w-none">
                <p class="text-gray-600 leading-relaxed mb-6">
                    PersonalBlog는 개인의 경험과 연구를 바탕으로 유용한 정보를 공유하는 공간입니다.
                    복잡한 금융 상품부터 최신 기술 동향까지, 실생활에 도움이 되는 콘텐츠를
                    쉽고 명확하게 전달하고자 합니다.
                </p>

                <p class="text-gray-600 leading-relaxed mb-6">
                    빠르게 변화하는 현대 사회에서 올바른 정보와 판단은 매우 중요합니다.
                    이 블로그는 독자들이 더 나은 결정을 내릴 수 있도록 돕는 것을 목표로 하며,
                    객관적이고 검증된 정보만을 제공하려 노력합니다.
                </p>
            </div>
        </section>

        {{-- 카테고리 소개 --}}
        <section class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-12 text-center">주요 카테고리</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- 금융 --}}
                <div class="bg-blue-50 rounded-lg p-6 border border-blue-100">
                    <div class="flex items-center mb-4">
                        <span class="text-4xl mr-4">💰</span>
                        <h3 class="text-xl font-semibold text-blue-900">금융</h3>
                    </div>
                    <p class="text-blue-800 leading-relaxed">
                        개인재테크, 투자 정보, 금융상품 분석, 시장 동향 등을 다룹니다.
                        실제 경험을 바탕으로 한 투자 전략과 금융 상품 리뷰를 제공합니다.
                    </p>
                    <ul class="mt-4 text-sm text-blue-700 space-y-1">
                        <li>• 개인재테크 전략</li>
                        <li>• 투자 정보 및 분석</li>
                        <li>• 금융상품 리뷰</li>
                        <li>• 시장 동향 분석</li>
                    </ul>
                </div>

                {{-- 부동산 --}}
                <div class="bg-orange-50 rounded-lg p-6 border border-orange-100">
                    <div class="flex items-center mb-4">
                        <span class="text-4xl mr-4">🏠</span>
                        <h3 class="text-xl font-semibold text-orange-900">부동산</h3>
                    </div>
                    <p class="text-orange-800 leading-relaxed">
                        주택시장 분석, 부동산 투자, 정책 변화 등을 다룹니다.
                        데이터 기반의 시장 분석과 투자 인사이트를 제공합니다.
                    </p>
                    <ul class="mt-4 text-sm text-orange-700 space-y-1">
                        <li>• 주택시장 동향</li>
                        <li>• 상업부동산 분석</li>
                        <li>• 부동산투자 가이드</li>
                        <li>• 정책 및 규제 변화</li>
                    </ul>
                </div>

                {{-- IT --}}
                <div class="bg-purple-50 rounded-lg p-6 border border-purple-100">
                    <div class="flex items-center mb-4">
                        <span class="text-4xl mr-4">💻</span>
                        <h3 class="text-xl font-semibold text-purple-900">IT</h3>
                    </div>
                    <p class="text-purple-800 leading-relaxed">
                        인공지능, 양자컴퓨팅, 소프트웨어 개발 등 IT 기술 동향을 다룹니다.
                        최신 기술의 이해와 실무 적용 방안을 제공합니다.
                    </p>
                    <ul class="mt-4 text-sm text-purple-700 space-y-1">
                        <li>• 인공지능 기술 동향</li>
                        <li>• 양자컴퓨팅 발전</li>
                        <li>• 소프트웨어 개발</li>
                        <li>• 클라우드 및 인프라</li>
                    </ul>
                </div>

                {{-- 과학 --}}
                <div class="bg-green-50 rounded-lg p-6 border border-green-100">
                    <div class="flex items-center mb-4">
                        <span class="text-4xl mr-4">🔬</span>
                        <h3 class="text-xl font-semibold text-green-900">과학</h3>
                    </div>
                    <p class="text-green-800 leading-relaxed">
                        기초과학, 응용과학, 연구 동향, 기술 혁신 등을 다룹니다.
                        복잡한 과학 개념을 쉽게 설명하고 실생활 연관성을 제시합니다.
                    </p>
                    <ul class="mt-4 text-sm text-green-700 space-y-1">
                        <li>• 기초과학 연구</li>
                        <li>• 응용과학 기술</li>
                        <li>• 최신 연구 동향</li>
                        <li>• 과학기술 혁신</li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- 블로그 철학 --}}
        <section class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">블로그 철학</h2>

            <div class="bg-gray-50 rounded-lg p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">정확성</h3>
                        <p class="text-gray-600">
                            검증된 정보만을 제공하며, 출처와 근거를 명확히 제시합니다.
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">실용성</h3>
                        <p class="text-gray-600">
                            이론보다는 실생활에 적용 가능한 실용적인 정보를 우선합니다.
                        </p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">지속성</h3>
                        <p class="text-gray-600">
                            꾸준한 업데이트를 통해 최신 정보를 유지하고 개선합니다.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 면책 조항 --}}
        <section class="mb-16">
            <h2 class="text-3xl font-bold text-gray-900 mb-8 text-center">면책 조항</h2>

            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6">
                <div class="flex items-start">
                    <svg class="w-6 h-6 text-yellow-600 mr-3 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                    </svg>
                    <div class="text-yellow-800">
                        <p class="font-semibold mb-2">중요 안내사항</p>
                        <p class="leading-relaxed">
                            이 블로그의 모든 콘텐츠는 정보 제공을 목적으로 하며,
                            투자 권유나 전문적인 조언이 아닙니다.
                            투자 및 중요한 결정을 내리기 전에는 반드시 전문가와 상담하시기 바랍니다.
                            본 블로그의 정보로 인한 손실에 대해서는 책임지지 않습니다.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- CTA 섹션 --}}
        <section class="text-center">
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg p-8 text-white">
                <h2 class="text-2xl font-bold mb-4">함께 성장해요!</h2>
                <p class="text-lg mb-6 opacity-90">
                    새로운 글과 인사이트를 놓치지 마세요
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/contact"
                       class="bg-white text-blue-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors duration-200">
                        문의하기
                    </a>
                    <a href="/rss"
                       class="border border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:bg-opacity-10 transition-colors duration-200">
                        RSS 구독
                    </a>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection
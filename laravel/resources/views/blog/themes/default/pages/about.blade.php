@extends('blog.themes.default.pages.default')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- 헤더 영역 -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white">
        <div class="max-w-4xl mx-auto px-6 py-16">
            <div class="text-center">
                <h1 class="text-5xl font-bold mb-6">
                    {{ $page->title }}
                </h1>

                @if($page->meta_description)
                    <p class="text-xl text-blue-100 max-w-2xl mx-auto leading-relaxed">
                        {{ $page->meta_description }}
                    </p>
                @endif

                <!-- 회사 설립 연도 (있는 경우) -->
                @if(isset($company_stats['established_year']))
                    <div class="mt-8">
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-white bg-opacity-20 text-white">
                            {{ $company_stats['established_year'] }}년 설립
                        </span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- 메인 콘텐츠 영역 -->
    <div class="max-w-4xl mx-auto px-6 py-12">
        <!-- 통계 섹션 -->
        @if(isset($company_stats))
            <div class="mb-16">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="text-3xl font-bold text-blue-600 mb-2">
                                {{ number_format($company_stats['total_posts']) }}
                            </div>
                            <div class="text-gray-600">게시된 포스트</div>
                        </div>
                    </div>

                    <div class="text-center">
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="text-3xl font-bold text-purple-600 mb-2">
                                {{ number_format($company_stats['total_categories']) }}
                            </div>
                            <div class="text-gray-600">카테고리</div>
                        </div>
                    </div>

                    <div class="text-center">
                        <div class="bg-white rounded-lg shadow-sm p-6">
                            <div class="text-3xl font-bold text-green-600 mb-2">
                                {{ number_format($company_stats['total_pages']) }}
                            </div>
                            <div class="text-gray-600">정적 페이지</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- 소개 콘텐츠 -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-12">
            <div class="px-8 py-10">
                <div class="prose prose-lg max-w-none">
                    {!! $page->content_html !!}
                </div>
            </div>
        </div>

        <!-- 팀 멤버 섹션 -->
        @if(isset($team_members) && count($team_members) > 0)
            <div class="mb-16">
                <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">팀 소개</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($team_members as $member)
                        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                            @if(isset($member['photo']))
                                <div class="h-48 bg-gray-200">
                                    <img src="{{ $member['photo'] }}"
                                         alt="{{ $member['name'] }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @endif

                            <div class="p-6">
                                <h3 class="text-lg font-semibold text-gray-900 mb-1">
                                    {{ $member['name'] }}
                                </h3>

                                @if(isset($member['position']))
                                    <p class="text-blue-600 text-sm font-medium mb-3">
                                        {{ $member['position'] }}
                                    </p>
                                @endif

                                @if(isset($member['bio']))
                                    <p class="text-gray-600 text-sm">
                                        {{ $member['bio'] }}
                                    </p>
                                @endif

                                @if(isset($member['social']))
                                    <div class="mt-4 flex space-x-3">
                                        @if(isset($member['social']['twitter']))
                                            <a href="{{ $member['social']['twitter'] }}" target="_blank" class="text-gray-400 hover:text-blue-500">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                                </svg>
                                            </a>
                                        @endif

                                        @if(isset($member['social']['linkedin']))
                                            <a href="{{ $member['social']['linkedin'] }}" target="_blank" class="text-gray-400 hover:text-blue-700">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                                </svg>
                                            </a>
                                        @endif

                                        @if(isset($member['social']['github']))
                                            <a href="{{ $member['social']['github'] }}" target="_blank" class="text-gray-400 hover:text-gray-600">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- 회사 가치/비전 섹션 -->
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg p-8 mb-12">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-gray-900 mb-8">우리의 가치</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">혁신</h3>
                        <p class="text-gray-600">끊임없는 혁신을 통해 더 나은 서비스를 제공합니다.</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">열정</h3>
                        <p class="text-gray-600">우리가 하는 모든 일에 열정을 가지고 임합니다.</p>
                    </div>

                    <div class="text-center">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">협력</h3>
                        <p class="text-gray-600">팀워크를 바탕으로 함께 성장해나갑니다.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 연락 정보 섹션 -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <div class="px-8 py-10">
                <div class="text-center">
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">함께 일해요</h2>
                    <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                        더 자세한 정보가 필요하거나 협업에 관심이 있으시다면 언제든지 연락주세요.
                    </p>

                    <div class="flex justify-center space-x-4">
                        <a href="{{ route('page.show', 'contact') }}"
                           class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition-colors duration-200">
                            연락하기
                            <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </a>

                        <a href="/posts"
                           class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-200">
                            블로그 보기
                            <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
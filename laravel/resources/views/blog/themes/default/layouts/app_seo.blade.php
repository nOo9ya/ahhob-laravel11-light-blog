<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- 기본 SEO 메타태그 --}}
    <title>@yield("title", config("app.name", "Ahhob Blog"))</title>
    <meta name="description" content="@yield("meta_description", "Ahhob 블로그 - 개발과 기술에 대한 이야기")">
    <meta name="keywords" content="@yield("meta_keywords", "Laravel, PHP, 웹개발, 프로그래밍, 기술블로그")">
    <meta name="author" content="@yield("meta_author", config("app.name"))">
    <meta name="robots" content="@yield("meta_robots", "index, follow")">

    {{-- 캐노니컬 URL --}}
    <link rel="canonical" href="@yield("canonical_url", request()->url())">

    {{-- Open Graph 메타태그 (페이스북, 링크드인 등) --}}
    <meta property="og:type" content="@yield("og_type", "website")">
    <meta property="og:title" content="@yield("og_title", "@yield("title", config("app.name", "Ahhob Blog"))")">
    <meta property="og:description" content="@yield("og_description", "@yield("meta_description", "Ahhob 블로그 - 개발과 기술에 대한 이야기")")">
    <meta property="og:url" content="@yield("og_url", request()->url())">
    <meta property="og:site_name" content="{{ config("app.name", "Ahhob Blog") }}">
    <meta property="og:locale" content="ko_KR">
    @hasSection("og_image")
        <meta property="og:image" content="@yield("og_image")">
        <meta property="og:image:alt" content="@yield("og_image_alt", "@yield("title")")">
        <meta property="og:image:width" content="@yield("og_image_width", "1200")">
        <meta property="og:image:height" content="@yield("og_image_height", "630")">
    @else
        <meta property="og:image" content="{{ asset("images/default-og-image.jpg") }}">
        <meta property="og:image:alt" content="{{ config("app.name") }} 기본 이미지">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
    @endif

    {{-- Twitter Card 메타태그 --}}
    <meta name="twitter:card" content="@yield("twitter_card", "summary_large_image")">
    <meta name="twitter:title" content="@yield("twitter_title", "@yield("title", config("app.name", "Ahhob Blog"))")">
    <meta name="twitter:description" content="@yield("twitter_description", "@yield("meta_description", "Ahhob 블로그 - 개발과 기술에 대한 이야기")")">
    @hasSection("twitter_image")
        <meta name="twitter:image" content="@yield("twitter_image")">
    @else
        <meta name="twitter:image" content="{{ asset("images/default-twitter-image.jpg") }}">
    @endif
    @hasSection("twitter_site")
        <meta name="twitter:site" content="@yield("twitter_site")">
    @endif
    @hasSection("twitter_creator")
        <meta name="twitter:creator" content="@yield("twitter_creator")">
    @endif

    {{-- 구조화된 데이터 (JSON-LD) --}}
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "@yield("schema_type", "WebSite")",
        "name": "{{ config("app.name", "Ahhob Blog") }}",
        "description": "@yield("meta_description", "Ahhob 블로그 - 개발과 기술에 대한 이야기")",
        "url": "{{ config("app.url") }}",
        "potentialAction": {
            "@type": "SearchAction",
            "target": "{{ route("blog.search") }}?q={search_term_string}",
            "query-input": "required name=search_term_string"
        }
        @yield("additional_schema")
    }
    </script>

    {{-- 추가적인 메타태그 섹션 --}}
    @yield("meta")

    {{-- 파비콘 및 아이콘 --}}
    <link rel="icon" type="image/x-icon" href="{{ asset("favicon.ico") }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset("images/favicon-32x32.png") }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset("images/favicon-16x16.png") }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset("images/apple-touch-icon.png") }}">
    <link rel="manifest" href="{{ asset("site.webmanifest") }}">

    {{-- RSS 피드 --}}
    <link rel="alternate" type="application/rss+xml" title="{{ config("app.name") }} RSS Feed" href="{{ route("blog.rss") }}">

    {{-- DNS Prefetch --}}
    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">

    {{-- 폰트 로딩 --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    {{-- Vite 에셋 --}}
    @vite(["resources/css/app.css", "resources/js/app.js"])

    <style>
        :root {
            --primary-color: #3B82F6;
            --secondary-color: #6B7280;
            --accent-color: #10B981;
        }
    </style>
</head>

<body class="h-full bg-gray-50 transition-colors duration-200">
    <div id="app" class="min-h-full flex flex-col">
        {{-- 네비게이션 헤더 --}}
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center">
                        <a href="{{ route("blog.home") }}" class="flex items-center space-x-3">
                            <span class="text-xl font-bold text-gray-900">
                                {{ config("app.name") }}
                            </span>
                        </a>
                    </div>

                    <nav class="hidden md:flex space-x-8">
                        <a href="{{ route("blog.home") }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium">홈</a>
                        <a href="{{ route("blog.posts") }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium">포스트</a>
                        <a href="{{ route("blog.search") }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium">검색</a>
                        <a href="{{ route("blog.about") }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 text-sm font-medium">소개</a>
                    </nav>

                    {{-- 모바일 메뉴 버튼 --}}
                    <div class="md:hidden">
                        <button type="button" class="text-gray-600 hover:text-gray-900 focus:outline-none focus:text-gray-900"
                                onclick="toggleMobileMenu()">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- 모바일 메뉴 --}}
                <div id="mobile-menu" class="md:hidden hidden">
                    <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 border-t border-gray-200 mt-4">
                        <a href="{{ route("blog.home") }}" class="text-gray-600 hover:text-gray-900 block px-3 py-2 text-base font-medium">홈</a>
                        <a href="{{ route("blog.posts") }}" class="text-gray-600 hover:text-gray-900 block px-3 py-2 text-base font-medium">포스트</a>
                        <a href="{{ route("blog.search") }}" class="text-gray-600 hover:text-gray-900 block px-3 py-2 text-base font-medium">검색</a>
                        <a href="{{ route("blog.about") }}" class="text-gray-600 hover:text-gray-900 block px-3 py-2 text-base font-medium">소개</a>
                    </div>
                </div>
            </div>
        </header>

        {{-- 메인 콘텐츠 --}}
        <main class="flex-1">
            @yield("content")
        </main>

        {{-- 푸터 --}}
        <footer class="bg-gray-800 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    {{-- 브랜드 정보 --}}
                    <div>
                        <h3 class="text-lg font-semibold mb-4">{{ config("app.name") }}</h3>
                        <p class="text-gray-400 text-sm">
                            개발과 기술에 대한 이야기를 나누는 블로그입니다.
                        </p>
                    </div>

                    {{-- 빠른 링크 --}}
                    <div>
                        <h3 class="text-lg font-semibold mb-4">빠른 링크</h3>
                        <ul class="space-y-2 text-sm">
                            <li><a href="{{ route("blog.home") }}" class="text-gray-400 hover:text-white">홈</a></li>
                            <li><a href="{{ route("blog.posts") }}" class="text-gray-400 hover:text-white">포스트</a></li>
                            <li><a href="{{ route("blog.search") }}" class="text-gray-400 hover:text-white">검색</a></li>
                            <li><a href="{{ route("blog.about") }}" class="text-gray-400 hover:text-white">소개</a></li>
                        </ul>
                    </div>

                    {{-- RSS 및 소셜 링크 --}}
                    <div>
                        <h3 class="text-lg font-semibold mb-4">구독</h3>
                        <div class="space-y-2">
                            <a href="{{ route("blog.rss") }}"
                               class="inline-flex items-center text-gray-400 hover:text-white text-sm">
                                <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3.429 2.571A8.571 8.571 0 0112 11.143V8.571a6 6 0 00-6-6H3.429zm0 2.857A5.714 5.714 0 018.571 11H6a2.571 2.571 0 00-2.571-2.571V5.428zm0 2.857A2.857 2.857 0 016 11h2.571V8.285z"/>
                                </svg>
                                RSS 피드
                            </a>
                        </div>
                    </div>
                </div>

                <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                    <p class="text-gray-400 text-sm">
                        &copy; {{ date("Y") }} {{ config("app.name") }}. All rights reserved.
                    </p>
                </div>
            </div>
        </footer>
    </div>

    {{-- 모바일 메뉴 토글 스크립트 --}}
    <script>
        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        }

        // 모바일 메뉴 외부 클릭 시 닫기
        document.addEventListener('click', function(event) {
            const mobileMenu = document.getElementById('mobile-menu');
            const menuButton = event.target.closest('button');

            if (!menuButton && !mobileMenu.contains(event.target)) {
                mobileMenu.classList.add('hidden');
            }
        });

        // 창 크기 변경 시 모바일 메뉴 숨기기 (데스크탑 모드로 전환 시)
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 768) {
                document.getElementById('mobile-menu').classList.add('hidden');
            }
        });
    </script>

    {{-- 추가 스크립트 섹션 --}}
    @yield("scripts")
</body>
</html>
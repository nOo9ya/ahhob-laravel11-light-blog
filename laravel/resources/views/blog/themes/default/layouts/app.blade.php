<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield("title", config("app.name", "Ahhob Blog"))</title>
    <meta name="description" content="@yield("meta_description", "Ahhob 블로그 - 개발과 기술에 대한 이야기")">

    <!-- Pretendard 한글 최적화 폰트 (성능 최적화) -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.min.css"
          media="print" onload="this.media='all';">
    <noscript>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.min.css">
    </noscript>

    <!-- 기술 블로그용 코드 폰트 최적화 -->
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=jetbrains-mono:400,500,600,700&display=swap"
          rel="stylesheet" media="print" onload="this.media='all';">
    <noscript>
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&family=jetbrains-mono:400,500,600,700&display=swap" rel="stylesheet">
    </noscript>

    <!-- Alpine.js for interactive components -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    @vite(["resources/css/app.css", "resources/js/app.js"])
    
    <style>
        :root {
            /* 색상 시스템 */
            --primary-color: #3B82F6;
            --secondary-color: #6B7280;
            --accent-color: #10B981;

            /* 개선된 폰트 시스템 */
            --font-family-primary: "Pretendard", -apple-system, BlinkMacSystemFont, system-ui, Roboto, "Helvetica Neue", "Segoe UI", "Apple SD Gothic Neo", "Noto Sans KR", "Malgun Gothic", "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", sans-serif;
            --font-family-secondary: "Inter", "Pretendard", -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
            --font-family-mono: "JetBrains Mono", "SF Mono", Monaco, Inconsolata, "Roboto Mono", "Fira Code", "Droid Sans Mono", "Courier New", monospace;

            /* 전문 기술 블로그를 위한 타이포그래피 */
            --text-base-size: 16px;
            --text-scale-ratio: 1.25;
            --line-height-tight: 1.25;
            --line-height-normal: 1.5;
            --line-height-relaxed: 1.75;

            /* 반응형 타이포그래피 */
            --h1-size: clamp(2rem, 4vw, 3rem);
            --h2-size: clamp(1.5rem, 3vw, 2.25rem);
            --h3-size: clamp(1.25rem, 2.5vw, 1.875rem);
            --h4-size: clamp(1.125rem, 2vw, 1.5rem);
        }

        /* 기본 폰트 및 렌더링 최적화 */
        body {
            font-family: var(--font-family-primary);
            font-size: var(--text-base-size);
            line-height: var(--line-height-normal);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
            font-feature-settings: "kern" 1;
        }

        /* 제목 타이포그래피 최적화 */
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-family-primary);
            font-weight: 700;
            line-height: var(--line-height-tight);
            letter-spacing: -0.025em;
        }

        h1 { font-size: var(--h1-size); }
        h2 { font-size: var(--h2-size); }
        h3 { font-size: var(--h3-size); }
        h4 { font-size: var(--h4-size); }

        /* 코드 및 기술 콘텐츠 타이포그래피 */
        code, pre, .code, .highlight {
            font-family: var(--font-family-mono);
            font-feature-settings: "liga" 0, "calt" 0;
        }

        pre {
            line-height: var(--line-height-normal);
            overflow-x: auto;
            background: #f8fafc;
            border-radius: 0.5rem;
            padding: 1rem;
            border: 1px solid #e2e8f0;
        }

        code:not(pre code) {
            background: #f1f5f9;
            color: #334155;
            padding: 0.125rem 0.25rem;
            border-radius: 0.25rem;
            font-size: 0.875em;
        }

        /* 전문 블로그 색상 유틸리티 */
        .text-primary { color: var(--primary-color); }
        .text-secondary { color: var(--secondary-color); }
        .text-accent { color: var(--accent-color); }

        /* 읽기 최적화 */
        .prose {
            font-family: var(--font-family-primary);
            line-height: var(--line-height-relaxed);
        }

        .prose p {
            margin-bottom: 1.25em;
        }

        /* 기술 콘텐츠를 위한 특수 스타일 */
        .math, .formula {
            font-family: "KaTeX_Math", var(--font-family-mono);
        }

        .technical-term {
            font-weight: 600;
            color: var(--primary-color);
        }

        /* 메가메뉴 스타일 기본 준비 */
        .mega-menu {
            position: absolute;
            top: 100%;
            left: 0;
            min-width: 240px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.2s ease-in-out;
            z-index: 50;
        }

        .mega-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* 접근성을 위한 포커스 스타일 */
        .focus-ring:focus {
            outline: 2px solid var(--primary-color);
            outline-offset: 2px;
        }
    </style>
</head>

<body class="h-full bg-gray-50 transition-colors duration-200" x-data="{ mobileMenuOpen: false }">
    <div id="app" class="min-h-full flex flex-col">
        {{-- 전문 블로그 헤더 네비게이션 포함 --}}
        @include('blog.themes.default.partials.header')

        <main class="flex-1">
            @yield("content")
        </main>

        <footer class="bg-gray-800 text-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                <div class="text-center">
                    <p>&copy; {{ date("Y") }} {{ config("app.name") }}. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>

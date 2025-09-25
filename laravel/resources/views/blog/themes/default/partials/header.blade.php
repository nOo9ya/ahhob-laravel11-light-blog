{{-- 전문 블로그 헤더 네비게이션 --}}
<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50" role="banner">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            {{-- 좌측: 로고 및 메인 메뉴 --}}
            <div class="flex items-center space-x-8">
                {{-- 로고 --}}
                <a href="{{ route('blog.home') }}" class="flex items-center space-x-3 focus-ring rounded-lg p-1">
                    <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">P</span>
                    </div>
                    <div class="hidden sm:block">
                        <span class="text-xl font-bold text-gray-900">PersonalBlog</span>
                        <div class="text-xs text-gray-500 -mt-1">금융 · 부동산 · IT · 과학</div>
                    </div>
                </a>

                {{-- 메인 네비게이션 (데스크톱) --}}
                <nav class="hidden lg:flex space-x-1" role="navigation" aria-label="메인 메뉴">
                    {{-- 금융 메가메뉴 --}}
                    <div class="group relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button
                            class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 rounded-md hover:bg-gray-50 focus-ring transition-colors duration-200"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-haspopup="true">
                            💰 금융
                            <svg class="ml-1 h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.293 7.293L10 12l4.707-4.707z"/>
                            </svg>
                        </button>

                        {{-- 금융 드롭다운 메뉴 --}}
                        <div
                            class="absolute left-0 mt-1 w-80 bg-white shadow-xl rounded-lg border border-gray-200 mega-menu"
                            x-show="open"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform translate-y-[-10px]"
                            x-transition:enter-end="opacity-100 transform translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 transform translate-y-0"
                            x-transition:leave-end="opacity-0 transform translate-y-[-10px]">
                            <div class="p-6">
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-900 mb-3">개인재테크</h3>
                                        <ul class="space-y-2">
                                            <li><a href="/personal-finance" class="text-sm text-gray-600 hover:text-blue-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                💳 개인 자산관리</a></li>
                                            <li><a href="/investment-info" class="text-sm text-gray-600 hover:text-blue-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                📈 투자정보</a></li>
                                            <li><a href="/financial-products" class="text-sm text-gray-600 hover:text-blue-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                🏦 금융상품</a></li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-900 mb-3">시장분석</h3>
                                        <ul class="space-y-2">
                                            <li><a href="/market-analysis" class="text-sm text-gray-600 hover:text-blue-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                📊 경제 동향</a></li>
                                            <li><a href="/trend-reports" class="text-sm text-gray-600 hover:text-blue-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                📈 시장 분석</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    <a href="/finance" class="text-sm font-medium text-blue-600 hover:text-blue-700 focus-ring rounded-md p-1 transition-colors duration-200">
                                        모든 금융 글 보기 →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 부동산 메가메뉴 --}}
                    <div class="group relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button
                            class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-orange-600 rounded-md hover:bg-gray-50 focus-ring transition-colors duration-200"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-haspopup="true">
                            🏠 부동산
                            <svg class="ml-1 h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.293 7.293L10 12l4.707-4.707z"/>
                            </svg>
                        </button>

                        {{-- 부동산 드롭다운 메뉴 --}}
                        <div
                            class="absolute left-0 mt-1 w-80 bg-white shadow-xl rounded-lg border border-gray-200 mega-menu"
                            x-show="open"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform translate-y-[-10px]"
                            x-transition:enter-end="opacity-100 transform translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 transform translate-y-0"
                            x-transition:leave-end="opacity-0 transform translate-y-[-10px]">
                            <div class="p-6">
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-900 mb-3">주택시장</h3>
                                        <ul class="space-y-2">
                                            <li><a href="/housing-market" class="text-sm text-gray-600 hover:text-orange-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                🏡 주택 시장 동향</a></li>
                                            <li><a href="/commercial-real-estate" class="text-sm text-gray-600 hover:text-orange-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                🏢 상업부동산</a></li>
                                            <li><a href="/real-estate-investment" class="text-sm text-gray-600 hover:text-orange-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                💰 부동산투자</a></li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-900 mb-3">정책규제</h3>
                                        <ul class="space-y-2">
                                            <li><a href="/policy-regulation" class="text-sm text-gray-600 hover:text-orange-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                📋 정책 변화</a></li>
                                            <li><a href="/market-trends" class="text-sm text-gray-600 hover:text-orange-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                📈 시장 전망</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    <a href="/real-estate" class="text-sm font-medium text-orange-600 hover:text-orange-700 focus-ring rounded-md p-1 transition-colors duration-200">
                                        모든 부동산 글 보기 →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- IT 메가메뉴 --}}
                    <div class="group relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button
                            class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-purple-600 rounded-md hover:bg-gray-50 focus-ring transition-colors duration-200"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-haspopup="true">
                            💻 IT
                            <svg class="ml-1 h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.293 7.293L10 12l4.707-4.707z"/>
                            </svg>
                        </button>

                        {{-- IT 드롭다운 메뉴 --}}
                        <div
                            class="absolute left-0 mt-1 w-80 bg-white shadow-xl rounded-lg border border-gray-200 mega-menu"
                            x-show="open"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform translate-y-[-10px]"
                            x-transition:enter-end="opacity-100 transform translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 transform translate-y-0"
                            x-transition:leave-end="opacity-0 transform translate-y-[-10px]">
                            <div class="p-6">
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-900 mb-3">인공지능</h3>
                                        <ul class="space-y-2">
                                            <li><a href="/artificial-intelligence" class="text-sm text-gray-600 hover:text-purple-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                🤖 AI 기술 발전</a></li>
                                            <li><a href="/quantum-computing" class="text-sm text-gray-600 hover:text-purple-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                ⚛️ 양자컴퓨팅</a></li>
                                            <li><a href="/software" class="text-sm text-gray-600 hover:text-purple-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                💾 소프트웨어</a></li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-900 mb-3">인프라</h3>
                                        <ul class="space-y-2">
                                            <li><a href="/hardware" class="text-sm text-gray-600 hover:text-purple-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                🖥️ 하드웨어</a></li>
                                            <li><a href="/cloud" class="text-sm text-gray-600 hover:text-purple-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                ☁️ 클라우드</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    <a href="/it" class="text-sm font-medium text-purple-600 hover:text-purple-700 focus-ring rounded-md p-1 transition-colors duration-200">
                                        모든 IT 글 보기 →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 과학 메가메뉴 --}}
                    <div class="group relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                        <button
                            class="flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-green-600 rounded-md hover:bg-gray-50 focus-ring transition-colors duration-200"
                            @click="open = !open"
                            :aria-expanded="open"
                            aria-haspopup="true">
                            🔬 과학
                            <svg class="ml-1 h-4 w-4 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.293 7.293L10 12l4.707-4.707z"/>
                            </svg>
                        </button>

                        {{-- 과학 드롭다운 메뉴 --}}
                        <div
                            class="absolute left-0 mt-1 w-80 bg-white shadow-xl rounded-lg border border-gray-200 mega-menu"
                            x-show="open"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0 transform translate-y-[-10px]"
                            x-transition:enter-end="opacity-100 transform translate-y-0"
                            x-transition:leave="transition ease-in duration-150"
                            x-transition:leave-start="opacity-100 transform translate-y-0"
                            x-transition:leave-end="opacity-0 transform translate-y-[-10px]">
                            <div class="p-6">
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-900 mb-3">기초과학</h3>
                                        <ul class="space-y-2">
                                            <li><a href="/basic-science" class="text-sm text-gray-600 hover:text-green-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                🧬 물리학/화학/생물학</a></li>
                                            <li><a href="/applied-science" class="text-sm text-gray-600 hover:text-green-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                ⚗️ 응용과학</a></li>
                                            <li><a href="/research-trends" class="text-sm text-gray-600 hover:text-green-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                📊 연구동향</a></li>
                                        </ul>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-semibold text-gray-900 mb-3">기술혁신</h3>
                                        <ul class="space-y-2">
                                            <li><a href="/tech-innovation" class="text-sm text-gray-600 hover:text-green-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                🚀 과학기술 혁신</a></li>
                                            <li><a href="/science-research" class="text-sm text-gray-600 hover:text-green-600 flex items-center focus-ring rounded-md p-1 transition-colors duration-200">
                                                🔬 산업 응용</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="mt-4 pt-4 border-t border-gray-100">
                                    <a href="/science" class="text-sm font-medium text-green-600 hover:text-green-700 focus-ring rounded-md p-1 transition-colors duration-200">
                                        모든 과학 글 보기 →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            {{-- 우측: 검색 및 유틸리티 --}}
            <div class="flex items-center space-x-4">
                {{-- 검색창 (데스크톱) --}}
                <div class="relative hidden lg:block">
                    <form action="{{ route('blog.search') }}" method="GET" class="relative">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            class="w-64 xl:w-80 pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                            placeholder="금융, 부동산, IT, 과학 검색...">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </form>
                </div>

                {{-- 다크모드 토글 (향후 구현) --}}
                <button class="p-2 text-gray-500 hover:text-gray-700 rounded-md hover:bg-gray-100 focus-ring transition-colors duration-200" title="다크모드 (향후 지원)">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                {{-- 모바일 메뉴 버튼 --}}
                <button
                    class="lg:hidden p-2 text-gray-500 hover:text-gray-700 rounded-md hover:bg-gray-100 focus-ring transition-colors duration-200"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen"
                    aria-label="모바일 메뉴">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="!mobileMenuOpen">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-show="mobileMenuOpen">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- 모바일 메뉴 오버레이 --}}
    <div
        class="fixed inset-0 z-50 lg:hidden"
        x-show="mobileMenuOpen"
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0">

        {{-- 배경 오버레이 --}}
        <div class="fixed inset-0 bg-black bg-opacity-25" @click="mobileMenuOpen = false"></div>

        {{-- 모바일 메뉴 패널 --}}
        <div
            class="fixed inset-y-0 left-0 w-full max-w-sm bg-white shadow-xl"
            x-show="mobileMenuOpen"
            x-transition:enter="transition ease-in-out duration-300 transform"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in-out duration-300 transform"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            @click.away="mobileMenuOpen = false">

            {{-- 모바일 메뉴 헤더 --}}
            <div class="flex items-center justify-between p-4 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">P</span>
                    </div>
                    <div>
                        <span class="text-lg font-semibold text-gray-900">PersonalBlog</span>
                        <div class="text-xs text-gray-500 -mt-1">개인 블로그</div>
                    </div>
                </div>
                <button
                    @click="mobileMenuOpen = false"
                    class="p-2 text-gray-400 hover:text-gray-600 focus-ring rounded-md">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="overflow-y-auto h-full pb-20">
                {{-- 모바일 검색 --}}
                <div class="p-4 border-b border-gray-100">
                    <form action="{{ route('blog.search') }}" method="GET">
                        <input
                            type="text"
                            name="q"
                            value="{{ request('q') }}"
                            class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="검색어를 입력하세요...">
                    </form>
                </div>

                {{-- 모바일 메뉴 아이템들 --}}
                <div class="py-2">
                    {{-- 홈 링크 --}}
                    <a href="{{ route('blog.home') }}" class="block px-4 py-3 text-base font-medium text-gray-900 hover:bg-gray-50 transition-colors duration-200">
                        🏠 홈
                    </a>

                    {{-- 금융 --}}
                    <div x-data="{ open: false }">
                        <button
                            class="w-full px-4 py-3 text-left flex items-center justify-between text-base font-medium text-gray-900 hover:bg-gray-50 transition-colors duration-200"
                            @click="open = !open"
                            :aria-expanded="open">
                            <span class="flex items-center space-x-3">
                                <span>💰</span>
                                <span>금융</span>
                            </span>
                            <svg class="h-5 w-5 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.293 7.293L10 12l4.707-4.707z"/>
                            </svg>
                        </button>
                        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                            <div class="pl-8 py-2 bg-gray-50 border-l-4 border-blue-500">
                                <a href="/personal-finance" class="block py-2 text-sm text-gray-600 hover:text-blue-600 transition-colors duration-200">💳 개인재테크</a>
                                <a href="/investment-info" class="block py-2 text-sm text-gray-600 hover:text-blue-600 transition-colors duration-200">📈 투자정보</a>
                                <a href="/financial-products" class="block py-2 text-sm text-gray-600 hover:text-blue-600 transition-colors duration-200">🏦 금융상품</a>
                                <a href="/market-analysis" class="block py-2 text-sm text-gray-600 hover:text-blue-600 transition-colors duration-200">📊 시장분석</a>
                                <a href="/finance" class="block py-2 text-sm font-medium text-blue-600 hover:text-blue-700 transition-colors duration-200">모든 금융 글 →</a>
                            </div>
                        </div>
                    </div>

                    {{-- 부동산 --}}
                    <div x-data="{ open: false }">
                        <button
                            class="w-full px-4 py-3 text-left flex items-center justify-between text-base font-medium text-gray-900 hover:bg-gray-50 transition-colors duration-200"
                            @click="open = !open"
                            :aria-expanded="open">
                            <span class="flex items-center space-x-3">
                                <span>🏠</span>
                                <span>부동산</span>
                            </span>
                            <svg class="h-5 w-5 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.293 7.293L10 12l4.707-4.707z"/>
                            </svg>
                        </button>
                        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                            <div class="pl-8 py-2 bg-gray-50 border-l-4 border-orange-500">
                                <a href="/housing-market" class="block py-2 text-sm text-gray-600 hover:text-orange-600 transition-colors duration-200">🏡 주택시장</a>
                                <a href="/commercial-real-estate" class="block py-2 text-sm text-gray-600 hover:text-orange-600 transition-colors duration-200">🏢 상업부동산</a>
                                <a href="/real-estate-investment" class="block py-2 text-sm text-gray-600 hover:text-orange-600 transition-colors duration-200">💰 부동산투자</a>
                                <a href="/policy-regulation" class="block py-2 text-sm text-gray-600 hover:text-orange-600 transition-colors duration-200">📋 정책규제</a>
                                <a href="/real-estate" class="block py-2 text-sm font-medium text-orange-600 hover:text-orange-700 transition-colors duration-200">모든 부동산 글 →</a>
                            </div>
                        </div>
                    </div>

                    {{-- IT --}}
                    <div x-data="{ open: false }">
                        <button
                            class="w-full px-4 py-3 text-left flex items-center justify-between text-base font-medium text-gray-900 hover:bg-gray-50 transition-colors duration-200"
                            @click="open = !open"
                            :aria-expanded="open">
                            <span class="flex items-center space-x-3">
                                <span>💻</span>
                                <span>IT</span>
                            </span>
                            <svg class="h-5 w-5 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.293 7.293L10 12l4.707-4.707z"/>
                            </svg>
                        </button>
                        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                            <div class="pl-8 py-2 bg-gray-50 border-l-4 border-purple-500">
                                <a href="/artificial-intelligence" class="block py-2 text-sm text-gray-600 hover:text-purple-600 transition-colors duration-200">🤖 인공지능</a>
                                <a href="/quantum-computing" class="block py-2 text-sm text-gray-600 hover:text-purple-600 transition-colors duration-200">⚛️ 양자컴퓨팅</a>
                                <a href="/software" class="block py-2 text-sm text-gray-600 hover:text-purple-600 transition-colors duration-200">💾 소프트웨어</a>
                                <a href="/hardware" class="block py-2 text-sm text-gray-600 hover:text-purple-600 transition-colors duration-200">🖥️ 하드웨어</a>
                                <a href="/cloud" class="block py-2 text-sm text-gray-600 hover:text-purple-600 transition-colors duration-200">☁️ 클라우드</a>
                                <a href="/it" class="block py-2 text-sm font-medium text-purple-600 hover:text-purple-700 transition-colors duration-200">모든 IT 글 →</a>
                            </div>
                        </div>
                    </div>

                    {{-- 과학 --}}
                    <div x-data="{ open: false }">
                        <button
                            class="w-full px-4 py-3 text-left flex items-center justify-between text-base font-medium text-gray-900 hover:bg-gray-50 transition-colors duration-200"
                            @click="open = !open"
                            :aria-expanded="open">
                            <span class="flex items-center space-x-3">
                                <span>🔬</span>
                                <span>과학</span>
                            </span>
                            <svg class="h-5 w-5 transform transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5.293 7.293L10 12l4.707-4.707z"/>
                            </svg>
                        </button>
                        <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
                            <div class="pl-8 py-2 bg-gray-50 border-l-4 border-green-500">
                                <a href="/basic-science" class="block py-2 text-sm text-gray-600 hover:text-green-600 transition-colors duration-200">🧬 기초과학</a>
                                <a href="/applied-science" class="block py-2 text-sm text-gray-600 hover:text-green-600 transition-colors duration-200">⚗️ 응용과학</a>
                                <a href="/research-trends" class="block py-2 text-sm text-gray-600 hover:text-green-600 transition-colors duration-200">📊 연구동향</a>
                                <a href="/tech-innovation" class="block py-2 text-sm text-gray-600 hover:text-green-600 transition-colors duration-200">🚀 기술혁신</a>
                                <a href="/science" class="block py-2 text-sm font-medium text-green-600 hover:text-green-700 transition-colors duration-200">모든 과학 글 →</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<ul role="list" class="flex flex-1 flex-col gap-y-7">
    <!-- Main navigation -->
    <li>
        <ul role="list" class="-mx-2 space-y-1">
            <!-- Dashboard -->
            <li>
                <a href="{{ route('admin.dashboard') ?? '#' }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-colors">
                    <svg class="{{ request()->routeIs('admin.dashboard') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400' }} h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    {{ __('common.dashboard') }}
                </a>
            </li>

            <!-- Posts -->
            <li>
                <div id="posts-dropdown">
                    <button onclick="togglePostsDropdown()"
                            class="text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800 group flex w-full gap-x-3 rounded-md p-2 text-left text-sm leading-6 font-semibold transition-colors"
                            aria-expanded="{{ request()->routeIs('admin.posts.*') ? 'true' : 'false' }}">
                        <svg class="text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                        </svg>
                        {{ __('common.posts') }}
                        <svg id="posts-arrow" class="text-gray-400 ml-auto h-5 w-5 shrink-0 transition-transform duration-200 {{ request()->routeIs('admin.posts.*') ? 'rotate-90' : '' }}"
                             fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                    <ul id="posts-submenu"
                        class="mt-1 px-2 space-y-1 transition-all duration-100 {{ request()->routeIs('admin.posts.*') ? '' : 'hidden opacity-0 scale-95' }}">
                        <li>
                            <a href="{{ route('admin.posts.index') ?? '#' }}"
                               class="{{ request()->routeIs('admin.posts.index') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-400 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 transition-colors">
                                {{ __('admin.view_all') }} {{ __('common.posts') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.posts.create') ?? '#' }}"
                               class="{{ request()->routeIs('admin.posts.create') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-400 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 transition-colors">
                                {{ __('admin.create_post') }}
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Comments -->
            <li>
                <a href="{{ route('admin.comments.index') ?? '#' }}"
                   class="{{ request()->routeIs('admin.comments.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-colors">
                    <svg class="{{ request()->routeIs('admin.comments.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400' }} h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                    </svg>
                    {{ __('common.comments') }}
                </a>
            </li>

            <!-- Categories -->
            <li>
                <a href="{{ route('admin.categories.index') ?? '#' }}"
                   class="{{ request()->routeIs('admin.categories.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-colors">
                    <svg class="{{ request()->routeIs('admin.categories.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400' }} h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 01-1.125-1.125v-3.75zM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 01-1.125-1.125v-8.25zM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25A1.125 1.125 0 013.75 18.375v-2.25z" />
                    </svg>
                    {{ __('common.categories') }}
                </a>
            </li>

            <!-- Tags -->
            <li>
                <a href="{{ route('admin.tags.index') ?? '#' }}"
                   class="{{ request()->routeIs('admin.tags.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-colors">
                    <svg class="{{ request()->routeIs('admin.tags.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400' }} h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                    </svg>
                    {{ __('common.tags') }}
                </a>
            </li>

            <!-- Analytics -->
            <li>
                <div id="analytics-dropdown">
                    <button onclick="toggleAnalyticsDropdown()"
                            class="text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800 group flex w-full gap-x-3 rounded-md p-2 text-left text-sm leading-6 font-semibold transition-colors"
                            aria-expanded="{{ request()->routeIs('admin.analytics.*') ? 'true' : 'false' }}">
                        <svg class="text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                        </svg>
                        분석(Analytics)
                        <svg id="analytics-arrow" class="text-gray-400 ml-auto h-5 w-5 shrink-0 transition-transform duration-200 {{ request()->routeIs('admin.analytics.*') ? 'rotate-90' : '' }}"
                             fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                    <ul id="analytics-submenu"
                        class="mt-1 px-2 space-y-1 transition-all duration-100 {{ request()->routeIs('admin.analytics.*') ? '' : 'hidden opacity-0 scale-95' }}">
                        <li>
                            <a href="{{ route('admin.analytics.dashboard') ?? '#' }}"
                               class="{{ request()->routeIs('admin.analytics.dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-400 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 transition-colors">
                                분석 개요(Analytics Overview)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.analytics.realtime.dashboard') ?? '#' }}"
                               class="{{ request()->routeIs('admin.analytics.realtime.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-400 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 transition-colors">
                                <div class="flex items-center space-x-1">
                                    <div class="h-2 w-2 bg-green-500 rounded-full animate-pulse"></div>
                                    <span>실시간 대시보드(Real-time)</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- SEO -->
            <li>
                <div id="seo-dropdown">
                    <button onclick="toggleSeoDropdown()"
                            class="text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800 group flex w-full gap-x-3 rounded-md p-2 text-left text-sm leading-6 font-semibold transition-colors"
                            aria-expanded="{{ request()->routeIs('admin.seo.*') ? 'true' : 'false' }}">
                        <svg class="text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                        </svg>
                        SEO 최적화(SEO Optimization)
                        <svg id="seo-arrow" class="text-gray-400 ml-auto h-5 w-5 shrink-0 transition-transform duration-200 {{ request()->routeIs('admin.seo.*') ? 'rotate-90' : '' }}"
                             fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                    <ul id="seo-submenu"
                        class="mt-1 px-2 space-y-1 transition-all duration-100 {{ request()->routeIs('admin.seo.*') ? '' : 'hidden opacity-0 scale-95' }}">
                        <li>
                            <a href="{{ route('admin.seo.dashboard') ?? '#' }}"
                               class="{{ request()->routeIs('admin.seo.dashboard') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-400 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 transition-colors">
                                SEO 대시보드(SEO Dashboard)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.seo.posts.list') ?? '#' }}"
                               class="{{ request()->routeIs('admin.seo.posts.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-600 dark:text-gray-400 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 transition-colors">
                                포스트 SEO 분석(Post SEO Analysis)
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </li>

    <!-- Settings & Appearance -->
    <li>
        <div class="text-xs font-semibold leading-6 text-gray-400 dark:text-gray-500">{{ __('common.settings') }}</div>
        <ul role="list" class="-mx-2 mt-2 space-y-1">
            <!-- Media Library -->
            <li>
                <a href="{{ route('admin.media.index') ?? '#' }}"
                   class="{{ request()->routeIs('admin.media.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-colors">
                    <svg class="{{ request()->routeIs('admin.media.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400' }} h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    {{ __('common.media') }}
                </a>
            </li>

            <!-- Themes -->
            <li>
                <a href="{{ route('admin.themes.index') ?? '#' }}"
                   class="{{ request()->routeIs('admin.themes.*') ? 'bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800' }} group flex gap-x-3 rounded-md p-2 text-sm leading-6 font-semibold transition-colors">
                    <svg class="{{ request()->routeIs('admin.themes.*') ? 'text-primary-600 dark:text-primary-400' : 'text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400' }} h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42" />
                    </svg>
                    {{ __('common.themes') }}
                </a>
            </li>
            <!-- Security Settings -->
            <li>
                <div id="security-dropdown">
                    <button onclick="toggleSecurityDropdown()"
                            class="text-gray-700 dark:text-gray-300 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800 group flex w-full gap-x-3 rounded-md p-2 text-left text-sm leading-6 font-semibold transition-colors"
                            aria-expanded="{{ request()->routeIs(\"admin.profile.*\") || request()->routeIs(\"admin.two-factor.*\") || request()->routeIs(\"admin.trusted-devices.*\") || request()->routeIs(\"admin.security.*\") ? \"true\" : \"false\" }}">
                        <svg class="text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400 h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.623 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                        보안(Security)
                        <svg id="security-arrow" class="text-gray-400 ml-auto h-5 w-5 shrink-0 transition-transform duration-200 {{ request()->routeIs(\"admin.profile.*\") || request()->routeIs(\"admin.two-factor.*\") || request()->routeIs(\"admin.trusted-devices.*\") || request()->routeIs(\"admin.security.*\") ? \"rotate-90\" : \"\" }}"
                             fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                    <ul id="security-submenu"
                        class="mt-1 px-2 space-y-1 transition-all duration-100 {{ request()->routeIs(\"admin.profile.*\") || request()->routeIs(\"admin.two-factor.*\") || request()->routeIs(\"admin.trusted-devices.*\") || request()->routeIs(\"admin.security.*\") ? \"\" : \"hidden opacity-0 scale-95\" }}">
                        <li>
                            <a href="{{ route(\"admin.profile.index\") ?? \"#\" }}"
                               class="{{ request()->routeIs(\"admin.profile.*\") ? \"bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300\" : \"text-gray-600 dark:text-gray-400 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800\" }} group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 transition-colors">
                                <svg class="h-4 w-4 shrink-0 {{ request()->routeIs(\"admin.profile.*\") ? \"text-primary-600\" : \"text-gray-400\" }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                </svg>
                                프로필 관리(Profile)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route(\"admin.two-factor.show\") ?? \"#\" }}"
                               class="{{ request()->routeIs(\"admin.two-factor.*\") ? \"bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300\" : \"text-gray-600 dark:text-gray-400 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800\" }} group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 transition-colors">
                                <svg class="h-4 w-4 shrink-0 {{ request()->routeIs(\"admin.two-factor.*\") ? \"text-primary-600\" : \"text-gray-400\" }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                                </svg>
                                이중 인증(2FA)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route(\"admin.trusted-devices.index\") ?? \"#\" }}"
                               class="{{ request()->routeIs(\"admin.trusted-devices.*\") ? \"bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300\" : \"text-gray-600 dark:text-gray-400 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800\" }} group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 transition-colors">
                                <svg class="h-4 w-4 shrink-0 {{ request()->routeIs(\"admin.trusted-devices.*\") ? \"text-primary-600\" : \"text-gray-400\" }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                                </svg>
                                신뢰 기기(Trusted Devices)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route(\"admin.security.logs.index\") ?? \"#\" }}"
                               class="{{ request()->routeIs(\"admin.security.*\") ? \"bg-primary-50 dark:bg-primary-900/20 text-primary-700 dark:text-primary-300\" : \"text-gray-600 dark:text-gray-400 hover:text-primary-700 dark:hover:text-primary-300 hover:bg-gray-50 dark:hover:bg-gray-800\" }} group flex gap-x-3 rounded-md py-2 pl-8 pr-2 text-sm leading-6 transition-colors">
                                <svg class="h-4 w-4 shrink-0 {{ request()->routeIs(\"admin.security.*\") ? \"text-primary-600\" : \"text-gray-400\" }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3-6h3.75M12 9h3.75m-7.5-9H7.5A2.25 2.25 0 005.25 3v16.5a2.25 2.25 0 002.25 2.25h9A2.25 2.25 0 0018.75 19.5V3a2.25 2.25 0 00-2.25-2.25H12z" />
                                </svg>
                                보안 로그(Security Logs)
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </li>
</ul>

<!-- Language Switcher -->
<li class="mt-auto">
    <div class="px-2 py-4 border-t border-gray-200 dark:border-gray-700">
        <div class="flex items-center justify-between mb-2">
            <span class="text-xs font-semibold text-gray-400 dark:text-gray-500">{{ __('Language') }}</span>
        </div>
        <div class="flex space-x-2">
            @foreach($localeService->getSupportedLocales() as $code => $locale)
                <button onclick="changeLanguage('{{ $code }}')"
                        class="flex-1 px-2 py-1 text-xs rounded-md transition-colors
                               {{ app()->getLocale() === $code 
                                  ? 'bg-primary-100 dark:bg-primary-900 text-primary-700 dark:text-primary-300' 
                                  : 'text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                    {{ $locale['flag'] }} {{ $locale['native'] }}
                </button>
            @endforeach
        </div>
    </div>
</li>

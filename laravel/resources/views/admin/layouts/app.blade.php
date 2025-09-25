<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-gray-50 dark:bg-gray-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Admin Dashboard') | {{ config('app.name', 'Laravel Blog') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin.js'])

    <!-- Heroicons for icons -->
    <script src="https://unpkg.com/heroicons@2.0.18/24/outline/index.js"></script>
    <script src="https://unpkg.com/heroicons@2.0.18/24/solid/index.js"></script>

    @stack('styles')
</head>
<body class="h-full bg-gray-50 dark:bg-gray-950 transition-colors duration-200">
    <div class="min-h-screen">
        <!-- Mobile sidebar -->
        <div id="mobile-sidebar-overlay" 
             class="relative z-50 lg:hidden hidden" 
             role="dialog" 
             aria-modal="true">
            
            <!-- Mobile sidebar backdrop -->
            <div id="sidebar-backdrop" class="fixed inset-0 bg-gray-900/80 transition-opacity duration-300 opacity-0"></div>

            <!-- Mobile sidebar panel -->
            <div class="fixed inset-0 flex">
                <div id="sidebar-panel"
                     class="relative mr-16 flex w-full max-w-xs flex-1 transition-transform duration-300 transform -translate-x-full">
                    
                    <!-- Mobile close button -->
                    <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                        <button type="button" 
                                class="-m-2.5 p-2.5"
                                onclick="closeMobileSidebar()"
                            <span class="sr-only">Close sidebar</span>
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Mobile sidebar content -->
                    <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-white dark:bg-gray-900 px-6 pb-4 ring-1 ring-white/10">
                        <div class="flex h-16 shrink-0 items-center">
                            <h1 class="text-xl font-bold text-gray-900 dark:text-white">Blog Admin</h1>
                        </div>
                        <nav class="flex flex-1 flex-col">
                            @include('admin.layouts.navigation')
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <!-- Desktop sidebar -->
        <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col">
            <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 px-6 pb-4">
                <div class="flex h-16 shrink-0 items-center">
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">Blog Admin</h1>
                </div>
                <nav class="flex flex-1 flex-col">
                    @include('admin.layouts.navigation')
                </nav>
            </div>
        </div>

        <!-- Main content area -->
        <div class="lg:pl-72">
            <!-- Top header -->
            <div class="sticky top-0 z-40 flex h-16 shrink-0 items-center gap-x-4 border-b border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8">
                <!-- Mobile menu button -->
                <button type="button" 
                        class="-m-2.5 p-2.5 text-gray-700 dark:text-gray-300 lg:hidden"
                        onclick="openMobileSidebar()">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <!-- Breadcrumb separator -->
                <div class="h-6 w-px bg-gray-200 dark:bg-gray-800 lg:hidden" aria-hidden="true"></div>

                <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6">
                    <!-- Breadcrumb section -->
                    <div class="flex flex-1 items-center">
                        @yield('breadcrumb')
                    </div>

                    <!-- Right side header items -->
                    <div class="flex items-center gap-x-4 lg:gap-x-6">
                        <!-- Dark mode toggle -->
                        <button type="button" 
                                class="p-2 text-gray-400 hover:text-gray-500 dark:text-gray-500 dark:hover:text-gray-400 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500 rounded-lg"
                                onclick="toggleTheme()"
                                id="theme-toggle">
                            <!-- Sun icon (show in dark mode) -->
                            <svg class="h-5 w-5 hidden dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                            </svg>
                            <!-- Moon icon (show in light mode) -->
                            <svg class="h-5 w-5 block dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
                            </svg>
                            <span class="sr-only">Toggle theme</span>
                        </button>

                        <!-- Profile dropdown -->
                        <div class="relative" id="profile-dropdown">
                            <button type="button" 
                                    class="-m-1.5 flex items-center p-1.5 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg transition-colors"
                                    onclick="toggleProfileDropdown()"
                                    aria-expanded="false"
                                    id="profile-dropdown-button">
                                <span class="sr-only">Open user menu</span>
                                <div class="h-8 w-8 rounded-full bg-gray-300 dark:bg-gray-700 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-600 dark:text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </div>
                                <span class="hidden lg:flex lg:items-center">
                                    <span class="ml-4 text-sm font-semibold leading-6 text-gray-900 dark:text-white">Admin User</span>
                                    <svg class="ml-2 h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            </button>

                            <!-- Profile dropdown menu -->
                            <div id="profile-dropdown-menu"
                                 class="absolute right-0 z-10 mt-2.5 w-32 origin-top-right rounded-md bg-white dark:bg-gray-800 py-2 shadow-lg ring-1 ring-gray-900/5 dark:ring-gray-700 focus:outline-none hidden transform opacity-0 scale-95 transition-all duration-100">
                                <a href="#" class="block px-3 py-1 text-sm leading-6 text-gray-900 dark:text-white hover:bg-gray-50 dark:hover:bg-gray-700">Your profile</a>
                                <a href="#" class="block px-3 py-1 text-sm leading-6 text-gray-900 dark:text-white hover:bg-gray-50 dark:hover:bg-gray-700">Settings</a>
                                <a href="#" class="block px-3 py-1 text-sm leading-6 text-gray-900 dark:text-white hover:bg-gray-50 dark:hover:bg-gray-700">Sign out</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main content -->
            <main class="py-6">
                <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>



    @stack('scripts')
</body>
</html>
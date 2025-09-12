@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <nav class="flex" aria-label="Breadcrumb">
        <ol role="list" class="flex items-center space-x-4">
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    <span class="ml-2 text-sm font-medium text-gray-900 dark:text-white">Dashboard</span>
                </div>
            </li>
        </ol>
    </nav>
@endsection

@section('content')
    <!-- Page header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
            Dashboard
        </h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Welcome back! Here's an overview of your blog's performance.
        </p>
    </div>

    <!-- Stats Overview -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <!-- Total Posts -->
        <div class="relative overflow-hidden rounded-lg bg-white dark:bg-gray-800 p-6 shadow ring-1 ring-gray-900/5 dark:ring-gray-700">
            <div>
                <div class="absolute rounded-full bg-primary-100 dark:bg-primary-900/20 p-3">
                    <svg class="h-6 w-6 text-primary-600 dark:text-primary-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                </div>
                <div class="ml-16">
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">Total Posts</p>
                    <p class="text-2xl font-semibold leading-10 text-gray-900 dark:text-white">24</p>
                </div>
            </div>
            <div class="mt-4 flex items-center">
                <div class="flex items-center text-sm text-green-600 dark:text-green-400">
                    <svg class="mr-1 h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 010 .158l3.444-3.445M21.75 9.75l-3.444 3.445" />
                    </svg>
                    +12%
                </div>
                <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">from last month</span>
            </div>
        </div>

        <!-- Published Posts -->
        <div class="relative overflow-hidden rounded-lg bg-white dark:bg-gray-800 p-6 shadow ring-1 ring-gray-900/5 dark:ring-gray-700">
            <div>
                <div class="absolute rounded-full bg-green-100 dark:bg-green-900/20 p-3">
                    <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-16">
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">Published</p>
                    <p class="text-2xl font-semibold leading-10 text-gray-900 dark:text-white">18</p>
                </div>
            </div>
            <div class="mt-4 flex items-center">
                <div class="flex items-center text-sm text-green-600 dark:text-green-400">
                    <svg class="mr-1 h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 010 .158l3.444-3.445M21.75 9.75l-3.444 3.445" />
                    </svg>
                    +8%
                </div>
                <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">from last month</span>
            </div>
        </div>

        <!-- Draft Posts -->
        <div class="relative overflow-hidden rounded-lg bg-white dark:bg-gray-800 p-6 shadow ring-1 ring-gray-900/5 dark:ring-gray-700">
            <div>
                <div class="absolute rounded-full bg-yellow-100 dark:bg-yellow-900/20 p-3">
                    <svg class="h-6 w-6 text-yellow-600 dark:text-yellow-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                    </svg>
                </div>
                <div class="ml-16">
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">Drafts</p>
                    <p class="text-2xl font-semibold leading-10 text-gray-900 dark:text-white">6</p>
                </div>
            </div>
            <div class="mt-4 flex items-center">
                <div class="flex items-center text-sm text-yellow-600 dark:text-yellow-400">
                    <svg class="mr-1 h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5L12 21l-7.5-7.5" />
                    </svg>
                    -2
                </div>
                <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">from last week</span>
            </div>
        </div>

        <!-- Categories -->
        <div class="relative overflow-hidden rounded-lg bg-white dark:bg-gray-800 p-6 shadow ring-1 ring-gray-900/5 dark:ring-gray-700">
            <div>
                <div class="absolute rounded-full bg-purple-100 dark:bg-purple-900/20 p-3">
                    <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 01-1.125-1.125v-3.75zM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 01-1.125-1.125v-8.25zM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25A1.125 1.125 0 013.75 18.375v-2.25z" />
                    </svg>
                </div>
                <div class="ml-16">
                    <p class="text-sm font-medium leading-6 text-gray-500 dark:text-gray-400">Categories</p>
                    <p class="text-2xl font-semibold leading-10 text-gray-900 dark:text-white">8</p>
                </div>
            </div>
            <div class="mt-4 flex items-center">
                <div class="flex items-center text-sm text-purple-600 dark:text-purple-400">
                    <svg class="mr-1 h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18L9 11.25l4.306 4.307a11.95 11.95 0 010 .158l3.444-3.445M21.75 9.75l-3.444 3.445" />
                    </svg>
                    +1
                </div>
                <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">new this month</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Recent Posts -->
        <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Posts</h3>
                    <a href="#" class="text-sm font-medium text-primary-600 dark:text-primary-400 hover:text-primary-500 dark:hover:text-primary-300 transition-colors">
                        View all
                    </a>
                </div>
            </div>
            <div class="flow-root">
                <ul role="list" class="-my-5 divide-y divide-gray-200 dark:divide-gray-700">
                    <li class="px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-lg bg-gradient-to-r from-purple-400 to-pink-400 flex items-center justify-center">
                                    <span class="text-sm font-medium text-white">LP</span>
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    Laravel Performance Tips
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                    Published • 2 days ago
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="inline-flex items-center rounded-full bg-green-100 dark:bg-green-900/20 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:text-green-400">
                                    Published
                                </span>
                            </div>
                        </div>
                    </li>
                    <li class="px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-lg bg-gradient-to-r from-blue-400 to-indigo-400 flex items-center justify-center">
                                    <span class="text-sm font-medium text-white">TC</span>
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    Tailwind CSS Best Practices
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                    Draft • 1 hour ago
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="inline-flex items-center rounded-full bg-yellow-100 dark:bg-yellow-900/20 px-2.5 py-0.5 text-xs font-medium text-yellow-800 dark:text-yellow-400">
                                    Draft
                                </span>
                            </div>
                        </div>
                    </li>
                    <li class="px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-lg bg-gradient-to-r from-green-400 to-teal-400 flex items-center justify-center">
                                    <span class="text-sm font-medium text-white">VJ</span>
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    Vue.js 3 Composition API
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                    Published • 5 days ago
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="inline-flex items-center rounded-full bg-green-100 dark:bg-green-900/20 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:text-green-400">
                                    Published
                                </span>
                            </div>
                        </div>
                    </li>
                    <li class="px-6 py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <div class="h-10 w-10 rounded-lg bg-gradient-to-r from-orange-400 to-red-400 flex items-center justify-center">
                                    <span class="text-sm font-medium text-white">RS</span>
                                </div>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    React Server Components
                                </p>
                                <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                                    Draft • 3 days ago
                                </p>
                            </div>
                            <div class="flex-shrink-0">
                                <span class="inline-flex items-center rounded-full bg-yellow-100 dark:bg-yellow-900/20 px-2.5 py-0.5 text-xs font-medium text-yellow-800 dark:text-yellow-400">
                                    Draft
                                </span>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Quick Actions</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    <a href="#" 
                       class="group relative block w-full rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 p-6 text-center hover:border-gray-400 dark:hover:border-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors">
                        <svg class="mx-auto h-8 w-8 text-gray-400 group-hover:text-gray-500 dark:group-hover:text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span class="mt-2 block text-sm font-semibold text-gray-900 dark:text-white">Create New Post</span>
                        <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">Write and publish a new blog post</span>
                    </a>

                    <div class="grid grid-cols-2 gap-4">
                        <a href="#" 
                           class="group flex flex-col items-center rounded-lg border border-gray-200 dark:border-gray-600 p-4 text-center hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors">
                            <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 7.125C2.25 6.504 2.754 6 3.375 6h6c.621 0 1.125.504 1.125 1.125v3.75c0 .621-.504 1.125-1.125 1.125h-6a1.125 1.125 0 01-1.125-1.125v-3.75zM14.25 8.625c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v8.25c0 .621-.504 1.125-1.125 1.125h-5.25a1.125 1.125 0 01-1.125-1.125v-8.25zM3.75 16.125c0-.621.504-1.125 1.125-1.125h5.25c.621 0 1.125.504 1.125 1.125v2.25c0 .621-.504 1.125-1.125 1.125h-5.25A1.125 1.125 0 013.75 18.375v-2.25z" />
                            </svg>
                            <span class="mt-2 text-xs font-medium text-gray-900 dark:text-white">Categories</span>
                        </a>

                        <a href="#" 
                           class="group flex flex-col items-center rounded-lg border border-gray-200 dark:border-gray-600 p-4 text-center hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors">
                            <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                            </svg>
                            <span class="mt-2 text-xs font-medium text-gray-900 dark:text-white">Tags</span>
                        </a>
                    </div>

                    <a href="#" 
                       class="group flex items-center rounded-lg border border-gray-200 dark:border-gray-600 p-4 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors">
                        <svg class="h-6 w-6 text-gray-600 dark:text-gray-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.098 19.902a3.75 3.75 0 005.304 0l6.401-6.402M6.75 21A3.75 3.75 0 013 17.25V4.125C3 3.504 3.504 3 4.125 3h5.25c.621 0 1.125.504 1.125 1.125v4.072M6.75 21a3.75 3.75 0 003.75-3.75V8.197M6.75 21h13.125c.621 0 1.125-.504 1.125-1.125v-5.25c0-.621-.504-1.125-1.125-1.125h-4.072M10.5 8.197l2.88-2.88c.438-.439 1.15-.439 1.59 0l3.712 3.713c.44.44.44 1.152 0 1.59l-2.879 2.88M6.75 17.25h.008v.008H6.75v-.008z" />
                        </svg>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Theme Customization</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Customize your blog's appearance</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
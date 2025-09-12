@extends('admin.layouts.app')

@section('title', 'Themes')

@section('breadcrumb')
    <nav class="flex" aria-label="Breadcrumb">
        <ol role="list" class="flex items-center space-x-4">
            <li>
                <div>
                    <a href="{{ route('admin.dashboard') ?? '#' }}" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        <span class="sr-only">Dashboard</span>
                    </a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                    </svg>
                    <span class="ml-4 text-sm font-medium text-gray-900 dark:text-white">Themes</span>
                </div>
            </li>
        </ol>
    </nav>
@endsection

@section('content')
    <!-- Page header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
            Blog Themes
        </h1>
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Customize the appearance and layout of your blog. Currently showing available themes for your Laravel blog.
        </p>
    </div>

    <!-- Current Active Theme -->
    <div class="mb-8">
        <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Current Active Theme</h3>
                    <span class="inline-flex items-center rounded-full bg-green-100 dark:bg-green-900/20 px-2.5 py-0.5 text-xs font-medium text-green-800 dark:text-green-400">
                        Active
                    </span>
                </div>
            </div>
            <div class="p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex items-center space-x-6">
                        <div class="flex-shrink-0">
                            <div class="h-24 w-32 rounded-lg bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center shadow-lg">
                                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-xl font-semibold text-gray-900 dark:text-white">Default Theme</h4>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Clean and modern default theme for Laravel blogs
                            </p>
                            <div class="flex items-center space-x-4 mt-2 text-xs text-gray-500 dark:text-gray-400">
                                <span>Version: 1.0.0</span>
                                <span>•</span>
                                <span>Author: Laravel Team</span>
                                <span>•</span>
                                <span>Last Updated: March 2024</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 lg:mt-0 flex items-center space-x-3">
                        <button type="button" 
                                class="inline-flex items-center rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Customize
                        </button>
                        <button type="button" 
                                class="inline-flex items-center rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                            </svg>
                            Preview
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Theme Customization Options -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Theme Settings -->
        <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Theme Settings</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Customize the appearance of your blog theme</p>
            </div>
            <form class="p-6 space-y-6">
                <!-- Primary Color -->
                <div>
                    <label for="primary_color" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                        Primary Color
                    </label>
                    <div class="mt-2 flex items-center space-x-3">
                        <input type="color" 
                               name="primary_color" 
                               id="primary_color"
                               class="h-10 w-10 rounded border border-gray-300 dark:border-gray-600 cursor-pointer"
                               value="#3b82f6">
                        <input type="text" 
                               class="flex-1 rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                               placeholder="#3b82f6"
                               value="#3b82f6">
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Used for links, buttons, and accents</p>
                </div>

                <!-- Layout Width -->
                <div>
                    <label for="layout_width" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                        Layout Width
                    </label>
                    <div class="mt-2">
                        <select name="layout_width" 
                                id="layout_width"
                                class="block w-full rounded-md border-0 py-2 pl-3 pr-10 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500">
                            <option value="container">Container (1200px max)</option>
                            <option value="wide" selected>Wide (1400px max)</option>
                            <option value="full">Full Width</option>
                        </select>
                    </div>
                </div>

                <!-- Typography -->
                <div>
                    <label for="font_family" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                        Font Family
                    </label>
                    <div class="mt-2">
                        <select name="font_family" 
                                id="font_family"
                                class="block w-full rounded-md border-0 py-2 pl-3 pr-10 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500">
                            <option value="figtree" selected>Figtree (Default)</option>
                            <option value="inter">Inter</option>
                            <option value="roboto">Roboto</option>
                            <option value="open-sans">Open Sans</option>
                            <option value="source-sans">Source Sans Pro</option>
                        </select>
                    </div>
                </div>

                <!-- Header Style -->
                <div>
                    <label class="block text-sm font-medium leading-6 text-gray-900 dark:text-white mb-3">
                        Header Style
                    </label>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="radio" 
                                   name="header_style" 
                                   value="classic" 
                                   checked
                                   class="h-4 w-4 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500">
                            <label class="ml-3 text-sm text-gray-900 dark:text-white">Classic - Logo + Navigation</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" 
                                   name="header_style" 
                                   value="centered"
                                   class="h-4 w-4 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500">
                            <label class="ml-3 text-sm text-gray-900 dark:text-white">Centered - Logo in center</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" 
                                   name="header_style" 
                                   value="minimal"
                                   class="h-4 w-4 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500">
                            <label class="ml-3 text-sm text-gray-900 dark:text-white">Minimal - Text only</label>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div>
                    <label class="block text-sm font-medium leading-6 text-gray-900 dark:text-white mb-3">
                        Sidebar Position
                    </label>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="radio" 
                                   name="sidebar_position" 
                                   value="right" 
                                   checked
                                   class="h-4 w-4 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500">
                            <label class="ml-3 text-sm text-gray-900 dark:text-white">Right Sidebar</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" 
                                   name="sidebar_position" 
                                   value="left"
                                   class="h-4 w-4 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500">
                            <label class="ml-3 text-sm text-gray-900 dark:text-white">Left Sidebar</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" 
                                   name="sidebar_position" 
                                   value="none"
                                   class="h-4 w-4 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500">
                            <label class="ml-3 text-sm text-gray-900 dark:text-white">No Sidebar (Full Width)</label>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                    <button type="submit" 
                            class="flex-1 rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 transition-colors">
                        Save Changes
                    </button>
                    <button type="button" 
                            class="rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        Reset
                    </button>
                </div>
            </form>
        </div>

        <!-- Theme Preview -->
        <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Live Preview</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">See how your changes will look</p>
            </div>
            <div class="p-6">
                <!-- Mini preview of the theme -->
                <div class="rounded-lg border-2 border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 p-4 space-y-4">
                    <!-- Header Preview -->
                    <div class="flex items-center justify-between p-3 bg-white dark:bg-gray-800 rounded shadow-sm">
                        <div class="flex items-center space-x-3">
                            <div class="h-6 w-6 rounded bg-primary-600"></div>
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">Blog Name</div>
                        </div>
                        <div class="flex space-x-3 text-xs text-gray-600 dark:text-gray-400">
                            <span>Home</span>
                            <span>About</span>
                            <span>Contact</span>
                        </div>
                    </div>

                    <!-- Content Preview -->
                    <div class="grid grid-cols-3 gap-3">
                        <div class="col-span-2 space-y-2">
                            <div class="h-3 bg-gray-300 dark:bg-gray-600 rounded"></div>
                            <div class="h-2 bg-gray-200 dark:bg-gray-500 rounded w-3/4"></div>
                            <div class="h-2 bg-gray-200 dark:bg-gray-500 rounded w-1/2"></div>
                            <div class="h-16 bg-gray-100 dark:bg-gray-600 rounded mt-3"></div>
                        </div>
                        <div class="space-y-2">
                            <div class="h-2 bg-gray-200 dark:bg-gray-500 rounded"></div>
                            <div class="h-2 bg-gray-200 dark:bg-gray-500 rounded w-3/4"></div>
                            <div class="h-8 bg-gray-100 dark:bg-gray-600 rounded mt-2"></div>
                        </div>
                    </div>

                    <!-- Footer Preview -->
                    <div class="p-2 bg-gray-800 dark:bg-gray-900 rounded text-center">
                        <div class="h-2 bg-gray-600 rounded w-1/3 mx-auto"></div>
                    </div>
                </div>

                <!-- Color Preview -->
                <div class="mt-6">
                    <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-3">Color Palette</h4>
                    <div class="grid grid-cols-5 gap-2">
                        <div class="text-center">
                            <div class="h-8 w-full rounded bg-primary-600 mb-1"></div>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Primary</span>
                        </div>
                        <div class="text-center">
                            <div class="h-8 w-full rounded bg-gray-600 dark:bg-gray-400 mb-1"></div>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Text</span>
                        </div>
                        <div class="text-center">
                            <div class="h-8 w-full rounded bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 mb-1"></div>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Background</span>
                        </div>
                        <div class="text-center">
                            <div class="h-8 w-full rounded bg-green-500 mb-1"></div>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Success</span>
                        </div>
                        <div class="text-center">
                            <div class="h-8 w-full rounded bg-red-500 mb-1"></div>
                            <span class="text-xs text-gray-500 dark:text-gray-400">Error</span>
                        </div>
                    </div>
                </div>

                <!-- Typography Preview -->
                <div class="mt-6">
                    <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-3">Typography</h4>
                    <div class="space-y-2 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                        <div class="text-lg font-bold text-gray-900 dark:text-white">Heading Example</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            This is how your blog content will appear with the selected font family and styling options.
                        </div>
                        <div class="text-xs text-primary-600 dark:text-primary-400 underline cursor-pointer">
                            Link Example
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-6 flex gap-3">
                    <button type="button" 
                            class="flex-1 rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        <svg class="h-4 w-4 mr-2 inline" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                        </svg>
                        Full Preview
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Available Themes (Future) -->
    <div class="mt-8">
        <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">More Themes (Coming Soon)</h3>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Additional themes will be available in future updates</p>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Coming Soon Theme Cards -->
                    <div class="relative rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 p-6 text-center opacity-50">
                        <div class="mx-auto h-16 w-20 rounded bg-gradient-to-br from-purple-400 to-pink-400 mb-4 flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                            </svg>
                        </div>
                        <h4 class="text-sm font-medium text-gray-900 dark:text-white">Elegant Theme</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Coming Soon</p>
                    </div>

                    <div class="relative rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 p-6 text-center opacity-50">
                        <div class="mx-auto h-16 w-20 rounded bg-gradient-to-br from-green-400 to-blue-400 mb-4 flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                            </svg>
                        </div>
                        <h4 class="text-sm font-medium text-gray-900 dark:text-white">Minimal Theme</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Coming Soon</p>
                    </div>

                    <div class="relative rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600 p-6 text-center opacity-50">
                        <div class="mx-auto h-16 w-20 rounded bg-gradient-to-br from-orange-400 to-red-400 mb-4 flex items-center justify-center">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25" />
                            </svg>
                        </div>
                        <h4 class="text-sm font-medium text-gray-900 dark:text-white">Magazine Theme</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Coming Soon</p>
                    </div>
                </div>
                
                <div class="mt-6 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        More themes will be added in future releases. For now, you can customize the default theme to match your brand.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Sync color picker with text input
    const primaryColorPicker = document.getElementById('primary_color');
    const primaryColorText = primaryColorPicker.nextElementSibling;

    primaryColorPicker.addEventListener('input', function(e) {
        primaryColorText.value = e.target.value;
        updatePreviewColors();
    });

    primaryColorText.addEventListener('input', function(e) {
        if (/^#[0-9A-F]{6}$/i.test(e.target.value)) {
            primaryColorPicker.value = e.target.value;
            updatePreviewColors();
        }
    });

    // Update preview colors
    function updatePreviewColors() {
        const primaryColor = primaryColorPicker.value;
        
        // Update preview elements
        const previewElements = document.querySelectorAll('.bg-primary-600, [class*="bg-primary-"]');
        previewElements.forEach(element => {
            // This would update the preview in a real implementation
            element.style.backgroundColor = primaryColor;
        });
    }

    // Form change listeners for live preview
    document.querySelectorAll('input[name="header_style"], input[name="sidebar_position"]').forEach(input => {
        input.addEventListener('change', function() {
            // Update preview layout based on selection
            updatePreviewLayout();
        });
    });

    function updatePreviewLayout() {
        // This would update the preview layout in a real implementation
        console.log('Layout updated');
    }

    // Initialize
    updatePreviewColors();
</script>
@endpush
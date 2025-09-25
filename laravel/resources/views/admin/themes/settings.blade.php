@extends('admin.layouts.app')

@section('title', 'Theme Settings - ' . $theme->name)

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
                    <a href="{{ route('admin.themes.index') }}" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">Themes</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                    </svg>
                    <span class="ml-4 text-sm font-medium text-gray-900 dark:text-white">Settings</span>
                </div>
            </li>
        </ol>
    </nav>
@endsection

@section('content')
    <!-- Page header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    {{ $theme->name }} Settings
                </h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Customize the appearance and behavior of your theme.
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.themes.index') }}" 
                   class="inline-flex items-center rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    Back to Themes
                </a>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ session('error') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Theme Settings Form -->
    <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Theme Configuration</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Adjust theme settings to customize your blog's appearance</p>
        </div>
        <form action="{{ route('admin.themes.updateSettings', $theme) }}" method="POST" class="p-6 space-y-8">
            @csrf
            @method('PUT')

            <!-- Colors Section -->
            <div>
                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Colors</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="colors_primary" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Primary Color
                        </label>
                        <div class="mt-2 flex items-center space-x-3">
                            <input type="color" 
                                   name="settings[colors][primary]" 
                                   id="colors_primary"
                                   value="{{ $theme->getSetting('colors.primary', '#3B82F6') }}"
                                   class="h-10 w-16 rounded border border-gray-300 dark:border-gray-600 cursor-pointer">
                            <input type="text" 
                                   value="{{ $theme->getSetting('colors.primary', '#3B82F6') }}"
                                   class="flex-1 rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500">
                        </div>
                    </div>
                    
                    <div>
                        <label for="colors_accent" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Accent Color
                        </label>
                        <div class="mt-2 flex items-center space-x-3">
                            <input type="color" 
                                   name="settings[colors][accent]" 
                                   id="colors_accent"
                                   value="{{ $theme->getSetting('colors.accent', '#10B981') }}"
                                   class="h-10 w-16 rounded border border-gray-300 dark:border-gray-600 cursor-pointer">
                            <input type="text" 
                                   value="{{ $theme->getSetting('colors.accent', '#10B981') }}"
                                   class="flex-1 rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Layout Section -->
            <div>
                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Layout</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="layout_container_width" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Container Width
                        </label>
                        <select name="settings[layout][container_width]" 
                                id="layout_container_width"
                                class="mt-2 block w-full rounded-md border-0 py-2 pl-3 pr-10 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500">
                            <option value="1200px" {{ $theme->getSetting('layout.container_width') === '1200px' ? 'selected' : '' }}>1200px (Default)</option>
                            <option value="1400px" {{ $theme->getSetting('layout.container_width') === '1400px' ? 'selected' : '' }}>1400px (Wide)</option>
                            <option value="100%" {{ $theme->getSetting('layout.container_width') === '100%' ? 'selected' : '' }}>Full Width</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                            Header Options
                        </label>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <input type="hidden" name="settings[layout][header_sticky]" value="0">
                                <input type="checkbox" 
                                       name="settings[layout][header_sticky]" 
                                       value="1"
                                       {{ $theme->getSetting('layout.header_sticky') ? 'checked' : '' }}
                                       class="h-4 w-4 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500 rounded">
                                <label class="ml-3 text-sm text-gray-900 dark:text-white">Sticky Header</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Blog Settings -->
            <div>
                <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Blog Settings</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="blog_posts_per_page" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Posts per Page
                        </label>
                        <input type="number" 
                               name="settings[blog][posts_per_page]"
                               id="blog_posts_per_page"
                               value="{{ $theme->getSetting('blog.posts_per_page', 12) }}"
                               min="1" 
                               max="50"
                               class="mt-2 block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">
                            Display Options
                        </label>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <input type="hidden" name="settings[blog][show_reading_time]" value="0">
                                <input type="checkbox" 
                                       name="settings[blog][show_reading_time]" 
                                       value="1"
                                       {{ $theme->getSetting('blog.show_reading_time') ? 'checked' : '' }}
                                       class="h-4 w-4 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500 rounded">
                                <label class="ml-3 text-sm text-gray-900 dark:text-white">Show Reading Time</label>
                            </div>
                            <div class="flex items-center">
                                <input type="hidden" name="settings[blog][show_author]" value="0">
                                <input type="checkbox" 
                                       name="settings[blog][show_author]" 
                                       value="1"
                                       {{ $theme->getSetting('blog.show_author') ? 'checked' : '' }}
                                       class="h-4 w-4 border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500 rounded">
                                <label class="ml-3 text-sm text-gray-900 dark:text-white">Show Author</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                <button type="submit" 
                        class="flex-1 rounded-md bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 transition-colors">
                    Save Settings
                </button>
                <button type="button" 
                        onclick="if(confirm('Are you sure you want to reset all settings to default values?')) { document.getElementById('reset-form').submit(); }"
                        class="rounded-md bg-white dark:bg-gray-700 px-4 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Reset to Default
                </button>
            </div>
        </form>
    </div>

    <!-- Hidden form for reset functionality -->
    <form id="reset-form" action="{{ route('admin.themes.reset', $theme) }}" method="POST" style="display: none;">
        @csrf
    </form>
@endsection

@push('scripts')
<script>
    // Sync color pickers with text inputs
    document.querySelectorAll('input[type="color"]').forEach(colorPicker => {
        const textInput = colorPicker.nextElementSibling;
        
        colorPicker.addEventListener('input', function(e) {
            textInput.value = e.target.value;
        });

        textInput.addEventListener('input', function(e) {
            if (/^#[0-9A-F]{6}$/i.test(e.target.value)) {
                colorPicker.value = e.target.value;
            }
        });
    });
</script>
@endpush

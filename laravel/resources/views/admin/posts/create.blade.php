@extends('admin.layouts.app')

@section('title', 'Create New Post')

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
                    <a href="{{ route('admin.posts.index') ?? '#' }}" class="ml-4 text-sm font-medium text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">Posts</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                    </svg>
                    <span class="ml-4 text-sm font-medium text-gray-900 dark:text-white">Create New Post</span>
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
                    Create New Post
                </h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Write and publish a new blog post for your audience.
                </p>
            </div>
            <div class="flex items-center gap-x-3">
                <a href="{{ route('admin.posts.index') ?? '#' }}" 
                   class="inline-flex items-center rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    Cancel
                </a>
            </div>
        </div>
    </div>

    <form action="#" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Post Title -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <div>
                            <label for="title" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                Post Title *
                            </label>
                            <div class="mt-2">
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       required
                                       class="block w-full rounded-md border-0 py-3 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500 text-lg font-medium"
                                       placeholder="Enter your post title..."
                                       value="{{ old('title') }}">
                                @error('title')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Slug -->
                        <div class="mt-4">
                            <label for="slug" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                URL Slug
                            </label>
                            <div class="mt-2">
                                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus-within:ring-2 focus-within:ring-inset focus-within:ring-primary-600 dark:focus-within:ring-primary-500">
                                    <span class="flex select-none items-center pl-3 text-gray-500 dark:text-gray-400 text-sm">yoursite.com/posts/</span>
                                    <input type="text" 
                                           name="slug" 
                                           id="slug" 
                                           class="block flex-1 border-0 bg-transparent py-2 pl-1 text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-0 text-sm"
                                           placeholder="auto-generated-from-title"
                                           value="{{ old('slug') }}">
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Leave blank to auto-generate from title</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Post Content -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <div>
                            <label for="content" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white mb-4">
                                Content *
                            </label>
                            
                            <!-- Editor Toolbar -->
                            <div class="border border-gray-300 dark:border-gray-600 rounded-t-md bg-gray-50 dark:bg-gray-700 px-3 py-2">
                                <div class="flex items-center space-x-1">
                                    <button type="button" 
                                            class="inline-flex items-center px-2 py-1 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-600 border border-gray-300 dark:border-gray-500 rounded hover:bg-gray-50 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 7.5l3 2.25-3 2.25m4.5 0h3m-9 8.25h13.5A2.25 2.25 0 0021 18V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v12a2.25 2.25 0 002.25 2.25z" />
                                        </svg>
                                    </button>
                                    <button type="button" 
                                            class="inline-flex items-center px-2 py-1 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-600 border border-gray-300 dark:border-gray-500 rounded hover:bg-gray-50 dark:hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </button>
                                    <div class="h-4 w-px bg-gray-300 dark:bg-gray-500"></div>
                                    <span class="text-xs text-gray-500 dark:text-gray-400">Markdown supported</span>
                                </div>
                            </div>
                            
                            <!-- Text Area -->
                            <textarea name="content" 
                                      id="content" 
                                      rows="20" 
                                      required
                                      class="block w-full rounded-b-md border-0 py-3 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500 resize-none"
                                      placeholder="Write your post content here... You can use Markdown syntax.">{{ old('content') }}</textarea>
                            @error('content')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- SEO Settings -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white mb-4">
                            SEO Settings
                        </h3>
                        
                        <div class="space-y-4">
                            <!-- Meta Description -->
                            <div>
                                <label for="meta_description" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                    Meta Description
                                </label>
                                <div class="mt-2">
                                    <textarea name="meta_description" 
                                              id="meta_description" 
                                              rows="3"
                                              class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                              placeholder="Brief description for search engines..."
                                              maxlength="160">{{ old('meta_description') }}</textarea>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Recommended: 150-160 characters</p>
                                </div>
                            </div>

                            <!-- Focus Keywords -->
                            <div>
                                <label for="focus_keywords" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                    Focus Keywords
                                </label>
                                <div class="mt-2">
                                    <input type="text" 
                                           name="focus_keywords" 
                                           id="focus_keywords" 
                                           class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                           placeholder="keyword1, keyword2, keyword3"
                                           value="{{ old('focus_keywords') }}">
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Separate multiple keywords with commas</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Publish Settings -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white mb-4">
                            Publish Settings
                        </h3>
                        
                        <div class="space-y-4">
                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                    Status
                                </label>
                                <div class="mt-2">
                                    <select name="status" 
                                            id="status"
                                            class="block w-full rounded-md border-0 py-2 pl-3 pr-10 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500">
                                        <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                                        <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Publish Date -->
                            <div>
                                <label for="published_at" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                    Publish Date
                                </label>
                                <div class="mt-2">
                                    <input type="datetime-local" 
                                           name="published_at" 
                                           id="published_at"
                                           class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                           value="{{ old('published_at') }}">
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="mt-6 space-y-3">
                            <button type="submit" 
                                    name="action" 
                                    value="publish"
                                    class="flex w-full justify-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 transition-colors">
                                Publish Post
                            </button>
                            <button type="submit" 
                                    name="action" 
                                    value="draft"
                                    class="flex w-full justify-center rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                Save as Draft
                            </button>
                            <button type="button" 
                                    class="flex w-full justify-center rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                Preview
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Categories -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white mb-4">
                            Categories
                        </h3>
                        
                        <div class="space-y-3">
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       name="categories[]" 
                                       value="technology"
                                       class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500">
                                <label class="ml-3 text-sm text-gray-900 dark:text-white">Technology</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       name="categories[]" 
                                       value="tutorial"
                                       class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500">
                                <label class="ml-3 text-sm text-gray-900 dark:text-white">Tutorial</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       name="categories[]" 
                                       value="news"
                                       class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500">
                                <label class="ml-3 text-sm text-gray-900 dark:text-white">News</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" 
                                       name="categories[]" 
                                       value="personal"
                                       class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-primary-600 focus:ring-primary-600 dark:focus:ring-primary-500">
                                <label class="ml-3 text-sm text-gray-900 dark:text-white">Personal</label>
                            </div>
                        </div>
                        
                        <div class="mt-4">
                            <button type="button" 
                                    class="text-sm font-medium text-primary-600 dark:text-primary-400 hover:text-primary-500 dark:hover:text-primary-300 transition-colors">
                                + Add New Category
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tags -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white mb-4">
                            Tags
                        </h3>
                        
                        <div>
                            <input type="text" 
                                   name="tags" 
                                   id="tags"
                                   class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                   placeholder="Add tags separated by commas"
                                   value="{{ old('tags') }}">
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Popular tags: Laravel, PHP, JavaScript, Vue.js, React
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Featured Image -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white mb-4">
                            Featured Image
                        </h3>
                        
                        <div class="mt-2 flex justify-center rounded-lg border border-dashed border-gray-900/25 dark:border-gray-600 px-6 py-10">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" />
                                </svg>
                                <div class="mt-4 flex text-sm leading-6 text-gray-600 dark:text-gray-400">
                                    <label for="featured_image" class="relative cursor-pointer rounded-md bg-white dark:bg-gray-800 font-semibold text-primary-600 dark:text-primary-400 focus-within:outline-none focus-within:ring-2 focus-within:ring-primary-600 focus-within:ring-offset-2 dark:focus-within:ring-primary-500 hover:text-primary-500 dark:hover:text-primary-300">
                                        <span>Upload a file</span>
                                        <input id="featured_image" name="featured_image" type="file" class="sr-only" accept="image/*">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs leading-5 text-gray-600 dark:text-gray-400">PNG, JPG, GIF up to 2MB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection


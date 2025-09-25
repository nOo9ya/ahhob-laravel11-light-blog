@extends('admin.layouts.app')

@section('title', '태그 관리')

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
                    <span class="ml-4 text-sm font-medium text-gray-900 dark:text-white">태그 관리</span>
                </div>
            </li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- Add New Tag Form -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">새 태그 추가</h3>
                </div>
                <form class="p-6" action="{{ route('admin.tags.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                태그명 *
                            </label>
                            <div class="mt-2">
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       required
                                       class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                       placeholder="태그명 입력"
                                       value="{{ old('name') }}">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Slug -->
                        <div>
                            <label for="slug" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                슬러그
                            </label>
                            <div class="mt-2">
                                <input type="text" 
                                       name="slug" 
                                       id="slug"
                                       class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                       placeholder="tag-slug"
                                       value="{{ old('slug') }}">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">비워두면 태그명에서 자동 생성됩니다</p>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                설명
                            </label>
                            <div class="mt-2">
                                <textarea name="description" 
                                          id="description" 
                                          rows="3"
                                          class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                          placeholder="이 태그에 대한 간단한 설명을 입력하세요...">{{ old('description') }}</textarea>
                            </div>
                        </div>

                        <!-- Color -->
                        <div>
                            <label for="color" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                색상
                            </label>
                            <div class="mt-2">
                                <div class="flex items-center space-x-3">
                                    <input type="color" 
                                           name="color" 
                                           id="color"
                                           class="h-10 w-10 rounded border border-gray-300 dark:border-gray-600 cursor-pointer"
                                           value="{{ old('color', '#10b981') }}">
                                    <input type="text" 
                                           class="flex-1 rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                           placeholder="#10b981"
                                           value="{{ old('color', '#10b981') }}">
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">태그 배지와 시각적 구분에 사용됩니다</p>
                            </div>
                        </div>

                        <!-- Quick Add Tags -->
                        <div>
                            <label class="block text-sm font-medium leading-6 text-gray-900 dark:text-white mb-2">
                                인기 태그 빠른 추가
                            </label>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" 
                                        class="quick-tag-btn inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500 transition-colors"
                                        data-tag="Laravel">
                                    Laravel
                                </button>
                                <button type="button" 
                                        class="quick-tag-btn inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500 transition-colors"
                                        data-tag="PHP">
                                    PHP
                                </button>
                                <button type="button" 
                                        class="quick-tag-btn inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500 transition-colors"
                                        data-tag="JavaScript">
                                    JavaScript
                                </button>
                                <button type="button" 
                                        class="quick-tag-btn inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500 transition-colors"
                                        data-tag="Vue.js">
                                    Vue.js
                                </button>
                                <button type="button" 
                                        class="quick-tag-btn inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500 transition-colors"
                                        data-tag="React">
                                    React
                                </button>
                                <button type="button" 
                                        class="quick-tag-btn inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700 px-2.5 py-0.5 text-xs font-medium text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-primary-500 transition-colors"
                                        data-tag="CSS">
                                    CSS
                                </button>
                            </div>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">클릭하여 일반적인 태그를 빠르게 추가하세요</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" 
                                class="w-full flex justify-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 transition-colors">
                            태그 추가
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tags List -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">전체 태그</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">블로그 태그를 관리하세요</p>
                    </div>
                    <div class="mt-4 sm:mt-0">
                        <div class="flex items-center space-x-2">
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input type="text" 
                                       placeholder="태그 검색..."
                                       class="block w-full rounded-md border-0 py-2 pl-10 pr-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500 sm:text-sm sm:leading-6">
                            </div>
                            <select class="block rounded-md border-0 py-2 pl-3 pr-10 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:ring-2 focus:ring-primary-600 dark:focus:ring-primary-500 sm:text-sm sm:leading-6">
                                <option>가장 많이 사용됨</option>
                                <option>가장 적게 사용됨</option>
                                <option>가나다순</option>
                                <option>가나다 역순</option>
                                <option>최신순</option>
                                <option>오래된 순</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Tags Grid -->
                <div class="p-6">
                    @forelse($tags as $tag)
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="relative group bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="h-6 w-6 rounded-full" style="background-color: {{ $tag->color ?? '#10b981' }}"></div>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-900 dark:text-white">{{ $tag->name }}</h4>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $tag->slug }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="inline-flex items-center rounded-full bg-primary-100 dark:bg-primary-900/20 px-2.5 py-0.5 text-xs font-medium text-primary-800 dark:text-primary-400">
                                        {{ $tag->posts_count ?? 0 }}개 게시물
                                    </span>
                                    <div class="opacity-0 group-hover:opacity-100 transition-opacity flex items-center space-x-1">
                                        <a href="{{ route('admin.tags.edit', $tag) }}"
                                                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                                            </svg>
                                        </a>
                                        <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}" class="inline" onsubmit="return confirm('정말 이 태그를 삭제하시겠습니까?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-gray-400 hover:text-red-600 dark:hover:text-red-400">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @if($tag->description)
                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $tag->description }}</p>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">태그가 없습니다</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">첫 번째 태그를 생성해보세요.</p>
                    </div>
                    @endforelse

                    <!-- Pagination -->
                    @if($tags->hasPages())
                    <div class="mt-6">
                        {{ $tags->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Auto-generate slug from name
    document.getElementById('name').addEventListener('input', function(e) {
        const name = e.target.value;
        const slug = name
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');
        
        document.getElementById('slug').value = slug;
    });

    // Sync color picker with text input
    const colorPicker = document.getElementById('color');
    const colorText = colorPicker.nextElementSibling;

    colorPicker.addEventListener('input', function(e) {
        colorText.value = e.target.value;
    });

    colorText.addEventListener('input', function(e) {
        if (/^#[0-9A-F]{6}$/i.test(e.target.value)) {
            colorPicker.value = e.target.value;
        }
    });

    // Quick tag buttons
    document.querySelectorAll('.quick-tag-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const tagName = this.dataset.tag;
            document.getElementById('name').value = tagName;
            
            // Trigger input event to generate slug
            document.getElementById('name').dispatchEvent(new Event('input'));
            
            // Generate random color for the tag
            const colors = ['#ef4444', '#f97316', '#f59e0b', '#eab308', '#84cc16', '#22c55e', '#10b981', '#14b8a6', '#06b6d4', '#0ea5e9', '#3b82f6', '#6366f1', '#8b5cf6', '#a855f7', '#d946ef', '#ec4899', '#f43f5e'];
            const randomColor = colors[Math.floor(Math.random() * colors.length)];
            
            colorPicker.value = randomColor;
            colorText.value = randomColor;
        });
    });
</script>
@endpush
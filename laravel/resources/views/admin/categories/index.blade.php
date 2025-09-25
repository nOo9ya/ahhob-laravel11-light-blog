@extends('admin.layouts.app')

@section('title', '카테고리 관리')

@section('breadcrumb')
    <nav class="flex" aria-label="Breadcrumb">
        <ol role="list" class="flex items-center space-x-4">
            <li>
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                        </svg>
                        <span class="sr-only">대시보드</span>
                    </a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                    </svg>
                    <span class="ml-4 text-sm font-medium text-gray-900 dark:text-white">카테고리 관리</span>
                </div>
            </li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
        <!-- 새 카테고리 생성 폼 -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">새 카테고리 추가</h3>
                </div>
                <form class="p-6" action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="space-y-6">
                        <!-- Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                카테고리명 *
                            </label>
                            <div class="mt-2">
                                <input type="text" 
                                       name="name" 
                                       id="name" 
                                       required
                                       class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                       placeholder="카테고리명을 입력하세요"
                                       value="{{ old('name') }}">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Slug -->
                        <div>
                            <label for="slug" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                URL 슬러그
                            </label>
                            <div class="mt-2">
                                <input type="text" 
                                       name="slug" 
                                       id="slug"
                                       class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                       placeholder="카테고리-슬러그"
                                       value="{{ old('slug') }}">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">비워두면 카테고리명에서 자동 생성됩니다</p>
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
                                          rows="4"
                                          class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                          placeholder="이 카테고리에 대한 간단한 설명...">{{ old('description') }}</textarea>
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
                                           value="{{ old('color', '#3b82f6') }}">
                                    <input type="text" 
                                           class="flex-1 rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500"
                                           placeholder="#3b82f6"
                                           value="{{ old('color', '#3b82f6') }}">
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">카테고리 배지 및 시각적 식별에 사용됩니다</p>
                            </div>
                        </div>

                        <!-- Parent Category -->
                        <div>
                            <label for="parent_id" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                상위 카테고리
                            </label>
                            <div class="mt-2">
                                <select name="parent_id" 
                                        id="parent_id"
                                        class="block w-full rounded-md border-0 py-2 pl-3 pr-10 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500">
                                    <option value="">없음 (최상위 레벨)</option>
                                    @forelse($categories->where('parent_id', null) as $parentCategory)
                                        <option value="{{ $parentCategory->id }}">{{ $parentCategory->name }}</option>
                                    @empty
                                        <!-- 상위 카테고리 없음 -->
                                    @endforelse
                                </select>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">상위 카테고리를 선택하여 계층구조를 만드세요</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <button type="submit" 
                                class="w-full flex justify-center rounded-md bg-primary-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-primary-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600 transition-colors">
                            카테고리 추가
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 카테고리 목록 -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">전체 카테고리</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">블로그 카테고리를 관리하세요</p>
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
                                       placeholder="카테고리 검색..."
                                       class="block w-full rounded-md border-0 py-2 pl-10 pr-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:focus:ring-primary-500 sm:text-sm sm:leading-6">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 카테고리 테이블 -->
                <div class="flow-root">
                    <div class="-mx-6 -my-2 overflow-x-auto">
                        <div class="inline-block min-w-full py-2 align-middle">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900/50">
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                            카테고리명
                                        </th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                            슬러그
                                        </th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                            포스트 수
                                        </th>
                                        <th scope="col" class="relative py-3.5 pl-3 pr-6">
                                            <span class="sr-only">관리</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                                    @forelse($categories as $category)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                            <td class="whitespace-nowrap py-4 pl-6 pr-3">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0 h-8 w-8">
                                                        <div class="h-8 w-8 rounded-full flex items-center justify-center" style="background-color: {{ $category->color ?? '#6B7280' }}">
                                                            <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <div class="ml-4">
                                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                            @if($category->parent_id)
                                                                <span class="text-gray-400">→ </span>
                                                            @endif
                                                            {{ $category->name }}
                                                        </div>
                                                        @if($category->description)
                                                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                                                {{ Str::limit($category->description, 50) }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                                <code class="bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded text-xs text-gray-800 dark:text-gray-200">
                                                    {{ $category->slug }}
                                                </code>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm">
                                                <span class="inline-flex items-center rounded-full bg-blue-100 dark:bg-blue-900/20 px-2.5 py-0.5 text-xs font-medium text-blue-800 dark:text-blue-400">
                                                    {{ number_format($category->posts_count) }}개 포스트
                                                </span>
                                            </td>
                                            <td class="relative whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium">
                                                <div class="flex justify-end items-center space-x-2">
                                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                                       class="text-blue-600 dark:text-blue-400 hover:text-blue-900 dark:hover:text-blue-300 transition-colors">
                                                        수정
                                                    </a>
                                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline-block"
                                                          onsubmit="return confirm('정말로 이 카테고리를 삭제하시겠습니까?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300 transition-colors">
                                                            삭제
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-12 text-center">
                                                <div class="text-gray-500 dark:text-gray-400">
                                                    <svg class="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-1">카테고리 없음</h3>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400">아직 생성된 카테고리가 없습니다. 첫 번째 카테고리를 추가해보세요!</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>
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
</script>
@endpush
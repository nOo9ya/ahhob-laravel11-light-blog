@extends('admin.layouts.app')

@section('title', '새 포스트 작성')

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
                    <a href="{{ route('admin.posts.index') }}" class="ml-4 text-sm font-medium text-gray-400 hover:text-gray-500 dark:hover:text-gray-300">포스트 관리</a>
                </div>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="h-5 w-5 flex-shrink-0 text-gray-300 dark:text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                    </svg>
                    <span class="ml-4 text-sm font-medium text-gray-900 dark:text-white">새 포스트 작성</span>
                </div>
            </li>
        </ol>
    </nav>
@endsection

@section('content')
    <!-- 페이지 헤더 -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    새 포스트 작성
                </h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    독자들을 위한 새로운 블로그 포스트를 작성하고 발행하세요.
                </p>
            </div>
            <div class="flex items-center gap-x-3">
                <a href="{{ route('admin.posts.index') }}" 
                   class="inline-flex items-center rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                    취소
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <!-- 메인 콘텐츠 -->
            <div class="lg:col-span-2 space-y-6">
                <!-- 포스트 제목 -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <div>
                            <label for="title" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                포스트 제목 *
                            </label>
                            <div class="mt-2">
                                <input type="text" 
                                       name="title" 
                                       id="title" 
                                       required
                                       class="block w-full rounded-md border-0 py-3 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-blue-600 dark:focus:ring-blue-500 text-lg font-medium"
                                       placeholder="포스트 제목을 입력하세요..."
                                       value="{{ old('title') }}">
                                @error('title')
                                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- URL 슬러그 -->
                        <div class="mt-4">
                            <label for="slug" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                URL 슬러그
                            </label>
                            <div class="mt-2">
                                <div class="flex rounded-md shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus-within:ring-2 focus-within:ring-inset focus-within:ring-blue-600 dark:focus-within:ring-blue-500">
                                    <span class="flex select-none items-center pl-3 text-gray-500 dark:text-gray-400 text-sm">yoursite.com/posts/</span>
                                    <input type="text" 
                                           name="slug" 
                                           id="slug" 
                                           class="block flex-1 border-0 bg-transparent py-2 pl-1 text-gray-900 dark:text-white placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-0 text-sm"
                                           placeholder="제목에서-자동-생성"
                                           value="{{ old('slug') }}">
                                </div>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">비워두면 제목에서 자동으로 생성됩니다</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 포스트 콘텐츠 -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <div>
                            <label for="content" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white mb-4">
                                콘텐츠 *
                            </label>
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                <!-- 마크다운 에디터 -->
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-2">마크다운 편집</h4>
                                    <textarea name="content"
                                              id="content"
                                              rows="20"
                                              required
                                              class="markdown-editor block w-full rounded-md border-0 py-3 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-blue-600 dark:focus:ring-blue-500 resize-none font-mono text-sm"
                                              placeholder="포스트 내용을 여기에 작성하세요... 마크다운 문법을 사용할 수 있습니다.">{{ old('content') }}</textarea>
                                </div>
                                <!-- 미리보기 -->
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900 dark:text-white mb-2">미리보기</h4>
                                    <div id="preview"
                                         class="w-full h-[520px] p-4 rounded-md border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-900 overflow-y-auto prose prose-sm dark:prose-invert max-w-none">
                                        <div class="text-gray-500 dark:text-gray-400 italic">
                                            콘텐츠를 입력하면 여기에 미리보기가 표시됩니다...
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @error('content')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- SEO 설정 -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white mb-4">
                            SEO 설정
                        </h3>
                        
                        <div class="space-y-4">
                            <!-- 메타 설명 -->
                            <div>
                                <label for="meta_description" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                    메타 설명
                                </label>
                                <div class="mt-2">
                                    <textarea name="meta_description" 
                                              id="meta_description" 
                                              rows="3"
                                              class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-blue-600 dark:focus:ring-blue-500"
                                              placeholder="검색 엔진을 위한 간단한 설명..."
                                              maxlength="160">{{ old('meta_description') }}</textarea>
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">권장: 150-160자</p>
                                </div>
                            </div>

                            <!-- 포커스 키워드 -->
                            <div>
                                <label for="focus_keywords" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                    포커스 키워드
                                </label>
                                <div class="mt-2">
                                    <input type="text" 
                                           name="focus_keywords" 
                                           id="focus_keywords" 
                                           class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-blue-600 dark:focus:ring-blue-500"
                                           placeholder="키워드1, 키워드2, 키워드3"
                                           value="{{ old('focus_keywords') }}">
                                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">여러 키워드를 쉼표로 구분하세요</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 사이드바 -->
            <div class="space-y-6">
                <!-- 발행 설정 -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white mb-4">
                            발행 설정
                        </h3>
                        
                        <div class="space-y-4">
                            <!-- 상태 -->
                            <div>
                                <label for="status" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                    상태
                                </label>
                                <div class="mt-2">
                                    <select name="status" 
                                            id="status"
                                            class="block w-full rounded-md border-0 py-2 pl-3 pr-10 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-blue-600 dark:focus:ring-blue-500">
                                        <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>초안</option>
                                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>발행됨</option>
                                        <option value="scheduled" {{ old('status') == 'scheduled' ? 'selected' : '' }}>예약됨</option>
                                    </select>
                                </div>
                            </div>

                            <!-- 발행 날짜 -->
                            <div>
                                <label for="published_at" class="block text-sm font-medium leading-6 text-gray-900 dark:text-white">
                                    발행 날짜
                                </label>
                                <div class="mt-2">
                                    <input type="datetime-local" 
                                           name="published_at" 
                                           id="published_at"
                                           class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 focus:ring-2 focus:ring-inset focus:ring-blue-600 dark:focus:ring-blue-500"
                                           value="{{ old('published_at') }}">
                                </div>
                            </div>
                        </div>

                        <!-- 액션 버튼 -->
                        <div class="mt-6 space-y-3">
                            <button type="submit" 
                                    name="action" 
                                    value="publish"
                                    class="flex w-full justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 transition-colors">
                                포스트 발행
                            </button>
                            <button type="submit" 
                                    name="action" 
                                    value="draft"
                                    class="flex w-full justify-center rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                초안으로 저장
                            </button>
                            <button type="button" 
                                    onclick="previewPost()"
                                    class="flex w-full justify-center rounded-md bg-white dark:bg-gray-700 px-3 py-2 text-sm font-semibold text-gray-900 dark:text-white shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                                미리보기
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 카테고리 -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white mb-4">
                            카테고리
                        </h3>
                        
                        <div class="space-y-3">
                            @if(isset($categories) && $categories->count() > 0)
                                @foreach($categories as $category)
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           name="categories[]" 
                                           value="{{ $category->id }}"
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-blue-600 focus:ring-blue-600 dark:focus:ring-blue-500">
                                    <label class="ml-3 text-sm text-gray-900 dark:text-white">{{ $category->name }}</label>
                                </div>
                                @endforeach
                            @else
                                <!-- 샘플 카테고리 -->
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           name="categories[]" 
                                           value="technology"
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-blue-600 focus:ring-blue-600 dark:focus:ring-blue-500">
                                    <label class="ml-3 text-sm text-gray-900 dark:text-white">기술</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           name="categories[]" 
                                           value="tutorial"
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-blue-600 focus:ring-blue-600 dark:focus:ring-blue-500">
                                    <label class="ml-3 text-sm text-gray-900 dark:text-white">튜토리얼</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           name="categories[]" 
                                           value="news"
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-blue-600 focus:ring-blue-600 dark:focus:ring-blue-500">
                                    <label class="ml-3 text-sm text-gray-900 dark:text-white">뉴스</label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" 
                                           name="categories[]" 
                                           value="personal"
                                           class="h-4 w-4 rounded border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-blue-600 focus:ring-blue-600 dark:focus:ring-blue-500">
                                    <label class="ml-3 text-sm text-gray-900 dark:text-white">개인</label>
                                </div>
                            @endif
                        </div>
                        
                        <div class="mt-4">
                            <a href="{{ route('admin.categories.create') }}" 
                               class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:text-blue-500 dark:hover:text-blue-300 transition-colors">
                                + 새 카테고리 추가
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 태그 -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white mb-4">
                            태그
                        </h3>
                        
                        <div>
                            <input type="text" 
                                   name="tags" 
                                   id="tags"
                                   class="block w-full rounded-md border-0 py-2 px-3 text-gray-900 dark:text-white bg-white dark:bg-gray-700 shadow-sm ring-1 ring-inset ring-gray-300 dark:ring-gray-600 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-blue-600 dark:focus:ring-blue-500"
                                   placeholder="쉼표로 구분하여 태그를 추가하세요"
                                   value="{{ old('tags') }}">
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                인기 태그: Laravel, PHP, JavaScript, Vue.js, React
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 대표 이미지 -->
                <div class="bg-white dark:bg-gray-800 shadow ring-1 ring-gray-900/5 dark:ring-gray-700 rounded-lg">
                    <div class="p-6">
                        <h3 class="text-base font-semibold leading-6 text-gray-900 dark:text-white mb-4">
                            대표 이미지
                        </h3>
                        
                        <div class="mt-2 flex justify-center rounded-lg border border-dashed border-gray-900/25 dark:border-gray-600 px-6 py-10">
                            <div class="text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-300 dark:text-gray-600" viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd" d="M1.5 6a2.25 2.25 0 012.25-2.25h16.5A2.25 2.25 0 0122.5 6v12a2.25 2.25 0 01-2.25 2.25H3.75A2.25 2.25 0 011.5 18V6zM3 16.06V18c0 .414.336.75.75.75h16.5A.75.75 0 0021 18v-1.94l-2.69-2.689a1.5 1.5 0 00-2.12 0l-.88.879.97.97a.75.75 0 11-1.06 1.06l-5.16-5.159a1.5 1.5 0 00-2.12 0L3 16.061zm10.125-7.81a1.125 1.125 0 112.25 0 1.125 1.125 0 01-2.25 0z" clip-rule="evenodd" />
                                </svg>
                                <div class="mt-4 flex text-sm leading-6 text-gray-600 dark:text-gray-400">
                                    <label for="featured_image" class="relative cursor-pointer rounded-md bg-white dark:bg-gray-800 font-semibold text-blue-600 dark:text-blue-400 focus-within:outline-none focus-within:ring-2 focus-within:ring-blue-600 focus-within:ring-offset-2 dark:focus-within:ring-blue-500 hover:text-blue-500 dark:hover:text-blue-300">
                                        <span>파일 업로드</span>
                                        <input id="featured_image" name="featured_image" type="file" class="sr-only" accept="image/*">
                                    </label>
                                    <p class="pl-1">또는 드래그 앤 드롭</p>
                                </div>
                                <p class="text-xs leading-5 text-gray-600 dark:text-gray-400">PNG, JPG, GIF 최대 2MB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script>
// 마크다운 실시간 미리보기
const contentTextarea = document.getElementById('content');
const previewDiv = document.getElementById('preview');

function updatePreview() {
    const markdownText = contentTextarea.value;
    if (markdownText.trim() === '') {
        previewDiv.innerHTML = '<div class="text-gray-500 dark:text-gray-400 italic">콘텐츠를 입력하면 여기에 미리보기가 표시됩니다...</div>';
        return;
    }

    try {
        const htmlContent = marked.parse(markdownText);
        previewDiv.innerHTML = htmlContent;
    } catch (error) {
        console.error('Markdown parsing error:', error);
        previewDiv.innerHTML = '<div class="text-red-500">마크다운 파싱 오류가 발생했습니다.</div>';
    }
}

// 실시간 업데이트
contentTextarea.addEventListener('input', updatePreview);
contentTextarea.addEventListener('keyup', updatePreview);

// 제목에서 슬러그 자동 생성
document.getElementById('title').addEventListener('input', function() {
    const title = this.value;
    const slug = title
        .toLowerCase()
        .replace(/[^a-z0-9가-힣\s-]/g, '' ) // 특수문자 제거
        .replace(/\s+/g, '-' )           // 공백을 하이픈으로
        .replace(/-+/g, '-' )           // 중복 하이픈 제거
        .trim('-');                     // 앞뒤 하이픈 제거

    const slugInput = document.getElementById('slug');
    if (slugInput.value === '' || !slugInput.dataset.manuallyEdited) {
        slugInput.value = slug;
    }
});

// 슬러그 수동 편집 감지
document.getElementById('slug').addEventListener('input', function() {
    this.dataset.manuallyEdited = 'true';
});

// 미리보기 기능
function previewPost() {
    const title = document.getElementById('title').value;
    const content = document.getElementById('content').value;

    if (!title || !content) {
        alert('제목과 내용을 입력해주세요.');
        return;
    }

    // 새 창에서 미리보기 열기
    const previewWindow = window.open('',
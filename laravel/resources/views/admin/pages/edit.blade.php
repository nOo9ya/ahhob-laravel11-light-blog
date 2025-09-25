@extends('admin.layouts.app')

@section('title', '페이지 수정 (Edit Page): ' . $page->title)

@section('content')
<div class="container-fluid">
    <!-- 헤더 섹션 -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 text-gray-800">페이지 수정 (Edit Page)</h1>
            <p class="text-muted">{{ $page->title }} 페이지를 수정합니다.</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="btn-group" role="group">
                <a href="{{ $page->url }}" class="btn btn-outline-info" target="_blank">
                    <i class="fas fa-eye"></i> 미리보기 (Preview)
                </a>
                <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> 페이지 목록 (Back to List)
                </a>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.pages.update', $page) }}" method="POST" id="pageForm">
        @csrf
        @method('PUT')
        <div class="row">
            <!-- 메인 콘텐츠 영역 -->
            <div class="col-lg-8">
                <!-- 기본 정보 카드 -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">기본 정보 (Basic Information)</h6>
                    </div>
                    <div class="card-body">
                        <!-- 제목 -->
                        <div class="mb-3">
                            <label for="title" class="form-label">페이지 제목 (Page Title) <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   class="form-control @error('title') is-invalid @enderror"
                                   placeholder="예: About Us, Contact, Privacy Policy"
                                   value="{{ old('title', $page->title) }}"
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- 슬러그 -->
                        <div class="mb-3">
                            <label for="slug" class="form-label">슬러그 (URL Slug)</label>
                            <div class="input-group">
                                <span class="input-group-text">{{ config('app.url') }}/</span>
                                <input type="text"
                                       id="slug"
                                       name="slug"
                                       class="form-control @error('slug') is-invalid @enderror"
                                       placeholder="about-us, contact, privacy-policy"
                                       value="{{ old('slug', $page->slug) }}">
                            </div>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">영문 소문자, 숫자, 하이픈(-)만 사용 가능합니다.</small>
                        </div>

                        <!-- 콘텐츠 -->
                        <div class="mb-3">
                            <label for="content" class="form-label">페이지 내용 (Page Content) <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-md-6">
                                    <textarea id="content"
                                              name="content"
                                              class="form-control @error('content') is-invalid @enderror"
                                              rows="20"
                                              placeholder="마크다운 문법을 사용하여 페이지 내용을 작성하세요..."
                                              required>{{ old('content', $page->content) }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <div class="border rounded p-3" style="min-height: 400px;">
                                        <h6 class="text-muted mb-3">실시간 미리보기 (Live Preview)</h6>
                                        <div id="preview-content">
                                            {!! $page->content_html ?: '<p class="text-muted">내용을 입력하면 미리보기가 표시됩니다.</p>' !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 사이드바 영역 -->
            <div class="col-lg-4">
                <!-- 페이지 정보 카드 -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-info">페이지 정보 (Page Info)</h6>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-4"><strong>생성일:</strong></div>
                            <div class="col-8"><small>{{ $page->created_at?->format('Y-m-d H:i') }}</small></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4"><strong>수정일:</strong></div>
                            <div class="col-8"><small>{{ $page->updated_at?->format('Y-m-d H:i') }}</small></div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-4"><strong>현재 상태:</strong></div>
                            <div class="col-8">
                                <span class="badge badge-{{ $page->status === 'published' ? 'success' : ($page->status === 'draft' ? 'warning' : 'secondary') }}">
                                    {{ $page->status_display_name }}
                                </span>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-4"><strong>공개 URL:</strong></div>
                            <div class="col-8">
                                <a href="{{ $page->url }}" target="_blank" class="text-decoration-none">
                                    <small>{{ $page->url }}</small>
                                    <i class="fas fa-external-link-alt fa-xs"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 발행 설정 카드 -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">발행 설정 (Publish Settings)</h6>
                    </div>
                    <div class="card-body">
                        <!-- 상태 -->
                        <div class="mb-3">
                            <label for="status" class="form-label">상태 (Status) <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                                @foreach($availableStatuses as $key => $name)
                                    <option value="{{ $key }}" {{ old('status', $page->status) === $key ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- 템플릿 -->
                        <div class="mb-3">
                            <label for="template" class="form-label">템플릿 (Template) <span class="text-danger">*</span></label>
                            <select id="template" name="template" class="form-control @error('template') is-invalid @enderror" required>
                                @foreach($availableTemplates as $key => $name)
                                    <option value="{{ $key }}" {{ old('template', $page->template) === $key ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('template')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">페이지에 적용할 템플릿을 선택하세요.</small>
                        </div>

                        <!-- 정렬 순서 -->
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">정렬 순서 (Sort Order)</label>
                            <input type="number"
                                   id="sort_order"
                                   name="sort_order"
                                   class="form-control @error('sort_order') is-invalid @enderror"
                                   min="0"
                                   max="9999"
                                   value="{{ old('sort_order', $page->sort_order) }}">
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">숫자가 작을수록 먼저 표시됩니다.</small>
                        </div>

                        <!-- 특별 페이지 -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox"
                                       id="is_featured"
                                       name="is_featured"
                                       class="form-check-input"
                                       value="1"
                                       {{ old('is_featured', $page->is_featured) ? 'checked' : '' }}>
                                <label for="is_featured" class="form-check-label">
                                    특별 페이지로 표시 (Mark as Featured)
                                </label>
                            </div>
                            <small class="form-text text-muted">사이드바나 푸터에 특별히 표시됩니다.</small>
                        </div>
                    </div>
                </div>

                <!-- SEO 설정 카드 -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">SEO 설정 (SEO Settings)</h6>
                    </div>
                    <div class="card-body">
                        <!-- SEO 제목 -->
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">
                                SEO 제목 (Meta Title)
                                <small class="text-muted">(비워두면 페이지 제목 사용)</small>
                            </label>
                            <input type="text"
                                   id="meta_title"
                                   name="meta_title"
                                   class="form-control @error('meta_title') is-invalid @enderror"
                                   maxlength="255"
                                   value="{{ old('meta_title', $page->attributes['meta_title'] ?? '') }}">
                            @error('meta_title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">검색 결과에 표시되는 제목입니다. (최대 255자)</small>
                        </div>

                        <!-- SEO 설명 -->
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">
                                SEO 설명 (Meta Description)
                                <small class="text-muted">(비워두면 내용에서 자동 생성)</small>
                            </label>
                            <textarea id="meta_description"
                                      name="meta_description"
                                      class="form-control @error('meta_description') is-invalid @enderror"
                                      rows="3"
                                      maxlength="500"
                                      placeholder="검색 결과에 표시될 페이지 설명을 입력하세요...">{{ old('meta_description', $page->meta_description) }}</textarea>
                            @error('meta_description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">검색 결과에 표시되는 설명입니다. (최대 500자)</small>
                        </div>
                    </div>
                </div>

                <!-- 액션 버튼 -->
                <div class="card shadow">
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary" name="action" value="save">
                                <i class="fas fa-save"></i> 변경사항 저장 (Save Changes)
                            </button>

                            @if($page->status !== 'published')
                                <button type="submit" class="btn btn-success" name="action" value="save_and_publish">
                                    <i class="fas fa-globe"></i> 저장 후 게시 (Save & Publish)
                                </button>
                            @endif

                            <a href="{{ route('admin.pages.show', $page) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i> 상세보기 (View Details)
                            </a>

                            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> 취소 (Cancel)
                            </a>

                            <hr>

                            <button type="button"
                                    class="btn btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#deleteModal">
                                <i class="fas fa-trash"></i> 페이지 삭제 (Delete Page)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- 삭제 확인 모달 -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">페이지 삭제 확인</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>다음 페이지를 삭제하시겠습니까?</p>
                <p><strong>{{ $page->title }}</strong></p>
                <p class="text-danger small">이 작업은 되돌릴 수 없습니다.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">삭제</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/marked@5.1.1/marked.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    const contentTextarea = document.getElementById('content');
    const previewContent = document.getElementById('preview-content');
    const statusSelect = document.getElementById('status');

    const originalSlug = slugInput.value; // 원본 슬러그 저장
    let debounceTimer;

    // 제목에서 슬러그 자동 생성 (원본 슬러그와 다른 경우에만)
    titleInput.addEventListener('input', function() {
        // 사용자가 슬러그를 직접 수정했는지 확인
        const isSlugModified = slugInput.value !== originalSlug &&
                              slugInput.value !== generateSlug(titleInput.dataset.oldValue || '');

        if (!isSlugModified) {
            slugInput.value = generateSlug(this.value);
        }
        titleInput.dataset.oldValue = this.value;
    });

    // 실시간 마크다운 미리보기
    contentTextarea.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            updatePreview(this.value);
        }, 300);
    });

    // 저장 버튼 동작
    document.querySelectorAll('button[type="submit"]').forEach(button => {
        button.addEventListener('click', function() {
            if (this.value === 'save_and_publish') {
                statusSelect.value = 'published';
            }
        });
    });

    // 폼 제출 시 검증
    document.getElementById('pageForm').addEventListener('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
        }
    });

    // 초기 미리보기 업데이트 (기존 콘텐츠가 있는 경우)
    if (contentTextarea.value) {
        updatePreview(contentTextarea.value);
    }
});

// 슬러그 생성 함수
function generateSlug(text) {
    return text
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '') // 특수문자 제거
        .replace(/[\s_-]+/g, '-') // 공백을 하이픈으로
        .replace(/^-+|-+$/g, ''); // 앞뒤 하이픈 제거
}

// 마크다운 미리보기 업데이트
function updatePreview(markdownText) {
    if (!markdownText.trim()) {
        document.getElementById('preview-content').innerHTML = '<p class="text-muted">내용을 입력하면 미리보기가 표시됩니다.</p>';
        return;
    }

    try {
        const html = marked.parse(markdownText);
        document.getElementById('preview-content').innerHTML = html;
    } catch (error) {
        console.error('마크다운 파싱 오류:', error);
        document.getElementById('preview-content').innerHTML = '<p class="text-danger">미리보기 생성 중 오류가 발생했습니다.</p>';
    }
}

// 폼 검증
function validateForm() {
    const title = document.getElementById('title').value.trim();
    const content = document.getElementById('content').value.trim();

    if (!title) {
        alert('페이지 제목을 입력해주세요.');
        document.getElementById('title').focus();
        return false;
    }

    if (title.length < 2) {
        alert('페이지 제목은 최소 2자 이상이어야 합니다.');
        document.getElementById('title').focus();
        return false;
    }

    if (!content) {
        alert('페이지 내용을 입력해주세요.');
        document.getElementById('content').focus();
        return false;
    }

    if (content.length < 10) {
        alert('페이지 내용은 최소 10자 이상이어야 합니다.');
        document.getElementById('content').focus();
        return false;
    }

    return true;
}

// 템플릿별 안내 메시지
document.getElementById('template').addEventListener('change', function() {
    const template = this.value;
    const messages = {
        'about': '소개 페이지 템플릿입니다. 회사나 개인 소개에 적합합니다.',
        'contact': '연락처 페이지 템플릿입니다. 연락처 정보와 폼이 포함됩니다.',
        'privacy': '개인정보처리방침 템플릿입니다. 법적 요구사항을 준수하세요.',
        'terms': '이용약관 템플릿입니다. 서비스 이용조건을 명시하세요.',
        'default': '기본 페이지 템플릿입니다. 모든 종류의 콘텐츠에 사용할 수 있습니다.'
    };

    const message = messages[template] || '';
    if (message) {
        // 기존 안내 메시지 제거
        const existingHelp = this.parentNode.querySelector('.template-help');
        if (existingHelp) {
            existingHelp.remove();
        }

        // 새 안내 메시지 추가
        const helpText = document.createElement('small');
        helpText.className = 'form-text text-info template-help';
        helpText.textContent = message;
        this.parentNode.appendChild(helpText);
    }
});

// 페이지 로드 시 템플릿 안내 메시지 표시
document.getElementById('template').dispatchEvent(new Event('change'));
</script>
@endpush
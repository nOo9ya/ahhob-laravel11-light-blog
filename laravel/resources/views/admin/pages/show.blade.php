@extends('admin.layouts.app')

@section('title', '페이지 상세보기 (Page Details): ' . $page->title)

@section('content')
<div class="container-fluid">
    <!-- 헤더 섹션 -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 text-gray-800">페이지 상세보기 (Page Details)</h1>
            <p class="text-muted">{{ $page->title }} 페이지의 상세 정보입니다.</p>
        </div>
        <div class="col-md-4 text-end">
            <div class="btn-group" role="group">
                <a href="{{ $page->url }}" class="btn btn-outline-info" target="_blank">
                    <i class="fas fa-eye"></i> 공개 페이지 보기 (View Public)
                </a>
                <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> 수정 (Edit)
                </a>
                <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> 목록으로 (Back to List)
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- 메인 콘텐츠 영역 -->
        <div class="col-lg-8">
            <!-- 페이지 내용 카드 -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">페이지 내용 (Page Content)</h6>
                    <div>
                        <span class="badge badge-{{ $page->status === 'published' ? 'success' : ($page->status === 'draft' ? 'warning' : 'secondary') }} me-2">
                            {{ $page->status_display_name }}
                        </span>
                        @if($page->is_featured)
                            <span class="badge badge-info">
                                <i class="fas fa-star"></i> 특별 페이지
                            </span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5 class="mb-1">{{ $page->title }}</h5>
                            <small class="text-muted">{{ $page->url }}</small>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                생성: {{ $page->created_at?->format('Y-m-d H:i') }}<br>
                                수정: {{ $page->updated_at?->format('Y-m-d H:i') }}
                            </small>
                        </div>
                    </div>

                    <hr>

                    <!-- 렌더링된 HTML 내용 -->
                    <div class="content-preview">
                        {!! $page->content_html !!}
                    </div>
                </div>
            </div>

            <!-- 원본 마크다운 카드 (접을 수 있는) -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-secondary">
                        <a data-bs-toggle="collapse" href="#markdownContent" role="button" aria-expanded="false">
                            <i class="fas fa-code"></i> 원본 마크다운 (Original Markdown)
                            <i class="fas fa-chevron-down ms-2"></i>
                        </a>
                    </h6>
                </div>
                <div class="collapse" id="markdownContent">
                    <div class="card-body">
                        <pre class="bg-light p-3 rounded"><code>{{ $page->content }}</code></pre>
                    </div>
                </div>
            </div>
        </div>

        <!-- 사이드바 영역 -->
        <div class="col-lg-4">
            <!-- 페이지 메타 정보 카드 -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">페이지 정보 (Page Information)</h6>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td><strong>ID:</strong></td>
                            <td>{{ $page->id }}</td>
                        </tr>
                        <tr>
                            <td><strong>제목:</strong></td>
                            <td>{{ $page->title }}</td>
                        </tr>
                        <tr>
                            <td><strong>슬러그:</strong></td>
                            <td><code>{{ $page->slug }}</code></td>
                        </tr>
                        <tr>
                            <td><strong>템플릿:</strong></td>
                            <td>
                                <span class="badge badge-secondary">{{ $page->template_display_name }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>상태:</strong></td>
                            <td>
                                <span class="badge badge-{{ $page->status === 'published' ? 'success' : ($page->status === 'draft' ? 'warning' : 'secondary') }}">
                                    {{ $page->status_display_name }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>정렬 순서:</strong></td>
                            <td>{{ $page->sort_order }}</td>
                        </tr>
                        <tr>
                            <td><strong>특별 페이지:</strong></td>
                            <td>
                                @if($page->is_featured)
                                    <i class="fas fa-star text-warning"></i> 예
                                @else
                                    <i class="far fa-star text-muted"></i> 아니오
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>생성일:</strong></td>
                            <td>{{ $page->created_at?->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        <tr>
                            <td><strong>수정일:</strong></td>
                            <td>{{ $page->updated_at?->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- SEO 정보 카드 -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">SEO 정보 (SEO Information)</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>SEO 제목 (Meta Title):</strong></label>
                        <p class="form-control-plaintext">
                            {{ $page->attributes['meta_title'] ?? $page->title ?? '제목에서 자동 생성' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>SEO 설명 (Meta Description):</strong></label>
                        <p class="form-control-plaintext">
                            {{ $page->meta_description ?: '내용에서 자동 생성' }}
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>페이지 URL:</strong></label>
                        <p class="form-control-plaintext">
                            <a href="{{ $page->url }}" target="_blank" class="text-decoration-none">
                                {{ $page->url }}
                                <i class="fas fa-external-link-alt fa-xs"></i>
                            </a>
                        </p>
                    </div>

                    <div class="mb-0">
                        <label class="form-label"><strong>요약 (Excerpt):</strong></label>
                        <p class="form-control-plaintext small text-muted">
                            {{ $page->excerpt }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- 템플릿 정보 카드 -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">템플릿 정보 (Template Information)</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label"><strong>현재 템플릿:</strong></label>
                        <p class="form-control-plaintext">
                            <span class="badge badge-secondary">{{ $page->template_display_name }}</span>
                        </p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><strong>템플릿 파일:</strong></label>
                        <p class="form-control-plaintext">
                            <code>pages/{{ $page->template }}.blade.php</code>
                        </p>
                    </div>

                    @php
                        $templateDescriptions = [
                            'default' => '기본 페이지 템플릿입니다. 모든 종류의 콘텐츠에 사용할 수 있습니다.',
                            'about' => '소개 페이지 템플릿입니다. 회사나 개인 소개에 적합합니다.',
                            'contact' => '연락처 페이지 템플릿입니다. 연락처 정보와 폼이 포함됩니다.',
                            'privacy' => '개인정보처리방침 템플릿입니다. 법적 요구사항을 준수하세요.',
                            'terms' => '이용약관 템플릿입니다. 서비스 이용조건을 명시하세요.',
                        ];
                    @endphp

                    <div class="mb-0">
                        <label class="form-label"><strong>템플릿 설명:</strong></label>
                        <p class="form-control-plaintext small text-muted">
                            {{ $templateDescriptions[$page->template] ?? '사용자 정의 템플릿입니다.' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- 액션 버튼 -->
            <div class="card shadow">
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> 페이지 수정 (Edit Page)
                        </a>

                        <a href="{{ $page->url }}" class="btn btn-info" target="_blank">
                            <i class="fas fa-eye"></i> 공개 페이지 보기 (View Public)
                        </a>

                        @if($page->status !== 'published')
                            <form action="{{ route('admin.pages.toggle-status', $page) }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="published">
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-globe"></i> 페이지 게시 (Publish)
                                </button>
                            </form>
                        @else
                            <form action="{{ route('admin.pages.toggle-status', $page) }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="draft">
                                <button type="submit" class="btn btn-warning w-100">
                                    <i class="fas fa-edit"></i> 초안으로 변경 (Draft)
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> 목록으로 돌아가기 (Back to List)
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

@push('styles')
<style>
/* 콘텐츠 미리보기 스타일 */
.content-preview {
    line-height: 1.6;
}

.content-preview h1,
.content-preview h2,
.content-preview h3,
.content-preview h4,
.content-preview h5,
.content-preview h6 {
    margin-top: 1.5rem;
    margin-bottom: 0.75rem;
    font-weight: 600;
}

.content-preview h1 { font-size: 1.8rem; color: #2c3e50; }
.content-preview h2 { font-size: 1.6rem; color: #34495e; }
.content-preview h3 { font-size: 1.4rem; color: #5a6c7d; }
.content-preview h4 { font-size: 1.2rem; color: #6c757d; }
.content-preview h5 { font-size: 1.1rem; color: #6c757d; }
.content-preview h6 { font-size: 1rem; color: #6c757d; }

.content-preview p {
    margin-bottom: 1rem;
    color: #333;
}

.content-preview ul,
.content-preview ol {
    margin-bottom: 1rem;
    padding-left: 2rem;
}

.content-preview li {
    margin-bottom: 0.25rem;
}

.content-preview blockquote {
    border-left: 4px solid #007bff;
    padding-left: 1rem;
    margin: 1rem 0;
    color: #6c757d;
    font-style: italic;
}

.content-preview code {
    background-color: #f8f9fa;
    padding: 0.2rem 0.4rem;
    border-radius: 0.25rem;
    font-family: 'Monaco', 'Consolas', monospace;
    font-size: 0.9rem;
    color: #e83e8c;
}

.content-preview pre {
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 0.5rem;
    overflow-x: auto;
    margin: 1rem 0;
}

.content-preview pre code {
    background: none;
    padding: 0;
    color: #333;
}

.content-preview img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin: 1rem 0;
}

.content-preview table {
    width: 100%;
    border-collapse: collapse;
    margin: 1rem 0;
}

.content-preview table th,
.content-preview table td {
    border: 1px solid #dee2e6;
    padding: 0.5rem;
    text-align: left;
}

.content-preview table th {
    background-color: #f8f9fa;
    font-weight: 600;
}

.content-preview a {
    color: #007bff;
    text-decoration: none;
}

.content-preview a:hover {
    text-decoration: underline;
}

.content-preview hr {
    margin: 2rem 0;
    border: none;
    border-top: 1px solid #dee2e6;
}
</style>
@endpush
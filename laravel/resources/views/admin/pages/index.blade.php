@extends('admin.layouts.app')

@section('title', '정적 페이지 관리 (Static Pages)')

@section('content')
<div class="container-fluid">
    <!-- 헤더 섹션 -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 text-gray-800">정적 페이지 관리 (Static Pages)</h1>
            <p class="text-muted">웹사이트의 정적 페이지를 관리합니다. About, Contact, Privacy Policy 등의 페이지를 생성하고 관리할 수 있습니다.</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> 새 페이지 만들기 (New Page)
            </a>
        </div>
    </div>

    <!-- 통계 카드 -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">전체 페이지 (Total)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">게시됨 (Published)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['published']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">초안 (Draft)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['draft']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-edit fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">특별 페이지 (Featured)</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['featured']) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-star fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 검색 및 필터 -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">검색 및 필터 (Search & Filter)</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.pages.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <label for="search" class="form-label">검색어 (Search)</label>
                        <input type="text"
                               id="search"
                               name="search"
                               class="form-control"
                               placeholder="제목, 내용, 슬러그 검색..."
                               value="{{ $search }}">
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">상태 (Status)</label>
                        <select id="status" name="status" class="form-control">
                            <option value="all">전체 상태</option>
                            <option value="published" {{ $status === 'published' ? 'selected' : '' }}>게시됨</option>
                            <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>초안</option>
                            <option value="archived" {{ $status === 'archived' ? 'selected' : '' }}>보관됨</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="template" class="form-label">템플릿 (Template)</label>
                        <select id="template" name="template" class="form-control">
                            <option value="all">전체 템플릿</option>
                            @foreach(\App\Models\Ahhob\Page::getAvailableTemplates() as $key => $name)
                                <option value="{{ $key }}" {{ $template === $key ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">검색</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- 페이지 목록 -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">페이지 목록 (Pages List)</h6>
            <div class="dropdown no-arrow">
                <button id="bulkActionBtn" class="btn btn-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                    벌크 액션 (Bulk Actions)
                </button>
                <div class="dropdown-menu dropdown-menu-right shadow">
                    <a class="dropdown-item bulk-action" href="#" data-action="publish">게시하기</a>
                    <a class="dropdown-item bulk-action" href="#" data-action="draft">초안으로</a>
                    <a class="dropdown-item bulk-action" href="#" data-action="archive">보관하기</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item bulk-action text-danger" href="#" data-action="delete">삭제하기</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($pages->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" id="pagesTable">
                        <thead>
                            <tr>
                                <th width="30">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th width="50">순서</th>
                                <th>제목 (Title)</th>
                                <th width="120">템플릿 (Template)</th>
                                <th width="100">상태 (Status)</th>
                                <th width="80">특별</th>
                                <th width="120">생성일 (Created)</th>
                                <th width="150">액션 (Actions)</th>
                            </tr>
                        </thead>
                        <tbody id="sortablePages">
                            @foreach($pages as $page)
                                <tr data-page-id="{{ $page->id }}">
                                    <td>
                                        <input type="checkbox" class="page-checkbox" value="{{ $page->id }}">
                                    </td>
                                    <td class="text-center">
                                        <i class="fas fa-grip-vertical text-muted sort-handle" style="cursor: move;"></i>
                                        <span class="sort-order">{{ $page->sort_order }}</span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $page->title }}</strong>
                                            @if($page->is_featured)
                                                <i class="fas fa-star text-warning" title="특별 페이지"></i>
                                            @endif
                                        </div>
                                        <small class="text-muted">{{ $page->slug }}</small>
                                        @if($page->meta_description)
                                            <br><small class="text-info">{{ Str::limit($page->meta_description, 80) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-secondary">{{ $page->template_display_name }}</span>
                                    </td>
                                    <td>
                                        <select class="form-control form-control-sm status-select" data-page-id="{{ $page->id }}">
                                            <option value="draft" {{ $page->status === 'draft' ? 'selected' : '' }}>초안</option>
                                            <option value="published" {{ $page->status === 'published' ? 'selected' : '' }}>게시됨</option>
                                            <option value="archived" {{ $page->status === 'archived' ? 'selected' : '' }}>보관됨</option>
                                        </select>
                                    </td>
                                    <td class="text-center">
                                        @if($page->is_featured)
                                            <i class="fas fa-star text-warning"></i>
                                        @else
                                            <i class="far fa-star text-muted"></i>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $page->created_at?->format('Y-m-d H:i') }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ $page->url }}" class="btn btn-outline-info btn-sm" target="_blank" title="미리보기">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.pages.edit', $page) }}" class="btn btn-outline-primary btn-sm" title="수정">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm delete-page"
                                                    data-page-id="{{ $page->id }}"
                                                    data-page-title="{{ $page->title }}"
                                                    title="삭제">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- 페이지네이션 -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <div>
                        <small class="text-muted">
                            {{ $pages->firstItem() ?? 0 }} - {{ $pages->lastItem() ?? 0 }} / {{ $pages->total() }} 항목
                        </small>
                    </div>
                    <div>
                        {{ $pages->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-file-alt fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-600">페이지가 없습니다</h5>
                    <p class="text-muted">첫 번째 정적 페이지를 만들어보세요.</p>
                    <a href="{{ route('admin.pages.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> 새 페이지 만들기
                    </a>
                </div>
            @endif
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
                <p><strong id="deletePageTitle"></strong></p>
                <p class="text-danger small">이 작업은 되돌릴 수 없습니다.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                <form id="deleteForm" method="POST">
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
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // 정렬 기능 초기화
    const sortablePages = document.getElementById('sortablePages');
    if (sortablePages) {
        new Sortable(sortablePages, {
            handle: '.sort-handle',
            animation: 150,
            onEnd: function(evt) {
                const pageIds = Array.from(sortablePages.children).map(tr => tr.dataset.pageId);
                updatePageOrder(pageIds);
            }
        });
    }

    // 전체 선택 기능
    const selectAllCheckbox = document.getElementById('selectAll');
    const pageCheckboxes = document.querySelectorAll('.page-checkbox');

    selectAllCheckbox?.addEventListener('change', function() {
        pageCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
    });

    // 상태 변경 기능
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const pageId = this.dataset.pageId;
            const newStatus = this.value;
            changePageStatus(pageId, newStatus);
        });
    });

    // 벌크 액션 기능
    document.querySelectorAll('.bulk-action').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const action = this.dataset.action;
            const selectedPages = Array.from(document.querySelectorAll('.page-checkbox:checked')).map(cb => cb.value);

            if (selectedPages.length === 0) {
                alert('작업할 페이지를 선택해주세요.');
                return;
            }

            if (confirm(`선택한 ${selectedPages.length}개 페이지에 대해 '${action}' 작업을 수행하시겠습니까?`)) {
                performBulkAction(action, selectedPages);
            }
        });
    });

    // 삭제 버튼 기능
    document.querySelectorAll('.delete-page').forEach(button => {
        button.addEventListener('click', function() {
            const pageId = this.dataset.pageId;
            const pageTitle = this.dataset.pageTitle;
            showDeleteModal(pageId, pageTitle);
        });
    });
});

// 페이지 순서 업데이트
function updatePageOrder(pageIds) {
    fetch('{{ route("admin.pages.update-order") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ page_ids: pageIds })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            // 순서 번호 업데이트
            document.querySelectorAll('.sort-order').forEach((span, index) => {
                span.textContent = index + 1;
            });
        } else {
            showAlert('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', '순서 업데이트 중 오류가 발생했습니다.');
    });
}

// 페이지 상태 변경
function changePageStatus(pageId, newStatus) {
    fetch(`/admin/pages/${pageId}/toggle-status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ status: newStatus })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
        } else {
            showAlert('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', '상태 변경 중 오류가 발생했습니다.');
    });
}

// 벌크 액션 수행
function performBulkAction(action, pageIds) {
    fetch('{{ route("admin.pages.bulk-action") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ action: action, page_ids: pageIds })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', data.message);
            setTimeout(() => location.reload(), 1500);
        } else {
            showAlert('error', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', '벌크 작업 중 오류가 발생했습니다.');
    });
}

// 삭제 모달 표시
function showDeleteModal(pageId, pageTitle) {
    document.getElementById('deletePageTitle').textContent = pageTitle;
    document.getElementById('deleteForm').action = `/admin/pages/${pageId}`;
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

// 알림 표시
function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const alertHtml = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

    const container = document.querySelector('.container-fluid');
    container.insertAdjacentHTML('afterbegin', alertHtml);

    // 3초 후 자동 제거
    setTimeout(() => {
        const alert = container.querySelector('.alert');
        if (alert) alert.remove();
    }, 3000);
}
</script>
@endpush
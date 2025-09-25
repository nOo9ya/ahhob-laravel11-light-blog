<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Models\Ahhob\Tag;
use Illuminate\Http\Request;
use App\Http\Requests\Ahhob\StoreTagRequest;
use App\Http\Requests\Ahhob\UpdateTagRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

/**
 * Ahhob 블로그 관리자 태그 CRUD 컨트롤러
 *
 * 블로그 태그의 생성, 수정, 삭제, 조회 기능을 제공합니다.
 * 색상 코드 지원과 인기 태그 관리 기능을 포함합니다.
 * 
 * @package App\Ahhob\Http\Controllers\Admin
 */
class TagController extends AhhobController
{
    /**
     * Display a listing of tags.
     * 태그 목록을 표시합니다.
     */
    public function index(Request $request): View
    {
        // 발행된 포스트 개수와 함께 태그 쿼리 구성
        $query = Tag::withCount(['posts' => function ($q) {
            $q->published();
        }]);

        // 검색어가 있으면 태그 이름으로 필터링
        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        // 요청 파라미터에 따른 정렬 처리
        $sortBy = $request->get('sort', 'name');
        $sortOrder = $request->get('order', 'asc');

        switch ($sortBy) {
            case 'posts_count':
                // 포스트 개수순 정렬
                $query->orderBy('posts_count', $sortOrder);
                break;
            case 'created_at':
                // 생성일순 정렬
                $query->orderBy('created_at', $sortOrder);
                break;
            default:
                // 기본값: 알파벳순 정렬 (Tag 모델의 alphabetical 스코프 사용)
                $query->alphabetical();
                break;
        }

        // 페이지당 20개씩 페이지네이션
        $tags = $query->paginate(20);

        return view('admin.tags.index', compact('tags'));
    }

    /**
     * Show the form for creating a new tag.
     * 새 태그 생성 폼을 표시합니다.
     */
    public function create(): View
    {
        return view('admin.tags.create');
    }

    /**
     * Store a newly created tag in storage.
     * 새 태그를 저장합니다.
     */
    public function store(StoreTagRequest $request): RedirectResponse
    {
        // StoreTagRequest를 통해 이미 유효성 검사된 데이터 가져오기
        $validated = $request->validated();

        // 태그 이름에서 URL 친화적인 슬러그 자동 생성
        $validated['slug'] = Str::slug($validated['name']);

        // 데이터베이스에 새 태그 저장
        Tag::create($validated);

        // 성공 메시지와 함께 태그 목록으로 리다이렉트
        return redirect()->route('admin.tags.index')
            ->with('success', '태그가 성공적으로 생성되었습니다.');
    }

    /**
     * Display the specified tag.
     * 태그 상세 정보를 표시합니다.
     */
    public function show(Tag $tag): View
    {
        // 태그와 관련된 발행된 포스트들을 Eager Loading으로 가져오기
        // 최신순으로 정렬하고 작성자, 카테고리 정보도 함께 로드하며 최대 10개까지만
        $tag->load(['posts' => function ($query) {
            $query->published()->latest()->with(['author', 'category'])->take(10);
        }]);

        return view('admin.tags.show', compact('tag'));
    }

    /**
     * Show the form for editing the specified tag.
     * 태그 수정 폼을 표시합니다.
     */
    public function edit(Tag $tag): View
    {
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * Update the specified tag in storage.
     * 태그를 업데이트합니다.
     */
    public function update(UpdateTagRequest $request, Tag $tag): RedirectResponse
    {
        // UpdateTagRequest를 통해 유효성 검사된 데이터 가져오기
        $validated = $request->validated();

        // 변경된 태그 이름에서 새로운 슬러그 생성
        $validated['slug'] = Str::slug($validated['name']);

        // 태그 정보 업데이트
        $tag->update($validated);

        // 성공 메시지와 함께 태그 목록으로 리다이렉트
        return redirect()->route('admin.tags.index')
            ->with('success', '태그가 성공적으로 업데이트되었습니다.');
    }

    /**
     * Remove the specified tag from storage.
     * 태그를 삭제합니다.
     */
    public function destroy(Tag $tag): RedirectResponse
    {
        // 포스트와의 다대다 관계를 모두 해제 (pivot 테이블에서 제거)
        $tag->posts()->detach();

        // 태그 자체를 데이터베이스에서 삭제
        $tag->delete();

        // 성공 메시지와 함께 태그 목록으로 리다이렉트
        return redirect()->route('admin.tags.index')
            ->with('success', '태그가 성공적으로 삭제되었습니다.');
    }

    /**
     * Get popular tags for AJAX requests.
     * 인기 태그 목록을 반환합니다 (AJAX용).
     */
    public function popular(Request $request)
    {
        // 요청에서 제한 개수 파라미터 가져오기 (기본값: 10개)
        $limit = $request->get('limit', 10);

        // Tag 모델의 popular 스코프를 사용하여 인기 태그 조회
        // withPublishedPosts 스코프로 발행된 포스트가 있는 태그만 조회
        $tags = Tag::popular($limit)
            ->withPublishedPosts()
            ->get();

        // JSON 형태로 태그 데이터 반환 (AJAX 응답)
        return response()->json($tags);
    }

    /**
     * Search tags via AJAX.
     * 태그 검색 (AJAX용).
     */
    public function search(Request $request)
    {
        // 검색 쿼리 파라미터 가져오기
        $query = $request->get('q');

        // 검색어가 없거나 2글자 미만이면 빈 배열 반환
        if (!$query || strlen($query) < 2) {
            return response()->json([]);
        }

        // 태그 이름에서 부분 일치 검색
        // alphabetical 스코프로 알파벳순 정렬하고 10개로 제한
        // id, name, color 컬럼만 선택하여 응답 크기 최소화
        $tags = Tag::where('name', 'like', "%{$query}%")
            ->alphabetical()
            ->limit(10)
            ->get(['id', 'name', 'color']);

        // JSON 형태로 검색 결과 반환
        return response()->json($tags);
    }
}

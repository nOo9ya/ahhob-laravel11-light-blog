<?php

namespace App\Http\Controllers\Ahhob\Admin;

use App\Http\Controllers\Ahhob\AhhobController;
use App\Models\Ahhob\Category;
use Illuminate\Http\Request;
use App\Http\Requests\Ahhob\StoreCategoryRequest;
use App\Http\Requests\Ahhob\UpdateCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;

/**
 * 관리자 카테고리 관리 컨트롤러
 *
 * 블로그 카테고리의 생성, 수정, 삭제, 조회 기능을 제공합니다.
 * 계층형 카테고리 구조(최대 2단계)를 지원합니다.
 *
 * @package App\Http\Controllers\Ahhob\Admin
 */
class CategoryController extends AhhobController
{
    /**
     * 카테고리 목록을 표시합니다.
     */
    public function index(): View
    {
        // 부모-자식 관계와 발행된 포스트 수를 포함하여 카테고리 조회
        $categories = Category::with(['parent', 'children'])
            ->withCount(['posts' => function ($query) {
                $query->published();
            }])
            ->ordered()
            ->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * 새 카테고리 생성 폼을 표시합니다.
     */
    public function create(): View
    {
        // 부모 카테곦0리 목록 조회 (최대 2단계 계층 구조)
        $parentCategories = Category::parent()->active()->ordered()->get();
        return view('admin.categories.create', compact('parentCategories'));
    }

    /**
     * 새 카테고리를 저장합니다.
     */
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        // 검증된 데이터 추출
        $validated = $request->validated();

        // 카테고리 이름으로 URL 슬러그 생성
        $validated['slug'] = Str::slug($validated['name']);

        // 데이터베이스에 새 카테고리 저장
        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', '카테고리가 성공적으로 생성되었습니다.');
    }

    /**
     * 카테고리 상세 정보를 표시합니다.
     */
    public function show(Category $category): View
    {
        $category->load(['parent', 'children', 'posts' => function ($query) {
            $query->published()->latest()->take(10);
        }]);

        return view('admin.categories.show', compact('category'));
    }

    /**
     * 카테고리 수정 폼을 표시합니다.
     */
    public function edit(Category $category): View
    {
        $parentCategories = Category::parent()
            ->active()
            ->where('id', '!=', $category->id)
            ->ordered()
            ->get();

        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    /**
     * 카테고리를 업데이트합니다.
     */
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', '카테고리가 성공적으로 업데이트되었습니다.');
    }

    /**
     * 카테고리를 삭제합니다.
     */
    public function destroy(Category $category): RedirectResponse
    {
        // 하위 카테고리가 있는 경우 삭제 불가
        if ($category->children()->exists()) {
            return redirect()->back()
                ->withErrors(['delete' => '하위 카테고리가 있는 카테고리는 삭제할 수 없습니다.']);
        }

        // 포스트가 있는 경우 삭제 불가
        if ($category->posts()->exists()) {
            return redirect()->back()
                ->withErrors(['delete' => '포스트가 있는 카테고리는 삭제할 수 없습니다.']);
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', '카테고리가 성공적으로 삭제되었습니다.');
    }
}

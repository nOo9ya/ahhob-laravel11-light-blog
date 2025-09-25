<?php

namespace App\Http\Requests\Ahhob;

use App\Models\Ahhob\Page;
use App\Models\Ahhob\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
{
    /**
     * 사용자가 이 요청을 수행할 권한이 있는지 결정
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->can('update', $this->route('page'));
    }

    /**
     * 요청에 적용되는 검증 규칙
     */
    public function rules(): array
    {
        $pageId = $this->route('page')->id;

        return [
            'title' => [
                'required',
                'string',
                'max:255',
                'min:2',
            ],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'regex:/^[a-z0-9\-]+$/',
                Rule::unique('pages', 'slug')->ignore($pageId),
                function ($attribute, $value, $fail) use ($pageId) {
                    // Categories 테이블과 중복 검증 (모든 페이지는 /{slug} 형태)
                    if ($value && Category::where('slug', $value)->exists()) {
                        $fail('이 슬러그는 카테고리에서 이미 사용 중입니다. 다른 슬러그를 사용해주세요.');
                    }
                }
            ],
            'content' => [
                'required',
                'string',
                'min:10',
            ],
            'template' => [
                'required',
                'string',
                Rule::in(array_keys(Page::getAvailableTemplates())),
            ],
            'status' => [
                'required',
                'string',
                Rule::in(['draft', 'published', 'archived']),
            ],
            'meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'meta_description' => [
                'nullable',
                'string',
                'max:500',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
                'max:9999',
            ],
            'is_featured' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    /**
     * 검증 오류 메시지 커스터마이징
     */
    public function messages(): array
    {
        return [
            'title.required' => '페이지 제목은 필수입니다.',
            'title.max' => '페이지 제목은 255자를 초과할 수 없습니다.',
            'title.min' => '페이지 제목은 최소 2자 이상이어야 합니다.',

            'slug.max' => '슬러그는 255자를 초과할 수 없습니다.',
            'slug.regex' => '슬러그는 영문 소문자, 숫자, 하이픈(-)만 사용할 수 있습니다.',
            'slug.unique' => '이미 사용 중인 슬러그입니다.',

            'content.required' => '페이지 내용은 필수입니다.',
            'content.min' => '페이지 내용은 최소 10자 이상이어야 합니다.',

            'template.required' => '템플릿을 선택해주세요.',
            'template.in' => '유효하지 않은 템플릿입니다.',

            'status.required' => '상태를 선택해주세요.',
            'status.in' => '유효하지 않은 상태입니다.',

            'meta_title.max' => 'SEO 제목은 255자를 초과할 수 없습니다.',
            'meta_description.max' => 'SEO 설명은 500자를 초과할 수 없습니다.',

            'sort_order.integer' => '정렬 순서는 숫자여야 합니다.',
            'sort_order.min' => '정렬 순서는 0 이상이어야 합니다.',
            'sort_order.max' => '정렬 순서는 9999 이하여야 합니다.',

            'is_featured.boolean' => '특별 페이지 설정이 유효하지 않습니다.',
        ];
    }

    /**
     * 속성명을 한글로 변경
     */
    public function attributes(): array
    {
        return [
            'title' => '제목',
            'slug' => '슬러그',
            'content' => '내용',
            'template' => '템플릿',
            'status' => '상태',
            'meta_title' => 'SEO 제목',
            'meta_description' => 'SEO 설명',
            'sort_order' => '정렬 순서',
            'is_featured' => '특별 페이지',
        ];
    }

    /**
     * 검증이 실행되기 전에 데이터를 준비
     */
    protected function prepareForValidation(): void
    {
        // is_featured가 체크박스에서 오지 않았으면 false로 설정
        if (!$this->has('is_featured')) {
            $this->merge(['is_featured' => false]);
        }

// sort_order가 비어있으면 현재 값 유지
        if ($this->sort_order === null || $this->sort_order === '') {
            $this->merge(['sort_order' => $this->route('page')->sort_order]);
        }
    }
}
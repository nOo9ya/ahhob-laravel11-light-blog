<?php

namespace App\Http\Requests\Ahhob;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $categoryId = $this->route("category")->id ?? null;

        return [
            "name" => [
                "required",
                "string",
                "max:255",
                Rule::unique("categories")->ignore($categoryId)
            ],
            "slug" => [
                "nullable",
                "string",
                "max:255",
                "regex:/^[a-z0-9\-]+$/",
                Rule::unique("categories")->ignore($categoryId),
                function ($attribute, $value, $fail) use ($categoryId) {
                    // Pages 테이블과 중복 검증
                    if ($value && \App\Models\Ahhob\Page::where('slug', $value)->exists()) {
                        $fail('이 슬러그는 페이지에서 이미 사용 중입니다. 다른 슬러그를 사용해주세요.');
                    }
                }
            ],
            "description" => ["nullable", "string", "max:500"],
            "parent_id" => ["nullable", "exists:categories,id"],
            "sort_order" => ["nullable", "integer", "min:0"],
            "is_active" => ["boolean"],
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "카테고리 이름을 입력해주세요.",
            "name.unique" => "이미 존재하는 카테고리 이름입니다.",
            "name.max" => "카테고리 이름은 255자를 초과할 수 없습니다.",
            "slug.max" => "슬러그는 255자를 초과할 수 없습니다.",
            "slug.regex" => "슬러그는 영문 소문자, 숫자, 하이픈(-)만 사용할 수 있습니다.",
            "slug.unique" => "이미 사용 중인 슬러그입니다.",
            "description.max" => "설명은 500자를 초과할 수 없습니다.",
            "parent_id.exists" => "존재하지 않는 부모 카테고리입니다.",
            "sort_order.min" => "정렬 순서는 0 이상이어야 합니다.",
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            "is_active" => $this->boolean("is_active"),
        ]);
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $categoryId = $this->route("category")->id ?? null;
            
            // 자기 자신을 부모로 설정하는 것을 방지
            if ($this->parent_id == $categoryId) {
                $validator->errors()->add("parent_id", "자기 자신을 부모 카테고리로 설정할 수 없습니다.");
            }

            // 최대 2단계 제한 확인
            if ($this->parent_id) {
                $parent = \App\Models\Ahhob\Category::find($this->parent_id);
                if ($parent && $parent->parent_id) {
                    $validator->errors()->add("parent_id", "카테고리는 최대 2단계까지만 설정할 수 있습니다.");
                }

                // 순환 참조 방지
                $category = \App\Models\Ahhob\Category::find($categoryId);
                if ($category && $category->children()->where("id", $this->parent_id)->exists()) {
                    $validator->errors()->add("parent_id", "하위 카테고리를 상위 카테고리로 설정할 수 없습니다.");
                }
            }
        });
    }
}

<?php

namespace App\Http\Requests\Ahhob;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $postId = $this->route("post")->id ?? null;

        return [
            "title" => ["required", "string", "max:255"],
            "content" => ["required", "string"],
            "excerpt" => ["nullable", "string", "max:500"],
            "category_id" => ["required", "exists:categories,id"],
            "tags" => ["array"],
            "tags.*" => ["exists:tags,id"],
            "featured_image" => ["nullable", "image", "max:2048"],
            "status" => ["required", Rule::in(["draft", "published"])],
            "published_at" => ["nullable", "date"],
            "is_featured" => ["boolean"],
            "meta_description" => ["nullable", "string", "max:160"],
            "meta_keywords" => ["nullable", "string", "max:255"],
            "og_title" => ["nullable", "string", "max:60"],
            "og_description" => ["nullable", "string", "max:155"],
            "twitter_title" => ["nullable", "string", "max:70"],
            "twitter_description" => ["nullable", "string", "max:200"],
        ];
    }

    public function messages(): array
    {
        return [
            "title.required" => "포스트 제목을 입력해주세요.",
            "content.required" => "포스트 내용을 입력해주세요.",
            "category_id.required" => "카테고리를 선택해주세요.",
            "featured_image.max" => "이미지 크기는 2MB를 초과할 수 없습니다.",
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            "is_featured" => $this->boolean("is_featured"),
        ]);
    }
}

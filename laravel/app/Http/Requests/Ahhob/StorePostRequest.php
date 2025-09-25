<?php

namespace App\Http\Requests\Ahhob;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Ahhob 포스트 생성 요청 검증
 *
 * 포스트 생성시 필요한 데이터 검증 규칙을 정의합니다.
 *
 * @package App\Http\Requests\Ahhob
 */
class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->hasRole(["admin", "editor"]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "title" => ["required", "string", "max:255"],
            "content" => ["required", "string"],
            "excerpt" => ["nullable", "string", "max:500"],
            "category_id" => ["required", "exists:categories,id"],
            "tags" => ["array"],
            "tags.*" => ["exists:tags,id"],
            "featured_image" => ["nullable", "image", "mimes:jpeg,png,jpg,gif,webp", "max:2048"],
            "status" => ["required", Rule::in(["draft", "published"])],
            "published_at" => ["nullable", "date", "after_or_equal:now"],
            "is_featured" => ["boolean"],
            
            // SEO 필드
            "meta_description" => ["nullable", "string", "max:160"],
            "meta_keywords" => ["nullable", "string", "max:255"],
            "og_title" => ["nullable", "string", "max:60"],
            "og_description" => ["nullable", "string", "max:155"],
            "twitter_title" => ["nullable", "string", "max:70"],
            "twitter_description" => ["nullable", "string", "max:200"],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            "title.required" => "포스트 제목을 입력해주세요.",
            "title.max" => "제목은 255자를 초과할 수 없습니다.",
            "content.required" => "포스트 내용을 입력해주세요.",
            "category_id.required" => "카테고리를 선택해주세요.",
            "category_id.exists" => "존재하지 않는 카테고리입니다.",
            "featured_image.image" => "이미지 파일만 업로드할 수 있습니다.",
            "featured_image.max" => "이미지 크기는 2MB를 초과할 수 없습니다.",
            "status.required" => "발행 상태를 선택해주세요.",
            "status.in" => "올바른 발행 상태를 선택해주세요.",
            "meta_description.max" => "메타 설명은 160자를 초과할 수 없습니다.",
            "og_title.max" => "OG 제목은 60자를 초과할 수 없습니다.",
            "twitter_title.max" => "트위터 제목은 70자를 초과할 수 없습니다.",
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // is_featured를 boolean으로 변환
        $this->merge([
            "is_featured" => $this->boolean("is_featured"),
            "author_id" => auth()->id(),
        ]);
    }
}

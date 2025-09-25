<?php

namespace App\Http\Requests\Ahhob;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tagId = $this->route("tag")->id ?? null;

        return [
            "name" => [
                "required", 
                "string", 
                "max:255", 
                Rule::unique("tags")->ignore($tagId)
            ],
            "description" => ["nullable", "string", "max:500"],
            "color" => ["nullable", "string", "regex:/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/"],
        ];
    }

    public function messages(): array
    {
        return [
            "name.required" => "태그 이름을 입력해주세요.",
            "name.unique" => "이미 존재하는 태그 이름입니다.",
            "name.max" => "태그 이름은 255자를 초과할 수 없습니다.",
            "description.max" => "설명은 500자를 초과할 수 없습니다.",
            "color.regex" => "올바른 색상 코드를 입력해주세요. (예: #ff0000)",
        ];
    }
}

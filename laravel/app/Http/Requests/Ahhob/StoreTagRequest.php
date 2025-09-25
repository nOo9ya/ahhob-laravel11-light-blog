<?php

namespace App\Http\Requests\Ahhob;

use Illuminate\Foundation\Http\FormRequest;

class StoreTagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            "name" => ["required", "string", "max:255", "unique:tags"],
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

    protected function prepareForValidation(): void
    {
        // 색상이 지정되지 않은 경우 랜덤 색상 생성
        if (empty($this->color)) {
            $colors = [
                "#ef4444", "#f97316", "#f59e0b", "#eab308", "#84cc16", 
                "#22c55e", "#10b981", "#06b6d4", "#0ea5e9", "#3b82f6", 
                "#6366f1", "#8b5cf6", "#a855f7", "#d946ef", "#ec4899", "#f43f5e"
            ];
            $this->merge([
                "color" => $colors[array_rand($colors)]
            ]);
        }
    }
}

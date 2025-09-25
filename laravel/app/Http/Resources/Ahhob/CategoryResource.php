<?php

namespace App\Http\Resources\Ahhob;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ahhob 카테고리 API 리소스
 *
 * @package App\Http\Resources\Ahhob
 */
class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "slug" => $this->slug,
            "description" => $this->description,
            "parent_id" => $this->parent_id,
            "sort_order" => $this->sort_order,
            "is_active" => $this->is_active,
            "posts_count" => $this->whenCounted("posts"),
            "created_at" => $this->created_at->format("Y-m-d H:i:s"),
            "updated_at" => $this->updated_at->format("Y-m-d H:i:s"),
        ];
    }
}

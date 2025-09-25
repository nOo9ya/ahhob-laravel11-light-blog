<?php

namespace App\Http\Resources\Ahhob;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ahhob 태그 API 리소스
 *
 * @package App\Http\Resources\Ahhob
 */
class TagResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "slug" => $this->slug,
            "color_code" => $this->color_code,
            "posts_count" => $this->whenCounted("posts"),
            "created_at" => $this->created_at->format("Y-m-d H:i:s"),
        ];
    }
}

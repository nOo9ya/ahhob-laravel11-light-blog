<?php

namespace App\Http\Resources\Ahhob;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Ahhob 포스트 API 리소스
 *
 * 포스트 데이터의 API 출력 형태를 정의합니다.
 * 일관된 API 응답 구조를 제공합니다.
 *
 * @package App\Http\Resources\Ahhob
 */
class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "title" => $this->title,
            "slug" => $this->slug,
            "excerpt" => $this->excerpt,
            "content" => $this->when($request->routeIs("admin.posts.show"), $this->content),
            "content_html" => $this->when($request->routeIs("admin.posts.show"), $this->content_html),
            "featured_image" => $this->featured_image,
            "featured_image_url" => $this->featured_image ? asset("storage/" . $this->featured_image) : null,
            "status" => $this->status,
            "is_featured" => $this->is_featured,
            "published_at" => $this->published_at?->format("Y-m-d H:i:s"),
            "views_count" => $this->views_count ?? 0,
            
            // 관계 데이터
            "category" => new CategoryResource($this->whenLoaded("category")),
            "tags" => TagResource::collection($this->whenLoaded("tags")),
            "author" => [
                "id" => $this->author?->id,
                "name" => $this->author?->name,
                "email" => $this->when($request->user()?->id === $this->author?->id, $this->author?->email),
            ],
            
            // SEO 메타데이터 (관리자용)
            "meta" => $this->when($request->routeIs("admin.*"), [
                "meta_description" => $this->meta_description,
                "meta_keywords" => $this->meta_keywords,
                "og_title" => $this->og_title,
                "og_description" => $this->og_description,
                "twitter_title" => $this->twitter_title,
                "twitter_description" => $this->twitter_description,
            ]),
            
            // 타임스탬프
            "created_at" => $this->created_at->format("Y-m-d H:i:s"),
            "updated_at" => $this->updated_at->format("Y-m-d H:i:s"),
        ];
    }
}

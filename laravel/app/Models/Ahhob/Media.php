<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

/**
 * Ahhob 미디어 모델
 *
 * 파일 업로드, 이미지 처리, 미디어 관리를 담당합니다.
 * Intervention Image와 연동하여 이미지 최적화 기능을 제공합니다.
 *
 * @package App\Models\Ahhob
 */
class Media extends Model
{
    use HasFactory;

    /**
     * 테이블명
     */
    protected $table = 'media';

    /**
     * 대량 할당 가능한 필드
     */
    protected $fillable = [
        'name',
        'file_name',
        'mime_type',
        'disk',
        'path',
        'url',
        'size',
        'metadata',
        'alt_text',
        'caption',
        'type',
        'status',
        'uploaded_by',
    ];

    /**
     * 캐스팅할 속성들
     */
    protected $casts = [
        'metadata' => 'array',
        'size' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the uploader (user) relationship
     * 업로더(사용자) 관계
     *
     * @return BelongsTo Media belongs to User (many:1)
     */
    public function uploader(): BelongsTo
    {
        // 미디어 파일을 업로드한 사용자와의 다:1 관계
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get posts that use this media file
     * 이 미디어 파일을 사용하는 포스트들
     *
     * @return BelongsToMany Media belongs to many Posts (many:many)
     */
    public function posts()
    {
        // 포스트와의 다:다 관계 (중간 테이블: post_media)
        // 정렬 순서, 사용 용도, 설명 등의 추가 정보를 포함
        return $this->belongsToMany(Post::class, 'post_media')
                    ->withPivot(['sort_order', 'usage_type', 'description'])
                    ->orderBy('post_media.sort_order');
    }

    /**
     * 이미지 파일인지 확인
     */
    public function isImage(): bool
    {
        return $this->type === 'image' && str_starts_with($this->mime_type, 'image/');
    }

    /**
     * 문서 파일인지 확인
     */
    public function isDocument(): bool
    {
        return $this->type === 'document';
    }

    /**
     * 동영상 파일인지 확인
     */
    public function isVideo(): bool
    {
        return $this->type === 'video' && str_starts_with($this->mime_type, 'video/');
    }

    /**
     * 오디오 파일인지 확인
     */
    public function isAudio(): bool
    {
        return $this->type === 'audio' && str_starts_with($this->mime_type, 'audio/');
    }

    /**
     * 파일 크기를 사람이 읽기 쉬운 형태로 반환
     */
    public function getHumanReadableSizeAttribute(): string
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * 썸네일 URL 반환 (이미지인 경우)
     */
    public function getThumbnailUrlAttribute(): ?string
    {
        if (!$this->isImage()) {
            return null;
        }

        // 썸네일 경로 생성 (예: thumbnails/filename_thumb.jpg)
        $pathInfo = pathinfo($this->path);
        $thumbnailPath = 'thumbnails/' . $pathInfo['filename'] . '_thumb.' . $pathInfo['extension'];

        if (Storage::disk($this->disk)->exists($thumbnailPath)) {
            return Storage::disk($this->disk)->url($thumbnailPath);
        }

        // 썸네일이 없으면 원본 이미지 반환
        return $this->url;
    }

    /**
     * 이미지 너비 반환
     */
    public function getWidthAttribute(): ?int
    {
        return $this->metadata['width'] ?? null;
    }

    /**
     * 이미지 높이 반환
     */
    public function getHeightAttribute(): ?int
    {
        return $this->metadata['height'] ?? null;
    }

    /**
     * 파일 확장자 반환
     */
    public function getExtensionAttribute(): string
    {
        return pathinfo($this->name, PATHINFO_EXTENSION);
    }

    /**
     * Scope to get only active media
     * 활성 상태 스코프
     *
     * @param Builder $query Query builder instance
     * @return Builder
     */
    public function scopeActive($query)
    {
        // 활성 상태인 미디어 파일만 조회
        return $query->where('status', 'active');
    }

    /**
     * Scope to get only image type media
     * 이미지 타입 스코프
     *
     * @param Builder $query Query builder instance
     * @return Builder
     */
    public function scopeImages($query)
    {
        // 이미지 타입 미디어 파일만 조회
        return $query->where('type', 'image');
    }

    /**
     * Scope to get only document type media
     * 문서 타입 스코프
     *
     * @param Builder $query Query builder instance
     * @return Builder
     */
    public function scopeDocuments($query)
    {
        // 문서 타입 미디어 파일만 조회
        return $query->where('type', 'document');
    }

    /**
     * Scope to get media uploaded by specific user
     * 사용자별 미디어 스코프
     *
     * @param Builder $query Query builder instance
     * @param int $userId User ID
     * @return Builder
     */
    public function scopeByUser($query, $userId)
    {
        // 특정 사용자가 업로드한 미디어 파일만 조회
        return $query->where('uploaded_by', $userId);
    }

    /**
     * Boot the model and register deletion event
     * 파일 삭제 (모델 삭제 시 실제 파일도 삭제)
     */
    protected static function boot()
    {
        parent::boot();

        // 모델 삭제 시 실제 파일과 썸네일도 함께 삭제
        static::deleting(function ($media) {
            // 원본 파일이 존재하면 삭제
            if (Storage::disk($media->disk)->exists($media->path)) {
                Storage::disk($media->disk)->delete($media->path);
            }

            // 썸네일이 존재하면 삭제 (이미지 파일의 경우)
            $pathInfo = pathinfo($media->path);
            $thumbnailPath = 'thumbnails/' . $pathInfo['filename'] . '_thumb.' . $pathInfo['extension'];

            if (Storage::disk($media->disk)->exists($thumbnailPath)) {
                Storage::disk($media->disk)->delete($thumbnailPath);
            }
        });
    }
}

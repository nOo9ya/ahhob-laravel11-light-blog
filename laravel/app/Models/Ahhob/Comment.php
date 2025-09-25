<?php

namespace App\Models\Ahhob;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Mail;

/**
 * Ahhob 댓글 모델
 *
 * 블로그 포스트의 댓글 시스템을 관리합니다.
 * 대댓글(nested comments) 기능과 승인 시스템을 지원합니다.
 *
 * @package App\Models\Ahhob
 */
class Comment extends Model
{
    use HasFactory;

    /**
     * 테이블명
     */
    protected $table = 'comments';

    /**
     * 대량 할당 가능한 필드
     */
    protected $fillable = [
        'post_id',
        'parent_id',
        'author_name',
        'author_email',
        'author_website',
        'content',
        'status',
        'author_ip',
        'user_agent',
        'metadata',
    ];

    /**
     * 캐스팅할 속성들
     */
    protected $casts = [
        'metadata' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the post that owns the comment
     * 포스트 관계
     *
     * @return BelongsTo Comment belongs to Post (many:1)
     */
    public function post(): BelongsTo
    {
        // 댓글이 속한 포스트와의 다:1 관계
        return $this->belongsTo(Post::class);
    }

    /**
     * Get the parent comment (for nested comments)
     * 부모 댓글 관계 (대댓글을 위한)
     *
     * @return BelongsTo Comment belongs to Comment (many:1)
     */
    public function parent(): BelongsTo
    {
        // 대댓글의 부모 댓글과의 자기 참조 관계
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    /**
     * Get the child comments (replies)
     * 자식 댓글들 관계 (대댓글들)
     *
     * @return HasMany Comment has many Comments (1:many)
     */
    public function replies(): HasMany
    {
        // 승인된 대댓글들만 오래된 순으로 반환
        return $this->hasMany(Comment::class, 'parent_id')
                    ->approved()
                    ->oldest();
    }

    /**
     * Get all child comments recursively
     * 모든 자식 댓글들 (재귀적)
     *
     * @return HasMany Comment has many Comments (1:many) with recursive loading
     */
    public function allReplies(): HasMany
    {
        // 모든 대댓글을 재귀적으로 로드 (승인 상태와 관계없이)
        return $this->hasMany(Comment::class, 'parent_id')
                    ->with('allReplies');
    }

    /**
     * Scope to get only approved comments
     * 승인된 댓글만 조회하는 스코프
     *
     * @param Builder $query Query builder instance
     * @return Builder
     */
    public function scopeApproved($query)
    {
        // 승인 상태인 댓글만 필터링
        return $query->where('status', 'approved');
    }

    /**
     * Scope to get only pending comments
     * 승인 대기 중인 댓글 스코프
     *
     * @param Builder $query Query builder instance
     * @return Builder
     */
    public function scopePending($query)
    {
        // 승인 대기 중인 댓글만 필터링
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get only spam comments
     * 스팸 댓글 스코프
     *
     * @param Builder $query Query builder instance
     * @return Builder
     */
    public function scopeSpam($query)
    {
        // 스팸으로 분류된 댓글만 필터링
        return $query->where('status', 'spam');
    }

    /**
     * Scope to get only top-level comments (no replies)
     * 최상위 댓글만 조회하는 스코프 (대댓글 제외)
     *
     * @param Builder $query Query builder instance
     * @return Builder
     */
    public function scopeTopLevel($query)
    {
        // 부모 댓글이 없는 최상위 댓글만 필터링
        return $query->whereNull('parent_id');
    }

    /**
     * 최신순 정렬 스코프
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    /**
     * 오래된 순 정렬 스코프
     */
    public function scopeOldest($query)
    {
        return $query->orderBy('created_at', 'asc');
    }

    /**
     * 댓글이 승인되었는지 확인
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * 댓글이 승인 대기 중인지 확인
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * 댓글이 스팸인지 확인
     */
    public function isSpam(): bool
    {
        return $this->status === 'spam';
    }

    /**
     * 댓글이 휴지통에 있는지 확인
     */
    public function isTrashed(): bool
    {
        return $this->status === 'trash';
    }

    /**
     * 댓글이 대댓글인지 확인
     */
    public function isReply(): bool
    {
        return !is_null($this->parent_id);
    }

    /**
     * 댓글 승인
     */
    public function approve(): bool
    {
        return $this->update(['status' => 'approved']);
    }

    /**
     * 댓글을 스팸으로 표시
     */
    public function markAsSpam(): bool
    {
        return $this->update(['status' => 'spam']);
    }

    /**
     * 댓글을 휴지통으로 이동
     */
    public function moveToTrash(): bool
    {
        return $this->update(['status' => 'trash']);
    }

    /**
     * 댓글 작성자의 Gravatar URL 반환
     */
    public function getGravatarUrlAttribute(): string
    {
        $hash = md5(strtolower(trim($this->author_email)));
        return "https://www.gravatar.com/avatar/{$hash}?s=64&d=identicon&r=pg";
    }

    /**
     * 댓글 작성자의 웹사이트 URL 정규화
     */
    public function getFormattedWebsiteAttribute(): ?string
    {
        if (empty($this->author_website)) {
            return null;
        }

        $website = $this->author_website;

        if (!str_starts_with($website, 'http://') && !str_starts_with($website, 'https://')) {
            $website = 'https://' . $website;
        }

        return filter_var($website, FILTER_VALIDATE_URL) ? $website : null;
    }

    /**
     * 댓글 내용을 HTML로 변환 (간단한 마크다운 지원)
     */
    public function getFormattedContentAttribute(): string
    {
        $content = $this->content;

        // 줄바꿈을 <br> 태그로 변환
        $content = nl2br($content);

        // 간단한 URL 자동 링크 변환
        $content = preg_replace(
            '/(https?:\/\/[^\s]+)/',
            '<a href="$1" target="_blank" rel="noopener noreferrer">$1</a>',
            $content
        );

        return $content;
    }

    /**
     * 댓글 깊이 계산 (대댓글의 레벨)
     */
    public function getDepthAttribute(): int
    {
        $depth = 0;
        $parent = $this->parent;

        while ($parent) {
            $depth++;
            $parent = $parent->parent;
        }

        return $depth;
    }

    /**
     * 모델 이벤트 부트
     */
    protected static function boot()
    {
        parent::boot();

        // 댓글 생성 시 알림 발송
        static::created(function ($comment) {
            // 관리자에게 새 댓글 알림 발송 (비동기로 처리하는 것이 좋음)
            // Mail::to(config('mail.admin_email'))->send(new NewCommentNotification($comment));
        });

        // 댓글 승인 시 작성자에게 알림 발송
        static::updated(function ($comment) {
            if ($comment->wasChanged('status') && $comment->status === 'approved') {
                // Mail::to($comment->author_email)->send(new CommentApprovedNotification($comment));
            }
        });
    }
}

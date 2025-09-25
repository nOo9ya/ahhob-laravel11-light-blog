<?php

namespace App\Services\Ahhob;

use App\Models\Ahhob\Post;
use Illuminate\Support\Str;
use Illuminate\Contracts\Config\Repository as ConfigRepository;

/**
 * 슬러그 생성 및 관리 서비스
 *
 * 포스트 URL 슬러그의 생성, 중복 검사, 유효성 검증을 담당합니다.
 * 의존성 주입을 통한 설정 관리와 단일 책임 원칙을 준수합니다.
 *
 * @package App\Services\Ahhob
 */
class SlugService
{
    protected ConfigRepository $config;
    protected string $separator;
    protected int $maxLength;
    protected string $language;

    /**
     * 의존성 주입을 통한 설정 주입
     */
    public function __construct(ConfigRepository $config)
    {
        $this->config = $config;
        $this->separator = $config->get('ahhob.posts.slug.separator', '-');
        $this->maxLength = $config->get('ahhob.posts.slug.max_length', 255);
        $this->language = $config->get('ahhob.posts.slug.language', 'ko');
    }

    /**
     * 고유한 슬러그 생성
     *
     * @param string $title 포스트 제목
     * @param int|null $excludeId 제외할 포스트 ID (업데이트 시)
     * @return string 고유한 슬러그
     */
    public function generateUniqueSlug(string $title, ?int $excludeId = null): string
    {
        $baseSlug = $this->createBaseSlug($title);

        if (!$this->slugExists($baseSlug, $excludeId)) {
            return $baseSlug;
        }

        return $this->createIncrementalSlug($baseSlug, $excludeId);
    }

    /**
     * 기본 슬러그 생성
     *
     * @param string $title
     * @return string
     */
    protected function createBaseSlug(string $title): string
    {
        $slug = Str::slug($title, $this->separator, $this->language);

        // 최대 길이 제한
        if (strlen($slug) > $this->maxLength) {
            $slug = substr($slug, 0, $this->maxLength);

            // 마지막 단어가 잘리지 않도록 조정
            $lastSeparatorPos = strrpos($slug, $this->separator);
            if ($lastSeparatorPos !== false) {
                $slug = substr($slug, 0, $lastSeparatorPos);
            }
        }

        return $slug;
    }

    /**
     * 증분 슬러그 생성 (중복 시)
     *
     * @param string $baseSlug
     * @param int|null $excludeId
     * @return string
     */
    protected function createIncrementalSlug(string $baseSlug, ?int $excludeId = null): string
    {
        $counter = 1;
        $maxAttempts = 100; // 무한 루프 방지

        do {
            $incrementalSlug = $baseSlug . $this->separator . $counter;

            // 최대 길이 초과 시 기본 슬러그 자르기
            if (strlen($incrementalSlug) > $this->maxLength) {
                $availableLength = $this->maxLength - strlen($this->separator . $counter);
                $trimmedBaseSlug = substr($baseSlug, 0, $availableLength);
                $incrementalSlug = $trimmedBaseSlug . $this->separator . $counter;
            }

            $counter++;
        } while (
            $this->slugExists($incrementalSlug, $excludeId) &&
            $counter <= $maxAttempts
        );

        return $incrementalSlug;
    }

    /**
     * 슬러그 존재 여부 확인
     *
     * @param string $slug
     * @param int|null $excludeId
     * @return bool
     */
    protected function slugExists(string $slug, ?int $excludeId = null): bool
    {
        $query = Post::where('slug', $slug);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    /**
     * 슬러그 유효성 검증
     *
     * @param string $slug
     * @return bool
     */
    public function isValidSlug(string $slug): bool
    {
        // 기본 유효성 검사
        if (empty($slug) || strlen($slug) > $this->maxLength) {
            return false;
        }

        // 허용된 문자만 포함하는지 검사 (한글, 영문, 숫자, 하이픈, 언더스코어)
        return preg_match('/^[a-zA-Z0-9가-힣_' . preg_quote($this->separator, '/') . ']+$/', $slug);
    }

    /**
     * 슬러그 정규화
     *
     * @param string $slug
     * @return string
     */
    public function normalizeSlug(string $slug): string
    {
        // 연속된 구분자 제거
        $normalized = preg_replace('/[' . preg_quote($this->separator, '/') . ']{2,}/', $this->separator, $slug);

        // 앞뒤 구분자 제거
        $normalized = trim($normalized, $this->separator);

        return $normalized;
    }

    /**
     * 슬러그 미리보기 생성 (AJAX용)
     *
     * @param string $title
     * @return array
     */
    public function generateSlugPreview(string $title): array
    {
        $baseSlug = $this->createBaseSlug($title);

        return [
            'base_slug' => $baseSlug,
            'is_available' => !$this->slugExists($baseSlug),
            'suggested_slug' => $this->generateUniqueSlug($title),
            'is_valid' => $this->isValidSlug($baseSlug),
        ];
    }

    /**
     * 설정 정보 반환 (디버깅용)
     *
     * @return array
     */
    public function getConfiguration(): array
    {
        return [
            'separator' => $this->separator,
            'max_length' => $this->maxLength,
            'language' => $this->language,
        ];
    }
}
<?php

namespace App\Services\Ahhob;

use App\Models\Ahhob\Post;
use App\Repositories\Ahhob\PostRepository;
use App\Services\Ahhob\SlugService;
use App\Services\Ahhob\MarkdownService;
use App\Services\Ahhob\ImageService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

/**
 * 포스트 비즈니스 로직 서비스 (Refactored)
 *
 * PostRepository를 통한 데이터 액세스와 SlugService, MarkdownService,
 * ImageService를 통한 포스트 처리 로직을 담당합니다.
 *
 * - Repository 패턴으로 데이터 액세스 분리
 * - 서비스 계층 분리로 단일 책임 원칙 준수
 * - 의존성 주입으로 테스트 가능한 구조
 * - 비즈니스 로직과 데이터 액세스 로직 완전 분리
 *
 * @package App\Services\Ahhob
 */
class PostService
{
    protected PostRepository $postRepository;
    protected SlugService $slugService;
    protected MarkdownService $markdownService;
    protected ImageService $imageService;

    /**
     * 의존성 주입을 통한 서비스 초기화
     */
    public function __construct(
        PostRepository $postRepository,
        SlugService $slugService,
        MarkdownService $markdownService,
        ImageService $imageService
    ) {
        $this->postRepository = $postRepository;
        $this->slugService = $slugService;
        $this->markdownService = $markdownService;
        $this->imageService = $imageService;
    }

    /**
     * 포스트 생성
     *
     * @param array $data 포스트 데이터
     * @param UploadedFile|null $featuredImage 대표 이미지
     * @return Post 생성된 포스트
     */
    public function createPost(array $data, ?UploadedFile $featuredImage = null): Post
    {
        // 1. 슬러그 생성
        $data['slug'] = $this->slugService->generateUniqueSlug($data['title']);

        // 2. 마크다운 변환
        if (isset($data['content'])) {
            $data['content_html'] = $this->markdownService->convertToHtml($data['content']);
        }

        // 3. 발행일 자동 설정
        if ($data['status'] === 'published' && !isset($data['published_at'])) {
            $data['published_at'] = now();
        }

        // 4. 대표 이미지 처리
        if ($featuredImage) {
            $imageResult = $this->imageService->uploadAndProcess($featuredImage, 'posts');
            $data['featured_image'] = $imageResult['original'];
            $data['featured_image_sizes'] = json_encode($imageResult['sizes']);
        }

        // 5. 작성자 설정
        $data['author_id'] = $data['author_id'] ?? auth()->id();

        // 6. Repository를 통한 생성
        return $this->postRepository->create($data);
    }

    /**
     * 포스트 업데이트
     *
     * @param Post $post 업데이트할 포스트
     * @param array $data 업데이트 데이터
     * @param UploadedFile|null $featuredImage 새 대표 이미지
     * @return Post 업데이트된 포스트
     */
    public function updatePost(Post $post, array $data, ?UploadedFile $featuredImage = null): Post
    {
        // 1. 슬러그 업데이트 (제목이 변경된 경우만)
        if (isset($data['title']) && $data['title'] !== $post->title) {
            $data['slug'] = $this->slugService->generateUniqueSlug($data['title'], $post->id);
        }

        // 2. 마크다운 변환 (내용이 변경된 경우만)
        if (isset($data['content']) && $data['content'] !== $post->content) {
            $data['content_html'] = $this->markdownService->convertToHtml($data['content']);
        }

        // 3. 발행일 처리 (상태가 published로 변경되고 발행일이 없는 경우)
        if (isset($data['status']) && $data['status'] === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        }

        // 4. 대표 이미지 업데이트
        if ($featuredImage) {
            // 기존 이미지 삭제
            if ($post->featured_image) {
                $this->imageService->deleteImage($post->featured_image);
            }

            $imageResult = $this->imageService->uploadAndProcess($featuredImage, 'posts');
            $data['featured_image'] = $imageResult['original'];
            $data['featured_image_sizes'] = json_encode($imageResult['sizes']);
        }

        // 5. Repository를 통한 업데이트
        return $this->postRepository->update($post, $data);
    }

    /**
     * 포스트 삭제
     *
     * @param Post $post 삭제할 포스트
     * @return bool 삭제 성공 여부
     */
    public function deletePost(Post $post): bool
    {
        // 대표 이미지 삭제
        if ($post->featured_image) {
            $this->imageService->deleteImage($post->featured_image);
        }

        return $this->postRepository->delete($post);
    }

    /**
     * 포스트 조회 (조회수 증가)
     *
     * @param int $id 포스트 ID
     * @param bool $incrementViews 조회수 증가 여부
     * @return Post|null
     */
    public function viewPost(int $id, bool $incrementViews = true): ?Post
    {
        $post = $this->postRepository->findById($id);

        if ($post && $incrementViews) {
            $this->postRepository->incrementViews($post);
        }

        return $post;
    }

    /**
     * 슬러그로 포스트 조회
     *
     * @param string $slug 포스트 슬러그
     * @param bool $incrementViews 조회수 증가 여부
     * @return Post|null
     */
    public function viewPostBySlug(string $slug, bool $incrementViews = true): ?Post
    {
        $post = $this->postRepository->findBySlug($slug);

        if ($post && $incrementViews) {
            $this->postRepository->incrementViews($post);
        }

        return $post;
    }

    /**
     * 관리자용 포스트 목록 조회
     *
     * @param array $filters 필터 조건
     * @param int|null $perPage 페이지당 항목 수
     * @return LengthAwarePaginator
     */
    public function getAdminPostList(array $filters = [], ?int $perPage = null): LengthAwarePaginator
    {
        return $this->postRepository->getAdminPaginated($filters, $perPage);
    }

    /**
     * 공개 포스트 목록 조회
     *
     * @param array $filters 필터 조건
     * @param int|null $perPage 페이지당 항목 수
     * @return LengthAwarePaginator
     */
    public function getPublicPostList(array $filters = [], ?int $perPage = null): LengthAwarePaginator
    {
        return $this->postRepository->getPublishedPaginated($filters, $perPage);
    }

    /**
     * 카테고리별 포스트 목록 조회
     *
     * @param int $categoryId 카테고리 ID
     * @param int|null $perPage 페이지당 항목 수
     * @return LengthAwarePaginator
     */
    public function getPostsByCategory(int $categoryId, ?int $perPage = null): LengthAwarePaginator
    {
        return $this->postRepository->getByCategoryPaginated($categoryId, $perPage);
    }

    /**
     * 태그별 포스트 목록 조회
     *
     * @param int $tagId 태그 ID
     * @param int|null $perPage 페이지당 항목 수
     * @return LengthAwarePaginator
     */
    public function getPostsByTag(int $tagId, ?int $perPage = null): LengthAwarePaginator
    {
        return $this->postRepository->getByTagPaginated($tagId, $perPage);
    }

    /**
     * 인기 포스트 조회
     *
     * @param int|null $limit 조회할 포스트 수
     * @return Collection
     */
    public function getPopularPosts(?int $limit = null): Collection
    {
        return $this->postRepository->getPopular($limit);
    }

    /**
     * 관련 포스트 조회
     *
     * @param Post $post 기준 포스트
     * @param int|null $limit 조회할 포스트 수
     * @return Collection
     */
    public function getRelatedPosts(Post $post, ?int $limit = null): Collection
    {
        return $this->postRepository->getRelated($post, $limit);
    }

    /**
     * 최근 포스트 조회
     *
     * @param int $limit 조회할 포스트 수
     * @return Collection
     */
    public function getRecentPosts(int $limit = 10): Collection
    {
        return $this->postRepository->getRecent($limit);
    }

    /**
     * 포스트 검색
     *
     * @param string $term 검색어
     * @param array $filters 추가 필터
     * @param int|null $perPage 페이지당 항목 수
     * @return LengthAwarePaginator
     */
    public function searchPosts(string $term, array $filters = [], ?int $perPage = null): LengthAwarePaginator
    {
        return $this->postRepository->search($term, $filters, $perPage);
    }

    /**
     * 포스트 상태 변경
     *
     * @param Post $post 포스트
     * @param string $status 새 상태
     * @return Post
     */
    public function changeStatus(Post $post, string $status): Post
    {
        $data = ['status' => $status];

        // 발행으로 변경하는 경우 발행일 설정
        if ($status === 'published' && !$post->published_at) {
            $data['published_at'] = now();
        }

        return $this->postRepository->update($post, $data);
    }

    /**
     * 포스트 복사
     *
     * @param Post $originalPost 원본 포스트
     * @param array $overrides 덮어쓸 데이터
     * @return Post
     */
    public function duplicatePost(Post $originalPost, array $overrides = []): Post
    {
        $data = $originalPost->toArray();

        // 복사본임을 나타내는 제목 수정
        $data['title'] = $overrides['title'] ?? $data['title'] . ' (복사본)';
        $data['slug'] = $this->slugService->generateUniqueSlug($data['title']);
        $data['status'] = $overrides['status'] ?? 'draft';
        $data['published_at'] = null;
        $data['views_count'] = 0;

        // 오버라이드 적용
        $data = array_merge($data, $overrides);

        // 불필요한 필드 제거
        unset($data['id'], $data['created_at'], $data['updated_at']);

        return $this->postRepository->create($data);
    }

    /**
     * 포스트 통계 조회
     *
     * @return array
     */
    public function getStatistics(): array
    {
        return $this->postRepository->getStatistics();
    }

    /**
     * 포스트 마크다운 미리보기
     *
     * @param string $markdown 마크다운 텍스트
     * @return array
     */
    public function getMarkdownPreview(string $markdown): array
    {
        return [
            'html' => $this->markdownService->convertToHtml($markdown, false),
            'excerpt' => $this->markdownService->generateExcerpt($markdown),
            'statistics' => $this->markdownService->getStatistics($markdown),
        ];
    }

    /**
     * 슬러그 미리보기
     *
     * @param string $title 포스트 제목
     * @return array
     */
    public function getSlugPreview(string $title): array
    {
        return $this->slugService->generateSlugPreview($title);
    }

    /**
     * 벌크 상태 변경
     *
     * @param array $postIds 포스트 ID 배열
     * @param string $status 새 상태
     * @return int 변경된 포스트 수
     */
    public function bulkChangeStatus(array $postIds, string $status): int
    {
        $count = 0;

        foreach ($postIds as $postId) {
            $post = $this->postRepository->findById($postId);
            if ($post) {
                $this->changeStatus($post, $status);
                $count++;
            }
        }

        return $count;
    }

    /**
     * 벌크 삭제
     *
     * @param array $postIds 포스트 ID 배열
     * @return int 삭제된 포스트 수
     */
    public function bulkDelete(array $postIds): int
    {
        $count = 0;

        foreach ($postIds as $postId) {
            $post = $this->postRepository->findById($postId);
            if ($post) {
                $this->deletePost($post);
                $count++;
            }
        }

        return $count;
    }
}

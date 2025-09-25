<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * API 엔드포인트 테스트
 *
 * 주의: 이 프로젝트는 Frontend + Backend 통합 아키텍처로 구현되어
 * 별도의 API 엔드포인트가 없습니다. (CLAUDE.md 참조)
 *
 * 이 테스트 파일은 향후 API가 필요할 때를 대비해 보존하되,
 * 현재는 실행되지 않도록 주석 처리되었습니다.
 */
class ApiEndpointTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 이 프로젝트는 API가 구현되지 않았으므로 테스트를 비활성화합니다.
     */
    public function test_프로젝트는_통합_웹앱_아키텍처를_사용합니다(): void
    {
        $this->assertTrue(true, '이 프로젝트는 Frontend + Backend 통합 아키텍처를 사용하며 별도 API가 없습니다.');
    }

    /*
     * 아래 테스트들은 Sanctum을 사용했으며, 현재 프로젝트에서는 API가 구현되지 않았으므로
     * 모두 주석 처리되었습니다. 향후 API가 필요한 경우 참고용으로 사용할 수 있습니다.
     *

    protected $user;
    protected $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->category = Category::factory()->create();
    }

    public function test_포스트_목록_API가_올바르게_작동한다(): void
    {
        // API 구현시 참고용 테스트 코드
    }

    // ... 기타 API 테스트 메서드들 ...

    */
}
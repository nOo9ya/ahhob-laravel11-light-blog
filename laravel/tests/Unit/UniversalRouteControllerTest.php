<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Controllers\Ahhob\UniversalRouteController;
use App\Models\Ahhob\Page;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use ReflectionClass;

class UniversalRouteControllerTest extends TestCase
{
    use RefreshDatabase;

    protected UniversalRouteController $controller;

    protected function setUp(): void
    {
        parent::setUp();

        $this->controller = new UniversalRouteController();

        // 기본 테마 생성
        Theme::factory()->create([
            'name' => 'default',
            'is_active' => true,
        ]);
    }

    /** @test */
    public function 페이지_템플릿_뷰_경로를_올바르게_반환함(): void
    {
        // Given: 활성 테마
        $activeTheme = Theme::getActiveTheme();

        // When: 페이지 템플릿 뷰 경로 요청
        $viewPath = $this->callProtectedMethod('getPageTemplateViewPath', [$activeTheme, 'about']);

        // Then: 올바른 뷰 경로 반환
        $this->assertStringContains('blog.themes.default.pages', $viewPath);
    }

    /** @test */
    public function 페이지_SEO_데이터를_올바르게_준비함(): void
    {
        // Given: 페이지 데이터
        $page = Page::factory()->make([
            'title' => '테스트 페이지',
            'meta_title' => '커스텀 SEO 제목',
            'meta_description' => '커스텀 SEO 설명',
        ]);

        // When: SEO 데이터 준비
        $seoData = $this->callProtectedMethod('preparePageSeoData', [$page]);

        // Then: 올바른 SEO 데이터 반환
        $this->assertEquals('커스텀 SEO 제목', $seoData['title']);
        $this->assertEquals('커스텀 SEO 설명', $seoData['description']);
        $this->assertEquals('article', $seoData['type']);
        $this->assertArrayHasKey('url', $seoData);
        $this->assertArrayHasKey('published_time', $seoData);
    }

    /** @test */
    public function 메타_제목이_없으면_기본_제목_사용(): void
    {
        // Given: 메타 제목이 없는 페이지
        $page = Page::factory()->make([
            'title' => '기본 제목',
            'meta_title' => null,
        ]);

        // When: SEO 데이터 준비
        $seoData = $this->callProtectedMethod('preparePageSeoData', [$page]);

        // Then: 기본 제목이 사용됨
        $this->assertEquals('기본 제목', $seoData['title']);
    }

    /** @test */
    public function 카테고리_SEO_데이터를_올바르게_준비함(): void
    {
        // Given: 카테고리 데이터
        $category = Category::factory()->make([
            'name' => '테스트 카테고리',
            'description' => '카테고리 설명',
        ]);

        // When: SEO 데이터 준비
        $seoData = $this->callProtectedMethod('prepareCategorySeoData', [$category]);

        // Then: 올바른 SEO 데이터 반환
        $this->assertEquals('테스트 카테고리', $seoData['title']);
        $this->assertEquals('카테고리 설명', $seoData['description']);
        $this->assertEquals('website', $seoData['type']);
        $this->assertNull($seoData['published_time']);
    }

    /** @test */
    public function 카테고리_설명이_없으면_기본_설명_생성(): void
    {
        // Given: 설명이 없는 카테고리
        $category = Category::factory()->make([
            'name' => '무설명 카테고리',
            'description' => null,
        ]);

        // When: SEO 데이터 준비
        $seoData = $this->callProtectedMethod('prepareCategorySeoData', [$category]);

        // Then: 기본 설명이 생성됨
        $this->assertStringContains('무설명 카테고리 카테고리의 포스트 목록', $seoData['description']);
    }

    /** @test */
    public function 연락처_페이지_추가_데이터를_올바르게_반환함(): void
    {
        // When: 연락처 페이지 추가 데이터 요청
        $contactData = $this->callProtectedMethod('getContactPageData');

        // Then: 연락처 정보와 소셜 링크가 포함됨
        $this->assertArrayHasKey('contact_info', $contactData);
        $this->assertArrayHasKey('social_links', $contactData);
        $this->assertArrayHasKey('email', $contactData['contact_info']);
        $this->assertArrayHasKey('facebook', $contactData['social_links']);
    }

    /** @test */
    public function 소개_페이지_추가_데이터를_올바르게_반환함(): void
    {
        // When: 소개 페이지 추가 데이터 요청
        $aboutData = $this->callProtectedMethod('getAboutPageData');

        // Then: 팀 멤버와 회사 통계가 포함됨
        $this->assertArrayHasKey('team_members', $aboutData);
        $this->assertArrayHasKey('company_stats', $aboutData);
    }

    /** @test */
    public function 법적_페이지_추가_데이터를_올바르게_반환함(): void
    {
        // When: 법적 페이지 추가 데이터 요청
        $legalData = $this->callProtectedMethod('getLegalPageData');

        // Then: 법적 정보가 포함됨
        $this->assertArrayHasKey('last_updated', $legalData);
        $this->assertArrayHasKey('company_name', $legalData);
        $this->assertArrayHasKey('contact_email', $legalData);
    }

    /** @test */
    public function 회사_통계를_올바르게_계산함(): void
    {
        // Given: 일부 데이터가 존재
        Page::factory()->count(3)->published()->create();
        Category::factory()->count(2)->create();

        // When: 회사 통계 요청
        $stats = $this->callProtectedMethod('getCompanyStats');

        // Then: 올바른 통계 반환
        $this->assertArrayHasKey('total_pages', $stats);
        $this->assertArrayHasKey('total_categories', $stats);
        $this->assertEquals(3, $stats['total_pages']);
        $this->assertEquals(2, $stats['total_categories']);
    }

    /** @test */
    public function 템플릿별_추가_데이터_로드가_올바르게_작동함(): void
    {
        // When: 각 템플릿별 추가 데이터 요청
        $contactData = $this->callProtectedMethod('getAdditionalTemplateData', ['contact']);
        $aboutData = $this->callProtectedMethod('getAdditionalTemplateData', ['about']);
        $privacyData = $this->callProtectedMethod('getAdditionalTemplateData', ['privacy']);
        $termsData = $this->callProtectedMethod('getAdditionalTemplateData', ['terms']);
        $defaultData = $this->callProtectedMethod('getAdditionalTemplateData', ['unknown']);

        // Then: 각 템플릿에 맞는 데이터 반환
        $this->assertArrayHasKey('contact_info', $contactData);
        $this->assertArrayHasKey('team_members', $aboutData);
        $this->assertArrayHasKey('last_updated', $privacyData);
        $this->assertArrayHasKey('last_updated', $termsData);
        $this->assertEmpty($defaultData);
    }

    /** @test */
    public function 페이지_이미지를_올바르게_추출함(): void
    {
        // Given: 이미지가 포함된 HTML 콘텐츠
        $page = Page::factory()->make([
            'content_html' => '<p>텍스트</p><img src="/storage/test-image.jpg" alt="테스트"><p>더 많은 텍스트</p>',
        ]);

        // When: 페이지 이미지 추출
        $imageUrl = $this->callProtectedMethod('getPageImage', [$page]);

        // Then: 첫 번째 이미지 URL 반환
        $this->assertEquals('/storage/test-image.jpg', $imageUrl);
    }

    /** @test */
    public function 이미지가_없으면_기본_이미지_반환(): void
    {
        // Given: 이미지가 없는 페이지
        $page = Page::factory()->make([
            'content_html' => '<p>텍스트만 있는 콘텐츠</p>',
        ]);

        // When: 페이지 이미지 추출
        $imageUrl = $this->callProtectedMethod('getPageImage', [$page]);

        // Then: 기본 이미지 URL 반환
        $this->assertStringContains('default-page.jpg', $imageUrl);
    }

    /**
     * protected 메서드를 테스트하기 위한 헬퍼 메서드
     */
    protected function callProtectedMethod(string $methodName, array $args = [])
    {
        $reflection = new ReflectionClass($this->controller);
        $method = $reflection->getMethod($methodName);
        $method->setAccessible(true);

        return $method->invokeArgs($this->controller, $args);
    }
}
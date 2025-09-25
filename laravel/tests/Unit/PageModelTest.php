<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Ahhob\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;

class PageModelTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /** @test */
    public function 페이지_생성_시_필수_필드들이_올바르게_저장됨(): void
    {
        // Given: 페이지 데이터
        $pageData = [
            'title' => '테스트 페이지',
            'slug' => 'test-page',
            'content' => '페이지 내용입니다.',
            'template' => 'default',
            'status' => 'published',
        ];

        // When: 페이지 생성
        $page = Page::create($pageData);

        // Then: 데이터가 올바르게 저장됨
        $this->assertDatabaseHas('pages', $pageData);
        $this->assertEquals('테스트 페이지', $page->title);
        $this->assertEquals('test-page', $page->slug);
    }

    /** @test */
    public function 게시된_페이지만_조회하는_스코프가_올바르게_작동함(): void
    {
        // Given: 다양한 상태의 페이지들이 존재
        Page::factory()->create(['status' => 'published']);
        Page::factory()->create(['status' => 'published']);
        Page::factory()->create(['status' => 'draft']);
        Page::factory()->create(['status' => 'archived']);

        // When: 게시된 페이지만 조회
        $publishedPages = Page::published()->get();

        // Then: 게시된 페이지만 반환됨
        $this->assertEquals(2, $publishedPages->count());
        $publishedPages->each(function ($page) {
            $this->assertEquals('published', $page->status);
        });
    }

    /** @test */
    public function 정렬_순서대로_조회하는_스코프가_올바르게_작동함(): void
    {
        // Given: 다양한 정렬 순서의 페이지들이 존재
        $page1 = Page::factory()->create(['title' => 'B페이지', 'sort_order' => 2]);
        $page2 = Page::factory()->create(['title' => 'A페이지', 'sort_order' => 1]);
        $page3 = Page::factory()->create(['title' => 'C페이지', 'sort_order' => 1]);

        // When: 정렬된 페이지 조회
        $orderedPages = Page::ordered()->get();

        // Then: 정렬 순서대로 반환됨 (sort_order -> title)
        $this->assertEquals('A페이지', $orderedPages->first()->title);
        $this->assertEquals('C페이지', $orderedPages->get(1)->title);
        $this->assertEquals('B페이지', $orderedPages->last()->title);
    }

    /** @test */
    public function 특별_페이지만_조회하는_스코프가_올바르게_작동함(): void
    {
        // Given: 특별 페이지와 일반 페이지가 존재
        Page::factory()->create(['is_featured' => true]);
        Page::factory()->create(['is_featured' => true]);
        Page::factory()->create(['is_featured' => false]);

        // When: 특별 페이지만 조회
        $featuredPages = Page::featured()->get();

        // Then: 특별 페이지만 반환됨
        $this->assertEquals(2, $featuredPages->count());
        $featuredPages->each(function ($page) {
            $this->assertTrue($page->is_featured);
        });
    }

    /** @test */
    public function 템플릿별_조회_스코프가_올바르게_작동함(): void
    {
        // Given: 다양한 템플릿의 페이지들이 존재
        Page::factory()->create(['template' => 'about']);
        Page::factory()->create(['template' => 'about']);
        Page::factory()->create(['template' => 'contact']);

        // When: 특정 템플릿 페이지만 조회
        $aboutPages = Page::byTemplate('about')->get();

        // Then: 해당 템플릿 페이지만 반환됨
        $this->assertEquals(2, $aboutPages->count());
        $aboutPages->each(function ($page) {
            $this->assertEquals('about', $page->template);
        });
    }

    /** @test */
    public function 페이지_상태_확인_메서드들이_올바르게_작동함(): void
    {
        // Given: 다양한 상태의 페이지들
        $publishedPage = Page::factory()->create(['status' => 'published']);
        $draftPage = Page::factory()->create(['status' => 'draft']);
        $archivedPage = Page::factory()->create(['status' => 'archived']);

        // When & Then: 상태 확인 메서드들이 올바르게 작동
        $this->assertTrue($publishedPage->isPublished());
        $this->assertFalse($publishedPage->isDraft());
        $this->assertFalse($publishedPage->isArchived());

        $this->assertFalse($draftPage->isPublished());
        $this->assertTrue($draftPage->isDraft());
        $this->assertFalse($draftPage->isArchived());

        $this->assertFalse($archivedPage->isPublished());
        $this->assertFalse($archivedPage->isDraft());
        $this->assertTrue($archivedPage->isArchived());
    }

    /** @test */
    public function SEO_메타_제목_어트리뷰트가_올바르게_작동함(): void
    {
        // Given: 메타 제목이 있는 페이지와 없는 페이지
        $pageWithMeta = Page::factory()->create([
            'title' => '일반 제목',
            'meta_title' => '커스텀 SEO 제목',
        ]);

        $pageWithoutMeta = Page::factory()->create([
            'title' => '일반 제목',
            'meta_title' => null,
        ]);

        // When & Then: 메타 제목이 올바르게 반환됨
        $this->assertEquals('커스텀 SEO 제목', $pageWithMeta->meta_title);
        $this->assertEquals('일반 제목', $pageWithoutMeta->meta_title);
    }

    /** @test */
    public function 템플릿_표시명_어트리뷰트가_올바르게_작동함(): void
    {
        // Given: 알려진 템플릿과 알려지지 않은 템플릿의 페이지
        $aboutPage = Page::factory()->create(['template' => 'about']);
        $unknownPage = Page::factory()->create(['template' => 'unknown']);

        // When & Then: 템플릿 표시명이 올바르게 반환됨
        $this->assertEquals('소개 페이지 (About)', $aboutPage->template_display_name);
        $this->assertEquals('unknown', $unknownPage->template_display_name);
    }

    /** @test */
    public function 상태_표시명_어트리뷰트가_올바르게_작동함(): void
    {
        // Given: 다양한 상태의 페이지들
        $publishedPage = Page::factory()->create(['status' => 'published']);
        $draftPage = Page::factory()->create(['status' => 'draft']);

        // When & Then: 상태 표시명이 올바르게 반환됨
        $this->assertEquals('게시됨 (Published)', $publishedPage->status_display_name);
        $this->assertEquals('초안 (Draft)', $draftPage->status_display_name);
    }

    /** @test */
    public function 페이지_URL_어트리뷰트가_올바르게_작동함(): void
    {
        // Given: 페이지
        $page = Page::factory()->create(['slug' => 'about-us']);

        // When & Then: URL이 올바르게 생성됨
        $this->assertEquals('/about-us', $page->url);
    }

    /** @test */
    public function 콘텐츠_요약_어트리뷰트가_메타_설명을_우선_사용함(): void
    {
        // Given: 메타 설명이 있는 페이지
        $page = Page::factory()->create([
            'content' => '매우 긴 콘텐츠 내용입니다.',
            'meta_description' => '짧은 메타 설명',
        ]);

        // When & Then: 메타 설명이 우선 사용됨
        $this->assertEquals('짧은 메타 설명', $page->excerpt);
    }

    /** @test */
    public function 메타_설명이_없으면_콘텐츠에서_요약_생성함(): void
    {
        // Given: 메타 설명이 없는 페이지
        $longContent = str_repeat('긴 콘텐츠 내용입니다. ', 50);
        $page = Page::factory()->create([
            'content' => $longContent,
            'meta_description' => null,
        ]);

        // When & Then: 콘텐츠에서 150자로 제한된 요약 생성
        $excerpt = $page->excerpt;
        $this->assertLessThanOrEqual(153, strlen($excerpt)); // "..." 3자 포함
        $this->assertStringContains('긴 콘텐츠 내용입니다', $excerpt);
    }

    /** @test */
    public function 사용_가능한_템플릿_목록이_올바르게_반환됨(): void
    {
        // When: 사용 가능한 템플릿 조회
        $templates = Page::getAvailableTemplates();

        // Then: 예상되는 템플릿들이 포함됨
        $this->assertArrayHasKey('default', $templates);
        $this->assertArrayHasKey('about', $templates);
        $this->assertArrayHasKey('contact', $templates);
        $this->assertArrayHasKey('privacy', $templates);
        $this->assertArrayHasKey('terms', $templates);

        $this->assertEquals('기본 페이지 (Default)', $templates['default']);
        $this->assertEquals('소개 페이지 (About)', $templates['about']);
    }

    /** @test */
    public function 사용_가능한_상태_목록이_올바르게_반환됨(): void
    {
        // When: 사용 가능한 상태 조회
        $statuses = Page::getAvailableStatuses();

        // Then: 예상되는 상태들이 포함됨
        $this->assertArrayHasKey('draft', $statuses);
        $this->assertArrayHasKey('published', $statuses);
        $this->assertArrayHasKey('archived', $statuses);

        $this->assertEquals('초안 (Draft)', $statuses['draft']);
        $this->assertEquals('게시됨 (Published)', $statuses['published']);
        $this->assertEquals('보관됨 (Archived)', $statuses['archived']);
    }

    /** @test */
    public function 불린_캐스팅이_올바르게_작동함(): void
    {
        // Given: 페이지 생성
        $page = Page::factory()->create([
            'is_featured' => 1,
            'sort_order' => '5',
        ]);

        // When & Then: 타입 캐스팅이 올바르게 작동
        $this->assertIsBool($page->is_featured);
        $this->assertTrue($page->is_featured);
        $this->assertIsInt($page->sort_order);
        $this->assertEquals(5, $page->sort_order);
    }
}
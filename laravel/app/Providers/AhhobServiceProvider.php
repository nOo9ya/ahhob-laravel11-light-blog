<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Contracts\Foundation\Application;
use Erusev\Parsedown\Parsedown;

// Services
use App\Services\Ahhob\SlugService;
use App\Services\Ahhob\MarkdownService;
use App\Services\Ahhob\PostService;
use App\Services\Ahhob\ImageService;

// Repositories
use App\Repositories\Ahhob\PostRepository;

/**
 * Ahhob 서비스 프로바이더 (Ahhob Service Provider)
 *
 * Laravel 11 서비스 컨테이너 모범 사례 적용:
 * - Service Container의 고급 바인딩 패턴
 * - 태깅을 통한 서비스 그룹 관리
 * - 의존성 주입 최적화
 * - 지연 로딩(Lazy Loading) 적용
 * - 싱글톤 및 스코프드 바인딩 전략
 *
 * @package App\Providers
 */
class AhhobServiceProvider extends ServiceProvider
{
    /**
     * 지연 로딩을 위한 defer 설정
     *
     * false: 즉시 로딩 - 애플리케이션 시작 시 모든 서비스 등록 (현재 설정)
     * true: 지연 로딩 - provides() 배열의 서비스가 실제 요청될 때만 등록
     *
     * 현재는 false로 설정하여 애플리케이션 부팅 시 모든 Ahhob 서비스를
     * 미리 등록하고 준비 상태로 유지합니다.
     */
    public bool $defer = false;

    /**
     * 서비스 등록 (Laravel 부팅 프로세스 1단계)
     *
     * Laravel Container에 서비스 바인딩을 등록하는 메소드입니다.
     * 모든 ServiceProvider의 register() 메소드가 먼저 실행된 후,
     * boot() 메소드들이 실행됩니다.
     *
     * 적용된 고급 바인딩 패턴들:
     * - 클로저 기반 바인딩: 런타임 설정과 조건부 로직 지원
     * - 싱글톤 패턴: 메모리 효율성과 성능 최적화 (인스턴스 재사용)
     * - 의존성 체인 관리: 복잡한 서비스 간 의존성 자동 해결
     * - 서비스 태깅: 관련 서비스들의 그룹화 및 배치 처리
     *
     * 바인딩 방식 설명:
     * - singleton(): 애플리케이션 전체에서 하나의 인스턴스만 생성/재사용
     * - bind(): 호출할 때마다 새로운 인스턴스 생성 (메모리 비효율적)
     * - scoped(): 웹 요청당 하나의 인스턴스 생성 (중간 수준 효율성)
     */
    public function register(): void
    {
        // Parsedown 바인딩 (마크다운 파서)
        // 싱글톤으로 등록하여 마크다운 파서 인스턴스를 전역에서 재사용
        $this->app->singleton(Parsedown::class, function (Application $app) {
            $parsedown = new Parsedown();

            // config/ahhob.php의 markdown 설정을 동적으로 로드하여 초기화
            // 이렇게 클로저 내에서 설정을 읽으면 런타임에 설정 변경이 반영됩니다
            $config = $app['config']->get('ahhob.markdown', []);

            // 줄바꿈 처리 설정 (GitHub 스타일 마크다운 지원)
            if (isset($config['breaks_enabled'])) {
                $parsedown->setBreaksEnabled($config['breaks_enabled']);
            }

            // HTML 마크업 이스케이프 설정 (XSS 보안 강화)
            if (isset($config['markup_escaped'])) {
                $parsedown->setMarkupEscaped($config['markup_escaped']);
            }

            // URL 자동 링크 변환 설정 (사용자 편의성 향상)
            if (isset($config['url_links_enabled'])) {
                $parsedown->setUrlsLinked($config['url_links_enabled']);
            }

            return $parsedown;
        });

        // SlugService 바인딩 (URL 친화적 슬러그 생성 서비스)
        // 포스트 제목을 SEO 친화적인 URL 슬러그로 변환하는 서비스
        $this->app->singleton(SlugService::class, function (Application $app) {
            return new SlugService($app['config']);
        });

        // MarkdownService 바인딩 (마크다운 처리 및 캐싱 서비스)
        // Parsedown 파서를 래핑하여 캐싱과 추가 기능을 제공하는 서비스
        // 의존성 주입: Parsedown::class를 자동으로 해결하여 주입
        $this->app->singleton(MarkdownService::class, function (Application $app) {
            return new MarkdownService(
                $app['config'],                    // Laravel 설정 서비스 주입
                $app->make(Parsedown::class)       // 위에서 등록한 Parsedown 인스턴스 주입
            );
        });

        // PostRepository 바인딩 (포스트 데이터 액세스 레이어)
        // Repository 패턴으로 데이터베이스 로직을 분리하고 캐싱 기능 통합
        // 컨트롤러와 비즈니스 로직 사이의 데이터 액세스 추상화 계층
        $this->app->singleton(PostRepository::class, function (Application $app) {
            return new PostRepository($app['config']);
        });

        // PostService 바인딩 (포스트 비즈니스 로직 최상위 서비스)
        // 복잡한 의존성 체인의 최상위 서비스로, 여러 하위 서비스들을 조합하여
        // 포스트 관련 모든 비즈니스 로직을 처리합니다.
        //
        // 의존성 체인 구조:
        // PostService -> PostRepository (데이터 액세스)
        //             -> SlugService (URL 슬러그 생성)
        //             -> MarkdownService (마크다운 처리)
        //             -> ImageService (이미지 처리)
        $this->app->singleton(PostService::class, function (Application $app) {
            return new PostService(
                $app->make(PostRepository::class),    // 데이터베이스 CRUD 작업
                $app->make(SlugService::class),       // SEO 친화적 URL 생성
                $app->make(MarkdownService::class),   // 마크다운 텍스트 처리
                $app->make(ImageService::class)       // 이미지 업로드/최적화
            );
        });

        // 서비스 태깅으로 그룹 관리
        $this->tagAhhobServices();

        // 조건부 바인딩
        $this->registerConditionalBindings();

        // 별칭 등록
        $this->registerAliases();
    }

    /**
     * 서비스 부팅 (Laravel 부팅 프로세스 2단계)
     *
     * 모든 ServiceProvider의 register() 메소드 실행 완료 후 호출됩니다.
     * 이 시점에서는 모든 서비스가 Container에 등록된 상태이므로
     * 다른 서비스들을 안전하게 사용할 수 있습니다.
     *
     * boot() 메소드에서 수행하는 작업들:
     * - 설정 파일 발행 (vendor:publish)
     * - 이벤트 리스너 등록 (모델 이벤트, 사용자 정의 이벤트)
     * - 미들웨어 등록
     * - 라우트 등록
     * - 뷰 컴포저 등록
     * - 기타 애플리케이션 초기화 작업
     */
    public function boot(): void
    {
        // 설정 파일 발행 (vendor:publish 명령어용)
        // php artisan vendor:publish --tag=ahhob-config 실행 시
        // 패키지의 설정 파일을 애플리케이션의 config 디렉토리로 복사
        $this->publishes([
            __DIR__.'/../../config/ahhob.php' => config_path('ahhob.php'),
        ], 'ahhob-config');

        // 모델 이벤트 리스너 등록
        $this->registerModelEvents();

        // 캐시 무효화 이벤트 등록
        $this->registerCacheInvalidationEvents();

        // 개발 환경에서만 추가 설정
        if ($this->app->environment('local', 'development')) {
            $this->registerDevelopmentBindings();
        }
    }

    /**
     * 서비스 태깅 (Service Tagging)
     *
     * Laravel Container의 태깅 기능을 사용하여 관련 서비스들을 그룹화합니다.
     * 태그를 통해 여러 서비스를 한 번에 가져와서 배치 처리할 수 있습니다.
     *
     * 태깅의 장점:
     * - 배치 작업: app()->tagged('tag_name')으로 그룹 내 모든 서비스 조회
     * - 공통 작업: 같은 태그의 서비스들에 대한 일괄 처리
     * - 디버깅: 특정 그룹의 서비스들 상태 모니터링
     * - 확장성: 새로운 서비스 추가 시 기존 배치 로직에 자동 포함
     *
     * 사용 예시:
     * foreach (app()->tagged('ahhob.services') as $service) {
     *     $service->clearCache();
     * }
     */
    protected function tagAhhobServices(): void
    {
        // 핵심 Ahhob 비즈니스 서비스 그룹
        // 포스트 관리의 핵심 기능을 담당하는 서비스들을 그룹화
        $this->app->tag([
            SlugService::class,        // URL 슬러그 생성
            MarkdownService::class,    // 마크다운 처리
            PostService::class,        // 포스트 비즈니스 로직
        ], 'ahhob.services');

        // 데이터 액세스 레이어 서비스 그룹
        // Repository 패턴으로 구현된 데이터베이스 액세스 서비스들
        $this->app->tag([
            PostRepository::class,     // 포스트 데이터 액세스
        ], 'ahhob.repositories');

        // 콘텐츠 처리 서비스 그룹
        // 사용자 입력 콘텐츠를 가공하고 처리하는 서비스들
        $this->app->tag([
            SlugService::class,        // 제목 -> URL 슬러그 변환
            MarkdownService::class,    // 마크다운 -> HTML 변환
        ], 'ahhob.content.processors');

        // 캐시 기능이 구현된 서비스 그룹
        // 성능 최적화를 위해 캐싱 기능을 제공하는 서비스들
        // 캐시 무효화나 통계 조회 시 이 태그를 사용하여 일괄 처리
        $this->app->tag([
            PostRepository::class,     // 데이터베이스 쿼리 결과 캐싱
            MarkdownService::class,    // 마크다운 변환 결과 캐싱
        ], 'ahhob.cacheable');
    }

    /**
     * 조건부 바인딩 (Conditional Binding)
     *
     * 애플리케이션 환경(local, production 등)이나 설정값에 따라
     * 다른 구현체나 설정을 가진 서비스를 바인딩합니다.
     *
     * 조건부 바인딩의 활용 사례:
     * - 개발환경: 디버그 모드, 상세 로깅, Mock 서비스
     * - 프로덕션: 성능 최적화, 캐싱 강화, 보안 강화
     * - 테스트환경: Fake 서비스, 메모리 기반 저장소
     *
     * Laravel의 when() 메소드를 사용한 컨텍스트별 바인딩도 지원합니다.
     */
    protected function registerConditionalBindings(): void
    {
        // 캐싱 활성화 여부에 따른 Repository 바인딩
        // config/ahhob.php의 cache.auto_invalidation 설정값을 확인
        if ($this->app['config']->get('ahhob.cache.auto_invalidation', true)) {
            // 캐싱이 활성화된 경우 캐시 기능이 포함된 Repository 사용
            // 현재는 기본 PostRepository가 이미 캐싱 기능을 포함하고 있음
            // 필요시 CachedPostRepository 같은 별도 구현체로 교체 가능
        }

        // 개발 환경에서는 디버그 정보가 포함된 서비스 바인딩
        // when() 메소드: 특정 클래스가 특정 매개변수를 필요로 할 때의 값 지정
        if ($this->app->environment('local', 'development')) {
            $this->app->when(MarkdownService::class)
                ->needs('$debugMode')          // 생성자의 $debugMode 매개변수
                ->give(true);                  // 개발환경에서는 true 값 주입
        }

        // 프로덕션 환경에서는 성능 최적화된 바인딩
        if ($this->app->environment('production')) {
            // scoped(): 웹 요청당 하나의 인스턴스 생성 (singleton과 bind의 중간)
            // 프로덕션에서는 메모리 사용량 제어를 위해 scoped 바인딩 사용
            $this->app->scoped(PostRepository::class, function (Application $app) {
                $repository = new PostRepository($app['config']);
                // 프로덕션 전용 최적화 설정 적용
                // 예: 캐시 TTL 증가, 쿼리 최적화 모드 활성화
                return $repository;
            });
        }
    }

    /**
     * 서비스 별칭 등록 (Service Aliasing)
     *
     * 긴 클래스명 대신 짧고 기억하기 쉬운 문자열 별칭을 제공합니다.
     * provides() 메소드에서 반환하는 문자열 별칭들을 실제 클래스와 연결합니다.
     *
     * 별칭 사용의 장점:
     * - 편의성: app('ahhob.post') vs app(PostService::class)
     * - 가독성: 설정 파일이나 의존성 주입에서 더 명확한 의미 전달
     * - 유연성: 구현체 변경 시 별칭은 그대로 유지 가능
     * - 네임스페이스: ahhob.* 패턴으로 관련 서비스들 그룹화
     *
     * 사용 예시:
     * $postService = app('ahhob.post');  // PostService::class와 동일
     * $slugService = resolve('ahhob.slug'); // SlugService::class와 동일
     */
    protected function registerAliases(): void
    {
        // 각 서비스별 짧은 별칭 등록
        $this->app->alias(PostService::class, 'ahhob.post');              // 포스트 비즈니스 로직
        $this->app->alias(SlugService::class, 'ahhob.slug');              // URL 슬러그 생성
        $this->app->alias(MarkdownService::class, 'ahhob.markdown');      // 마크다운 처리
        $this->app->alias(PostRepository::class, 'ahhob.post.repository'); // 포스트 데이터 액세스
    }

    /**
     * 모델 Observer 등록
     *
     * Model Observer 패턴을 사용하여 모델 이벤트를 처리합니다.
     * Observer는 모델의 생성, 수정, 삭제 이벤트를 감지하여
     * sitemap 캐시를 자동으로 무효화하고 관련 캐시를 정리합니다.
     *
     * Observer 패턴의 장점:
     * - 관심사 분리: 모델 이벤트 처리 로직이 별도 클래스로 분리
     * - 재사용성: 동일한 Observer를 여러 모델에서 재사용 가능
     * - 테스트 용이성: Observer 클래스를 독립적으로 테스트 가능
     * - 확장성: 새로운 이벤트 처리 로직 추가 시 Observer만 수정
     */
    protected function registerModelEvents(): void
    {
        // Sitemap 캐시 무효화 Observer 등록
        \App\Models\Ahhob\Post::observe(\App\Observers\Ahhob\PostObserver::class);
        \App\Models\Ahhob\Category::observe(\App\Observers\Ahhob\CategoryObserver::class);
        \App\Models\Ahhob\Tag::observe(\App\Observers\Ahhob\TagObserver::class);
    }

    /**
     * 캐시 무효화 이벤트 등록
     */
    protected function registerCacheInvalidationEvents(): void
    {
        // 설정 변경 시 캐시 무효화
        $this->app['events']->listen('config.changed.ahhob', function () {
            $this->clearAllAhhobCaches();
        });

        // 테마 변경 시 마크다운 캐시 무효화
        $this->app['events']->listen('theme.changed', function () {
            $markdownService = $this->app->make(MarkdownService::class);
            $markdownService->clearAllCache();
        });
    }

    /**
     * 개발 환경 전용 바인딩
     */
    protected function registerDevelopmentBindings(): void
    {
        // 개발 환경에서는 디버그 정보를 포함한 서비스 바인딩
        $this->app->when(\App\Http\Controllers\Ahhob\Admin\PostController::class)
            ->needs('$debugMode')
            ->give(true);

        // 개발용 마크다운 서비스 (디버그 모드)
        $this->app->bind('ahhob.markdown.debug', function (Application $app) {
            $service = $app->make(MarkdownService::class);
            // 디버그 모드 설정
            return $service;
        });
    }

    /**
     * 포스트 관련 캐시 무효화
     */
    protected function invalidatePostCaches(?int $postId = null): void
    {
        $postRepository = $this->app->make(PostRepository::class);

        if ($postId) {
            // 특정 포스트 캐시만 무효화
            \Illuminate\Support\Facades\Cache::forget("ahhob.posts.{$postId}");
        }

        // 인기 포스트, 최근 포스트 등 리스트 캐시 무효화
        \Illuminate\Support\Facades\Cache::forget('ahhob.posts.popular.*');
        \Illuminate\Support\Facades\Cache::forget('ahhob.posts.statistics');
    }

    /**
     * 모든 Ahhob 캐시 무효화
     */
    protected function clearAllAhhobCaches(): void
    {
        $cachePrefix = $this->app['config']->get('ahhob.cache.prefix', 'ahhob');

        // 태그 기반 캐시 무효화 (Redis 지원 시)
        try {
            \Illuminate\Support\Facades\Cache::tags(['ahhob.posts', 'ahhob.content'])->flush();
        } catch (\Exception $e) {
            // Fallback: prefix 기반 무효화
            \Illuminate\Support\Facades\Cache::flush();
        }
    }

    /**
     * 프로바이더가 제공하는 서비스 목록 (Service Discovery)
     *
     * Laravel Container가 서비스를 해결(resolve)할 때 참조하는 목록입니다.
     * 이 배열에 등록된 클래스나 별칭이 요청되면 이 ServiceProvider가 처리합니다.
     *
     * 동작 원리:
     * 1. app(PostService::class) 호출
     * 2. Laravel이 모든 ServiceProvider의 provides() 배열 검색
     * 3. PostService::class를 찾은 ServiceProvider의 register() 메소드 실행
     * 4. 등록된 바인딩 규칙에 따라 인스턴스 생성 및 반환
     *
     * $defer가 true일 때만 사용되며, false일 때는 무시됩니다.
     * 현재는 $defer = false이므로 참고용으로만 제공됩니다.
     *
     * 배열 구성 요소:
     * - 클래스명: PostService::class (FQCN - Fully Qualified Class Name)
     * - 별칭: 'ahhob.post' (registerAliases()에서 연결된 문자열 별칭)
     */
    public function provides(): array
    {
        return [
            // === 클래스명 기반 바인딩 ===
            // Laravel Container에서 클래스명으로 직접 해결 가능한 서비스들
            PostService::class,            // App\Services\Ahhob\PostService
            SlugService::class,            // App\Services\Ahhob\SlugService
            MarkdownService::class,        // App\Services\Ahhob\MarkdownService
            PostRepository::class,         // App\Repositories\Ahhob\PostRepository
            Parsedown::class,             // Erusev\Parsedown\Parsedown (외부 패키지)

            // === 문자열 별칭 기반 바인딩 ===
            // registerAliases()에서 등록된 짧은 별칭들
            'ahhob.post',                 // PostService::class의 별칭
            'ahhob.slug',                 // SlugService::class의 별칭
            'ahhob.markdown',             // MarkdownService::class의 별칭
            'ahhob.post.repository',      // PostRepository::class의 별칭
        ];
    }

    /**
     * 서비스 해결 이벤트 리스너
     *
     * 특정 서비스가 해결될 때 추가 설정이나 로깅 수행
     */
    protected function registerResolvingEvents(): void
    {
        // PostService 해결 시 이벤트
        $this->app->resolving(PostService::class, function (PostService $service, Application $app) {
            // 로깅이나 추가 설정
            if ($app->environment('local')) {
                \Illuminate\Support\Facades\Log::debug('PostService resolved', [
                    'timestamp' => now(),
                    'memory_usage' => memory_get_usage(true),
                ]);
            }
        });

        // 모든 Ahhob 서비스 해결 시 공통 이벤트
        foreach (['ahhob.services', 'ahhob.repositories'] as $tag) {
            $services = $this->app->tagged($tag);
            foreach ($services as $service) {
                $this->app->resolving(get_class($service), function ($service, Application $app) {
                    // 공통 설정이나 로깅
                });
            }
        }
    }

    /**
     * 컨테이너 재바인딩 이벤트
     *
     * 서비스가 재바인딩될 때 캐시 무효화 등의 작업 수행
     */
    protected function registerRebindingEvents(): void
    {
        $this->app->rebinding(PostRepository::class, function (Application $app, $newInstance) {
            // PostRepository가 재바인딩될 때 관련 캐시 무효화
            $this->clearAllAhhobCaches();
        });

        $this->app->rebinding('config', function (Application $app, $newConfig) {
            // 설정이 재바인딩될 때 Ahhob 관련 캐시 무효화
            if ($newConfig && isset($newConfig['ahhob'])) {
                $this->clearAllAhhobCaches();
            }
        });
    }
}
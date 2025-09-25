<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Ahhob 블로그 설정 (Blog Configuration)
    |--------------------------------------------------------------------------
    |
    | Laravel 11 모범 사례에 따른 중앙화된 설정 관리
    | 설정 패턴을 적용하여 하드코딩된 값들을 제거
    |
    */

    /*
    |--------------------------------------------------------------------------
    | 포스트 설정 (Post Configuration)
    |--------------------------------------------------------------------------
    */
    'posts' => [
        // 페이지네이션 설정
        'per_page' => env('AHHOB_POSTS_PER_PAGE', 15),
        'admin_per_page' => env('AHHOB_ADMIN_POSTS_PER_PAGE', 15),

        // 슬러그 설정
        'slug' => [
            'separator' => '-',
            'max_length' => 255,
            'language' => 'ko', // 한글 슬러그 지원
        ],

        // 자동 발행 설정
        'auto_publish' => [
            'on_create' => true,
            'timezone' => 'Asia/Seoul',
        ],

        // 포스트 상태
        'statuses' => [
            'draft' => 'draft',
            'published' => 'published',
            'scheduled' => 'scheduled',
            'private' => 'private',
        ],

        // 관련 포스트 설정
        'related_posts_limit' => 3,

        // 인기 포스트 설정
        'popular_posts_limit' => 5,
    ],

    /*
    |--------------------------------------------------------------------------
    | 마크다운 설정 (Markdown Configuration)
    |--------------------------------------------------------------------------
    */
    'markdown' => [
        // Parsedown 설정
        'breaks_enabled' => true,
        'markup_escaped' => true,
        'url_links_enabled' => true,
        'safe_mode' => false,

        // 코드 하이라이팅
        'syntax_highlighting' => [
            'enabled' => true,
            'theme' => 'github',
            'languages' => ['php', 'javascript', 'html', 'css', 'python', 'sql'],
        ],

        // 이미지 처리
        'images' => [
            'lazy_loading' => true,
            'auto_alt' => true,
            'max_width' => 800,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 이미지 처리 설정 (Image Processing Configuration)
    |--------------------------------------------------------------------------
    */
    'images' => [
        // 업로드 경로
        'upload_path' => 'uploads',
        'posts_path' => 'posts',
        'thumbnails_path' => 'thumbnails',

        // 이미지 크기 설정
        'sizes' => [
            'thumbnail' => [
                'width' => 300,
                'height' => 300,
                'quality' => 80,
            ],
            'medium' => [
                'width' => 600,
                'height' => 400,
                'quality' => 85,
            ],
            'large' => [
                'width' => 1200,
                'height' => 800,
                'quality' => 90,
            ],
        ],

        // 허용 파일 타입
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],

        // 최대 파일 크기 (MB)
        'max_file_size' => 10,

        // WebP 변환 설정
        'webp_conversion' => [
            'enabled' => true,
            'quality' => 85,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 검색 설정 (Search Configuration)
    |--------------------------------------------------------------------------
    */
    'search' => [
        // 검색 결과 페이지네이션
        'per_page' => 10,

        // 검색 가중치
        'weights' => [
            'title' => 3,
            'content' => 2,
            'excerpt' => 1,
            'tags' => 2,
        ],

        // 자동완성 설정
        'autocomplete' => [
            'enabled' => true,
            'min_length' => 2,
            'max_results' => 10,
        ],

        // 검색 로깅
        'logging' => [
            'enabled' => true,
            'popular_terms_limit' => 20,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | SEO 설정 (SEO Configuration)
    |--------------------------------------------------------------------------
    */
    'seo' => [
        // 기본 메타 설정
        'default_meta' => [
            'title_suffix' => ' - Ahhob Blog',
            'description_length' => 160,
            'keywords_limit' => 10,
        ],

        // Open Graph 설정
        'open_graph' => [
            'enabled' => true,
            'site_name' => env('APP_NAME', 'Ahhob Blog'),
            'locale' => 'ko_KR',
            'type' => 'article',
        ],

        // Twitter Card 설정
        'twitter_card' => [
            'enabled' => true,
            'card_type' => 'summary_large_image',
            'site' => env('AHHOB_TWITTER_SITE'),
        ],

        // JSON-LD 설정
        'json_ld' => [
            'enabled' => true,
            'organization' => [
                'name' => env('APP_NAME', 'Ahhob Blog'),
                'url' => env('APP_URL'),
                'logo' => env('APP_URL') . '/images/logo.png',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 캐싱 설정 (Caching Configuration)
    |--------------------------------------------------------------------------
    */
    'cache' => [
        // 캐시 TTL (초)
        'ttl' => [
            'posts' => 3600, // 1시간
            'categories' => 7200, // 2시간
            'tags' => 7200, // 2시간
            'popular_posts' => 1800, // 30분
            'related_posts' => 3600, // 1시간
            'search_results' => 900, // 15분
        ],

        // 캐시 키 prefix
        'prefix' => 'ahhob',

        // 캐시 태그
        'tags' => [
            'posts' => 'ahhob.posts',
            'categories' => 'ahhob.categories',
            'tags' => 'ahhob.tags',
        ],

        // 자동 캐시 무효화
        'auto_invalidation' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | 퍼포먼스 설정 (Performance Configuration)
    |--------------------------------------------------------------------------
    */
    'performance' => [
        // Eager Loading 설정
        'eager_load' => [
            'posts' => ['category', 'tags', 'author'],
            'categories' => ['posts'],
            'tags' => ['posts'],
        ],

        // 쿼리 최적화
        'query_optimization' => [
            'select_columns' => true,
            'limit_relations' => true,
            'use_indexes' => true,
        ],

        // 응답 압축
        'compression' => [
            'enabled' => true,
            'level' => 6,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | API 설정 (API Configuration)
    |--------------------------------------------------------------------------
    */
    'api' => [
        // API 버전
        'version' => 'v1',

        // Rate Limiting
        'rate_limit' => [
            'enabled' => true,
            'requests_per_minute' => 60,
        ],

        // 응답 형식
        'response_format' => [
            'data_wrapper' => 'data',
            'meta_wrapper' => 'meta',
            'error_wrapper' => 'errors',
        ],

        // CORS 설정
        'cors' => [
            'enabled' => true,
            'allowed_origins' => ['*'],
            'allowed_methods' => ['GET', 'POST', 'PUT', 'DELETE'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 로깅 설정 (Logging Configuration)
    |--------------------------------------------------------------------------
    */
    'logging' => [
        // 활동 로깅
        'activity_log' => [
            'enabled' => true,
            'events' => ['created', 'updated', 'deleted', 'published'],
        ],

        // 에러 로깅
        'error_log' => [
            'enabled' => true,
            'level' => 'error',
        ],

        // 성능 로깅
        'performance_log' => [
            'enabled' => false,
            'slow_query_threshold' => 1000, // ms
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 보안 설정 (Security Configuration)
    |--------------------------------------------------------------------------
    */
    'security' => [
        // CSRF 보호
        'csrf_protection' => true,

        // XSS 보호
        'xss_protection' => true,

        // SQL 인젝션 보호
        'sql_injection_protection' => true,

        // 파일 업로드 보안
        'file_upload_security' => [
            'virus_scan' => false,
            'file_type_validation' => true,
            'file_size_validation' => true,
        ],

        // 브루트포스 보호
        'brute_force_protection' => [
            'enabled' => true,
            'max_attempts' => 5,
            'lockout_time' => 900, // 15분
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | 개발자 설정 (Developer Configuration)
    |--------------------------------------------------------------------------
    */
    'development' => [
        // 디버그 모드
        'debug_mode' => env('APP_DEBUG', false),

        // 프로파일링
        'profiling' => [
            'enabled' => env('AHHOB_PROFILING_ENABLED', false),
            'queries' => true,
            'memory' => true,
            'time' => true,
        ],

        // 테스트 설정
        'testing' => [
            'factory_count' => 50,
            'seed_data' => true,
        ],
    ],
];
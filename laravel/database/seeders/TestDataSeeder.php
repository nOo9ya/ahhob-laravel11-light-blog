<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Tag;
use App\Models\Ahhob\Post;
use Illuminate\Support\Str;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // 관리자 사용자 가져오기
        $admin = User::where("email", "admin@example.com")->first();
        if (!$admin) {
            $this->command->error("Admin user not found. Please run AdminUserSeeder first.");
            return;
        }

        // 테스트 카테고리 생성
        $categories = [
            ["name" => "Laravel", "slug" => "laravel", "description" => "Laravel 프레임워크 관련 포스트"],
            ["name" => "PHP", "slug" => "php", "description" => "PHP 프로그래밍 언어"],
            ["name" => "JavaScript", "slug" => "javascript", "description" => "JavaScript 관련 정보"],
            ["name" => "DevOps", "slug" => "devops", "description" => "DevOps 및 배포 관련"],
            ["name" => "웹개발", "slug" => "web-development", "description" => "웹 개발 전반"],
        ];

        foreach ($categories as $categoryData) {
            Category::firstOrCreate(
                ["slug" => $categoryData["slug"]],
                $categoryData + ["is_active" => true, "sort_order" => 0]
            );
        }

        // 테스트 태그 생성
        $tags = [
            ["name" => "초급자", "slug" => "beginner", "color" => "#10B981"],
            ["name" => "튜토리얼", "slug" => "tutorial", "color" => "#3B82F6"],
            ["name" => "팁", "slug" => "tips", "color" => "#F59E0B"],
            ["name" => "가이드", "slug" => "guide", "color" => "#8B5CF6"],
            ["name" => "개발환경", "slug" => "environment", "color" => "#EF4444"],
            ["name" => "데이터베이스", "slug" => "database", "color" => "#06B6D4"],
            ["name" => "보안", "slug" => "security", "color" => "#DC2626"],
            ["name" => "성능", "slug" => "performance", "color" => "#059669"],
        ];

        foreach ($tags as $tagData) {
            Tag::firstOrCreate(
                ["slug" => $tagData["slug"]],
                $tagData
            );
        }

        // 테스트 포스트 생성
        $posts = [
            [
                "title" => "Laravel 11에서 새로워진 기능들",
                "content" => "# Laravel 11 새로운 기능\n\nLaravel 11에서는 다양한 새로운 기능들이 추가되었습니다.\n\n## 주요 변경사항\n\n- 새로운 모델 캐스팅 시스템\n- 개선된 Eloquent 관계\n- 향상된 성능\n\n## 결론\n\nLaravel 11은 개발자 경험을 크게 향상시킵니다.",
                "excerpt" => "Laravel 11의 새로운 기능들을 살펴보고 어떤 변화가 있었는지 알아봅시다.",
                "category" => "Laravel",
                "tags" => ["튜토리얼", "가이드"],
                "status" => "published",
                "is_featured" => true,
            ],
            [
                "title" => "Docker를 이용한 PHP 개발환경 구축하기",
                "content" => "# Docker PHP 개발환경\n\nDocker를 사용해서 PHP 개발환경을 구축하는 방법을 알아봅시다.\n\n## 필요한 도구들\n\n- Docker Desktop\n- PHP 8.3\n- MariaDB\n- Nginx\n\n## 설정 과정\n\n1. Dockerfile 작성\n2. docker-compose.yml 설정\n3. 환경변수 구성\n\n완성된 개발환경에서 Laravel 애플리케이션을 실행할 수 있습니다.",
                "excerpt" => "Docker를 활용해 일관된 PHP 개발환경을 구축하는 방법을 단계별로 설명합니다.",
                "category" => "DevOps",
                "tags" => ["개발환경", "가이드"],
                "status" => "published",
                "is_featured" => false,
            ],
            [
                "title" => "JavaScript ES6+ 주요 기능 정리",
                "content" => "# ES6+ 기능들\n\nES6부터 추가된 JavaScript의 주요 기능들을 정리했습니다.\n\n## Arrow Functions\n\n```javascript\nconst sum = (a, b) => a + b;\n```\n\n## Destructuring\n\n```javascript\nconst { name, age } = user;\n```\n\n## Template Literals\n\n```javascript\nconst message = \`Hello, \${name}!\`;\n```",
                "excerpt" => "현대 JavaScript 개발에서 꼭 알아야 할 ES6+ 문법들을 예제와 함께 정리했습니다.",
                "category" => "JavaScript",
                "tags" => ["초급자", "튜토리얼"],
                "status" => "published",
                "is_featured" => false,
            ],
            [
                "title" => "Laravel 보안 모범사례",
                "content" => "# Laravel 보안 가이드\n\n웹 애플리케이션 보안은 매우 중요합니다.\n\n## 주요 보안 사항\n\n- CSRF 보호\n- XSS 방지\n- SQL 인젝션 방지\n- 사용자 인증\n- 권한 관리\n\n각 항목에 대해 Laravel에서 제공하는 보안 기능들을 활용하는 방법을 설명합니다.",
                "excerpt" => "Laravel 애플리케이션의 보안을 강화하기 위한 주요 방법들과 모범사례를 소개합니다.",
                "category" => "Laravel", 
                "tags" => ["보안", "가이드"],
                "status" => "draft",
                "is_featured" => false,
            ],
            [
                "title" => "웹 성능 최적화 체크리스트",
                "content" => "# 웹 성능 최적화\n\n웹사이트 성능을 향상시키는 방법들을 정리했습니다.\n\n## 프론트엔드 최적화\n\n- 이미지 최적화\n- CSS/JS 압축\n- 브라우저 캐싱\n\n## 백엔드 최적화\n\n- 데이터베이스 쿼리 최적화\n- 서버 캐싱\n- CDN 활용\n\n## 모니터링\n\n성능 지표를 지속적으로 모니터링하는 것이 중요합니다.",
                "excerpt" => "웹사이트의 성능을 체계적으로 개선하기 위한 체크리스트와 실용적인 팁들을 제공합니다.",
                "category" => "웹개발",
                "tags" => ["성능", "팁"],
                "status" => "draft",
                "is_featured" => false,
            ],
        ];

        foreach ($posts as $postData) {
            $category = Category::where("name", $postData["category"])->first();
            $postTags = Tag::whereIn("name", $postData["tags"])->get();

            $post = Post::firstOrCreate([
                "slug" => Str::slug($postData["title"])
            ], [
                "title" => $postData["title"],
                "content" => $postData["content"],
                "content_html" => \Parsedown::instance()->text($postData["content"]),
                "excerpt" => $postData["excerpt"],
                "user_id" => $admin->id,
                "category_id" => $category->id,
                "status" => $postData["status"],
                "is_featured" => $postData["is_featured"],
                "published_at" => $postData["status"] === "published" ? now() : null,
            ]);

            // 태그 연결
            $post->tags()->sync($postTags->pluck("id"));
        }

        $this->command->info("Test data created successfully!");
        $this->command->info("- " . Category::count() . " categories");
        $this->command->info("- " . Tag::count() . " tags");
        $this->command->info("- " . Post::count() . " posts");
    }
}

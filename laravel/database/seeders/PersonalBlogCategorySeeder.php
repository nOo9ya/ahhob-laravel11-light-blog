<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ahhob\Category;

class PersonalBlogCategorySeeder extends Seeder
{
    public function run(): void
    {
        // 외래키 제약조건 비활성화
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 기존 카테고리 및 관련 테이블 삭제 (개인 블로그용으로 재구성)
        \DB::table('category_translations')->truncate();
        Category::truncate();

        // 외래키 제약조건 활성화
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 💰 금융 (Finance)
        $finance = Category::create([
            'name' => '금융',
            'slug' => 'finance',
            'description' => '개인재테크, 투자, 금융상품 분석',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // 금융 하위 카테고리
        Category::create([
            'name' => '개인재테크',
            'slug' => 'personal-finance',
            'description' => '개인 자산관리와 재테크 전략',
            'parent_id' => $finance->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '투자정보',
            'slug' => 'investment-info',
            'description' => '주식, 채권, 펀드 등 투자 정보',
            'parent_id' => $finance->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '금융상품',
            'slug' => 'financial-products',
            'description' => '예적금, 보험, 대출 등 금융상품 리뷰',
            'parent_id' => $finance->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '시장분석',
            'slug' => 'market-analysis',
            'description' => '경제 동향과 시장 분석',
            'parent_id' => $finance->id,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        // 🏠 부동산 (Real Estate)
        $realEstate = Category::create([
            'name' => '부동산',
            'slug' => 'real-estate',
            'description' => '부동산 투자와 시장 동향',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // 부동산 하위 카테고리
        Category::create([
            'name' => '주택시장',
            'slug' => 'housing-market',
            'description' => '주택 시장 동향과 분석',
            'parent_id' => $realEstate->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '상업부동산',
            'slug' => 'commercial-real-estate',
            'description' => '오피스, 상가 등 상업용 부동산',
            'parent_id' => $realEstate->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '부동산투자',
            'slug' => 'real-estate-investment',
            'description' => '부동산 투자 전략과 노하우',
            'parent_id' => $realEstate->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '정책규제',
            'slug' => 'policy-regulation',
            'description' => '부동산 관련 정책과 규제 변화',
            'parent_id' => $realEstate->id,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        // 💻 IT (Information Technology)
        $it = Category::create([
            'name' => 'IT',
            'slug' => 'it',
            'description' => '정보기술, 인공지능, 소프트웨어 개발',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // IT 하위 카테고리
        Category::create([
            'name' => '인공지능',
            'slug' => 'artificial-intelligence',
            'description' => 'AI 기술 발전과 응용 분야',
            'parent_id' => $it->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '양자컴퓨터',
            'slug' => 'quantum-computing',
            'description' => '양자컴퓨팅 기술과 산업 전망',
            'parent_id' => $it->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '소프트웨어',
            'slug' => 'software',
            'description' => '프로그래밍, 개발도구, 소프트웨어 리뷰',
            'parent_id' => $it->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '하드웨어',
            'slug' => 'hardware',
            'description' => '컴퓨터, 모바일, 하드웨어 리뷰',
            'parent_id' => $it->id,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '클라우드',
            'slug' => 'cloud',
            'description' => '클라우드 서비스와 인프라',
            'parent_id' => $it->id,
            'sort_order' => 5,
            'is_active' => true,
        ]);

        // 🔬 과학 (Science)
        $science = Category::create([
            'name' => '과학',
            'slug' => 'science',
            'description' => '과학 연구와 기술 혁신',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        // 과학 하위 카테고리
        Category::create([
            'name' => '기초과학',
            'slug' => 'basic-science',
            'description' => '물리학, 화학, 생물학 등 기초과학',
            'parent_id' => $science->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '응용과학',
            'slug' => 'applied-science',
            'description' => '공학, 의학 등 응용과학 분야',
            'parent_id' => $science->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '연구동향',
            'slug' => 'research-trends',
            'description' => '최신 과학 연구 동향과 성과',
            'parent_id' => $science->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '기술혁신',
            'slug' => 'tech-innovation',
            'description' => '과학기술 혁신과 산업 응용',
            'parent_id' => $science->id,
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $this->command->info('✅ 개인 블로그 카테고리 구조 생성 완료!');
        $this->command->info('📊 생성된 카테고리 수: ' . Category::count());
        $this->command->info('🎯 메인 카테고리: 금융, 부동산, IT, 과학');
    }
}
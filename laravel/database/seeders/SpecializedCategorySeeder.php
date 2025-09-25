<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ahhob\Category;

class SpecializedCategorySeeder extends Seeder
{
    public function run(): void
    {
        // 외래키 제약조건 비활성화
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // 기존 카테고리 및 관련 테이블 삭제 (전문 블로그용으로 재구성)
        \DB::table('category_translations')->truncate();
        Category::truncate();

        // 외래키 제약조건 활성화
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 💰 재테크 (Investment & Finance)
        $investment = Category::create([
            'name' => '재테크',
            'slug' => 'investment-finance',
            'description' => '투자와 재테크에 관한 전문적인 분석과 인사이트',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // 재테크 하위 카테고리
        $stocks = Category::create([
            'name' => '주식 투자',
            'slug' => 'stocks',
            'description' => '국내외 주식시장 분석과 투자 전략',
            'parent_id' => $investment->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '국내 주식',
            'slug' => 'domestic-stocks',
            'description' => '한국 주식시장과 국내 기업 분석',
            'parent_id' => $stocks->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '해외 주식',
            'slug' => 'global-stocks',
            'description' => '미국, 중국 등 해외 주식시장 분석',
            'parent_id' => $stocks->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'ETF/펀드',
            'slug' => 'etf-funds',
            'description' => 'ETF와 펀드 투자 전략 및 분석',
            'parent_id' => $stocks->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '부동산',
            'slug' => 'real-estate',
            'description' => '부동산 투자와 시장 동향 분석',
            'parent_id' => $investment->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '암호화폐',
            'slug' => 'cryptocurrency',
            'description' => '디지털 자산과 블록체인 투자 분석',
            'parent_id' => $investment->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // 🔬 과학 (Science & Research)
        $science = Category::create([
            'name' => '과학',
            'slug' => 'science-research',
            'description' => '최신 과학 연구와 기술 동향 분석',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '생명과학',
            'slug' => 'life-sciences',
            'description' => '생물학, 의학, 바이오테크 연구 동향',
            'parent_id' => $science->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '물리화학',
            'slug' => 'physics-chemistry',
            'description' => '물리학과 화학 분야의 최신 연구',
            'parent_id' => $science->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '우주과학',
            'slug' => 'space-science',
            'description' => '천문학과 우주 탐사 관련 연구',
            'parent_id' => $science->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // 🤖 인공지능 (Artificial Intelligence)
        $ai = Category::create([
            'name' => '인공지능',
            'slug' => 'artificial-intelligence',
            'description' => 'AI 기술 발전과 응용 분야 심층 분석',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '머신러닝',
            'slug' => 'machine-learning',
            'description' => '기계학습 알고리즘과 딥러닝 기술',
            'parent_id' => $ai->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'AI 개발',
            'slug' => 'ai-development',
            'description' => 'AI 개발 도구와 프레임워크',
            'parent_id' => $ai->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'name' => 'AI 윤리',
            'slug' => 'ai-ethics',
            'description' => 'AI의 사회적 영향과 윤리적 고려사항',
            'parent_id' => $ai->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // ⚛️ 양자컴퓨터 (Quantum Computing)
        $quantum = Category::create([
            'name' => '양자컴퓨터',
            'slug' => 'quantum-computing',
            'description' => '양자컴퓨팅 기술과 산업 전망',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '양자 기초',
            'slug' => 'quantum-fundamentals',
            'description' => '양자역학과 양자 정보 이론 기초',
            'parent_id' => $quantum->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '양자 하드웨어',
            'slug' => 'quantum-hardware',
            'description' => '양자컴퓨터 하드웨어와 큐비트 기술',
            'parent_id' => $quantum->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '양자 알고리즘',
            'slug' => 'quantum-algorithms',
            'description' => '양자 알고리즘과 응용 프로그램',
            'parent_id' => $quantum->id,
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // 📚 리서치 (Research & Analysis)
        $research = Category::create([
            'name' => '리서치',
            'slug' => 'research-analysis',
            'description' => '심층 분석과 연구 보고서',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '시장 분석',
            'slug' => 'market-analysis',
            'description' => '투자 시장과 산업 동향 분석',
            'parent_id' => $research->id,
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'name' => '트렌드 리포트',
            'slug' => 'trend-reports',
            'description' => '기술과 사회 트렌드 전망',
            'parent_id' => $research->id,
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $this->command->info('✅ 전문화된 카테고리 구조 생성 완료!');
        $this->command->info('📊 생성된 카테고리 수: ' . Category::count());
    }
}
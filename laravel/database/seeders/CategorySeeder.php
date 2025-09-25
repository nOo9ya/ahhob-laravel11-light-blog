<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ahhob\Category;

/**
 * Ahhob 카테고리 시더
 *
 * 재테크/과학/AI/양자컴퓨터 전문 블로그 카테고리 구조를 생성합니다.
 * 전문적인 블로그 주제에 맞는 계층형 카테고리를 제공합니다.
 */
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. 재테크 (Finance) 최상위 카테고리
        $financeCategory = Category::updateOrCreate(
            ['slug' => 'finance'],
            [
                'name' => '재테크',
                'description' => '금융 투자와 재테크 전문 정보',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        // 재테크 하위 카테고리들
        Category::updateOrCreate(
            ['slug' => 'stock-investment'],
            [
                'name' => '주식 투자',
                'description' => '주식 시장 분석 및 투자 전략',
                'parent_id' => $financeCategory->id,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'real-estate'],
            [
                'name' => '부동산',
                'description' => '부동산 투자 및 시장 동향',
                'parent_id' => $financeCategory->id,
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'cryptocurrency'],
            [
                'name' => '암호화폐',
                'description' => '디지털 자산 및 블록체인 투자',
                'parent_id' => $financeCategory->id,
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'economic-analysis'],
            [
                'name' => '경제 분석',
                'description' => '거시경제 동향 및 시장 분석',
                'parent_id' => $financeCategory->id,
                'sort_order' => 4,
                'is_active' => true,
            ]
        );

        // 2. 과학 (Science) 최상위 카테고리
        $scienceCategory = Category::updateOrCreate(
            ['slug' => 'science'],
            [
                'name' => '과학',
                'description' => '최신 과학 연구 및 발견',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        // 과학 하위 카테고리들
        Category::updateOrCreate(
            ['slug' => 'physics'],
            [
                'name' => '물리학',
                'description' => '물리학 이론 및 실험 결과',
                'parent_id' => $scienceCategory->id,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'chemistry'],
            [
                'name' => '화학',
                'description' => '화학 연구 및 신소재 개발',
                'parent_id' => $scienceCategory->id,
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'biology'],
            [
                'name' => '생물학',
                'description' => '생명 과학 및 바이오 기술',
                'parent_id' => $scienceCategory->id,
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'environmental-science'],
            [
                'name' => '환경과학',
                'description' => '환경 문제 및 지속 가능한 기술',
                'parent_id' => $scienceCategory->id,
                'sort_order' => 4,
                'is_active' => true,
            ]
        );

        // 3. AI (Artificial Intelligence) 최상위 카테고리
        $aiCategory = Category::updateOrCreate(
            ['slug' => 'artificial-intelligence'],
            [
                'name' => '인공지능',
                'description' => 'AI 기술 및 머신러닝 연구',
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        // AI 하위 카테고리들
        Category::updateOrCreate(
            ['slug' => 'machine-learning'],
            [
                'name' => '머신러닝',
                'description' => '기계학습 알고리즘 및 응용',
                'parent_id' => $aiCategory->id,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'deep-learning'],
            [
                'name' => '딥러닝',
                'description' => '신경망 및 딥러닝 모델',
                'parent_id' => $aiCategory->id,
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'natural-language-processing'],
            [
                'name' => '자연어처리',
                'description' => 'NLP 기술 및 언어 모델',
                'parent_id' => $aiCategory->id,
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'computer-vision'],
            [
                'name' => '컴퓨터비전',
                'description' => '이미지 인식 및 컴퓨터 비전',
                'parent_id' => $aiCategory->id,
                'sort_order' => 4,
                'is_active' => true,
            ]
        );

        // 4. 양자컴퓨터 (Quantum Computing) 최상위 카테고리
        $quantumCategory = Category::updateOrCreate(
            ['slug' => 'quantum-computing'],
            [
                'name' => '양자컴퓨터',
                'description' => '양자 컴퓨팅 기술 및 연구',
                'sort_order' => 4,
                'is_active' => true,
            ]
        );

        // 양자컴퓨터 하위 카테고리들
        Category::updateOrCreate(
            ['slug' => 'quantum-mechanics-basics'],
            [
                'name' => '양자역학 기초',
                'description' => '양자역학 원리 및 기본 개념',
                'parent_id' => $quantumCategory->id,
                'sort_order' => 1,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'quantum-algorithms'],
            [
                'name' => '양자알고리즘',
                'description' => '양자 컴퓨팅 알고리즘 및 응용',
                'parent_id' => $quantumCategory->id,
                'sort_order' => 2,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'quantum-hardware'],
            [
                'name' => '양자하드웨어',
                'description' => '양자 컴퓨터 하드웨어 기술',
                'parent_id' => $quantumCategory->id,
                'sort_order' => 3,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'quantum-software'],
            [
                'name' => '양자소프트웨어',
                'description' => '양자 프로그래밍 및 소프트웨어',
                'parent_id' => $quantumCategory->id,
                'sort_order' => 4,
                'is_active' => true,
            ]
        );

        // 5. 추가 전문 카테고리들
        Category::updateOrCreate(
            ['slug' => 'research-insights'],
            [
                'name' => '연구 동향',
                'description' => '최신 연구 논문 및 학술 동향',
                'sort_order' => 5,
                'is_active' => true,
            ]
        );

        Category::updateOrCreate(
            ['slug' => 'industry-analysis'],
            [
                'name' => '산업 분석',
                'description' => '기술 산업 동향 및 시장 분석',
                'sort_order' => 6,
                'is_active' => true,
            ]
        );

        $this->command->info('✅ 전문 블로그 카테고리가 성공적으로 생성/업데이트되었습니다!');
        $this->command->info('📊 카테고리 구조: 재테크, 과학, 인공지능, 양자컴퓨터 + 추가 전문 분야');
    }
}

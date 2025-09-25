<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Post;
use App\Models\User;

/**
 * 개인 블로그를 위한 현실적인 테스트 데이터 생성
 *
 * 금융, 부동산, IT, 과학 분야의 실제적인 블로그 포스트들을 생성
 * PersonalBlogCategorySeeder와 함께 사용
 */
class PersonalBlogTestDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('📝 개인 블로그 테스트 데이터 생성 시작...');

        // 관리자 사용자 찾기
        $admin = User::where('email', 'admin@example.com')->first();
        if (!$admin) {
            $this->command->error('❌ 관리자 사용자를 찾을 수 없습니다. AdminUserSeeder를 먼저 실행하세요.');
            return;
        }

        // 각 카테고리별 포스트 생성
        $this->createFinancePosts($admin);
        $this->createRealEstatePosts($admin);
        $this->createITPosts($admin);
        $this->createSciencePosts($admin);

        $this->command->info('✅ 개인 블로그 테스트 데이터 생성 완료!');
        $this->command->info('📊 생성된 포스트 수: ' . Post::count());
    }

    /**
     * 금융 카테고리 포스트 생성
     */
    private function createFinancePosts(User $admin): void
    {
        $posts = [
            [
                'category_slug' => 'personal-finance',
                'title' => '2025년 개인재테크 전략: 고금리 시대의 자산 배분',
                'content' => $this->getFinancePost1Content(),
                'featured' => true,
            ],
            [
                'category_slug' => 'investment-info',
                'title' => '미국 주식 시장 전망과 한국 투자자가 알아야 할 것들',
                'content' => $this->getFinancePost2Content(),
                'featured' => false,
            ],
            [
                'category_slug' => 'financial-products',
                'title' => '예적금 vs 상품성 펀드 vs ETF: 어떤 상품이 유리할까?',
                'content' => $this->getFinancePost3Content(),
                'featured' => false,
            ],
            [
                'category_slug' => 'market-analysis',
                'title' => '한국은행 기준금리 동향과 개인 투자 전략 변화',
                'content' => $this->getFinancePost4Content(),
                'featured' => false,
            ]
        ];

        $this->createPostsFromArray($posts, $admin, '💰');
    }

    /**
     * 부동산 카테고리 포스트 생성
     */
    private function createRealEstatePosts(User $admin): void
    {
        $posts = [
            [
                'category_slug' => 'housing-market',
                'title' => '2025년 주택시장 전망: 서울 아파트 가격 변화 요인 분석',
                'content' => $this->getRealEstatePost1Content(),
                'featured' => true,
            ],
            [
                'category_slug' => 'commercial-real-estate',
                'title' => '상업용 부동산 투자의 기초: 수익률과 리스크 관리',
                'content' => $this->getRealEstatePost2Content(),
                'featured' => false,
            ],
            [
                'category_slug' => 'real-estate-investment',
                'title' => '부동산 투자 초보자를 위한 완벽 가이드',
                'content' => $this->getRealEstatePost3Content(),
                'featured' => false,
            ],
            [
                'category_slug' => 'policy-regulation',
                'title' => '최신 부동산 정책 변화와 투자자 대응 전략',
                'content' => $this->getRealEstatePost4Content(),
                'featured' => false,
            ]
        ];

        $this->createPostsFromArray($posts, $admin, '🏠');
    }

    /**
     * IT 카테고리 포스트 생성
     */
    private function createITPosts(User $admin): void
    {
        $posts = [
            [
                'category_slug' => 'artificial-intelligence',
                'title' => 'ChatGPT vs Claude vs Gemini: 2025년 AI 모델 비교 분석',
                'content' => $this->getITPost1Content(),
                'featured' => true,
            ],
            [
                'category_slug' => 'quantum-computing',
                'title' => '양자컴퓨터의 현재와 미래: 투자 관점에서 본 전망',
                'content' => $this->getITPost2Content(),
                'featured' => false,
            ],
            [
                'category_slug' => 'software',
                'title' => '개발자가 알아야 할 2025년 소프트웨어 트렌드',
                'content' => $this->getITPost3Content(),
                'featured' => false,
            ],
            [
                'category_slug' => 'cloud',
                'title' => 'AWS vs Azure vs GCP: 클라우드 서비스 선택 가이드',
                'content' => $this->getITPost4Content(),
                'featured' => false,
            ]
        ];

        $this->createPostsFromArray($posts, $admin, '💻');
    }

    /**
     * 과학 카테고리 포스트 생성
     */
    private function createSciencePosts(User $admin): void
    {
        $posts = [
            [
                'category_slug' => 'basic-science',
                'title' => '노벨물리학상으로 본 AI와 물리학의 만남',
                'content' => $this->getSciencePost1Content(),
                'featured' => true,
            ],
            [
                'category_slug' => 'applied-science',
                'title' => '바이오테크놀로지 혁신과 투자 기회',
                'content' => $this->getSciencePost2Content(),
                'featured' => false,
            ],
            [
                'category_slug' => 'research-trends',
                'title' => '2025년 과학기술 연구동향: 주목할 만한 분야들',
                'content' => $this->getSciencePost3Content(),
                'featured' => false,
            ],
            [
                'category_slug' => 'tech-innovation',
                'title' => '우주 기술 혁신이 가져올 산업 변화',
                'content' => $this->getSciencePost4Content(),
                'featured' => false,
            ]
        ];

        $this->createPostsFromArray($posts, $admin, '🔬');
    }

    /**
     * 포스트 배열을 실제 포스트로 생성
     */
    private function createPostsFromArray(array $posts, User $admin, string $icon): void
    {
        foreach ($posts as $postData) {
            $category = Category::where('slug', $postData['category_slug'])->first();
            if (!$category) {
                $this->command->warn("⚠️  카테고리를 찾을 수 없음: {$postData['category_slug']}");
                continue;
            }

            Post::create([
                'title' => $postData['title'],
                'slug' => \Str::slug($postData['title']),
                'content' => $postData['content'],
                'excerpt' => $this->generateExcerpt($postData['content']),
                'category_id' => $category->id,
                'user_id' => $admin->id,
                'status' => 'published',
                'featured' => $postData['featured'],
                'published_at' => now()->subDays(rand(1, 30)),
                'meta_title' => $postData['title'],
                'meta_description' => $this->generateExcerpt($postData['content']),
            ]);

            $this->command->line("{$icon} 포스트 생성: {$postData['title']} → {$category->name}");
        }
    }

    /**
     * 본문에서 요약 생성
     */
    private function generateExcerpt(string $content): string
    {
        $text = strip_tags($content);
        return mb_substr($text, 0, 150) . '...';
    }

    // === 포스트 본문 콘텐츠들 ===

    private function getFinancePost1Content(): string
    {
        return "
# 2025년 개인재테크 전략: 고금리 시대의 자산 배분

## 현재 금융 환경 분석

2025년 현재 한국은행 기준금리가 3.5% 수준을 유지하면서, 개인 투자자들에게는 새로운 기회와 도전이 함께 찾아왔습니다.

## 추천 자산 배분 전략

### 1. 안전 자산 (40-50%)
- 정기예금: 연 3.5-4.5%
- 국채: 장기 수익률 4-5%
- 머니마켓펀드: 유동성과 안전성

### 2. 성장 자산 (30-40%)
- 국내 우량주
- 해외 ETF (VTI, SPY 등)
- 성장주 포트폴리오

### 3. 대안 투자 (10-20%)
- 리츠(REITs)
- 원자재 펀드
- 금 투자

## 결론

고금리 환경에서는 무리한 레버리지보다는 안정적인 수익 창출에 집중하는 것이 중요합니다.
";
    }

    private function getFinancePost2Content(): string
    {
        return "
# 미국 주식 시장 전망과 한국 투자자가 알아야 할 것들

## 2025년 미국 시장 전망

### 긍정적 요인
- 인플레이션 안정화
- 기업 실적 개선
- AI 기술 발전

### 부정적 요인
- 지정학적 리스크
- 연준 정책 불확실성

## 한국 투자자 대응 전략

1. **환헤지 고려**: 달러 강세 시기 대비
2. **분할 투자**: 시점 분산으로 리스크 관리
3. **섹터 다각화**: 기술주 편중 위험 분산

## 추천 ETF
- VTI: 전체 미국 시장
- QQQ: 나스닥 100
- SPY: S&P 500
";
    }

    private function getFinancePost3Content(): string
    {
        return "
# 예적금 vs 상품성 펀드 vs ETF: 어떤 상품이 유리할까?

## 예적금의 장단점

### 장점
- 원금 보장
- 예측 가능한 수익률
- 세제 혜택

### 단점
- 인플레이션 대비 실질 수익률 한계
- 유동성 제약

## 상품성 펀드

### 적합한 투자자
- 안정적 수익 추구
- 펀드 운용사 신뢰

## ETF의 매력

### 장점
- 낮은 운용보수
- 높은 유동성
- 다양한 자산군 접근

투자 성향과 목표에 따른 적절한 상품 선택이 중요합니다.
";
    }

    private function getFinancePost4Content(): string
    {
        return "
# 한국은행 기준금리 동향과 개인 투자 전략 변화

## 기준금리 변화 추이

최근 3년간 한국은행의 통화정책 방향을 분석해보면:

- 2022: 급격한 인상 (0.5% → 3.25%)
- 2023: 추가 인상 및 유지 (3.5%)
- 2024-2025: 신중한 접근

## 투자 전략 변화

### 고금리 환경 대응
1. 예금 비중 확대
2. 채권 투자 기회
3. 성장주에서 배당주로

### 금리 하락 대비
1. 부동산 시장 관심
2. 성장주 재편입 준비

개인 투자자는 금리 사이클을 이해하고 장기적 관점에서 포트폴리오를 관리해야 합니다.
";
    }

    private function getRealEstatePost1Content(): string
    {
        return "
# 2025년 주택시장 전망: 서울 아파트 가격 변화 요인 분석

## 시장 현황

### 공급 측면
- 신규 분양 물량 증가
- 재건축·재개발 본격화
- 3기 신도시 입주 시작

### 수요 측면
- 기준금리 고수준 유지
- 대출 규제 지속
- 실수요 중심 시장

## 지역별 전망

### 강남 3구
- 프리미엄 유지
- 거래량 회복 지연

### 강북·서남권
- 상대적 매력도 상승
- 실거주 수요 집중

## 결론

2025년은 시장 안정화의 해가 될 것으로 예상되며, 무리한 투자보다는 신중한 접근이 필요합니다.
";
    }

    private function getRealEstatePost2Content(): string
    {
        return "
# 상업용 부동산 투자의 기초: 수익률과 리스크 관리

## 상업용 부동산의 종류

### 오피스 빌딩
- 안정적 임대료
- 장기 계약 가능
- 경기 민감도 높음

### 상가·점포
- 높은 수익률 가능
- 임차인 관리 중요
- 상권 분석 필수

### 물류센터
- 이커머스 성장으로 수요 증가
- 대규모 투자 필요

## 투자 시 고려사항

1. **입지 분석**: 교통, 상권, 개발 계획
2. **임차인 분석**: 신용도, 업종 안정성
3. **수익률 계산**: 순수익률, 공실률 고려

성공적인 상업용 부동산 투자를 위해서는 철저한 사전 조사가 필수입니다.
";
    }

    private function getRealEstatePost3Content(): string
    {
        return "
# 부동산 투자 초보자를 위한 완벽 가이드

## 투자 전 준비사항

### 1. 자금 계획
- 자기자금 비율: 최소 30%
- 대출 가능 금액 확인
- 추가 비용 고려 (취득세, 중개수수료 등)

### 2. 투자 목적 명확화
- 임대 수익 vs 시세 차익
- 투자 기간 설정
- 위험 감수 수준

## 투자 지역 선정

### A. 기본 요소
- 교통망 접근성
- 생활 편의시설
- 교육 환경

### B. 미래 가치
- 개발 계획
- 인구 유입 전망
- 산업 발전 가능성

## 주의사항

부동산 투자는 높은 진입장벽과 유동성 제약이 있으므로, 충분한 검토 후 신중하게 결정해야 합니다.
";
    }

    private function getRealEstatePost4Content(): string
    {
        return "
# 최신 부동산 정책 변화와 투자자 대응 전략

## 주요 정책 변화

### 1. 대출 규제
- LTV/DTI 비율 조정
- 스트레스 테스트 강화
- DSR 규제 지속

### 2. 세제 변화
- 종합부동산세 조정
- 양도소득세 개편
- 취득세 완화 검토

## 투자자 대응 전략

### 단기 전략
1. 규제 완화 지역 관심
2. 실거주용 매매 증가
3. 임대사업 재검토

### 장기 전략
1. 정책 변화 모니터링
2. 다양한 투자처 검토
3. 리스크 분산 투자

정책 변화에 민감한 부동산 시장에서는 지속적인 정보 수집과 유연한 대응이 중요합니다.
";
    }

    private function getITPost1Content(): string
    {
        return "
# ChatGPT vs Claude vs Gemini: 2025년 AI 모델 비교 분석

## 주요 AI 모델 특징

### OpenAI ChatGPT
- 광범위한 지식 베이스
- 창작 능력 우수
- 플러그인 생태계

### Anthropic Claude
- 안전성 중점 설계
- 긴 문맥 처리 능력
- 분석적 사고 강화

### Google Gemini
- 구글 생태계 통합
- 멀티모달 처리
- 실시간 정보 접근

## 용도별 추천

### 업무 생산성
1. **문서 작성**: Claude
2. **데이터 분석**: Gemini
3. **창작 활동**: ChatGPT

### 프로그래밍
- 코드 생성: ChatGPT
- 디버깅: Claude
- 시스템 설계: Gemini

## 투자 관점

AI 모델 발전은 관련 기업들의 주가에 직접적 영향을 미치고 있어, 기술 트렌드 파악이 투자 결정에 중요한 요소가 되고 있습니다.
";
    }

    private function getITPost2Content(): string
    {
        return "
# 양자컴퓨터의 현재와 미래: 투자 관점에서 본 전망

## 양자컴퓨터 기술 현황

### 주요 기업별 현황
- **IBM**: 양자 프로세서 상용화
- **Google**: 양자 우위성 달성
- **Amazon**: 클라우드 양자 서비스

### 기술적 한계
- 오류율 문제
- 극저온 환경 필요
- 제한적 응용 분야

## 산업 응용 분야

### 1. 금융 서비스
- 포트폴리오 최적화
- 리스크 모델링
- 암호화 보안

### 2. 제약/바이오
- 신약 개발
- 분자 시뮬레이션

### 3. 물류/최적화
- 경로 최적화
- 공급망 관리

## 투자 전망

양자컴퓨터는 장기적으로 혁신적 변화를 가져올 기술이지만, 상용화까지는 시간이 필요하므로 신중한 접근이 요구됩니다.
";
    }

    private function getITPost3Content(): string
    {
        return "
# 개발자가 알아야 할 2025년 소프트웨어 트렌드

## 주요 기술 트렌드

### 1. AI 통합 개발
- AI 코딩 어시스턴트 활용
- 자동화된 테스트 생성
- 코드 리뷰 자동화

### 2. 클라우드 네이티브
- 마이크로서비스 아키텍처
- 컨테이너 오케스트레이션
- 서버리스 컴퓨팅

### 3. 보안 강화
- DevSecOps 도입
- 제로 트러스트 아키텍처
- 개인정보보호 강화

## 개발 방법론 변화

### 애자일에서 DevOps로
- 지속적 통합/배포 (CI/CD)
- 인프라 as 코드
- 모니터링 및 관찰 가능성

### 로우코드/노코드 플랫폼
- 비개발자 참여 증가
- 빠른 프로토타이핑
- 업무 자동화 확산

개발자는 기술 변화에 적응하며 지속적인 학습을 통해 경쟁력을 유지해야 합니다.
";
    }

    private function getITPost4Content(): string
    {
        return "
# AWS vs Azure vs GCP: 클라우드 서비스 선택 가이드

## 주요 클라우드 제공업체 비교

### Amazon Web Services (AWS)
- **장점**: 시장 점유율 1위, 풍부한 서비스
- **단점**: 복잡한 요금 체계
- **적합한 기업**: 대규모, 다양한 요구사항

### Microsoft Azure
- **장점**: 오피스 생태계 통합, 하이브리드 지원
- **단점**: 학습 곡선
- **적합한 기업**: 마이크로소프트 환경 기업

### Google Cloud Platform (GCP)
- **장점**: AI/ML 서비스, 합리적 요금
- **단점**: 상대적으로 적은 서비스
- **적합한 기업**: 데이터 분석 중심 기업

## 선택 기준

### 1. 기술적 요구사항
- 필요한 서비스 유형
- 성능 및 안정성 요구사항
- 보안 및 컴플라이언스

### 2. 비용 고려사항
- 초기 비용 vs 운영 비용
- 트래픽 패턴
- 할인 프로그램

### 3. 팀의 전문성
- 기존 기술 스택
- 교육 및 지원
- 생태계 활용도

올바른 클라우드 선택은 비즈니스 성공에 중요한 요소입니다.
";
    }

    private function getSciencePost1Content(): string
    {
        return "
# 노벨물리학상으로 본 AI와 물리학의 만남

## 2024년 노벨물리학상

### 수상자 및 연구 분야
- **Geoffrey Hinton**: 인공신경망의 아버지
- **John Hopfield**: 홉필드 네트워크 개발
- **연구 의의**: 머신러닝의 물리학적 기초

### 물리학과 AI의 연결고리

#### 1. 통계역학과 신경망
- 에너지 함수 최적화
- 볼츠만 머신
- 상전이 현상

#### 2. 복잡계 이론
- 창발 현상
- 네트워크 이론
- 비선형 동역학

## 향후 연구 방향

### 양자 기계학습
- 양자 컴퓨터 활용
- 양자 알고리즘 개발

### 물리 법칙 기반 AI
- 물리 정보 신경망 (PINN)
- 에너지 보존 법칙 적용

과학과 기술의 융합이 새로운 혁신을 창출하고 있으며, 이는 투자자들에게도 새로운 기회를 제공하고 있습니다.
";
    }

    private function getSciencePost2Content(): string
    {
        return "
# 바이오테크놀로지 혁신과 투자 기회

## 바이오테크 주요 분야

### 1. 유전자 치료
- CRISPR 기술 발전
- 유전질환 치료 가능성
- FDA 승인 확대

### 2. 면역치료
- CAR-T 세포 치료
- 체크포인트 억제제
- 개인 맞춤형 치료

### 3. 재생의학
- 줄기세포 치료
- 조직 공학
- 3D 바이오프린팅

## 투자 관점에서의 바이오테크

### 기회 요인
- 고령화 사회 진입
- 의료비 증가
- 기술 발전 가속화

### 리스크 요인
- 긴 개발 기간
- 높은 실패율
- 규제 승인 불확실성

## 주목할 만한 기업들

바이오테크 투자는 고위험-고수익 특성을 가지므로, 포트폴리오의 일부로 신중하게 접근하는 것이 바람직합니다.
";
    }

    private function getSciencePost3Content(): string
    {
        return "
# 2025년 과학기술 연구동향: 주목할 만한 분야들

## 핵심 연구 분야

### 1. 기후 기술
- 탄소 포집 및 저장 (CCS)
- 재생에너지 효율성 개선
- 수소 경제 구축

### 2. 뇌과학
- 뇌-컴퓨터 인터페이스 (BCI)
- 알츠하이머 치료법 개발
- 의식의 과학적 연구

### 3. 소재 과학
- 그래핀 응용 기술
- 초전도체 연구
- 스마트 소재 개발

## 국가별 연구 투자 현황

### 미국
- AI 안전성 연구
- 양자 정보 과학
- 바이오경제 육성

### 중국
- 핵융합 에너지
- 우주 탐사
- 반도체 자립화

### 유럽
- 그린딜 기술
- 디지털 주권
- 순환경제

과학기술 연구 동향을 파악하는 것은 미래 산업 변화를 예측하고 투자 기회를 발견하는 데 중요합니다.
";
    }

    private function getSciencePost4Content(): string
    {
        return "
# 우주 기술 혁신이 가져올 산업 변화

## 우주 산업의 현재

### 민간 우주기업 부상
- **SpaceX**: 재사용 로켓 기술
- **Blue Origin**: 우주 관광
- **Virgin Galactic**: 우주 여행 상용화

### 정부 우주 프로그램
- NASA 아르테미스 계획
- 중국 우주정거장
- 인도 달 탐사

## 산업 파급 효과

### 1. 통신 혁신
- 위성 인터넷 (Starlink)
- 전 지구 통신망
- IoT 연결성 확대

### 2. 지구 관측
- 기후 모니터링
- 농업 최적화
- 재해 예측

### 3. 제조업 혁신
- 무중력 환경 제조
- 희귀 금속 채굴
- 신소재 개발

## 투자 기회

우주 기술 발전은 통신, 국방, 에너지 등 다양한 산업에 변화를 가져올 것으로 예상되며, 관련 기업들의 성장 가능성을 주목할 필요가 있습니다.

### 주요 투자 테마
1. 우주 ETF
2. 위성 통신 기업
3. 우주 기술 부품업체
";
    }
}
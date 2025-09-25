<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ahhob\Category;
use App\Models\Ahhob\Post;
use App\Models\Ahhob\Tag;
use App\Models\User;

class SpecializedTestDataSeeder extends Seeder
{
    public function run(): void
    {
        // 관리자 사용자 확인 또는 생성
        $admin = User::where('email', 'admin@example.com')->first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Blog Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]);
        }

        // 태그 생성
        $this->createTags();

        // 카테고리별 테스트 포스트 생성
        $this->createInvestmentPosts($admin);
        $this->createSciencePosts($admin);
        $this->createAIPosts($admin);
        $this->createQuantumPosts($admin);

        $this->command->info('✅ 전문 블로그 테스트 데이터 생성 완료!');
        $this->command->info('📊 생성된 포스트 수: ' . Post::count());
        $this->command->info('🏷️ 생성된 태그 수: ' . Tag::count());
    }

    private function createTags()
    {
        $tags = [
            // 재테크 태그
            ['name' => '주식', 'slug' => 'stocks', 'color' => '#3B82F6'],
            ['name' => '부동산', 'slug' => 'real-estate', 'color' => '#10B981'],
            ['name' => '암호화폐', 'slug' => 'crypto', 'color' => '#F59E0B'],
            ['name' => '비트코인', 'slug' => 'bitcoin', 'color' => '#FF9500'],
            ['name' => '이더리움', 'slug' => 'ethereum', 'color' => '#627EEA'],
            ['name' => '투자전략', 'slug' => 'investment-strategy', 'color' => '#8B5CF6'],

            // 과학 태그
            ['name' => '바이오테크', 'slug' => 'biotech', 'color' => '#06B6D4'],
            ['name' => '우주탐사', 'slug' => 'space-exploration', 'color' => '#8B5CF6'],
            ['name' => '기후변화', 'slug' => 'climate-change', 'color' => '#10B981'],
            ['name' => '노벨상', 'slug' => 'nobel-prize', 'color' => '#F59E0B'],
            ['name' => 'mRNA', 'slug' => 'mrna', 'color' => '#EF4444'],

            // AI 태그
            ['name' => 'ChatGPT', 'slug' => 'chatgpt', 'color' => '#10B981'],
            ['name' => 'GPT-4', 'slug' => 'gpt-4', 'color' => '#3B82F6'],
            ['name' => '딥러닝', 'slug' => 'deep-learning', 'color' => '#8B5CF6'],
            ['name' => '자연어처리', 'slug' => 'nlp', 'color' => '#06B6D4'],
            ['name' => '컴퓨터비전', 'slug' => 'computer-vision', 'color' => '#F59E0B'],
            ['name' => 'OpenAI', 'slug' => 'openai', 'color' => '#10B981'],

            // 양자컴퓨터 태그
            ['name' => 'IBM Quantum', 'slug' => 'ibm-quantum', 'color' => '#1F2937'],
            ['name' => 'Google Quantum', 'slug' => 'google-quantum', 'color' => '#EA4335'],
            ['name' => '큐비트', 'slug' => 'qubit', 'color' => '#8B5CF6'],
            ['name' => '양자우월성', 'slug' => 'quantum-supremacy', 'color' => '#6366F1'],
        ];

        foreach ($tags as $tagData) {
            Tag::firstOrCreate(
                ['slug' => $tagData['slug']],
                $tagData
            );
        }
    }

    private function createInvestmentPosts($admin)
    {
        $investmentCategory = Category::where('slug', 'investment-finance')->first();
        $stocksCategory = Category::where('slug', 'stocks')->first();
        $cryptoCategory = Category::where('slug', 'cryptocurrency')->first();

        $posts = [
            [
                'title' => '2024년 하반기 투자 전략: 시장 변화에 대응하는 방법',
                'slug' => '2024-investment-strategy-market-changes',
                'content' => $this->getInvestmentContent1(),
                'excerpt' => '2024년 하반기 글로벌 경제 불확실성 속에서 안정적인 수익을 낼 수 있는 투자 전략을 심층 분석해보겠습니다.',
                'category_id' => $investmentCategory->id,
                'tags' => ['투자전략', '주식'],
                'featured_image' => '/images/investment-strategy-2024.jpg',
            ],
            [
                'title' => '테슬라 vs 현대차: 전기차 시장 투자 분석',
                'slug' => 'tesla-vs-hyundai-ev-market-analysis',
                'content' => $this->getInvestmentContent2(),
                'excerpt' => '전기차 시장이 급성장하는 가운데, 테슬라와 현대차의 투자 가치를 비교 분석하고 향후 전망을 살펴봅니다.',
                'category_id' => $stocksCategory->id,
                'tags' => ['주식', '전기차'],
                'featured_image' => '/images/tesla-hyundai-comparison.jpg',
            ],
            [
                'title' => '비트코인 ETF 승인 이후 암호화폐 시장 전망',
                'slug' => 'bitcoin-etf-approval-crypto-market-outlook',
                'content' => $this->getCryptoContent(),
                'excerpt' => '미국에서 비트코인 ETF가 승인되면서 암호화폐 시장에 새로운 변화가 예상됩니다. 이번 승인이 시장에 미칠 영향을 분석해보겠습니다.',
                'category_id' => $cryptoCategory->id,
                'tags' => ['비트코인', '암호화폐', 'ETF'],
                'featured_image' => '/images/bitcoin-etf-analysis.jpg',
            ],
        ];

        $this->createPostsWithTags($posts, $admin);
    }

    private function createSciencePosts($admin)
    {
        $scienceCategory = Category::where('slug', 'science-research')->first();
        $lifeScienceCategory = Category::where('slug', 'life-sciences')->first();
        $spaceCategory = Category::where('slug', 'space-science')->first();

        $posts = [
            [
                'title' => '2024년 노벨 의학상: mRNA 백신 기술의 혁신적 발전',
                'slug' => '2024-nobel-medicine-mrna-vaccine-innovation',
                'content' => $this->getScienceContent1(),
                'excerpt' => '코로나19 팬데믹을 극복하는 데 결정적 역할을 한 mRNA 백신 기술의 발전 과정과 향후 의학 분야에 미칠 영향을 분석합니다.',
                'category_id' => $lifeScienceCategory->id,
                'tags' => ['노벨상', 'mRNA', '백신', '바이오테크'],
                'featured_image' => '/images/mrna-vaccine-nobel.jpg',
            ],
            [
                'title' => 'NASA 아르테미스 3호: 달 착륙 프로젝트의 최신 진척 상황',
                'slug' => 'nasa-artemis-3-moon-landing-progress',
                'content' => $this->getScienceContent2(),
                'excerpt' => 'NASA의 아르테미스 프로그램이 2026년 달 착륙을 목표로 하면서 우주 탐사의 새로운 전환점을 맞고 있습니다.',
                'category_id' => $spaceCategory->id,
                'tags' => ['우주탐사', 'NASA', '달착륙'],
                'featured_image' => '/images/artemis-3-moon-mission.jpg',
            ],
            [
                'title' => '기후변화 대응 기술: 탄소 포집 저장 기술의 현재와 미래',
                'slug' => 'carbon-capture-storage-technology-future',
                'content' => $this->getScienceContent3(),
                'excerpt' => '지구 온난화 해결책으로 주목받는 탄소 포집 저장(CCS) 기술의 원리와 상용화 전망을 살펴봅니다.',
                'category_id' => $scienceCategory->id,
                'tags' => ['기후변화', '탄소포집', '환경기술'],
                'featured_image' => '/images/carbon-capture-technology.jpg',
            ],
        ];

        $this->createPostsWithTags($posts, $admin);
    }

    private function createAIPosts($admin)
    {
        $aiCategory = Category::where('slug', 'artificial-intelligence')->first();
        $mlCategory = Category::where('slug', 'machine-learning')->first();
        $aiDevCategory = Category::where('slug', 'ai-development')->first();

        $posts = [
            [
                'title' => 'ChatGPT-4o: OpenAI의 새로운 멀티모달 AI 모델 심층 분석',
                'slug' => 'chatgpt-4o-openai-multimodal-ai-analysis',
                'content' => $this->getAIContent1(),
                'excerpt' => 'OpenAI가 발표한 GPT-4o 모델의 기술적 특징과 기존 모델 대비 향상된 성능을 자세히 분석해보겠습니다.',
                'category_id' => $aiCategory->id,
                'tags' => ['ChatGPT', 'GPT-4', 'OpenAI', '멀티모달'],
                'featured_image' => '/images/chatgpt-4o-analysis.jpg',
            ],
            [
                'title' => '딥러닝 모델 최적화: Transformer 아키텍처의 효율성 개선 방법',
                'slug' => 'deep-learning-transformer-optimization-methods',
                'content' => $this->getAIContent2(),
                'excerpt' => 'Transformer 기반 모델의 연산 효율성을 높이는 최신 기법들과 실제 구현 방법을 소개합니다.',
                'category_id' => $mlCategory->id,
                'tags' => ['딥러닝', 'Transformer', '모델최적화'],
                'featured_image' => '/images/transformer-optimization.jpg',
            ],
            [
                'title' => 'AI 개발자를 위한 LangChain 활용 가이드: RAG 시스템 구축하기',
                'slug' => 'langchain-rag-system-development-guide',
                'content' => $this->getAIContent3(),
                'excerpt' => 'LangChain을 활용하여 검색 증강 생성(RAG) 시스템을 구축하는 방법을 단계별로 설명합니다.',
                'category_id' => $aiDevCategory->id,
                'tags' => ['LangChain', 'RAG', 'AI개발'],
                'featured_image' => '/images/langchain-rag-guide.jpg',
            ],
        ];

        $this->createPostsWithTags($posts, $admin);
    }

    private function createQuantumPosts($admin)
    {
        $quantumCategory = Category::where('slug', 'quantum-computing')->first();
        $quantumHardwareCategory = Category::where('slug', 'quantum-hardware')->first();
        $quantumAlgoCategory = Category::where('slug', 'quantum-algorithms')->first();

        $posts = [
            [
                'title' => 'IBM의 1000큐비트 양자컴퓨터 Condor: 양자 우월성의 새로운 이정표',
                'slug' => 'ibm-1000-qubit-condor-quantum-supremacy',
                'content' => $this->getQuantumContent1(),
                'excerpt' => 'IBM이 발표한 1000큐비트 양자컴퓨터 Condor의 기술적 특징과 양자 컴퓨팅 산업에 미칠 영향을 분석합니다.',
                'category_id' => $quantumHardwareCategory->id,
                'tags' => ['IBM Quantum', '큐비트', '양자우월성'],
                'featured_image' => '/images/ibm-quantum-condor.jpg',
            ],
            [
                'title' => '구글의 양자 오류 정정 기술: 논리적 큐비트 구현의 돌파구',
                'slug' => 'google-quantum-error-correction-logical-qubits',
                'content' => $this->getQuantumContent2(),
                'excerpt' => '구글이 개발한 양자 오류 정정 기술과 논리적 큐비트 구현 방법론을 자세히 살펴봅니다.',
                'category_id' => $quantumCategory->id,
                'tags' => ['Google Quantum', '오류정정', '논리적큐비트'],
                'featured_image' => '/images/google-quantum-error-correction.jpg',
            ],
            [
                'title' => '쇼어 알고리즘 구현: RSA 암호화 해독을 위한 양자 알고리즘',
                'slug' => 'shor-algorithm-rsa-encryption-quantum-implementation',
                'content' => $this->getQuantumContent3(),
                'excerpt' => '양자컴퓨터를 이용한 RSA 암호화 해독의 핵심인 쇼어 알고리즘의 원리와 구현 방법을 설명합니다.',
                'category_id' => $quantumAlgoCategory->id,
                'tags' => ['쇼어알고리즘', 'RSA', '양자알고리즘'],
                'featured_image' => '/images/shor-algorithm-implementation.jpg',
            ],
        ];

        $this->createPostsWithTags($posts, $admin);
    }

    private function createPostsWithTags($posts, $admin)
    {
        foreach ($posts as $postData) {
            $tags = $postData['tags'];
            unset($postData['tags']);

            $postData['user_id'] = $admin->id;
            $postData['status'] = 'published';
            $postData['published_at'] = now()->subDays(rand(1, 30));
            $postData['meta_title'] = $postData['title'];
            $postData['meta_description'] = $postData['excerpt'];

            $post = Post::create($postData);

            // 태그 연결
            foreach ($tags as $tagName) {
                $tag = Tag::where('name', $tagName)->first();
                if ($tag) {
                    $post->tags()->attach($tag->id);
                }
            }
        }
    }

    // 콘텐츠 생성 메서드들 (마크다운 형식)
    private function getInvestmentContent1()
    {
        return "# 2024년 하반기 투자 전략

## 현재 경제 상황 분석

글로벌 경제는 여전히 **불확실성**이 높은 상태입니다. 주요 중앙은행들의 통화정책 변화와 지정학적 리스크가 시장에 영향을 미치고 있습니다.

### 주요 투자 포인트

1. **분산 투자의 중요성**
   - 지역별 분산: 미국, 아시아, 유럽
   - 섹터별 분산: 기술, 헬스케어, 에너지

2. **안전 자산과 위험 자산의 균형**
   ```
   포트폴리오 구성 예시:
   - 주식 60%
   - 채권 30%
   - 대체투자 10%
   ```

3. **ESG 투자의 성장**
   환경, 사회, 지배구조를 고려한 투자가 장기적으로 안정적인 수익을 제공할 것으로 예상됩니다.

## 결론

변동성이 큰 시장에서는 **장기적 관점**과 **꾸준한 투자**가 핵심입니다.";
    }

    private function getInvestmentContent2()
    {
        return "# 테슬라 vs 현대차: 전기차 시장 투자 분석

## 시장 현황

전기차 시장은 2024년에도 지속적인 성장세를 보이고 있습니다.

### 테슬라 (TSLA)

**강점:**
- 브랜드 파워와 기술력
- 자율주행 기술 선도
- 충전 인프라 네트워크

**약점:**
- 높은 밸류에이션
- 경쟁 심화

### 현대차 (005380.KS)

**강점:**
- 다양한 모델 라인업
- 합리적인 가격대
- 전고체 배터리 기술 개발

**약점:**
- 브랜드 인지도
- 자율주행 기술 격차

## 투자 결론

두 회사 모두 전기차 시장의 수혜를 받을 것으로 예상되지만, **투자 스타일**에 따라 선택이 달라질 수 있습니다.";
    }

    private function getCryptoContent()
    {
        return "# 비트코인 ETF 승인 이후 암호화폐 시장 전망

## ETF 승인의 의미

미국 SEC의 **비트코인 현물 ETF** 승인은 암호화폐 시장의 제도권 편입을 의미합니다.

### 시장에 미치는 영향

1. **기관 투자자 유입**
   - 연기금, 보험사의 투자 증가
   - 포트폴리오 다각화 수단

2. **가격 안정성 증대**
   - 변동성 감소 예상
   - 장기 투자 환경 개선

## 주요 암호화폐 전망

### 비트코인 (BTC)
- 디지털 금으로서의 지위 확고
- 목표가: $100,000

### 이더리움 (ETH)
- DeFi, NFT 생태계 확장
- 스테이킹 수익률 매력

## 투자 시 주의사항

암호화폐는 여전히 **고위험 자산**입니다. 전체 포트폴리오의 5-10% 수준에서 투자하는 것을 권장합니다.";
    }

    // 과학 콘텐츠
    private function getScienceContent1()
    {
        return "# 2024년 노벨 의학상: mRNA 백신 기술의 혁신

## mRNA 기술의 원리

**메신저 RNA(mRNA)** 백신은 바이러스의 유전 정보를 인체에 전달하여 면역 반응을 유도합니다.

### 기존 백신과의 차이점

| 구분 | 기존 백신 | mRNA 백신 |
|------|----------|-----------|
| 개발 기간 | 10-15년 | 1년 이내 |
| 생산 방식 | 바이러스 배양 | 유전자 합성 |
| 안전성 | 높음 | 매우 높음 |

## 코로나19 팬데믹에서의 역할

mRNA 백신은 **팬데믹 종료**에 결정적 역할을 했습니다:

- 화이자-바이오엔테크 백신
- 모더나 백신

## 향후 응용 분야

### 암 치료
- 개인 맞춤형 암 백신
- 면역 치료제 개발

### 희귀 질환
- 유전자 치료제
- 단백질 대체 요법

mRNA 기술은 **의학의 새로운 패러다임**을 열었습니다.";
    }

    private function getScienceContent2()
    {
        return "# NASA 아르테미스 3호: 달 착륙 프로젝트

## 아르테미스 프로그램 개요

NASA의 아르테미스 프로그램은 **2026년 달 착륙**을 목표로 합니다.

### 주요 구성 요소

1. **SLS (Space Launch System)**
   - 차세대 대형 로켓
   - 아폴로 프로그램 이후 최대 규모

2. **오리온 우주선**
   - 승무원 4명 탑승 가능
   - 심우주 탐사용 설계

3. **게이트웨이 월궤도 기지**
   - 달 궤도 우주 정거장
   - 달 착륙선 도킹 기지

## 과학적 목표

### 달의 물 자원 탐사
- 달 남극 샤클턴 크레이터
- 수소와 산소 추출 기술

### 화성 탐사 준비
달은 **화성 탐사의 전진 기지** 역할을 할 예정입니다.

## 국제 협력

- 일본: HTV-X 화물선
- 유럽: 서비스 모듈
- 캐나다: 로봇 팔 시스템";
    }

    private function getScienceContent3()
    {
        return "# 탄소 포집 저장(CCS) 기술의 현재와 미래

## CCS 기술 원리

**탄소 포집 저장(Carbon Capture and Storage)** 기술은 3단계로 구성됩니다:

1. **포집 (Capture)**
2. **운송 (Transport)**
3. **저장 (Storage)**

### 포집 기술 종류

#### 연소 후 포집
```
석탄발전소 → 연소 → CO₂ 분리 → 저장
```

#### 연소 전 포집
- 연료를 가스화
- 수소와 CO₂ 분리

#### 순수 연소
- 순수 산소로 연소
- 물과 CO₂만 생성

## 상용화 사례

### 노르웨이 슬라이프너 프로젝트
- 세계 최초 상업적 CCS
- 연간 100만 톤 CO₂ 저장

### 아이슬란드 카브픽스 프로젝트
- CO₂를 돌로 변환
- 영구 저장 방식

## 경제성 분석

현재 톤당 **$50-100** 수준이지만, 2030년까지 **$30** 이하로 떨어질 전망입니다.

CCS는 **탄소 중립**을 위한 핵심 기술입니다.";
    }

    // AI 콘텐츠
    private function getAIContent1()
    {
        return "# ChatGPT-4o: OpenAI의 멀티모달 AI 혁신

## GPT-4o 주요 특징

**GPT-4o**(옴니)는 OpenAI의 최신 **멀티모달 모델**입니다.

### 핵심 개선사항

1. **실시간 음성 대화**
   - 지연시간 232ms → 320ms
   - 자연스러운 음성 톤

2. **향상된 시각 인식**
   - 이미지 분석 정확도 40% 향상
   - 실시간 비디오 처리

3. **다국어 성능**
   - 50개 언어 지원
   - 한국어 성능 2배 향상

## 기술적 혁신

### 통합 아키텍처
```python
# 기존: 텍스트 → 음성 변환
text_output = gpt4(text_input)
audio_output = tts(text_output)

# GPT-4o: 직접 음성 생성
audio_output = gpt4o(audio_input)
```

### Transformer 최적화
- **MoE(Mixture of Experts)** 구조
- 파라미터 효율성 3배 향상

## 실제 활용 사례

### 교육 분야
- 실시간 과외 선생님
- 수학 문제 단계별 해설

### 비즈니스 분야
- 다국어 화상회의 통역
- 실시간 프레젠테이션 분석

GPT-4o는 **AI와 인간의 상호작용**을 새로운 차원으로 끌어올렸습니다.";
    }

    private function getAIContent2()
    {
        return "# Transformer 모델 최적화: 효율성 개선 방법

## Transformer의 계산 복잡도 문제

**Self-Attention**의 시간 복잡도는 O(n²)입니다.

### 메모리 사용량
```
시퀀스 길이 1024: 1GB
시퀀스 길이 4096: 16GB
시퀀스 길이 16384: 256GB
```

## 최적화 기법들

### 1. Attention 패턴 개선

#### Sparse Attention
- **Longformer**: 로컬 + 글로벌 attention
- **BigBird**: 랜덤 + 윈도우 + 글로벌

#### Linear Attention
- 복잡도를 O(n)으로 감소
- **Performer**, **Linformer** 등

### 2. 모델 압축

#### 지식 증류 (Knowledge Distillation)
```python
# Teacher 모델에서 Student 모델로 지식 전수
loss = alpha * student_loss + (1-alpha) * distillation_loss
```

#### 양자화 (Quantization)
- FP32 → INT8
- 모델 크기 75% 감소

### 3. 효율적 훈련

#### Gradient Checkpointing
- 메모리 사용량 50% 감소
- 훈련 시간 20% 증가

#### Mixed Precision Training
- FP16 + FP32 혼합 사용
- 속도 1.5-2배 향상

## 실제 구현 예제

```python
import torch
from transformers import AutoModel

# 모델 로드
model = AutoModel.from_pretrained('bert-base-uncased')

# 양자화 적용
model = torch.quantization.quantize_dynamic(
    model, {torch.nn.Linear}, dtype=torch.qint8
)
```

효율적인 Transformer는 **실용적인 AI 서비스**의 핵심입니다.";
    }

    private function getAIContent3()
    {
        return "# LangChain으로 RAG 시스템 구축하기

## RAG(Retrieval-Augmented Generation) 개념

RAG는 **검색**과 **생성**을 결합한 AI 시스템입니다.

### 기본 구조
```
질문 → 검색 → 관련 문서 → LLM → 답변
```

## LangChain 설치 및 설정

```bash
pip install langchain openai chromadb
```

### 기본 구성 요소

1. **Document Loader**
2. **Text Splitter**
3. **Vector Store**
4. **Retriever**
5. **LLM**

## 단계별 구현

### 1. 문서 로드 및 분할

```python
from langchain.document_loaders import TextLoader
from langchain.text_splitter import RecursiveCharacterTextSplitter

# 문서 로드
loader = TextLoader('documents.txt')
documents = loader.load()

# 텍스트 분할
text_splitter = RecursiveCharacterTextSplitter(
    chunk_size=1000,
    chunk_overlap=200
)
splits = text_splitter.split_documents(documents)
```

### 2. 벡터 저장소 구축

```python
from langchain.embeddings import OpenAIEmbeddings
from langchain.vectorstores import Chroma

# 임베딩 생성
embeddings = OpenAIEmbeddings()

# 벡터 저장소 생성
vectorstore = Chroma.from_documents(
    documents=splits,
    embedding=embeddings
)
```

### 3. RAG 체인 구성

```python
from langchain.chat_models import ChatOpenAI
from langchain.chains import RetrievalQA

# LLM 설정
llm = ChatOpenAI(model_name=\"gpt-3.5-turbo\")

# RAG 체인 생성
qa_chain = RetrievalQA.from_chain_type(
    llm=llm,
    chain_type=\"stuff\",
    retriever=vectorstore.as_retriever()
)

# 질의 실행
result = qa_chain(\"LangChain이 무엇인가요?\")
```

## 성능 최적화 팁

### 청크 크기 조정
- 너무 작으면: 컨텍스트 부족
- 너무 크면: 노이즈 증가

### 유사도 임계값 설정
```python
retriever = vectorstore.as_retriever(
    search_kwargs={\"k\": 3, \"score_threshold\": 0.5}
)
```

RAG는 **정확하고 신뢰할 수 있는 AI 서비스**의 핵심 기술입니다.";
    }

    // 양자컴퓨터 콘텐츠
    private function getQuantumContent1()
    {
        return "# IBM Quantum Condor: 1000큐비트의 혁신

## Condor 프로세서 개요

IBM의 **Condor 프로세서**는 1121큐비트를 보유한 세계 최대 규모의 양자컴퓨터입니다.

### 기술적 특징

- **큐비트 수**: 1,121개
- **아키텍처**: Heavy-hex 구조
- **연결성**: 각 큐비트당 평균 2.3개 연결
- **게이트 시간**: 60ns (2큐비트 게이트)

## 양자 우월성을 위한 핵심 기술

### 1. 양자 오류 정정
```
논리적 큐비트 1개 = 물리적 큐비트 1000개
```

### 2. Heron 프로세서와의 차이
| 구분 | Heron | Condor |
|------|-------|---------|
| 큐비트 수 | 133 | 1,121 |
| 목적 | 실용적 계산 | 규모 확장 |
| 오류율 | 0.1% | 0.3% |

## 실제 응용 분야

### 약물 개발
- 분자 시뮬레이션
- 단백질 폴딩 예측

### 금융 최적화
- 포트폴리오 최적화
- 리스크 분석

### 물류 최적화
- 배송 경로 최적화
- 공급망 관리

## 양자 클라우드 서비스

IBM Quantum Network를 통해 **클라우드 액세스** 가능합니다.

```python
from qiskit import QuantumCircuit, transpile
from qiskit_ibm_runtime import QiskitRuntimeService

# 양자 회로 생성
qc = QuantumCircuit(2, 2)
qc.h(0)
qc.cx(0, 1)
qc.measure_all()

# IBM Quantum 클라우드 실행
service = QiskitRuntimeService()
backend = service.backend('ibm_condor')
job = backend.run(transpile(qc, backend))
```

Condor는 **실용적 양자 컴퓨팅** 시대의 출발점입니다.";
    }

    private function getQuantumContent2()
    {
        return "# Google의 양자 오류 정정: 논리적 큐비트 돌파구

## 양자 오류 정정의 필요성

양자 상태는 **환경과의 상호작용**으로 쉽게 손상됩니다.

### 오류 유형
1. **비트 플립**: |0⟩ ↔ |1⟩
2. **위상 플립**: |+⟩ ↔ |-⟩
3. **감쇠**: 에너지 손실

## Surface Code 알고리즘

Google이 사용하는 **Surface Code**는 2D 격자 구조입니다.

### 기본 원리
```
물리적 큐비트 배치:
D - S - D - S - D
|   |   |   |   |
S - D - S - D - S
|   |   |   |   |
D - S - X - S - D

D: 데이터 큐비트
S: 신드롬 큐비트
X: 논리적 큐비트
```

### 오류 검출
- **X 신드롬**: 비트 플립 오류
- **Z 신드롬**: 위상 플립 오류

## 실험 결과

### 논리적 오류율 감소
- 물리적 큐비트 증가 → 논리적 오류율 감소
- **임계값 돌파**: 0.5% → 0.1%

### 스케일링 법칙
```python
# 논리적 오류율 = (물리적 오류율)^(코드 거리/2)
logical_error_rate = physical_error_rate ** (code_distance / 2)
```

## 구현 세부사항

### Sycamore 프로세서
- **70개 큐비트** 사용
- **1000번 반복** 측정
- **실시간 오류 정정**

### 양자 회로 예제
```python
import cirq

# Surface code 기본 구조
qubits = cirq.GridQubit.rect(3, 3)
circuit = cirq.Circuit()

# 초기화
for q in qubits:
    circuit.append(cirq.H(q))

# 신드롬 측정
for i in range(0, 3, 2):
    for j in range(0, 3, 2):
        circuit.append(cirq.CNOT(qubits[i][j], qubits[i][j+1]))
```

## 향후 전망

Google의 성과는 **내결함성 양자컴퓨터** 실현 가능성을 입증했습니다.

### 단계별 로드맵
1. **2024**: 논리적 큐비트 1개
2. **2027**: 논리적 큐비트 10개
3. **2030**: 범용 양자컴퓨터

오류 정정은 양자컴퓨터 **상용화의 핵심** 기술입니다.";
    }

    private function getQuantumContent3()
    {
        return "# 쇼어 알고리즘: RSA 암호화 해독의 양자 해법

## RSA 암호화의 원리

RSA는 **큰 수의 소인수분해**가 어렵다는 가정에 기반합니다.

### 수학적 기초
```
공개키: (n, e) where n = p × q (p, q는 소수)
개인키: (n, d) where e × d ≡ 1 (mod φ(n))
```

## 쇼어 알고리즘 개요

**Peter Shor(1994)**가 개발한 양자 알고리즘입니다.

### 핵심 아이디어
1. **주기 찾기**: a^r ≡ 1 (mod n)
2. **양자 푸리에 변환** 활용
3. **지수적 가속화**: O(log³n) vs O(e^(log n)^(1/3))

## 알고리즘 단계

### 1. 고전 전처리
```python
import math

def gcd(a, b):
    while b:
        a, b = b, a % b
    return a

# n을 소인수분해할 수 설정
n = 15  # 예시: 15 = 3 × 5
a = 7   # gcd(a, n) = 1인 임의의 수
```

### 2. 양자 주기 찾기

```python
import numpy as np
from qiskit import QuantumCircuit, QuantumRegister

def shor_period_finding(a, n):
    # 양자 레지스터 생성
    qreg_up = QuantumRegister(4, 'up')    # 상위 레지스터
    qreg_down = QuantumRegister(4, 'down') # 하위 레지스터

    qc = QuantumCircuit(qreg_up, qreg_down)

    # 1. 상위 레지스터를 균등 중첩 상태로
    for qubit in qreg_up:
        qc.h(qubit)

    # 2. 제어된 지수 연산: |x⟩|y⟩ → |x⟩|y ⊕ a^x mod n⟩
    for i, qubit in enumerate(qreg_up):
        qc.controlled_modular_exp(qubit, qreg_down, a, 2**i, n)

    # 3. 양자 푸리에 역변환
    qc.append(qft_dagger(qreg_up), qreg_up)

    return qc
```

### 3. 측정 및 후처리

```python
def classical_postprocessing(measured_value, n):
    # 연분수 전개로 주기 근사
    from fractions import Fraction

    phase = measured_value / (2**4)  # 4큐비트 가정
    frac = Fraction(phase).limit_denominator(n)

    r = frac.denominator  # 추정된 주기

    # 주기 검증
    if pow(a, r, n) == 1:
        return r
    return None
```

### 4. 소인수분해

```python
def factor_with_period(a, r, n):
    if r % 2 == 1:
        return None  # 주기가 홀수면 실패

    x = pow(a, r // 2, n)
    if x == 1 or x == n - 1:
        return None  # 자명한 해

    # 소인수 계산
    factor1 = gcd(x - 1, n)
    factor2 = gcd(x + 1, n)

    if factor1 > 1 and factor1 < n:
        return factor1, n // factor1
    if factor2 > 1 and factor2 < n:
        return factor2, n // factor2

    return None
```

## 실제 구현의 도전과제

### 양자 오류 정정
- RSA-2048 해독: **2000만 큐비트** 필요
- 현재 기술: 1000큐비트 수준

### 게이트 충실도
- 필요 충실도: 99.9% 이상
- 현재 수준: 99.5%

## 사회적 영향

### 암호화 시스템의 변화
1. **양자 내성 암호** 개발 가속화
2. **NIST 표준화** 진행 중
3. **마이그레이션 전략** 수립 필요

쇼어 알고리즘은 **암호학 패러다임**을 바꿀 혁신적 기술입니다.";
    }
}
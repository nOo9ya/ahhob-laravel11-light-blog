<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TOC 테스트 페이지</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* TOC 스타일 */
        .toc-container {
            width: 320px;
            position: sticky;
            top: 80px;
            height: fit-content;
            max-height: calc(100vh - 120px);
            overflow-y: auto;
        }

        .toc-link.active {
            background-color: #3b82f6;
            color: white;
        }

        .toc-link {
            transition: all 0.2s ease;
        }

        .toc-link:hover {
            background-color: #e5e7eb;
        }

        /* 모바일 TOC */
        @media (max-width: 1199px) {
            .toc-container {
                width: 100%;
                position: static;
                max-height: none;
            }
        }

        /* 스무스 스크롤 */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- 헤더 -->
        <header class="bg-white shadow-sm sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 py-4">
                <h1 class="text-2xl font-bold text-gray-900">TOC 반응형 테스트</h1>
            </div>
        </header>

        <!-- 메인 컨테이너 -->
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 xl:grid-cols-[1fr_320px] gap-8">
                <!-- 포스트 컨텐츠 -->
                <article class="bg-white rounded-lg shadow-sm p-8 prose prose-lg max-w-none">
                    <!-- TOC는 1200px 미만에서 여기 표시 -->
                    <div class="xl:hidden mb-8">
                        <x-blog.table-of-contents />
                    </div>

                    <h1 id="main-title">Laravel 11 개발 가이드: 완전한 웹 애플리케이션 구축</h1>

                    <p class="text-xl text-gray-600 mb-8">
                        이 가이드에서는 Laravel 11을 사용하여 현대적이고 확장 가능한 웹 애플리케이션을 구축하는 방법을 단계별로 설명합니다.
                    </p>

                    <h2 id="getting-started">시작하기</h2>
                    <p>Laravel 11은 PHP 웹 애플리케이션 개발을 위한 가장 인기 있는 프레임워크 중 하나입니다. 우아한 문법과 강력한 기능으로 개발자들이 빠르고 효율적으로 애플리케이션을 구축할 수 있도록 도와줍니다.</p>

                    <h3 id="system-requirements">시스템 요구사항</h3>
                    <p>Laravel 11을 설치하기 전에 다음 요구사항을 확인하세요:</p>
                    <ul>
                        <li>PHP 8.2 이상</li>
                        <li>Composer</li>
                        <li>Node.js 및 NPM</li>
                        <li>데이터베이스 (MySQL, PostgreSQL, SQLite)</li>
                    </ul>

                    <h3 id="installation">설치 방법</h3>
                    <p>Laravel 11을 설치하는 방법은 여러 가지가 있습니다. 가장 권장되는 방법은 Composer를 사용하는 것입니다.</p>

                    <h2 id="architecture">아키텍처 개념</h2>
                    <p>Laravel의 아키텍처는 MVC (Model-View-Controller) 패턴을 기반으로 합니다. 이 섹션에서는 Laravel의 핵심 아키텍처 개념들을 살펴보겠습니다.</p>

                    <h3 id="mvc-pattern">MVC 패턴</h3>
                    <p>Model-View-Controller 패턴은 애플리케이션의 로직을 세 개의 서로 다른 레이어로 분리합니다.</p>

                    <h4 id="models">모델 (Models)</h4>
                    <p>모델은 데이터베이스와 상호작용하며 비즈니스 로직을 담당합니다. Laravel의 Eloquent ORM을 통해 데이터베이스 작업을 쉽게 수행할 수 있습니다.</p>

                    <h4 id="views">뷰 (Views)</h4>
                    <p>뷰는 사용자에게 표시되는 프레젠테이션 레이어입니다. Blade 템플릿 엔진을 사용하여 동적인 콘텐츠를 생성할 수 있습니다.</p>

                    <h4 id="controllers">컨트롤러 (Controllers)</h4>
                    <p>컨트롤러는 사용자의 요청을 처리하고 모델과 뷰 사이의 중재자 역할을 합니다.</p>

                    <h3 id="service-container">서비스 컨테이너</h3>
                    <p>Laravel의 서비스 컨테이너는 클래스 의존성을 관리하고 의존성 주입을 수행하는 강력한 도구입니다.</p>

                    <h2 id="database">데이터베이스</h2>
                    <p>Laravel은 여러 데이터베이스 시스템을 지원하며, 강력한 ORM인 Eloquent를 제공합니다.</p>

                    <h3 id="migrations">마이그레이션</h3>
                    <p>마이그레이션은 데이터베이스 스키마의 버전 관리를 가능하게 하는 Laravel의 기능입니다.</p>

                    <h3 id="eloquent-orm">Eloquent ORM</h3>
                    <p>Eloquent는 Laravel의 내장 ORM으로, 데이터베이스 작업을 객체 지향적으로 수행할 수 있게 해줍니다.</p>

                    <h4 id="relationships">관계 (Relationships)</h4>
                    <p>Eloquent는 일대일, 일대다, 다대다 등의 데이터베이스 관계를 쉽게 정의하고 사용할 수 있는 방법을 제공합니다.</p>

                    <h2 id="security">보안</h2>
                    <p>Laravel은 웹 애플리케이션의 보안을 위한 다양한 기능을 기본적으로 제공합니다.</p>

                    <h3 id="authentication">인증 (Authentication)</h3>
                    <p>Laravel은 강력하고 유연한 인증 시스템을 제공하여 사용자 로그인과 회원가입을 쉽게 구현할 수 있습니다.</p>

                    <h3 id="authorization">인가 (Authorization)</h3>
                    <p>인가는 인증된 사용자가 특정 작업을 수행할 권한이 있는지 확인하는 과정입니다.</p>

                    <h3 id="csrf-protection">CSRF 보호</h3>
                    <p>Cross-Site Request Forgery 공격으로부터 애플리케이션을 보호하는 방법을 알아봅시다.</p>

                    <h2 id="testing">테스팅</h2>
                    <p>Laravel은 PHPUnit을 기반으로 한 강력한 테스팅 기능을 제공합니다.</p>

                    <h3 id="unit-testing">단위 테스트</h3>
                    <p>개별 컴포넌트나 함수의 동작을 검증하는 단위 테스트 작성 방법을 살펴봅시다.</p>

                    <h3 id="feature-testing">기능 테스트</h3>
                    <p>전체적인 애플리케이션 기능을 테스트하는 방법을 알아봅시다.</p>

                    <h2 id="deployment">배포</h2>
                    <p>Laravel 애플리케이션을 프로덕션 환경에 배포하는 방법과 모범 사례를 다룹니다.</p>

                    <h3 id="optimization">성능 최적화</h3>
                    <p>프로덕션 환경에서 Laravel 애플리케이션의 성능을 최적화하는 다양한 방법들을 살펴봅시다.</p>

                    <h3 id="caching">캐싱</h3>
                    <p>Laravel의 캐싱 시스템을 활용하여 애플리케이션 성능을 향상시키는 방법을 알아봅시다.</p>

                    <h2 id="conclusion">결론</h2>
                    <p>Laravel 11은 현대적인 웹 애플리케이션 개발을 위한 강력하고 우아한 프레임워크입니다. 이 가이드에서 다룬 내용들을 바탕으로 여러분만의 멋진 웹 애플리케이션을 구축해보세요.</p>
                </article>

                <!-- TOC는 1200px 이상에서만 사이드바로 표시 -->
                <aside class="hidden xl:block">
                    <div class="toc-container">
                        <x-blog.table-of-contents />
                    </div>
                </aside>
            </div>
        </div>
    </div>

    <script>
        // TOC 기능 구현
        document.addEventListener('DOMContentLoaded', function() {
            // 모든 헤딩 요소 찾기
            const headings = document.querySelectorAll('h1, h2, h3, h4, h5, h6');
            const tocContainer = document.querySelector('.toc-list');
            const tocSection = document.querySelector('.toc-section');

            if (!headings.length || !tocContainer) {
                if (tocSection) {
                    tocSection.style.display = 'none';
                }
                return;
            }

            // 헤딩에 ID 추가 (없는 경우)
            headings.forEach(heading => {
                if (!heading.id) {
                    heading.id = heading.textContent
                        .toLowerCase()
                        .replace(/[^\w\s-]/g, '')
                        .replace(/\s+/g, '-')
                        .substring(0, 50);
                }
            });

            // TOC 목록 생성
            headings.forEach(heading => {
                const level = parseInt(heading.tagName.substring(1));
                const item = document.createElement('li');
                const link = document.createElement('a');

                link.href = '#' + heading.id;
                link.textContent = heading.textContent;
                link.className = `toc-link block py-2 px-3 text-sm rounded transition-colors duration-200 hover:bg-gray-100`;

                // 레벨에 따른 들여쓰기
                const indent = Math.max(0, (level - 2) * 16);
                link.style.paddingLeft = `${12 + indent}px`;

                item.appendChild(link);
                tocContainer.appendChild(item);
            });

            // 스크롤에 따른 활성 링크 업데이트
            const tocLinks = document.querySelectorAll('.toc-link');
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const id = entry.target.id;
                            tocLinks.forEach(link => {
                                link.classList.remove('active', 'bg-blue-500', 'text-white');
                                link.classList.add('hover:bg-gray-100');
                                if (link.getAttribute('href') === '#' + id) {
                                    link.classList.add('active', 'bg-blue-500', 'text-white');
                                    link.classList.remove('hover:bg-gray-100');
                                }
                            });
                        }
                    });
                },
                {
                    rootMargin: '-80px 0px -50% 0px',
                    threshold: 0.1
                }
            );

            headings.forEach(heading => observer.observe(heading));

            // TOC 링크 클릭 시 스무스 스크롤
            tocLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href').substring(1);
                    const targetElement = document.getElementById(targetId);

                    if (targetElement) {
                        const headerOffset = 80;
                        const elementPosition = targetElement.getBoundingClientRect().top;
                        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });

                        // 모바일에서 TOC 닫기
                        const mobileToggle = document.querySelector('.toc-mobile-toggle');
                        const mobileContent = document.querySelector('.toc-mobile-content');
                        if (mobileToggle && mobileContent && window.innerWidth < 1200) {
                            mobileContent.classList.add('hidden');
                            mobileToggle.setAttribute('aria-expanded', 'false');
                        }
                    }
                });
            });

            // 모바일 토글 기능
            const mobileToggle = document.querySelector('.toc-mobile-toggle');
            const mobileContent = document.querySelector('.toc-mobile-content');

            if (mobileToggle && mobileContent) {
                mobileToggle.addEventListener('click', function() {
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';
                    this.setAttribute('aria-expanded', !isExpanded);
                    mobileContent.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>
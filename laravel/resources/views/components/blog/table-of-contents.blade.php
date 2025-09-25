{{--
    Table of Contents (목차) 컴포넌트
    HTML5 semantic structure와 ARIA 접근성 준수
    반응형 디자인: PC는 sticky, 모바일은 토글
--}}

<aside class="toc-container" aria-labelledby="toc-heading">
    {{-- 모바일 토글 버튼 --}}
    <div class="lg:hidden mb-4">
        <button
            id="toc-toggle"
            class="w-full flex items-center justify-between px-4 py-3 bg-gray-50 dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors"
            aria-expanded="false"
            aria-controls="toc-content"
            type="button">
            <h2 id="toc-heading" class="text-lg font-semibold text-gray-900 dark:text-white">
                목차 (Table of Contents)
            </h2>
            <svg id="toc-chevron" class="w-5 h-5 text-gray-500 dark:text-gray-400 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>

    {{-- TOC 네비게이션 --}}
    <nav
        id="toc-content"
        class="toc-nav hidden lg:block"
        aria-label="페이지 목차"
        role="navigation">

        {{-- PC 화면 제목 --}}
        <div class="hidden lg:block mb-4">
            <h2 id="toc-heading-desktop" class="text-lg font-semibold text-gray-900 dark:text-white border-b border-gray-200 dark:border-gray-700 pb-2">
                목차
            </h2>
        </div>

        {{-- 목차 리스트 --}}
        <ol
            id="toc-list"
            class="toc-list space-y-1 text-sm"
            role="list">
            {{-- JavaScript로 동적 생성 --}}
            <li class="text-gray-500 dark:text-gray-400 italic">
                목차를 생성하는 중...
            </li>
        </ol>

        {{-- 목차가 없을 때 메시지 --}}
        <div id="toc-empty" class="hidden text-sm text-gray-500 dark:text-gray-400 italic">
            이 포스트에는 목차가 없습니다.
        </div>
    </nav>
</aside>

{{-- TOC 스타일 --}}
<style>
/* TOC 컨테이너 */
.toc-container {
    /* PC 화면에서 sticky 위치 */
    @media (min-width: 1024px) {
        position: sticky;
        top: 2rem;
        max-height: calc(100vh - 4rem);
        overflow-y: auto;
    }
}

/* TOC 네비게이션 스타일 */
.toc-nav {
    /* PC 화면에서 배경과 테두리 */
    @media (min-width: 1024px) {
        background-color: rgb(249 250 251);
        border: 1px solid rgb(229 231 235);
        border-radius: 0.75rem;
        padding: 1.5rem;
    }

    /* 다크 모드 */
    @media (min-width: 1024px) {
        .dark & {
            background-color: rgb(31 41 55);
            border-color: rgb(75 85 99);
        }
    }
}

/* TOC 리스트 스타일 */
.toc-list {
    counter-reset: toc-counter;
}

.toc-list li {
    counter-increment: toc-counter;
}

/* TOC 링크 스타일 */
.toc-link {
    display: block;
    padding: 0.375rem 0.75rem;
    border-radius: 0.375rem;
    color: rgb(75 85 99);
    text-decoration: none;
    line-height: 1.4;
    transition: all 0.2s ease;
    border-left: 3px solid transparent;
}

.toc-link:hover {
    background-color: rgb(243 244 246);
    color: rgb(17 24 39);
}

.toc-link.active {
    background-color: rgb(219 234 254);
    color: rgb(29 78 216);
    border-left-color: rgb(59 130 246);
    font-weight: 500;
}

/* 다크 모드 TOC 링크 */
.dark .toc-link {
    color: rgb(156 163 175);
}

.dark .toc-link:hover {
    background-color: rgb(55 65 81);
    color: rgb(243 244 246);
}

.dark .toc-link.active {
    background-color: rgb(30 58 138);
    color: rgb(147 197 253);
    border-left-color: rgb(96 165 250);
}

/* 계층 구조 인덴트 */
.toc-h2 { margin-left: 0; }
.toc-h3 { margin-left: 1rem; }
.toc-h4 { margin-left: 2rem; }
.toc-h5 { margin-left: 3rem; }
.toc-h6 { margin-left: 4rem; }

/* 스크롤바 스타일 (Webkit) */
.toc-nav::-webkit-scrollbar {
    width: 4px;
}

.toc-nav::-webkit-scrollbar-track {
    background: transparent;
}

.toc-nav::-webkit-scrollbar-thumb {
    background: rgb(209 213 219);
    border-radius: 2px;
}

.dark .toc-nav::-webkit-scrollbar-thumb {
    background: rgb(75 85 99);
}

/* 접근성: 포커스 스타일 */
.toc-link:focus-visible {
    outline: 2px solid rgb(59 130 246);
    outline-offset: 2px;
}

/* 스무스 스크롤 애니메이션 */
html {
    scroll-behavior: smooth;
}

/* 모바일 토글 애니메이션 */
.toc-nav.mobile-open {
    display: block;
    animation: slideDown 0.2s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-0.5rem);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

{{-- TOC JavaScript --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    initTableOfContents();
});

function initTableOfContents() {
    const tocList = document.getElementById('toc-list');
    const tocEmpty = document.getElementById('toc-empty');
    const tocContent = document.getElementById('toc-content');
    const tocToggle = document.getElementById('toc-toggle');
    const tocChevron = document.getElementById('toc-chevron');

    // 포스트 컨텐츠에서 헤딩 요소 찾기 (h2-h6)
    const contentArea = document.querySelector('.prose');
    if (!contentArea) {
        showEmptyToc();
        return;
    }

    const headings = contentArea.querySelectorAll('h2, h3, h4, h5, h6');

    if (headings.length === 0) {
        showEmptyToc();
        return;
    }

    // 헤딩에 ID 추가 및 TOC 생성
    generateToc(headings, tocList);

    // 스크롤 이벤트 리스너 추가
    setupScrollspy(headings);

    // 모바일 토글 기능
    setupMobileToggle(tocToggle, tocContent, tocChevron);

    // 스무스 스크롤 클릭 이벤트
    setupSmoothScroll();
}

function generateToc(headings, tocList) {
    const tocItems = [];

    headings.forEach((heading, index) => {
        // 고유 ID 생성 (기존 ID가 없는 경우)
        if (!heading.id) {
            const text = heading.textContent.trim();
            const id = 'heading-' + (index + 1) + '-' + slugify(text);
            heading.id = id;
        }

        // TOC 항목 생성
        const level = heading.tagName.toLowerCase();
        const text = heading.textContent.trim();
        const id = heading.id;

        const tocItem = document.createElement('li');
        tocItem.innerHTML = `
            <a href="#${id}"
               class="toc-link toc-${level}"
               data-target="${id}"
               role="menuitem"
               tabindex="0">
                ${escapeHtml(text)}
            </a>
        `;

        tocItems.push(tocItem);
    });

    // TOC 리스트 업데이트
    tocList.innerHTML = '';
    tocItems.forEach(item => tocList.appendChild(item));
}

function setupScrollspy(headings) {
    // Intersection Observer를 사용한 현재 위치 감지
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                const link = document.querySelector(`a[data-target="${entry.target.id}"]`);
                if (link) {
                    if (entry.isIntersecting) {
                        // 모든 active 클래스 제거
                        document.querySelectorAll('.toc-link.active').forEach(l => {
                            l.classList.remove('active');
                        });
                        // 현재 항목에 active 추가
                        link.classList.add('active');
                    }
                }
            });
        },
        {
            // 뷰포트 상단에서 20% 지점에서 트리거
            rootMargin: '-20% 0px -80% 0px',
            threshold: 0
        }
    );

    // 모든 헤딩 관찰
    headings.forEach(heading => observer.observe(heading));
}

function setupMobileToggle(toggleBtn, content, chevron) {
    if (!toggleBtn) return;

    toggleBtn.addEventListener('click', function() {
        const isExpanded = this.getAttribute('aria-expanded') === 'true';

        if (isExpanded) {
            // 닫기
            content.classList.add('hidden');
            chevron.style.transform = 'rotate(0deg)';
            this.setAttribute('aria-expanded', 'false');
        } else {
            // 열기
            content.classList.remove('hidden');
            content.classList.add('mobile-open');
            chevron.style.transform = 'rotate(180deg)';
            this.setAttribute('aria-expanded', 'true');
        }
    });
}

function setupSmoothScroll() {
    // TOC 링크 클릭 시 스무스 스크롤
    document.addEventListener('click', function(e) {
        if (e.target.matches('.toc-link')) {
            e.preventDefault();

            const targetId = e.target.getAttribute('data-target');
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                // 헤더 높이를 고려한 오프셋
                const headerOffset = 80;
                const elementPosition = targetElement.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });

                // 모바일에서 클릭 후 TOC 닫기
                if (window.innerWidth < 1024) {
                    const tocToggle = document.getElementById('toc-toggle');
                    const tocContent = document.getElementById('toc-content');
                    const tocChevron = document.getElementById('toc-chevron');

                    if (tocToggle && tocContent && tocChevron) {
                        tocContent.classList.add('hidden');
                        tocChevron.style.transform = 'rotate(0deg)';
                        tocToggle.setAttribute('aria-expanded', 'false');
                    }
                }
            }
        }
    });
}

function showEmptyToc() {
    const tocList = document.getElementById('toc-list');
    const tocEmpty = document.getElementById('toc-empty');

    if (tocList) tocList.style.display = 'none';
    if (tocEmpty) tocEmpty.classList.remove('hidden');
}

// 유틸리티 함수들
function slugify(text) {
    return text
        .toLowerCase()
        .trim()
        .replace(/[^\w\s-]/g, '') // 특수문자 제거
        .replace(/[\s_-]+/g, '-') // 공백을 하이픈으로
        .replace(/^-+|-+$/g, ''); // 앞뒤 하이픈 제거
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
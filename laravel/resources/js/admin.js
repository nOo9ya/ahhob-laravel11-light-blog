/**
 * Admin UI - Vanilla JavaScript utilities for admin interface
 *
 * This file contains all the interactive functionality for the admin panel
 * without any external dependencies like Alpine.js or jQuery.
 *
 * Features:
 * - Theme management (dark/light mode)
 * - Mobile sidebar navigation
 * - Profile dropdown menu
 * - Navigation dropdown menus
 * - Form enhancements
 * - Markdown real-time preview (using marked.js when available)
 * - Accessibility features
 */

class AdminUI {
    constructor() {
        this.sidebarOpen = false;
        this.profileDropdownOpen = false;
        this.postsDropdownOpen = false;
        this.analyticsDropdownOpen = false;
        this.seoDropdownOpen = false;
        this.securityDropdownOpen = false;
        this.init();
    }

    init() {
        this.initTheme();
        this.initNavigationState();
        this.initEventListeners();
        this.initFormEnhancements();
    }

    // Theme Management
    initTheme() {
        const savedTheme = localStorage.getItem('theme');
        const systemPreference = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        const currentTheme = savedTheme || systemPreference;

        if (currentTheme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        // Listen for system theme changes
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                if (e.matches) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            }
        });
    }

    toggleTheme() {
        const isDark = document.documentElement.classList.contains('dark');

        if (isDark) {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        } else {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        }
    }

    // Navigation Dropdown Management
    initNavigationState() {
        // Initialize posts dropdown state from page load
        const postsSubmenu = document.getElementById('posts-submenu');
        if (postsSubmenu && !postsSubmenu.classList.contains('hidden')) {
            this.postsDropdownOpen = true;
        }

        // Initialize analytics dropdown state from page load
        const analyticsSubmenu = document.getElementById('analytics-submenu');
        if (analyticsSubmenu && !analyticsSubmenu.classList.contains('hidden')) {
            this.analyticsDropdownOpen = true;
        }

        // Initialize SEO dropdown state from page load
        const seoSubmenu = document.getElementById('seo-submenu');
        if (seoSubmenu && !seoSubmenu.classList.contains('hidden')) {
            this.seoDropdownOpen = true;
        }
    }

    togglePostsDropdown() {
        this.postsDropdownOpen = !this.postsDropdownOpen;
        const submenu = document.getElementById('posts-submenu');
        const arrow = document.getElementById('posts-arrow');
        const button = submenu?.previousElementSibling;

        if (submenu && arrow) {
            if (this.postsDropdownOpen) {
                submenu.classList.remove('hidden', 'opacity-0', 'scale-95');
                submenu.classList.add('opacity-100', 'scale-100');
                arrow.classList.add('rotate-90');
                button?.setAttribute('aria-expanded', 'true');
            } else {
                submenu.classList.add('opacity-0', 'scale-95');
                submenu.classList.remove('opacity-100', 'scale-100');
                arrow.classList.remove('rotate-90');
                button?.setAttribute('aria-expanded', 'false');

                setTimeout(() => {
                    submenu.classList.add('hidden');
                }, 100);
            }
        }
    }

    toggleAnalyticsDropdown() {
        this.analyticsDropdownOpen = !this.analyticsDropdownOpen;
        const submenu = document.getElementById('analytics-submenu');
        const arrow = document.getElementById('analytics-arrow');
        const button = submenu?.previousElementSibling;

        if (submenu && arrow) {
            if (this.analyticsDropdownOpen) {
                submenu.classList.remove('hidden', 'opacity-0', 'scale-95');
                submenu.classList.add('opacity-100', 'scale-100');
                arrow.classList.add('rotate-90');
                button?.setAttribute('aria-expanded', 'true');
            } else {
                submenu.classList.add('opacity-0', 'scale-95');
                submenu.classList.remove('opacity-100', 'scale-100');
                arrow.classList.remove('rotate-90');
                button?.setAttribute('aria-expanded', 'false');

                setTimeout(() => {
                    submenu.classList.add('hidden');
                }, 100);
            }
        }
    }

    toggleSeoDropdown() {
        this.seoDropdownOpen = !this.seoDropdownOpen;
        const submenu = document.getElementById('seo-submenu');
        const arrow = document.getElementById('seo-arrow');
        const button = submenu?.previousElementSibling;

        if (submenu && arrow) {
            if (this.seoDropdownOpen) {
                submenu.classList.remove('hidden', 'opacity-0', 'scale-95');
                submenu.classList.add('opacity-100', 'scale-100');
                arrow.classList.add('rotate-90');
                button?.setAttribute('aria-expanded', 'true');
            } else {

    toggleSecurityDropdown() {
        this.securityDropdownOpen = !this.securityDropdownOpen;
        const submenu = document.getElementById("security-submenu");
        const arrow = document.getElementById("security-arrow");
        const button = submenu?.previousElementSibling;

        if (submenu && arrow) {
            if (this.securityDropdownOpen) {
                submenu.classList.remove("hidden", "opacity-0", "scale-95");
                submenu.classList.add("opacity-100", "scale-100");
                arrow.classList.add("rotate-90");
                button?.setAttribute("aria-expanded", "true");
            } else {
                submenu.classList.add("hidden", "opacity-0", "scale-95");
                submenu.classList.remove("opacity-100", "scale-100");
                arrow.classList.remove("rotate-90");
                button?.setAttribute("aria-expanded", "false");
            }
        }
    }
                submenu.classList.add('opacity-0', 'scale-95');
                submenu.classList.remove('opacity-100', 'scale-100');
                arrow.classList.remove('rotate-90');
                button?.setAttribute('aria-expanded', 'false');

                setTimeout(() => {
                    submenu.classList.add('hidden');
                }, 100);
            }
        }
    }

    // Mobile Sidebar Management
    openMobileSidebar() {
        this.sidebarOpen = true;
        const overlay = document.getElementById('mobile-sidebar-overlay');
        const backdrop = document.getElementById('sidebar-backdrop');
        const panel = document.getElementById('sidebar-panel');

        if (overlay && backdrop && panel) {
            overlay.classList.remove('hidden');

            // Force reflow
            overlay.offsetHeight;

            backdrop.classList.add('opacity-100');
            backdrop.classList.remove('opacity-0');
            panel.classList.remove('-translate-x-full');
            panel.classList.add('translate-x-0');

            // Prevent body scroll
            document.body.style.overflow = 'hidden';
        }
    }

    closeMobileSidebar() {
        this.sidebarOpen = false;
        const overlay = document.getElementById('mobile-sidebar-overlay');
        const backdrop = document.getElementById('sidebar-backdrop');
        const panel = document.getElementById('sidebar-panel');

        if (overlay && backdrop && panel) {
            backdrop.classList.add('opacity-0');
            backdrop.classList.remove('opacity-100');
            panel.classList.add('-translate-x-full');
            panel.classList.remove('translate-x-0');

            // Hide overlay after animation
            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300);

            // Restore body scroll
            document.body.style.overflow = '';
        }
    }

    // Profile Dropdown Management
    toggleProfileDropdown() {
        this.profileDropdownOpen = !this.profileDropdownOpen;
        const menu = document.getElementById('profile-dropdown-menu');
        const button = document.getElementById('profile-dropdown-button');

        if (menu && button) {
            if (this.profileDropdownOpen) {
                menu.classList.remove('hidden', 'opacity-0', 'scale-95');
                menu.classList.add('opacity-100', 'scale-100');
                button.setAttribute('aria-expanded', 'true');
            } else {
                menu.classList.add('opacity-0', 'scale-95');
                menu.classList.remove('opacity-100', 'scale-100');
                button.setAttribute('aria-expanded', 'false');

                setTimeout(() => {
                    menu.classList.add('hidden');
                }, 100);
            }
        }
    }

    closeProfileDropdown() {
        if (this.profileDropdownOpen) {
            this.profileDropdownOpen = false;
            const menu = document.getElementById('profile-dropdown-menu');
            const button = document.getElementById('profile-dropdown-button');

            if (menu && button) {
                menu.classList.add('opacity-0', 'scale-95');
                menu.classList.remove('opacity-100', 'scale-100');
                button.setAttribute('aria-expanded', 'false');

                setTimeout(() => {
                    menu.classList.add('hidden');
                }, 100);
            }
        }
    }

    // Form Enhancements
    initFormEnhancements() {
        // Auto-generate slug from title
        this.initSlugGeneration();

        // Character counters
        this.initCharacterCounters();

        // Password visibility toggle
        this.initPasswordToggle();

        // Markdown real-time preview (enhanced version)
        this.initMarkdownPreview();
    }

    initSlugGeneration() {
        const titleInput = document.getElementById('title');
        const slugInput = document.getElementById('slug');

        if (titleInput && slugInput) {
            titleInput.addEventListener('input', (e) => {
                const title = e.target.value;
                const slug = title
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .trim('-');

                slugInput.value = slug;
            });
        }
    }

    initCharacterCounters() {
        const metaDescription = document.getElementById('meta_description');
        if (metaDescription) {
            const counter = document.createElement('div');
            counter.className = 'text-xs text-right mt-1 text-gray-500 dark:text-gray-400';
            metaDescription.parentNode.appendChild(counter);

            const updateCounter = () => {
                const length = metaDescription.value.length;
                counter.textContent = `${length}/160`;

                // Update color based on length
                counter.classList.remove('text-gray-500', 'text-yellow-500', 'text-red-500');
                counter.classList.remove('dark:text-gray-400', 'dark:text-yellow-400', 'dark:text-red-400');

                if (length > 160) {
                    counter.classList.add('text-red-500', 'dark:text-red-400');
                } else if (length > 140) {
                    counter.classList.add('text-yellow-500', 'dark:text-yellow-400');
                } else {
                    counter.classList.add('text-gray-500', 'dark:text-gray-400');
                }
            };

            metaDescription.addEventListener('input', updateCounter);
            updateCounter();
        }
    }

    initPasswordToggle() {
        const passwordInput = document.getElementById('password');
        const toggleButton = document.getElementById('password-toggle');

        if (passwordInput && toggleButton) {
            toggleButton.addEventListener('click', () => {
                this.togglePasswordVisibility();
            });
        }
    }

    togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const eyeOpen = document.getElementById('eye-open');
        const eyeClosed = document.getElementById('eye-closed');

        if (passwordInput && eyeOpen && eyeClosed) {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                passwordInput.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    }

    // Enhanced Markdown Real-time Preview
    initMarkdownPreview() {
        // 기존 페이지의 미리보기 기능과 중복을 피하기 위해 체크
        const contentInput = document.querySelector('textarea[name="content"]');
        const previewContainer = document.getElementById('preview');

        if (contentInput && previewContainer) {
            // 기존 이벤트 리스너가 있는지 확인
            if (contentInput.dataset.previewInitialized) {
                return;
            }

            // 디바운스 함수 - 입력 완료 후 300ms 대기
            let debounceTimer;
            const updatePreview = () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    this.renderMarkdownPreview(contentInput.value, previewContainer);
                }, 300);
            };

            // 초기 로드시 미리보기 업데이트
            this.renderMarkdownPreview(contentInput.value, previewContainer);

            // 실시간 입력 감지
            contentInput.addEventListener('input', updatePreview);
            contentInput.addEventListener('paste', updatePreview);

            // 초기화 완료 표시
            contentInput.dataset.previewInitialized = 'true';
        }
    }

    renderMarkdownPreview(markdown, container) {
        if (!markdown.trim()) {
            container.innerHTML = '<div class="text-gray-500 dark:text-gray-400 italic">콘텐츠를 입력하면 여기에 미리보기가 표시됩니다...</div>';
            return;
        }

        let html;

        // marked.js가 사용 가능한 경우 사용
        if (typeof marked !== 'undefined' && marked.parse) {
            try {
                html = marked.parse(markdown);
            } catch (error) {
                console.warn('Marked.js parsing failed:', error);
                html = this.fallbackMarkdownParse(markdown);
            }
        } else {
            // Fallback to simple markdown parsing
            html = this.fallbackMarkdownParse(markdown);
        }

        container.innerHTML = html;
    }

    fallbackMarkdownParse(markdown) {
        // 간단한 마크다운 파싱 (marked.js가 없을 때의 대안)
        let html = markdown
            // 코드 블록 (```)
            .replace(/```(\w+)?\n([\s\S]*?)```/g, (match, lang, code) => {
                return `<pre class="bg-gray-100 dark:bg-gray-800 p-4 rounded-lg overflow-x-auto my-4"><code class="text-sm">${this.escapeHtml(code.trim())}</code></pre>`;
            })
            // 인라인 코드 (`)
            .replace(/`([^`]+)`/g, '<code class="bg-gray-100 dark:bg-gray-800 px-2 py-1 rounded text-sm">$1</code>')
            // 제목들 (H1-H6)
            .replace(/^### (.*$)/gm, '<h3 class="text-lg font-semibold mt-6 mb-3">$1</h3>')
            .replace(/^## (.*$)/gm, '<h2 class="text-xl font-semibold mt-6 mb-4">$1</h2>')
            .replace(/^# (.*$)/gm, '<h1 class="text-2xl font-bold mt-6 mb-4">$1</h1>')
            // 굵은 글씨 (**)
            .replace(/\*\*(.*?)\*\*/g, '<strong class="font-semibold">$1</strong>')
            // 기울임 글씨 (*)
            .replace(/\*(.*?)\*/g, '<em class="italic">$1</em>')
            // 링크 [텍스트](URL)
            .replace(/\[([^\]]+)\]\(([^)]+)\)/g, '<a href="$2" class="text-blue-600 dark:text-blue-400 underline hover:text-blue-800 dark:hover:text-blue-300">$1</a>')
            // 목록 (- 또는 *)
            .replace(/^[\-\*] (.+$)/gm, '<li class="ml-4">$1</li>')
            // 줄바꿈을 <br>로 변환 (단, 연속된 줄바꿈은 문단 분리)
            .replace(/\n\n/g, '</p><p class="mb-4">')
            .replace(/\n/g, '<br>');

        // 목록을 <ul>로 감싸기
        html = html.replace(/(<li[^>]*>.*?<\/li>\s*)+/g, (match) => {
            return `<ul class="list-disc pl-6 mb-4">${match}</ul>`;
        });

        // 문단으로 감싸기
        if (!html.startsWith('<h') && !html.startsWith('<ul') && !html.startsWith('<pre')) {
            html = `<p class="mb-4">${html}</p>`;
        }

        return html;
    }

    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    // Event Listeners
    initEventListeners() {
        // Click outside to close profile dropdown
        document.addEventListener('click', (e) => {
            const dropdown = document.getElementById('profile-dropdown');
            if (dropdown && !dropdown.contains(e.target)) {
                this.closeProfileDropdown();
            }
        });

        // Click outside to close mobile sidebar
        document.addEventListener('click', (e) => {
            const backdrop = document.getElementById('sidebar-backdrop');
            if (backdrop === e.target) {
                this.closeMobileSidebar();
            }
        });

        // Escape key handlers
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (this.sidebarOpen) {
                    this.closeMobileSidebar();
                }
                if (this.profileDropdownOpen) {
                    this.closeProfileDropdown();
                }
            }
        });

        // Resize handler to close mobile sidebar on desktop
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024 && this.sidebarOpen) {
                this.closeMobileSidebar();
            }
        });
    }
}

// Initialize AdminUI and export global functions
let adminUI;
document.addEventListener('DOMContentLoaded', () => {
    adminUI = new AdminUI();
});

// Global functions for backward compatibility and inline handlers
window.toggleTheme = () => adminUI?.toggleTheme();
window.openMobileSidebar = () => adminUI?.openMobileSidebar();
window.closeMobileSidebar = () => adminUI?.closeMobileSidebar();
window.toggleProfileDropdown = () => adminUI?.toggleProfileDropdown();
window.togglePostsDropdown = () => adminUI?.togglePostsDropdown();
window.toggleAnalyticsDropdown = () => adminUI?.toggleAnalyticsDropdown();
window.toggleSeoDropdown = () => adminUI?.toggleSeoDropdown();
window.toggleSecurityDropdown = () => adminUI?.toggleSecurityDropdown();
window.togglePasswordVisibility = () => adminUI?.togglePasswordVisibility();

// Export AdminUI class for advanced usage
window.AdminUI = AdminUI;
// ===============================
// 다국어 지원 기능
// ===============================

/**
 * 언어 변경 함수
 */
function changeLanguage(locale) {
    // 세션에 언어 설정 저장
    fetch('/admin/language', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ locale: locale })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // 페이지 새로고침으로 언어 적용
            window.location.reload();
        } else {
            console.error('Language change failed:', data.message);
        }
    })
    .catch(error => {
        console.error('Language change error:', error);
    });
}

/**
 * 현재 언어 감지 및 UI 업데이트
 */
function updateLanguageUI() {
    const currentLocale = document.documentElement.lang;
    const languageButtons = document.querySelectorAll('[onclick^="changeLanguage"]');
    
    languageButtons.forEach(button => {
        const locale = button.getAttribute('onclick').match(/changeLanguage\('(\w+)'\)/)[1];
        if (locale === currentLocale) {
            button.classList.add('bg-primary-100', 'dark:bg-primary-900', 'text-primary-700', 'dark:text-primary-300');
            button.classList.remove('text-gray-600', 'dark:text-gray-400');
        } else {
            button.classList.remove('bg-primary-100', 'dark:bg-primary-900', 'text-primary-700', 'dark:text-primary-300');
            button.classList.add('text-gray-600', 'dark:text-gray-400');
        }
    });
}

// 페이지 로드 시 언어 UI 업데이트
document.addEventListener('DOMContentLoaded', function() {
    updateLanguageUI();
});

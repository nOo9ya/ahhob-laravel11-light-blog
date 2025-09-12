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
 * - Accessibility features
 */

class AdminUI {
    constructor() {
        this.sidebarOpen = false;
        this.profileDropdownOpen = false;
        this.postsDropdownOpen = false;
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
window.togglePasswordVisibility = () => adminUI?.togglePasswordVisibility();

// Export AdminUI class for advanced usage
window.AdminUI = AdminUI;
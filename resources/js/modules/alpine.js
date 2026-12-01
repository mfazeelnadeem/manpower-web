import Alpine from 'alpinejs';
import { setScrollLocked } from './motion';

/**
 * Register Alpine.js components and boot the reactive runtime.
 */
export function initAlpine() {
    Alpine.data('siteHeader', (transparentDefault = false) => ({
        scrolled: false,
        mobileMenuOpen: false,
        transparentMode: transparentDefault,

        init() {
            this.syncScrollState();
            window.addEventListener('scroll', () => this.syncScrollState(), { passive: true });
        },

        syncScrollState() {
            this.scrolled = window.scrollY > 36;
        },

        get isSolidSurface() {
            return !this.transparentMode || this.scrolled || this.mobileMenuOpen;
        },

        openMenu() {
            this.mobileMenuOpen = true;
            setScrollLocked(true);
            document.documentElement.classList.add('overflow-hidden');
        },

        closeMenu() {
            this.mobileMenuOpen = false;
            setScrollLocked(false);
            document.documentElement.classList.remove('overflow-hidden');
        },

        toggleMenu() {
            if (this.mobileMenuOpen) {
                this.closeMenu();
            } else {
                this.openMenu();
            }
        },
    }));

    Alpine.data('servicesShowcase', (initialIndex = 0) => ({
        activeIndex: initialIndex,

        select(index) {
            this.activeIndex = index;
        },

        isActive(index) {
            return this.activeIndex === index;
        },
    }));

    window.Alpine = Alpine;
    Alpine.start();
}

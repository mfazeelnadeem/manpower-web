import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

gsap.registerPlugin(ScrollTrigger);

let lenisInstance = null;
let motionInitialized = false;

/**
 * Determine whether the visitor requests reduced motion.
 */
export function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

/**
 * Pause or resume Lenis smooth scrolling (used by mobile drawer locks).
 */
export function setScrollLocked(locked) {
    if (!lenisInstance) {
        return;
    }

    if (locked) {
        lenisInstance.stop();
    } else {
        lenisInstance.start();
    }
}

/**
 * Initialize Lenis smooth scrolling once and synchronize with ScrollTrigger.
 */
function initSmoothScroll() {
    if (prefersReducedMotion() || lenisInstance) {
        return lenisInstance;
    }

    lenisInstance = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        touchMultiplier: 1.5,
    });

    lenisInstance.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenisInstance?.raf(time * 1000);
    });

    gsap.ticker.lagSmoothing(0);

    return lenisInstance;
}

/**
 * Smoothly scroll internal anchor links via Lenis (or native fallback).
 */
function initAnchorNavigation() {
    document.addEventListener('click', (event) => {
        const anchor = event.target.closest('a[href^="#"]');
        if (!anchor) {
            return;
        }

        const targetId = anchor.getAttribute('href');
        if (!targetId || targetId === '#') {
            return;
        }

        const targetEl = document.querySelector(targetId);
        if (!targetEl) {
            return;
        }

        event.preventDefault();

        if (lenisInstance && !prefersReducedMotion()) {
            lenisInstance.scrollTo(targetEl, {
                offset: -72,
                duration: 1.05,
            });
        } else {
            targetEl.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
        }
    });
}

/**
 * Choreograph initial hero entrance without hiding content under reduced motion.
 */
function initHeroEntrance() {
    if (prefersReducedMotion()) {
        return;
    }

    const heroItems = gsap.utils.toArray('[data-hero-item]');
    const heroMedia = document.querySelector('[data-hero-media]');

    if (heroMedia) {
        gsap.from(heroMedia, {
            scale: 1.07,
            duration: 1.45,
            ease: 'power3.out',
            clearProps: 'transform',
        });
    }

    if (heroItems.length > 0) {
        gsap.from(heroItems, {
            y: 24,
            opacity: 0,
            duration: 0.9,
            stagger: 0.08,
            delay: 0.08,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
        });
    }
}

/**
 * Initialize GSAP ScrollTrigger reveals, image masks, hairlines, and parallax.
 */
function initScrollChoreography() {
    if (prefersReducedMotion()) {
        return;
    }

    gsap.utils.toArray('[data-reveal]').forEach((element) => {
        const delay = Number.parseFloat(element.dataset.revealDelay || '0');
        const yOffset = Number.parseFloat(element.dataset.revealY || '22');

        gsap.from(element, {
            y: yOffset,
            opacity: 0,
            duration: 0.85,
            delay,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: element,
                start: 'top 88%',
                once: true,
            },
        });
    });

    gsap.utils.toArray('[data-stagger]').forEach((group) => {
        const items = group.querySelectorAll('[data-stagger-item]');
        if (items.length === 0) {
            return;
        }

        gsap.from(items, {
            y: 20,
            opacity: 0,
            duration: 0.75,
            stagger: 0.09,
            ease: 'power3.out',
            clearProps: 'transform,opacity',
            scrollTrigger: {
                trigger: group,
                start: 'top 86%',
                once: true,
            },
        });
    });

    gsap.utils.toArray('[data-image-reveal]').forEach((wrapper) => {
        const img = wrapper.querySelector('img');

        gsap.from(wrapper, {
            clipPath: 'inset(8% 0% 0% 0%)',
            opacity: 0.35,
            duration: 1.05,
            ease: 'power3.out',
            clearProps: 'clipPath,opacity',
            scrollTrigger: {
                trigger: wrapper,
                start: 'top 86%',
                once: true,
            },
        });

        if (img) {
            gsap.from(img, {
                scale: 1.08,
                duration: 1.25,
                ease: 'power3.out',
                clearProps: 'transform',
                scrollTrigger: {
                    trigger: wrapper,
                    start: 'top 86%',
                    once: true,
                },
            });
        }
    });

    gsap.utils.toArray('[data-line-reveal]').forEach((line) => {
        gsap.from(line, {
            scaleX: 0,
            transformOrigin: 'left center',
            duration: 0.9,
            ease: 'power3.out',
            clearProps: 'transform',
            scrollTrigger: {
                trigger: line,
                start: 'top 90%',
                once: true,
            },
        });
    });

    gsap.utils.toArray('[data-parallax]').forEach((element) => {
        const distance = Number.parseFloat(element.dataset.parallax || '8');

        gsap.fromTo(
            element,
            { yPercent: -distance },
            {
                yPercent: distance,
                ease: 'none',
                scrollTrigger: {
                    trigger: element.parentElement || element,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1.1,
                },
            },
        );
    });
}

/**
 * Non-blocking architectural curtain transition for multi-page navigation.
 */
function initPageTransitions() {
    const curtain = document.querySelector('[data-page-transition]');
    if (!curtain) {
        return;
    }

    if (prefersReducedMotion()) {
        curtain.style.display = 'none';
        return;
    }

    gsap.set(curtain, { scaleY: 0, transformOrigin: 'bottom center' });

    document.addEventListener('click', (event) => {
        const link = event.target.closest('a[data-transition]');
        if (!link) {
            return;
        }

        const href = link.getAttribute('href');
        if (
            !href ||
            href.startsWith('#') ||
            href.startsWith('mailto:') ||
            href.startsWith('tel:') ||
            link.target === '_blank' ||
            event.metaKey ||
            event.ctrlKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        const destination = new URL(href, window.location.origin);
        if (destination.origin !== window.location.origin || destination.pathname === window.location.pathname) {
            return;
        }

        event.preventDefault();
        curtain.style.pointerEvents = 'auto';
        gsap.to(curtain, {
            scaleY: 1,
            transformOrigin: 'bottom center',
            duration: 0.42,
            ease: 'power3.inOut',
            onComplete: () => {
                window.location.href = destination.href;
            },
        });
    });

    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            gsap.set(curtain, { scaleY: 0 });
            curtain.style.pointerEvents = 'none';
        }
    });
}

/**
 * Boot all motion systems once per page load.
 */
export function initMotion() {
    if (motionInitialized) {
        return;
    }

    motionInitialized = true;
    initPageTransitions();
    initSmoothScroll();
    initAnchorNavigation();
    initHeroEntrance();
    initScrollChoreography();
}

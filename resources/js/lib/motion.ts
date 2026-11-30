import type { App, DirectiveBinding } from 'vue';

export function prefersReducedMotion(): boolean {
    if (typeof window === 'undefined' || !window.matchMedia) {
        return false;
    }

    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

type RevealElement = HTMLElement & { __revealObserver?: IntersectionObserver };

/**
 * v-reveal — fade/slide an element in when it scrolls into view.
 * Optional binding value = stagger delay in ms, e.g. v-reveal="80".
 */
export const reveal = {
    mounted(el: RevealElement, binding: DirectiveBinding<number | undefined>) {
        if (prefersReducedMotion()) {
            el.classList.add('is-visible');

            return;
        }

        el.classList.add('reveal');

        if (typeof binding.value === 'number') {
            el.style.setProperty('--reveal-delay', `${binding.value}ms`);
        }

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -8% 0px' },
        );

        observer.observe(el);
        el.__revealObserver = observer;
    },
    unmounted(el: RevealElement) {
        el.__revealObserver?.disconnect();
        delete el.__revealObserver;
    },
};

export function registerMotion(app: App): void {
    app.directive('reveal', reveal);
}

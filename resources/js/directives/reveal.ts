import type { Directive } from 'vue';

const observerMap = new WeakMap<HTMLElement, IntersectionObserver>();

function prefersReducedMotion(): boolean {
    return typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export const vReveal: Directive<HTMLElement, number | undefined> = {
    mounted(el, binding) {
        const delayMs = binding.value ?? 0;

        if (prefersReducedMotion() || typeof IntersectionObserver === 'undefined') {
            el.classList.add('is-revealed');
            return;
        }

        el.style.setProperty('--reveal-delay', `${delayMs}ms`);

        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.92) {
            requestAnimationFrame(() => {
                el.classList.add('is-revealed');
            });
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        el.classList.add('is-revealed');
                        observer.unobserve(el);
                        observer.disconnect();
                        observerMap.delete(el);
                    }
                }
            },
            { threshold: 0.12, rootMargin: '0px 0px -36px 0px' },
        );

        observer.observe(el);
        observerMap.set(el, observer);
    },
    unmounted(el) {
        const observer = observerMap.get(el);
        if (observer) {
            observer.disconnect();
            observerMap.delete(el);
        }
    },
};

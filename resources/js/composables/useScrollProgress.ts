import { onMounted, onUnmounted, ref } from 'vue';

export function useScrollProgress() {
    const progress = ref(0);
    let rafId: number | null = null;

    function compute(): void {
        rafId = null;
        if (typeof window === 'undefined' || typeof document === 'undefined') {
            return;
        }

        const scrollTop = window.scrollY || document.documentElement.scrollTop;
        const scrollable = document.documentElement.scrollHeight - window.innerHeight;
        progress.value = scrollable > 0 ? Math.min(1, Math.max(0, scrollTop / scrollable)) : 0;
    }

    function onScroll(): void {
        if (rafId === null) {
            rafId = requestAnimationFrame(compute);
        }
    }

    onMounted(() => {
        compute();
        window.addEventListener('scroll', onScroll, { passive: true });
        window.addEventListener('resize', onScroll, { passive: true });
    });

    onUnmounted(() => {
        if (rafId !== null) {
            cancelAnimationFrame(rafId);
            rafId = null;
        }
        if (typeof window !== 'undefined') {
            window.removeEventListener('scroll', onScroll);
            window.removeEventListener('resize', onScroll);
        }
    });

    return {
        progress,
    };
}

<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        text: string;
        as?: 'h1' | 'h2' | 'h3' | 'p' | 'span';
        baseDelay?: number;
        wordDelay?: number;
    }>(),
    {
        as: 'p',
        baseDelay: 0,
        wordDelay: 28,
    },
);

const rootRef = ref<HTMLElement | null>(null);
const revealed = ref(false);
let observer: IntersectionObserver | null = null;

const words = computed(() => props.text.split(/\s+/).filter(Boolean));

onMounted(() => {
    const el = rootRef.value;
    if (!el || typeof window === 'undefined') {
        revealed.value = true;
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || typeof IntersectionObserver === 'undefined') {
        revealed.value = true;
        return;
    }

    if (el.getBoundingClientRect().top < window.innerHeight * 0.92) {
        requestAnimationFrame(() => {
            revealed.value = true;
        });
        return;
    }

    observer = new IntersectionObserver(
        (entries) => {
            if (entries[0]?.isIntersecting) {
                revealed.value = true;
                observer?.disconnect();
                observer = null;
            }
        },
        { threshold: 0.15, rootMargin: '0px 0px -30px 0px' },
    );

    observer.observe(el);
});

onBeforeUnmount(() => {
    observer?.disconnect();
    observer = null;
});
</script>

<template>
    <component :is="as" ref="rootRef" :aria-label="text">
        <template v-for="(word, idx) in words" :key="`${idx}-${word}`">
            <span class="inline-block overflow-hidden align-bottom" aria-hidden="true">
                <span
                    class="inline-block transition-all duration-500 ease-out"
                    :class="revealed ? 'translate-y-0 opacity-100' : 'translate-y-[108%] opacity-0'"
                    :style="{ transitionDelay: `${baseDelay + idx * wordDelay}ms` }"
                >
                    {{ word }}
                </span>
            </span>
            <span v-if="idx < words.length - 1" aria-hidden="true">{{ ' ' }}</span>
        </template>
    </component>
</template>

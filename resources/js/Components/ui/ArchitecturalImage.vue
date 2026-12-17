<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue';

withDefaults(
    defineProps<{
        src: string;
        alt: string;
        captionLeft?: string;
        captionRight?: string;
        imageClass?: string;
        loading?: 'lazy' | 'eager';
    }>(),
    {
        captionLeft: undefined,
        captionRight: undefined,
        imageClass: 'object-cover',
        loading: 'lazy',
    },
);

const figureRef = ref<HTMLElement | null>(null);
const revealed = ref(false);
const touchActive = ref(false);
const tilt = ref({ x: 0, y: 0 });
let observer: IntersectionObserver | null = null;
let allowTilt = false;
let allowScrollParallax = false;
let scrollRafId: number | null = null;

const shutterTiles = Array.from({ length: 9 }, (_, idx) => {
    const col = idx % 3;
    const row = Math.floor(idx / 3);
    return {
        id: idx,
        delayMs: (col + row) * 48,
    };
});

function handlePointerMove(event: PointerEvent): void {
    if (!figureRef.value) {
        return;
    }

    if (event.pointerType === 'touch') {
        if (!touchActive.value) {
            return;
        }
        const rect = figureRef.value.getBoundingClientRect();
        const nx = ((event.clientX - rect.left) / rect.width) * 2 - 1;
        const ny = ((event.clientY - rect.top) / rect.height) * 2 - 1;
        tilt.value = {
            x: Number((-ny * 2.2).toFixed(2)),
            y: Number((nx * 2.2).toFixed(2)),
        };
        return;
    }

    if (!allowTilt) {
        return;
    }

    const rect = figureRef.value.getBoundingClientRect();
    const nx = ((event.clientX - rect.left) / rect.width) * 2 - 1;
    const ny = ((event.clientY - rect.top) / rect.height) * 2 - 1;

    tilt.value = {
        x: Number((-ny * 2.8).toFixed(2)),
        y: Number((nx * 2.8).toFixed(2)),
    };
}

function handlePointerDown(event: PointerEvent): void {
    if (event.pointerType === 'touch' && allowScrollParallax) {
        touchActive.value = true;
    }
}

function handlePointerLeave(): void {
    touchActive.value = false;
    tilt.value = { x: 0, y: 0 };
}

function updateScrollTilt(): void {
    scrollRafId = null;
    if (!allowScrollParallax || touchActive.value || !figureRef.value || typeof window === 'undefined') {
        return;
    }

    const rect = figureRef.value.getBoundingClientRect();
    const vh = window.innerHeight || 800;
    const centerRatio = ((rect.top + rect.height * 0.5) / vh) * 2 - 1;
    const clamped = Math.max(-1, Math.min(1, centerRatio));

    tilt.value = {
        x: Number((clamped * 2.1).toFixed(2)),
        y: 0,
    };
}

function handleScroll(): void {
    if (scrollRafId === null) {
        scrollRafId = requestAnimationFrame(updateScrollTilt);
    }
}

onMounted(() => {
    const el = figureRef.value;
    if (!el || typeof window === 'undefined') {
        revealed.value = true;
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    allowTilt = !reducedMotion && finePointer;
    allowScrollParallax = !reducedMotion && !finePointer;

    if (allowScrollParallax) {
        window.addEventListener('scroll', handleScroll, { passive: true });
        updateScrollTilt();
    }

    if (reducedMotion || typeof IntersectionObserver === 'undefined') {
        revealed.value = true;
        return;
    }

    if (el.getBoundingClientRect().top < window.innerHeight * 0.94) {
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
        { threshold: 0.16 },
    );

    observer.observe(el);
});

onBeforeUnmount(() => {
    observer?.disconnect();
    observer = null;
    if (scrollRafId !== null) {
        cancelAnimationFrame(scrollRafId);
        scrollRafId = null;
    }
    if (typeof window !== 'undefined' && allowScrollParallax) {
        window.removeEventListener('scroll', handleScroll);
    }
});
</script>

<template>
    <figure
        ref="figureRef"
        data-cursor="view"
        class="group space-y-2.5"
        @pointerdown="handlePointerDown"
        @pointermove="handlePointerMove"
        @pointerup="handlePointerLeave"
        @pointercancel="handlePointerLeave"
        @pointerleave="handlePointerLeave"
    >
        <div
            class="relative aspect-square overflow-hidden border border-hairline bg-surface transition-transform duration-300 ease-out"
            :style="{
                transform: `perspective(800px) rotateX(${tilt.x}deg) rotateY(${tilt.y}deg)`,
            }"
        >
            <img
                :src="src"
                :alt="alt"
                :loading="loading"
                class="h-full w-full transition-transform duration-700 ease-out"
                :class="[
                    imageClass,
                    revealed
                        ? touchActive
                            ? 'scale-[1.025]'
                            : 'scale-100 group-hover:scale-[1.03]'
                        : 'scale-105',
                ]"
            >

            <!-- Staggered 3x3 Architectural Shutter Tile Reveal -->
            <div
                class="pointer-events-none absolute inset-0 grid grid-cols-3 grid-rows-3"
                aria-hidden="true"
            >
                <div
                    v-for="tile in shutterTiles"
                    :key="tile.id"
                    class="border-r border-b border-hairline/30 bg-surface transition-all duration-500 ease-out"
                    :class="revealed ? 'scale-95 opacity-0' : 'scale-100 opacity-100'"
                    :style="{ transitionDelay: `${tile.delayMs}ms` }"
                />
            </div>

            <!-- Fine corner registration marks -->
            <span
                class="pointer-events-none absolute top-2 left-2 h-2 w-2 border-t border-l border-canvas/60 opacity-65 transition-opacity duration-300 lg:opacity-0 lg:group-hover:opacity-100"
                aria-hidden="true"
            />
            <span
                class="pointer-events-none absolute right-2 bottom-2 h-2 w-2 border-r border-b border-canvas/60 opacity-65 transition-opacity duration-300 lg:opacity-0 lg:group-hover:opacity-100"
                aria-hidden="true"
            />
        </div>

        <figcaption
            v-if="captionLeft || captionRight"
            class="flex items-center justify-between gap-2 font-mono text-[10px] uppercase tracking-[0.14em] text-ink-muted"
        >
            <span class="truncate">{{ captionLeft }}</span>
            <span v-if="captionRight" class="shrink-0">{{ captionRight }}</span>
        </figcaption>
    </figure>
</template>

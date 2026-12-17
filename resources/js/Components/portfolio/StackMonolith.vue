<script setup lang="ts">
import { computed, defineAsyncComponent, onMounted, onUnmounted, ref } from 'vue';
import StackMonolithSvg from '@/Components/portfolio/StackMonolithSvg.vue';
import { handlePointerGlow } from '@/composables/usePointerGlow';
import { STACK_LAYERS, type StackLayerId } from '@/data/stackLayers';

const props = withDefaults(
    defineProps<{
        activeLayer: StackLayerId;
    }>(),
    {},
);

const emit = defineEmits<{
    selectLayer: [id: StackLayerId];
}>();

const AsyncWebGL = defineAsyncComponent(
    () => import('@/Components/portfolio/StackMonolithWebGL.vue'),
);

const stageRef = ref<HTMLElement | null>(null);
const shouldLoadWebGL = ref(false);
const webglReady = ref(false);
const webglFailed = ref(false);
const explodedManual = ref(false);
const scrollProgress = ref(0);
const gridRevealed = ref(false);

const TILE_COLS = 6;
const TILE_ROWS = 4;
const blueprintTiles = Array.from({ length: TILE_COLS * TILE_ROWS }, (_, idx) => {
    const col = idx % TILE_COLS;
    const row = Math.floor(idx / TILE_COLS);
    return {
        id: idx,
        delayMs: (col + row) * 26,
    };
});

const activeInfo = computed(
    () => STACK_LAYERS.find((layer) => layer.id === props.activeLayer) ?? STACK_LAYERS[0],
);

function detectWebGLSupport(): boolean {
    if (typeof window === 'undefined') {
        return false;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return false;
    }

    try {
        const canvas = document.createElement('canvas');
        return Boolean(
            canvas.getContext('webgl2', { failIfMajorPerformanceCaveat: true }) ||
                canvas.getContext('webgl', { failIfMajorPerformanceCaveat: true }),
        );
    } catch {
        return false;
    }
}

function handleScroll(): void {
    const el = stageRef.value;
    if (!el || typeof window === 'undefined') {
        return;
    }

    const rect = el.getBoundingClientRect();
    const scrolledPast = Math.max(0, 120 - rect.top);
    scrollProgress.value = Math.min(1, scrolledPast / 260);
}

function handleTabKeydown(event: KeyboardEvent, currentIdx: number): void {
    if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') {
        return;
    }

    event.preventDefault();
    const step = event.key === 'ArrowRight' ? 1 : -1;
    const nextIdx = (currentIdx + step + STACK_LAYERS.length) % STACK_LAYERS.length;
    emit('selectLayer', STACK_LAYERS[nextIdx].id);

    const tabs = (event.currentTarget as HTMLElement | null)?.parentElement?.querySelectorAll<HTMLElement>('[role="tab"]');
    tabs?.[nextIdx]?.focus();
}

onMounted(() => {
    shouldLoadWebGL.value = detectWebGLSupport();
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();
    requestAnimationFrame(() => {
        gridRevealed.value = true;
    });
});

onUnmounted(() => {
    if (typeof window !== 'undefined') {
        window.removeEventListener('scroll', handleScroll);
    }
});
</script>

<template>
    <div ref="stageRef" class="space-y-4">
        <div
            data-cursor="drag"
            class="pointer-spotlight relative h-[285px] w-full overflow-hidden border border-hairline bg-surface/50 sm:h-[320px] lg:h-[380px]"
            @pointerdown="handlePointerGlow"
            @pointermove="handlePointerGlow"
        >
            <!-- Architectural corner registration ticks -->
            <span class="pointer-events-none absolute top-2.5 left-2.5 z-10 h-2.5 w-2.5 border-t border-l border-hairline-strong" aria-hidden="true" />
            <span class="pointer-events-none absolute top-2.5 right-2.5 z-10 h-2.5 w-2.5 border-t border-r border-hairline-strong" aria-hidden="true" />
            <span class="pointer-events-none absolute bottom-2.5 left-2.5 z-10 h-2.5 w-2.5 border-b border-l border-hairline-strong" aria-hidden="true" />
            <span class="pointer-events-none absolute bottom-2.5 right-2.5 z-10 h-2.5 w-2.5 border-b border-r border-hairline-strong" aria-hidden="true" />

            <!-- Staggered Blueprint Tile Reveal Grid -->
            <div
                class="pointer-events-none absolute inset-0 grid grid-cols-6 grid-rows-4"
                aria-hidden="true"
            >
                <div
                    v-for="tile in blueprintTiles"
                    :key="tile.id"
                    class="border-r border-b border-hairline/40 transition-all duration-500 ease-out last:border-r-0"
                    :class="gridRevealed ? 'bg-transparent opacity-100 scale-100' : 'bg-surface-overlay/70 opacity-0 scale-95'"
                    :style="{ transitionDelay: `${tile.delayMs}ms` }"
                />
            </div>

            <!-- Top-left technical coordinate & explode toggle -->
            <div class="absolute top-3 left-4 right-4 z-10 flex items-center justify-between gap-2">
                <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-ink-muted">
                    Monolith · {{ webglReady && !webglFailed ? 'Spatial 3D' : 'Isometric' }}
                </span>

                <button
                    type="button"
                    :aria-pressed="explodedManual"
                    class="inline-flex min-h-9 items-center gap-1.5 border border-hairline bg-canvas/85 px-3 font-mono text-[10px] uppercase tracking-wider text-ink-muted backdrop-blur-sm transition-colors hover:border-signal hover:text-ink active:scale-95 lg:min-h-0 lg:h-7 lg:px-2.5"
                    @click="explodedManual = !explodedManual"
                >
                    <span
                        class="h-1.5 w-1.5 rounded-full transition-colors"
                        :class="explodedManual ? 'bg-signal' : 'bg-ink-muted/50'"
                        aria-hidden="true"
                    />
                    <span>{{ explodedManual ? 'Collapse' : 'Explode' }}</span>
                </button>
            </div>

            <!-- Mobile / Tablet Touch Gesture Hint -->
            <div class="pointer-events-none absolute right-4 bottom-2.5 left-4 z-10 flex items-center justify-between font-mono text-[9px] uppercase tracking-[0.14em] text-ink-muted/75 lg:hidden">
                <span>Swipe to orbit</span>
                <span>Tap stratum</span>
            </div>

            <!-- Progressive-enhancement Isometric SVG (always mounted until WebGL fades in) -->
            <div
                class="absolute inset-0 flex items-center justify-center p-6 pt-10 transition-opacity duration-500"
                :class="webglReady && !webglFailed ? 'pointer-events-none opacity-0' : 'opacity-100'"
            >
                <StackMonolithSvg
                    :active-layer="activeLayer"
                    :exploded="explodedManual || scrollProgress > 0.35"
                    @select-layer="emit('selectLayer', $event)"
                />
            </div>

            <!-- Asynchronous Three.js WebGL Stage -->
            <div
                v-if="shouldLoadWebGL && !webglFailed"
                class="absolute inset-0 transition-opacity duration-500"
                :class="webglReady ? 'opacity-100' : 'pointer-events-none opacity-0'"
            >
                <AsyncWebGL
                    :active-layer="activeLayer"
                    :exploded="explodedManual"
                    :explode-progress="scrollProgress"
                    @ready="webglReady = true"
                    @failed="webglFailed = true"
                    @select-layer="emit('selectLayer', $event)"
                />
            </div>
        </div>

        <!-- Shared Layer Inspection Controls -->
        <div class="space-y-3 border border-hairline bg-surface/40 p-3.5 sm:p-4">
            <div class="grid grid-cols-3 gap-1.5 sm:gap-2" role="tablist" aria-label="Full-stack architectural layers">
                <button
                    v-for="(layer, idx) in STACK_LAYERS"
                    :key="layer.id"
                    type="button"
                    role="tab"
                    :aria-selected="activeLayer === layer.id"
                    :tabindex="activeLayer === layer.id ? 0 : -1"
                    class="flex min-w-0 flex-col items-start gap-1 border px-2 py-2.5 text-left transition-colors active:scale-[0.98] sm:px-2.5 sm:py-2"
                    :class="
                        activeLayer === layer.id
                            ? 'border-signal bg-canvas text-ink'
                            : 'border-hairline bg-transparent text-ink-muted hover:border-hairline-strong hover:text-ink'
                    "
                    @click="emit('selectLayer', layer.id)"
                    @keydown="handleTabKeydown($event, idx)"
                >
                    <span class="flex items-center gap-1.5 font-mono text-[10px] uppercase tracking-wider">
                        <span
                            class="h-1.5 w-1.5 rounded-full"
                            :class="activeLayer === layer.id ? 'bg-signal' : 'bg-ink-muted/40'"
                            aria-hidden="true"
                        />
                        <span>{{ layer.index }}</span>
                    </span>
                    <span class="w-full truncate font-display text-[11px] font-medium lg:text-sm">
                        {{ layer.name.replace(' Layer', '').replace(' Core', '').replace(' Foundation', '') }}
                    </span>
                </button>
            </div>

            <div class="flex flex-col gap-1.5 border-t border-hairline pt-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="font-display text-sm font-medium text-ink">
                        {{ activeInfo.name }}
                    </span>
                    <span class="font-mono text-[11px] text-accent-ink">
                        {{ activeInfo.technologies.join(' · ') }}
                    </span>
                </div>
                <p class="text-xs leading-relaxed text-ink-muted sm:text-sm">
                    {{ activeInfo.summary }}
                </p>
            </div>
        </div>
    </div>
</template>

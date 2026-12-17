<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';

type CursorMode = 'default' | 'interactive' | 'drag' | 'view' | 'copy';

interface TouchPulse {
    id: number;
    x: number;
    y: number;
    mode: CursorMode;
}

const enabled = ref(false);
const touchEnabled = ref(false);
const visible = ref(false);
const pressed = ref(false);
const mode = ref<CursorMode>('default');
const pos = ref({ x: -120, y: -120 });
const touchPulses = ref<TouchPulse[]>([]);

const target = { x: -120, y: -120 };
const current = { x: -120, y: -120 };
let rafId: number | null = null;
let pulseCounter = 0;
const pulseTimers: number[] = [];

function tick(): void {
    const dx = target.x - current.x;
    const dy = target.y - current.y;

    current.x += dx * 0.2;
    current.y += dy * 0.2;
    pos.value = { x: current.x, y: current.y };

    if (Math.abs(dx) > 0.25 || Math.abs(dy) > 0.25) {
        rafId = requestAnimationFrame(tick);
    } else {
        current.x = target.x;
        current.y = target.y;
        pos.value = { x: current.x, y: current.y };
        rafId = null;
    }
}

function scheduleTick(): void {
    if (rafId === null) {
        rafId = requestAnimationFrame(tick);
    }
}

function resolveMode(element: HTMLElement | null): CursorMode {
    if (!element) {
        return 'default';
    }

    const custom = element.closest<HTMLElement>('[data-cursor]')?.dataset.cursor;
    if (custom === 'drag' || custom === 'view' || custom === 'copy' || custom === 'interactive') {
        return custom;
    }

    if (element.closest('a, button, [role="button"], [role="tab"], input, textarea')) {
        return 'interactive';
    }

    return 'default';
}

function handlePointerMove(event: PointerEvent): void {
    if (event.pointerType !== 'mouse') {
        visible.value = false;
        return;
    }

    if (!visible.value) {
        current.x = event.clientX;
        current.y = event.clientY;
        visible.value = true;
    }

    target.x = event.clientX;
    target.y = event.clientY;
    mode.value = resolveMode(event.target as HTMLElement | null);

    scheduleTick();
}

function handlePointerDown(event: PointerEvent): void {
    if (event.pointerType === 'touch') {
        if (!touchEnabled.value) {
            return;
        }
        const id = ++pulseCounter;
        const tapMode = resolveMode(event.target as HTMLElement | null);
        touchPulses.value = [
            ...touchPulses.value.slice(-2),
            { id, x: event.clientX, y: event.clientY, mode: tapMode },
        ];
        const timer = window.setTimeout(() => {
            touchPulses.value = touchPulses.value.filter((item) => item.id !== id);
        }, 480);
        pulseTimers.push(timer);
        return;
    }

    pressed.value = true;
}

function handlePointerUp(): void {
    pressed.value = false;
}

function handlePointerLeave(): void {
    visible.value = false;
    pressed.value = false;
}

onMounted(() => {
    if (typeof window === 'undefined') {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion) {
        return;
    }

    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    if (finePointer) {
        enabled.value = true;
        window.addEventListener('pointermove', handlePointerMove, { passive: true });
        window.addEventListener('pointerdown', handlePointerDown, { passive: true });
        window.addEventListener('pointerup', handlePointerUp, { passive: true });
        document.addEventListener('mouseleave', handlePointerLeave);
        return;
    }

    touchEnabled.value = true;
    window.addEventListener('pointerdown', handlePointerDown, { passive: true });
});

onUnmounted(() => {
    if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
    }
    for (const timer of pulseTimers) {
        window.clearTimeout(timer);
    }
    if (typeof window !== 'undefined') {
        window.removeEventListener('pointermove', handlePointerMove);
        window.removeEventListener('pointerdown', handlePointerDown);
        window.removeEventListener('pointerup', handlePointerUp);
        document.removeEventListener('mouseleave', handlePointerLeave);
    }
});
</script>

<template>
    <div
        v-if="enabled"
        aria-hidden="true"
        class="pointer-events-none fixed top-0 left-0 z-50 hidden transition-opacity duration-200 md:block"
        :class="visible ? 'opacity-100' : 'opacity-0'"
        :style="{
            transform: `translate3d(${pos.x}px, ${pos.y}px, 0) translate(-50%, -50%)`,
        }"
    >
        <div
            class="flex items-center justify-center rounded-full border transition-all duration-200 ease-out"
            :class="[
                pressed ? 'scale-90' : 'scale-100',
                mode === 'drag' || mode === 'view' || mode === 'copy'
                    ? 'h-11 min-w-11 border-signal bg-canvas/90 px-2.5 text-ink shadow-sm backdrop-blur-xs'
                    : mode === 'interactive'
                      ? 'h-9 w-9 border-signal/80 bg-signal/10'
                      : 'h-5 w-5 border-ink/25 bg-transparent',
            ]"
        >
            <span
                v-if="mode === 'drag' || mode === 'view' || mode === 'copy'"
                class="font-mono text-[9px] font-medium uppercase tracking-[0.14em] text-ink"
            >
                {{ mode }}
            </span>
        </div>
    </div>

    <!-- Touch-native Blaze Orange architectural tap aura for mobile & tablet -->
    <div v-if="touchEnabled" aria-hidden="true" class="pointer-events-none fixed inset-0 z-50 overflow-hidden">
        <span
            v-for="pulse in touchPulses"
            :key="pulse.id"
            class="touch-signal-pulse absolute rounded-full"
            :class="pulse.mode !== 'default' ? 'h-16 w-16' : 'h-12 w-12'"
            :style="{
                left: `${pulse.x}px`,
                top: `${pulse.y}px`,
            }"
        />
    </div>
</template>

<style scoped>
@keyframes touch-aura-bloom {
    0% {
        opacity: 0.9;
        transform: translate(-50%, -50%) scale(0.42);
    }
    100% {
        opacity: 0;
        transform: translate(-50%, -50%) scale(1.45);
    }
}

.touch-signal-pulse {
    border: 1px solid rgba(240, 90, 40, 0.72);
    background: radial-gradient(circle, rgba(240, 90, 40, 0.24) 0%, rgba(240, 90, 40, 0.06) 55%, transparent 72%);
    animation: touch-aura-bloom 460ms cubic-bezier(0.22, 1, 0.36, 1) forwards;
}
</style>

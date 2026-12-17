<script setup lang="ts">
import { RotateCcw } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import TechGlyph from '@/Components/ui/TechGlyph.vue';
import type { StackLayerId } from '@/data/stackLayers';
import { TECH_NODES, type TechNodeConfig } from '@/data/techNodes';

const props = defineProps<{
    activeLayer: StackLayerId;
}>();

const emit = defineEmits<{
    selectLayer: [id: StackLayerId];
}>();

interface PhysicsBody {
    config: TechNodeConfig;
    x: number;
    y: number;
    vx: number;
    vy: number;
    r: number;
    rotation: number;
    vr: number;
    released: boolean;
    releaseDelayMs: number;
}

const stageRef = ref<HTMLDivElement | null>(null);
const reducedMotion = ref(false);
const hasStarted = ref(false);
const selectedNode = ref<TechNodeConfig | null>(null);
const draggingId = ref<string | null>(null);
const bodies = ref<PhysicsBody[]>([]);

let stageSize = { width: 640, height: 290 };
let rafId: number | null = null;
let intersectionObserver: IntersectionObserver | null = null;
let resizeObserver: ResizeObserver | null = null;
let isInView = false;
let lastFrameTime = 0;
let startTimestamp = 0;
let settledFrames = 0;

let dragPointerStart = { x: 0, y: 0, time: 0 };
let dragLastPos = { x: 0, y: 0, time: 0 };
let dragMoved = 0;

const FLOOR_PAD = 12;
const WALL_PAD = 12;

const activeReadout = computed(() => {
    if (selectedNode.value) {
        return `${selectedNode.value.name} · ${selectedNode.value.tierLabel}`;
    }

    const layerNames: Record<StackLayerId, string> = {
        interface: 'Interface Layer · Vue.js, JavaScript, HTML, CSS',
        application: 'Application Core · Laravel, PHP',
        persistence: 'Persistence Foundation · MySQL',
    };

    return layerNames[props.activeLayer];
});

function nodeRadius(): number {
    if (stageSize.width < 420) {
        return 27;
    }

    if (stageSize.width < 560) {
        return 31;
    }

    return 38;
}

function initBodies(): void {
    const r = nodeRadius();
    const usableW = Math.max(stageSize.width - WALL_PAD * 2 - r * 2, 80);

    bodies.value = TECH_NODES.map((config, idx) => {
        const colFraction = (idx + 0.5) / TECH_NODES.length;
        const jitterX = ((idx % 2 === 0 ? 1 : -1) * 10);
        const x = Math.min(
            stageSize.width - WALL_PAD - r,
            Math.max(WALL_PAD + r, WALL_PAD + r + usableW * colFraction + jitterX),
        );

        return {
            config,
            x,
            y: -r - 18 - (idx % 3) * 20,
            vx: (idx % 2 === 0 ? 1 : -1) * (18 + (idx % 3) * 12),
            vy: 30 + idx * 14,
            r,
            rotation: (idx % 2 === 0 ? -1 : 1) * 6,
            vr: (idx % 2 === 0 ? 1 : -1) * 18,
            released: false,
            releaseDelayMs: idx * 75,
        };
    });
}

function wakeSimulation(): void {
    settledFrames = 0;
    if (rafId === null && isInView && hasStarted.value && !reducedMotion.value) {
        lastFrameTime = performance.now();
        rafId = requestAnimationFrame(stepPhysics);
    }
}

function replayDrop(): void {
    if (reducedMotion.value) {
        return;
    }

    hasStarted.value = true;
    startTimestamp = performance.now();
    initBodies();
    wakeSimulation();
}

function triggerLayerImpulse(layerId: StackLayerId): void {
    if (reducedMotion.value || !hasStarted.value) {
        return;
    }

    for (const body of bodies.value) {
        if (body.config.category === layerId && body.released) {
            body.vy = Math.min(body.vy, -240 - Math.random() * 90);
            body.vx += (Math.random() - 0.5) * 90;
        }
    }
    wakeSimulation();
}

function stepPhysics(now: number): void {
    if (!isInView || reducedMotion.value) {
        rafId = null;
        return;
    }

    const dt = Math.min(0.032, Math.max(0.004, (now - lastFrameTime) / 1000));
    lastFrameTime = now;

    const elapsedSinceDrop = now - startTimestamp;
    const width = stageSize.width;
    const height = stageSize.height;
    const list = bodies.value;

    for (const body of list) {
        if (!body.released) {
            if (elapsedSinceDrop >= body.releaseDelayMs) {
                body.released = true;
            } else {
                continue;
            }
        }

        if (draggingId.value === body.config.id) {
            continue;
        }

        body.vy += 1380 * dt;
        body.vx *= 0.992;
        body.vy *= 0.996;

        body.x += body.vx * dt;
        body.y += body.vy * dt;

        body.rotation = Math.max(-14, Math.min(14, body.vx * 0.035));

        if (body.x - body.r < WALL_PAD) {
            body.x = WALL_PAD + body.r;
            body.vx = Math.abs(body.vx) * 0.58;
        } else if (body.x + body.r > width - WALL_PAD) {
            body.x = width - WALL_PAD - body.r;
            body.vx = -Math.abs(body.vx) * 0.58;
        }

        if (body.y + body.r > height - FLOOR_PAD) {
            body.y = height - FLOOR_PAD - body.r;
            if (Math.abs(body.vy) > 55) {
                body.vy = -body.vy * 0.5;
            } else {
                body.vy = 0;
            }
            body.vx *= 0.85;
        }

        if (body.y - body.r < WALL_PAD && body.vy < 0) {
            body.y = WALL_PAD + body.r;
            body.vy = -body.vy * 0.45;
        }
    }

    // Circle-circle collision separation & bounce
    for (let iter = 0; iter < 3; iter++) {
        for (let i = 0; i < list.length; i++) {
            const a = list[i];
            if (!a.released) {
                continue;
            }

            for (let j = i + 1; j < list.length; j++) {
                const b = list[j];
                if (!b.released) {
                    continue;
                }

                const dx = b.x - a.x;
                const dy = b.y - a.y;
                const distSq = dx * dx + dy * dy;
                const minDist = a.r + b.r + 4;

                if (distSq > 0.0001 && distSq < minDist * minDist) {
                    const dist = Math.sqrt(distSq);
                    const nx = dx / dist;
                    const ny = dy / dist;
                    const overlap = minDist - dist;

                    const aPinned = draggingId.value === a.config.id;
                    const bPinned = draggingId.value === b.config.id;

                    if (!aPinned && !bPinned) {
                        a.x -= nx * overlap * 0.5;
                        a.y -= ny * overlap * 0.5;
                        b.x += nx * overlap * 0.5;
                        b.y += ny * overlap * 0.5;
                    } else if (aPinned && !bPinned) {
                        b.x += nx * overlap;
                        b.y += ny * overlap;
                    } else if (!aPinned && bPinned) {
                        a.x -= nx * overlap;
                        a.y -= ny * overlap;
                    }

                    if (iter === 0) {
                        const rvx = b.vx - a.vx;
                        const rvy = b.vy - a.vy;
                        const velAlongNormal = rvx * nx + rvy * ny;

                        if (velAlongNormal < 0) {
                            const restitution = 0.46;
                            const impulse = -(1 + restitution) * velAlongNormal * 0.5;
                            if (!aPinned) {
                                a.vx -= impulse * nx;
                                a.vy -= impulse * ny;
                            }
                            if (!bPinned) {
                                b.vx += impulse * nx;
                                b.vy += impulse * ny;
                            }
                        }
                    }
                }
            }
        }
    }

    let maxSpeed = 0;
    let allReleased = true;

    for (const body of list) {
        if (!body.released) {
            allReleased = false;
            continue;
        }
        const speed = Math.hypot(body.vx, body.vy);
        if (speed > maxSpeed) {
            maxSpeed = speed;
        }
    }

    if (allReleased && draggingId.value === null && maxSpeed < 5) {
        settledFrames++;
    } else {
        settledFrames = 0;
    }

    if (settledFrames > 24) {
        for (const body of list) {
            body.vx = 0;
            body.vy = 0;
            body.rotation = 0;
        }
        rafId = null;
        return;
    }

    rafId = requestAnimationFrame(stepPhysics);
}

function handleNodePointerDown(event: PointerEvent, body: PhysicsBody): void {
    if (reducedMotion.value) {
        return;
    }

    const target = event.currentTarget as HTMLElement | null;
    target?.setPointerCapture?.(event.pointerId);

    draggingId.value = body.config.id;
    selectedNode.value = body.config;
    dragMoved = 0;

    const now = performance.now();
    dragPointerStart = { x: event.clientX, y: event.clientY, time: now };
    dragLastPos = { x: event.clientX, y: event.clientY, time: now };
    body.vx = 0;
    body.vy = 0;
    wakeSimulation();
}

function handleStagePointerMove(event: PointerEvent): void {
    if (!draggingId.value || !stageRef.value) {
        return;
    }

    const body = bodies.value.find((b) => b.config.id === draggingId.value);
    if (!body) {
        return;
    }

    const dx = event.clientX - dragLastPos.x;
    const dy = event.clientY - dragLastPos.y;
    dragMoved += Math.abs(dx) + Math.abs(dy);

    const rect = stageRef.value.getBoundingClientRect();
    const localX = event.clientX - rect.left;
    const localY = event.clientY - rect.top;

    body.x = Math.min(stageSize.width - WALL_PAD - body.r, Math.max(WALL_PAD + body.r, localX));
    body.y = Math.min(stageSize.height - FLOOR_PAD - body.r, Math.max(WALL_PAD + body.r, localY));

    const now = performance.now();
    const dt = Math.max(8, now - dragLastPos.time) / 1000;
    body.vx = Math.max(-750, Math.min(750, dx / dt));
    body.vy = Math.max(-750, Math.min(750, dy / dt));

    dragLastPos = { x: event.clientX, y: event.clientY, time: now };
}

function handleStagePointerUp(): void {
    if (!draggingId.value) {
        return;
    }

    const activeBody = bodies.value.find((b) => b.config.id === draggingId.value);
    const wasTap = dragMoved < 8;
    draggingId.value = null;

    if (wasTap && activeBody) {
        selectTechnology(activeBody.config);
        activeBody.vy = -210;
    }

    wakeSimulation();
}

function selectTechnology(config: TechNodeConfig): void {
    selectedNode.value = config;
    if (config.category !== 'additional') {
        emit('selectLayer', config.category);
    }
}

function isHighlighted(config: TechNodeConfig): boolean {
    if (selectedNode.value) {
        return selectedNode.value.id === config.id;
    }

    return config.category === props.activeLayer;
}

onMounted(() => {
    if (typeof window === 'undefined') {
        return;
    }

    reducedMotion.value = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const el = stageRef.value;
    if (!el) {
        return;
    }

    stageSize = {
        width: Math.max(el.clientWidth, 280),
        height: Math.max(el.clientHeight, 260),
    };

    initBodies();

    resizeObserver = new ResizeObserver((entries) => {
        const entry = entries[0];
        if (!entry) {
            return;
        }
        stageSize = {
            width: Math.max(Math.round(entry.contentRect.width), 280),
            height: Math.max(Math.round(entry.contentRect.height), 260),
        };
        const r = nodeRadius();
        for (const body of bodies.value) {
            body.r = r;
            body.x = Math.min(stageSize.width - WALL_PAD - r, Math.max(WALL_PAD + r, body.x));
            body.y = Math.min(stageSize.height - FLOOR_PAD - r, body.y);
        }
        wakeSimulation();
    });
    resizeObserver.observe(el);

    intersectionObserver = new IntersectionObserver(
        (entries) => {
            isInView = entries[0]?.isIntersecting ?? false;
            if (isInView && !hasStarted.value && !reducedMotion.value) {
                hasStarted.value = true;
                startTimestamp = performance.now();
                wakeSimulation();
            } else if (isInView && hasStarted.value) {
                wakeSimulation();
            } else if (!isInView && rafId !== null) {
                cancelAnimationFrame(rafId);
                rafId = null;
            }
        },
        { threshold: 0.2 },
    );
    intersectionObserver.observe(el);
});

watch(
    () => props.activeLayer,
    (layer) => {
        if (selectedNode.value && selectedNode.value.category !== layer) {
            selectedNode.value = null;
        }
        triggerLayerImpulse(layer);
    },
);

onBeforeUnmount(() => {
    if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
    }
    intersectionObserver?.disconnect();
    resizeObserver?.disconnect();
});
</script>

<template>
    <div class="border border-hairline bg-canvas">
        <div class="flex items-center justify-between gap-2 border-b border-hairline px-3.5 py-2.5 sm:px-4">
            <div class="flex min-w-0 flex-1 items-center gap-2 font-mono text-[11px] text-ink-muted">
                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-signal" aria-hidden="true" />
                <span class="truncate">{{ activeReadout }}</span>
            </div>

            <button
                v-if="!reducedMotion"
                type="button"
                aria-label="Reset technology layout"
                class="inline-flex min-h-9 shrink-0 items-center gap-1.5 border border-hairline bg-surface/60 px-3 font-mono text-[10px] uppercase tracking-wider text-ink-muted transition-colors hover:border-signal hover:text-ink active:scale-95 lg:min-h-0 lg:h-7 lg:px-2.5"
                @click="replayDrop"
            >
                <RotateCcw class="h-3 w-3" aria-hidden="true" />
                <span>Reset</span>
            </button>
        </div>

        <!-- Reduced-Motion Accessible Fallback Grid -->
        <div v-if="reducedMotion" class="grid grid-cols-2 gap-3 p-5 sm:grid-cols-4">
            <button
                v-for="node in TECH_NODES"
                :key="node.id"
                type="button"
                class="flex items-center gap-2.5 border px-3 py-3 text-left transition-colors"
                :class="[
                    node.isAdditional ? 'border-dashed' : '',
                    isHighlighted(node)
                        ? 'border-signal bg-surface text-ink'
                        : 'border-hairline bg-canvas text-ink-muted hover:border-hairline-strong hover:text-ink',
                ]"
                @click="selectTechnology(node)"
            >
                <TechGlyph :id="node.id" class="text-signal" />
                <div class="min-w-0">
                    <span class="block truncate font-display text-sm font-medium text-ink">{{ node.name }}</span>
                    <span class="block font-mono text-[10px] uppercase tracking-wider text-ink-muted">
                        {{ node.isAdditional ? 'Additional' : 'Core' }}
                    </span>
                </div>
            </button>
        </div>

        <!-- Interactive Physics Gravity Stage -->
        <div
            v-else
            ref="stageRef"
            class="relative h-[295px] w-full select-none overflow-hidden touch-pan-y sm:h-[300px]"
            style="
                background-image:
                    linear-gradient(to right, var(--border-hairline) 1px, transparent 1px),
                    linear-gradient(to bottom, var(--border-hairline) 1px, transparent 1px);
                background-size: 48px 48px;
            "
            @pointermove="handleStagePointerMove"
            @pointerup="handleStagePointerUp"
            @pointercancel="handleStagePointerUp"
            @pointerleave="handleStagePointerUp"
        >
            <span class="pointer-events-none absolute top-2.5 left-2.5 h-2 w-2 border-t border-l border-hairline-strong" aria-hidden="true" />
            <span class="pointer-events-none absolute top-2.5 right-2.5 h-2 w-2 border-t border-r border-hairline-strong" aria-hidden="true" />

            <button
                v-for="body in bodies"
                :key="body.config.id"
                type="button"
                data-cursor="drag"
                :aria-label="`${body.config.name} (${body.config.tierLabel}) — drag or click to inspect`"
                class="absolute top-0 left-0 flex touch-none flex-col items-center justify-center rounded-full border shadow-sm transition-colors duration-200 focus-visible:z-20"
                :class="[
                    body.config.isAdditional ? 'border-dashed' : '',
                    draggingId === body.config.id ? 'z-20 cursor-grabbing shadow-md' : 'cursor-grab',
                    isHighlighted(body.config)
                        ? 'border-signal bg-surface text-ink'
                        : 'border-hairline-strong bg-canvas/95 text-ink-muted hover:border-signal hover:text-ink',
                ]"
                :style="{
                    width: `${body.r * 2}px`,
                    height: `${body.r * 2}px`,
                    transform: `translate3d(${body.x - body.r}px, ${body.y - body.r}px, 0) rotate(${body.rotation}deg)`,
                }"
                @pointerdown="handleNodePointerDown($event, body)"
                @keydown.enter.prevent="selectTechnology(body.config)"
                @keydown.space.prevent="selectTechnology(body.config)"
            >
                <TechGlyph
                    :id="body.config.id"
                    :class="isHighlighted(body.config) ? 'text-signal' : 'text-ink'"
                />
                <span class="mt-0.5 font-mono text-[10px] font-medium tracking-tight text-ink sm:text-[11px]">
                    {{ body.config.name }}
                </span>
            </button>

            <div class="pointer-events-none absolute inset-x-4 bottom-2.5 flex items-center justify-between font-mono text-[10px] uppercase tracking-[0.14em] text-ink-muted/80">
                <span>Core Stack · 7</span>
                <span class="lg:hidden">Tap or flick</span>
                <span>Additional · 1</span>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { StackLayerId } from '@/data/stackLayers';

const props = withDefaults(
    defineProps<{
        activeLayer: StackLayerId;
        exploded?: boolean;
    }>(),
    {
        exploded: false,
    },
);

const emit = defineEmits<{
    selectLayer: [id: StackLayerId];
}>();

const offsets = computed(() => {
    const spread = props.exploded ? 18 : 0;
    return {
        interface: -spread,
        application: 0,
        persistence: spread,
    };
});

function layerStroke(id: StackLayerId): string {
    return props.activeLayer === id ? 'var(--accent-signal)' : 'currentColor';
}

function layerOpacity(id: StackLayerId): number {
    return props.activeLayer === id ? 1 : 0.42;
}
</script>

<template>
    <svg
        viewBox="0 0 360 320"
        class="h-full w-full select-none text-ink"
        role="img"
        aria-label="Isometric architectural diagram of the three full-stack strata: Interface, Application, and Persistence"
    >
        <!-- Subtle vertical alignment spine -->
        <line
            x1="180"
            y1="38"
            x2="180"
            y2="282"
            stroke="currentColor"
            stroke-opacity="0.16"
            stroke-dasharray="3 4"
            stroke-width="1"
        />

        <!-- 03 Persistence Foundation (Bottom) -->
        <g
            :transform="`translate(0, ${offsets.persistence})`"
            class="cursor-pointer transition-transform duration-500 ease-out"
            role="button"
            tabindex="0"
            aria-label="Inspect Persistence Foundation: MySQL"
            @click="emit('selectLayer', 'persistence')"
            @keydown.enter.prevent="emit('selectLayer', 'persistence')"
            @keydown.space.prevent="emit('selectLayer', 'persistence')"
        >
            <!-- Top face -->
            <polygon
                points="180,174 282,216 180,258 78,216"
                fill="var(--surface-overlay)"
                fill-opacity="0.92"
                :stroke="layerStroke('persistence')"
                :stroke-opacity="layerOpacity('persistence')"
                :stroke-width="activeLayer === 'persistence' ? 1.75 : 1"
            />
            <!-- Left face -->
            <polygon
                points="78,216 180,258 180,280 78,238"
                fill="var(--surface-elevated)"
                fill-opacity="0.95"
                :stroke="layerStroke('persistence')"
                :stroke-opacity="layerOpacity('persistence')"
                :stroke-width="activeLayer === 'persistence' ? 1.75 : 1"
            />
            <!-- Right face -->
            <polygon
                points="282,216 180,258 180,280 282,238"
                fill="var(--surface-canvas)"
                fill-opacity="0.88"
                :stroke="layerStroke('persistence')"
                :stroke-opacity="layerOpacity('persistence')"
                :stroke-width="activeLayer === 'persistence' ? 1.75 : 1"
            />
            <!-- Internal relational cylinder ticks -->
            <ellipse
                cx="180"
                cy="216"
                rx="24"
                ry="10"
                fill="none"
                :stroke="layerStroke('persistence')"
                :stroke-opacity="activeLayer === 'persistence' ? 0.75 : 0.25"
                stroke-width="1"
            />
        </g>

        <!-- 02 Application Core (Middle) -->
        <g
            :transform="`translate(0, ${offsets.application})`"
            class="cursor-pointer transition-transform duration-500 ease-out"
            role="button"
            tabindex="0"
            aria-label="Inspect Application Core: Laravel and PHP"
            @click="emit('selectLayer', 'application')"
            @keydown.enter.prevent="emit('selectLayer', 'application')"
            @keydown.space.prevent="emit('selectLayer', 'application')"
        >
            <!-- Open frame top -->
            <polygon
                points="180,116 282,158 180,200 78,158"
                fill="var(--surface-elevated)"
                fill-opacity="0.65"
                :stroke="layerStroke('application')"
                :stroke-opacity="layerOpacity('application')"
                :stroke-width="activeLayer === 'application' ? 1.75 : 1"
            />
            <!-- Inner core cut-out -->
            <polygon
                points="180,132 238,158 180,184 122,158"
                fill="none"
                :stroke="layerStroke('application')"
                :stroke-opacity="activeLayer === 'application' ? 0.85 : 0.3"
                stroke-width="1"
            />
            <!-- Left edge -->
            <polygon
                points="78,158 180,200 180,214 78,172"
                fill="var(--surface-overlay)"
                fill-opacity="0.78"
                :stroke="layerStroke('application')"
                :stroke-opacity="layerOpacity('application')"
                :stroke-width="activeLayer === 'application' ? 1.75 : 1"
            />
            <!-- Right edge -->
            <polygon
                points="282,158 180,200 180,214 282,172"
                fill="var(--surface-canvas)"
                fill-opacity="0.72"
                :stroke="layerStroke('application')"
                :stroke-opacity="layerOpacity('application')"
                :stroke-width="activeLayer === 'application' ? 1.75 : 1"
            />
        </g>

        <!-- 01 Interface Layer (Top Translucent) -->
        <g
            :transform="`translate(0, ${offsets.interface})`"
            class="cursor-pointer transition-transform duration-500 ease-out"
            role="button"
            tabindex="0"
            aria-label="Inspect Interface Layer: Vue.js, JavaScript, HTML, CSS"
            @click="emit('selectLayer', 'interface')"
            @keydown.enter.prevent="emit('selectLayer', 'interface')"
            @keydown.space.prevent="emit('selectLayer', 'interface')"
        >
            <polygon
                points="180,58 282,100 180,142 78,100"
                fill="var(--surface-canvas)"
                fill-opacity="0.72"
                :stroke="layerStroke('interface')"
                :stroke-opacity="layerOpacity('interface')"
                :stroke-width="activeLayer === 'interface' ? 1.75 : 1"
            />
            <polygon
                points="78,100 180,142 180,152 78,110"
                fill="var(--surface-elevated)"
                fill-opacity="0.6"
                :stroke="layerStroke('interface')"
                :stroke-opacity="layerOpacity('interface')"
                :stroke-width="activeLayer === 'interface' ? 1.75 : 1"
            />
            <polygon
                points="282,100 180,142 180,152 282,110"
                fill="var(--surface-overlay)"
                fill-opacity="0.55"
                :stroke="layerStroke('interface')"
                :stroke-opacity="layerOpacity('interface')"
                :stroke-width="activeLayer === 'interface' ? 1.75 : 1"
            />
            <!-- Interface grid tick lines -->
            <line
                x1="129"
                y1="79"
                x2="231"
                y2="121"
                :stroke="layerStroke('interface')"
                :stroke-opacity="activeLayer === 'interface' ? 0.55 : 0.2"
                stroke-width="1"
            />
            <line
                x1="231"
                y1="79"
                x2="129"
                y2="121"
                :stroke="layerStroke('interface')"
                :stroke-opacity="activeLayer === 'interface' ? 0.55 : 0.2"
                stroke-width="1"
            />
        </g>

        <!-- Layer index markers -->
        <g class="font-mono text-[10px] fill-current">
            <text
                x="300"
                :y="108 + offsets.interface"
                :fill="activeLayer === 'interface' ? 'var(--accent-signal)' : 'var(--ink-secondary)'"
                class="transition-all duration-300"
            >
                01
            </text>
            <text
                x="300"
                :y="164 + offsets.application"
                :fill="activeLayer === 'application' ? 'var(--accent-signal)' : 'var(--ink-secondary)'"
                class="transition-all duration-300"
            >
                02
            </text>
            <text
                x="300"
                :y="224 + offsets.persistence"
                :fill="activeLayer === 'persistence' ? 'var(--accent-signal)' : 'var(--ink-secondary)'"
                class="transition-all duration-300"
            >
                03
            </text>
        </g>
    </svg>
</template>

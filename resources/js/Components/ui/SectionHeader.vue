<script setup lang="ts">
defineProps<{
    index: string;
    label: string;
    title?: string;
}>();
</script>

<template>
    <div class="space-y-2">
        <div class="flex items-center gap-2 font-mono text-[11px] uppercase tracking-[0.16em] text-ink-muted">
            <span class="text-accent-ink">{{ index }}</span>
            <span aria-hidden="true">/</span>
            <span>{{ label }}</span>
        </div>
        <h2 v-if="title" class="font-display text-2xl font-medium tracking-tight text-ink sm:text-3xl">
            {{ title }}
        </h2>
    </div>
</template>

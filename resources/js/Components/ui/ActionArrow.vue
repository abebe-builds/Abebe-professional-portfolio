<script setup lang="ts">
import { ArrowRight } from '@lucide/vue';
</script>

<template>
    <span class="relative inline-flex h-4 w-4 shrink-0 overflow-hidden" aria-hidden="true">
        <ArrowRight class="h-4 w-4 transition-transform duration-250 ease-out group-hover:translate-x-5" />
        <ArrowRight class="absolute inset-0 h-4 w-4 -translate-x-5 transition-transform duration-250 ease-out group-hover:translate-x-0" />
    </span>
</template>

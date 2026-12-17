<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import IndexOverlay from '@/Components/layout/IndexOverlay.vue';
import MobileNavDock from '@/Components/layout/MobileNavDock.vue';
import SiteFooter from '@/Components/layout/SiteFooter.vue';
import SiteHeader from '@/Components/layout/SiteHeader.vue';
import CursorCompanion from '@/Components/ui/CursorCompanion.vue';
import FlashBanner from '@/Components/ui/FlashBanner.vue';

const page = usePage();
const indexOpen = ref(false);

const routeKey = computed(() => page.url.split('?')[0]);
</script>

<template>
    <div class="flex min-h-screen flex-col bg-canvas text-ink">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-canvas focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-ink focus:ring-2 focus:ring-signal"
        >
            Skip to main content
        </a>

        <SiteHeader @open-index="indexOpen = true" />

        <main id="main-content" class="flex-1">
            <Transition
                mode="out-in"
                enter-active-class="transition duration-240 ease-out"
                enter-from-class="translate-y-2 scale-[0.996] opacity-0"
                enter-to-class="translate-y-0 scale-100 opacity-100"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="-translate-y-1 opacity-0"
            >
                <div :key="routeKey">
                    <slot />
                </div>
            </Transition>
        </main>

        <SiteFooter />
        <MobileNavDock @open-index="indexOpen = true" />
        <IndexOverlay :open="indexOpen" @close="indexOpen = false" />
        <FlashBanner />
        <CursorCompanion />
    </div>
</template>

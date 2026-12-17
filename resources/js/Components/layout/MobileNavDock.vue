<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Menu } from '@lucide/vue';
import { useNavigation } from '@/composables/useNavigation';

defineEmits<{
    openIndex: [];
}>();

const { navItems, isActive } = useNavigation();
</script>

<template>
    <div
        class="pointer-events-none fixed inset-x-0 z-30 flex justify-center px-3 md:hidden"
        style="bottom: max(0.85rem, env(safe-area-inset-bottom))"
    >
        <nav
            aria-label="Mobile quick navigation"
            class="pointer-events-auto flex max-w-full items-center gap-0.5 border border-hairline-strong bg-canvas/92 p-1 shadow-xl backdrop-blur-xl sm:gap-1 sm:p-1.5"
        >
            <Link
                v-for="item in navItems"
                :key="item.href"
                :href="item.href"
                class="relative inline-flex min-h-11 items-center gap-1.5 px-3 text-xs font-medium transition-all active:scale-95 sm:px-3.5"
                :class="
                    isActive(item.href)
                        ? 'bg-surface-overlay text-ink'
                        : 'text-ink-muted hover:text-ink'
                "
            >
                <span
                    v-if="isActive(item.href)"
                    class="h-1.5 w-1.5 shrink-0 rounded-full bg-signal"
                    aria-hidden="true"
                />
                <span>{{ item.label }}</span>
                <span
                    v-if="isActive(item.href)"
                    class="pointer-events-none absolute inset-x-2 bottom-0.5 h-[1.5px] bg-signal"
                    aria-hidden="true"
                />
            </Link>

            <button
                type="button"
                aria-label="Open navigation index"
                class="inline-flex min-h-11 items-center gap-1.5 border-l border-hairline pl-3 pr-2.5 font-mono text-[11px] uppercase tracking-wider text-ink transition-colors hover:text-accent-ink active:scale-95"
                @click="$emit('openIndex')"
            >
                <Menu class="h-3.5 w-3.5 text-signal" aria-hidden="true" />
                <span>Index</span>
            </button>
        </nav>
    </div>
</template>

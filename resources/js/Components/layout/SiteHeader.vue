<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Menu, Moon, Sun } from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import BrandMark from '@/Components/ui/BrandMark.vue';
import { useNavigation } from '@/composables/useNavigation';
import { useScrollProgress } from '@/composables/useScrollProgress';
import { useTheme } from '@/composables/useTheme';
import type { SharedPageProps } from '@/types';

defineEmits<{
    openIndex: [];
}>();

const page = usePage<SharedPageProps>();
const owner = computed(() => page.props.portfolio.owner);

const { navItems, isActive } = useNavigation();
const { theme, toggleTheme } = useTheme();
const { progress } = useScrollProgress();

const currentEatTime = ref('');
let clockTimer: ReturnType<typeof setInterval> | null = null;

function updateClock(): void {
    try {
        currentEatTime.value = new Intl.DateTimeFormat('en-GB', {
            timeZone: 'Africa/Addis_Ababa',
            hour: '2-digit',
            minute: '2-digit',
            hour12: false,
        }).format(new Date());
    } catch {
        currentEatTime.value = '';
    }
}

onMounted(() => {
    updateClock();
    clockTimer = setInterval(updateClock, 30000);
});

onUnmounted(() => {
    if (clockTimer !== null) {
        clearInterval(clockTimer);
        clockTimer = null;
    }
});
</script>

<template>
    <header class="sticky top-0 z-30 border-b border-hairline bg-canvas/85 backdrop-blur-md">
        <div class="mx-auto flex h-14 max-w-6xl items-center justify-between gap-3 px-4 sm:h-16 sm:gap-4 sm:px-8">
            <Link
                href="/"
                class="group inline-flex min-w-0 items-center gap-2.5 text-sm font-medium tracking-tight text-ink transition-colors hover:text-accent-ink"
            >
                <BrandMark class="h-6 w-6 shrink-0 text-ink transition-transform duration-200 group-hover:scale-105" />
                <span class="truncate font-display text-[15px] font-semibold">{{ owner.name }}</span>
            </Link>

            <div class="hidden items-center gap-2 font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted lg:flex">
                <span>Kombolcha, ET</span>
                <span v-if="currentEatTime" aria-hidden="true">·</span>
                <span v-if="currentEatTime" class="tabular-nums">{{ currentEatTime }} EAT</span>
            </div>

            <div class="flex shrink-0 items-center gap-2 sm:gap-3 lg:gap-4">
                <span
                    v-if="currentEatTime"
                    class="hidden items-center gap-1.5 border border-hairline bg-surface/50 px-2.5 py-1 font-mono text-[10px] uppercase tracking-wider text-ink-muted sm:inline-flex lg:hidden"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-signal" aria-hidden="true" />
                    <span class="tabular-nums">ET · {{ currentEatTime }}</span>
                </span>

                <nav aria-label="Primary navigation" class="hidden items-center gap-0.5 md:flex lg:gap-1">
                    <Link
                        v-for="item in navItems"
                        :key="item.href"
                        :href="item.href"
                        class="relative inline-flex min-h-10 items-center gap-1.5 px-2.5 text-sm transition-colors lg:px-3"
                        :class="
                            isActive(item.href)
                                ? 'font-medium text-ink'
                                : 'text-ink-muted hover:text-ink'
                        "
                    >
                        <span
                            v-if="isActive(item.href)"
                            class="h-1 w-1 rounded-full bg-signal"
                            aria-hidden="true"
                        />
                        <span>{{ item.label }}</span>
                    </Link>
                </nav>

                <button
                    type="button"
                    :aria-label="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
                    class="inline-flex h-10 w-10 items-center justify-center border border-hairline bg-surface/60 text-ink-muted transition-colors hover:border-hairline-strong hover:bg-surface hover:text-ink active:scale-95"
                    @click="toggleTheme"
                >
                    <Sun v-if="theme === 'dark'" class="h-4 w-4" aria-hidden="true" />
                    <Moon v-else class="h-4 w-4" aria-hidden="true" />
                </button>

                <button
                    type="button"
                    aria-label="Open navigation index"
                    class="inline-flex h-10 items-center gap-2 border border-hairline bg-surface/60 px-3 font-mono text-xs uppercase tracking-wider text-ink transition-colors hover:border-signal hover:bg-surface active:scale-95 md:px-3.5"
                    @click="$emit('openIndex')"
                >
                    <span class="hidden sm:inline">Index</span>
                    <Menu class="h-4 w-4 text-ink-muted md:h-3.5 md:w-3.5" aria-hidden="true" />
                </button>
            </div>
        </div>

        <div class="pointer-events-none absolute inset-x-0 bottom-0 h-[1.5px] overflow-hidden" aria-hidden="true">
            <div
                class="h-full origin-left bg-signal transition-transform duration-75 ease-out"
                :style="{ transform: `scaleX(${progress})` }"
            />
        </div>
    </header>
</template>

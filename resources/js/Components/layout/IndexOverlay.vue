<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { ArrowRight, Check, Copy, Download, Moon, Sun, X } from '@lucide/vue';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';
import BrandMark from '@/Components/ui/BrandMark.vue';
import SocialLinks from '@/Components/ui/SocialLinks.vue';
import { useClipboard } from '@/composables/useClipboard';
import { useNavigation } from '@/composables/useNavigation';
import { useTheme } from '@/composables/useTheme';
import type { SharedPageProps } from '@/types';

const props = defineProps<{
    open: boolean;
}>();

const emit = defineEmits<{
    close: [];
}>();

const page = usePage<SharedPageProps>();
const portfolio = computed(() => page.props.portfolio);
const { navItems, isActive } = useNavigation();
const { copied, copy } = useClipboard();
const { theme, toggleTheme } = useTheme();

const dialogRef = ref<HTMLDivElement | null>(null);
const closeButton = ref<HTMLButtonElement | null>(null);
const itemsVisible = ref(false);
let previouslyFocused: HTMLElement | null = null;
let removeNavigateListener: (() => void) | null = null;

function handleKeydown(event: KeyboardEvent): void {
    if (!props.open) {
        return;
    }

    if (event.key === 'Escape') {
        emit('close');
        return;
    }

    if (event.key === 'Tab' && dialogRef.value) {
        const focusables = Array.from(
            dialogRef.value.querySelectorAll<HTMLElement>(
                'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])',
            ),
        );

        if (focusables.length === 0) {
            return;
        }

        const first = focusables[0];
        const last = focusables[focusables.length - 1];

        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    }
}

watch(
    () => props.open,
    async (isOpen) => {
        if (typeof document === 'undefined') {
            return;
        }

        document.body.style.overflow = isOpen ? 'hidden' : '';

        if (isOpen) {
            previouslyFocused = document.activeElement instanceof HTMLElement ? document.activeElement : null;
            itemsVisible.value = false;
            await nextTick();
            closeButton.value?.focus();
            requestAnimationFrame(() => {
                itemsVisible.value = true;
            });
        } else {
            itemsVisible.value = false;
            if (previouslyFocused) {
                previouslyFocused.focus();
                previouslyFocused = null;
            }
        }
    },
);

onMounted(() => {
    window.addEventListener('keydown', handleKeydown);
    removeNavigateListener = router.on('navigate', () => {
        if (props.open) {
            emit('close');
        }
    });
});

onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown);
    if (removeNavigateListener) {
        removeNavigateListener();
        removeNavigateListener = null;
    }
    if (typeof document !== 'undefined') {
        document.body.style.overflow = '';
    }
});
</script>

<template>
    <Transition
        enter-active-class="transition duration-300 ease-out"
        enter-from-class="opacity-0"
        enter-to-class="opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div
            v-if="open"
            class="fixed inset-0 z-50 flex justify-end bg-ink/25 backdrop-blur-xs"
            @click.self="$emit('close')"
        >
            <div
                ref="dialogRef"
                role="dialog"
                aria-modal="true"
                aria-label="Site navigation index"
                class="flex h-full w-full flex-col overflow-y-auto border-l border-hairline-strong bg-canvas/98 shadow-2xl backdrop-blur-lg transition-transform duration-300 ease-out sm:max-w-2xl lg:max-w-3xl"
                :class="itemsVisible ? 'translate-x-0 translate-y-0' : 'translate-y-4 sm:translate-y-0 sm:translate-x-6'"
            >
                <div class="border-b border-hairline">
                    <div class="flex h-14 items-center justify-between px-5 sm:h-16 sm:px-8">
                        <div class="flex items-center gap-2.5">
                            <BrandMark class="h-5 w-5 shrink-0 text-ink" />
                            <span class="font-mono text-xs uppercase tracking-[0.16em] text-ink-muted">
                                00 / Architectural Index
                            </span>
                        </div>

                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                :aria-label="theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode'"
                                class="inline-flex h-10 w-10 items-center justify-center border border-hairline bg-surface/60 text-ink-muted transition-colors hover:border-hairline-strong hover:text-ink sm:hidden"
                                @click="toggleTheme"
                            >
                                <Sun v-if="theme === 'dark'" class="h-4 w-4" aria-hidden="true" />
                                <Moon v-else class="h-4 w-4" aria-hidden="true" />
                            </button>

                            <button
                                ref="closeButton"
                                type="button"
                                aria-label="Close navigation index"
                                class="inline-flex h-10 items-center gap-2 border border-hairline-strong px-3.5 font-mono text-xs uppercase tracking-wider text-ink transition-colors hover:border-signal active:scale-95"
                                @click="$emit('close')"
                            >
                                <span>Close</span>
                                <X class="h-4 w-4" aria-hidden="true" />
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    class="flex flex-1 flex-col justify-between gap-8 px-5 py-6 sm:gap-10 sm:px-8 sm:py-10"
                    style="padding-bottom: max(2rem, calc(1.5rem + env(safe-area-inset-bottom)))"
                >
                    <nav aria-label="Full index navigation">
                        <ul class="divide-y divide-hairline border-y border-hairline">
                            <li
                                v-for="(item, idx) in navItems"
                                :key="item.href"
                                class="transition-all duration-350 ease-out"
                                :class="itemsVisible ? 'translate-y-0 opacity-100' : 'translate-y-3 opacity-0'"
                                :style="{ transitionDelay: `${idx * 50 + 40}ms` }"
                            >
                                <Link
                                    :href="item.href"
                                    class="group relative flex items-center justify-between gap-4 py-5 pl-3 transition-colors sm:py-6"
                                    @click="$emit('close')"
                                >
                                    <span
                                        class="absolute top-3 bottom-3 left-0 w-0.5 transition-colors duration-200"
                                        :class="isActive(item.href) ? 'bg-signal' : 'bg-transparent group-hover:bg-signal/60'"
                                        aria-hidden="true"
                                    />

                                    <div class="space-y-1">
                                        <div class="flex items-center gap-3">
                                            <span class="font-mono text-xs text-ink-muted">
                                                {{ item.index }}
                                            </span>
                                            <span
                                                v-if="isActive(item.href)"
                                                class="h-1.5 w-1.5 rounded-full bg-signal"
                                                aria-hidden="true"
                                            />
                                            <span
                                                class="font-display text-2xl font-medium tracking-tight transition-transform duration-200 group-hover:translate-x-1 sm:text-3xl"
                                                :class="
                                                    isActive(item.href)
                                                        ? 'text-ink'
                                                        : 'text-ink-muted group-hover:text-ink'
                                                "
                                            >
                                                {{ item.label }}
                                            </span>
                                        </div>
                                        <p class="pl-8 text-xs text-ink-muted sm:text-sm">
                                            {{ item.description }}
                                        </p>
                                    </div>

                                    <ArrowRight
                                        class="h-5 w-5 shrink-0 text-ink-muted transition-transform duration-200 group-hover:translate-x-1 group-hover:text-signal"
                                        aria-hidden="true"
                                    />
                                </Link>
                            </li>
                        </ul>
                    </nav>

                    <div class="grid grid-cols-1 gap-6 border-t border-hairline pt-6 sm:grid-cols-2">
                        <div class="space-y-3">
                            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted">
                                Direct Contact
                            </p>
                            <div class="flex flex-wrap items-center gap-2">
                                <a
                                    :href="`mailto:${portfolio.owner.email}`"
                                    class="text-sm font-medium text-ink underline decoration-hairline-strong underline-offset-4 transition-colors hover:decoration-signal"
                                >
                                    {{ portfolio.owner.email }}
                                </a>
                                <button
                                    type="button"
                                    class="inline-flex h-8 items-center gap-1.5 border border-hairline bg-surface px-2.5 font-mono text-[11px] text-ink-muted transition-colors hover:border-hairline-strong hover:text-ink"
                                    @click="copy(portfolio.owner.email)"
                                >
                                    <Check v-if="copied" class="h-3.5 w-3.5 text-signal" aria-hidden="true" />
                                    <Copy v-else class="h-3.5 w-3.5" aria-hidden="true" />
                                    <span>{{ copied ? 'Copied' : 'Copy' }}</span>
                                </button>
                            </div>
                            <p class="font-mono text-xs text-ink-muted">
                                {{ portfolio.owner.phone }} · {{ portfolio.owner.location }}
                            </p>
                        </div>

                        <div class="flex flex-col justify-between gap-4">
                            <div v-if="portfolio.cvUrl">
                                <a
                                    :href="portfolio.cvUrl"
                                    download="Abebe-Getachew-CV.pdf"
                                    class="btn-monograph btn-monograph-secondary inline-flex min-h-10 items-center gap-2 border border-hairline-strong bg-surface px-4 py-2 text-xs font-medium text-ink"
                                >
                                    <Download class="h-3.5 w-3.5 text-signal" aria-hidden="true" />
                                    <span>Download CV (PDF)</span>
                                </a>
                            </div>

                            <SocialLinks
                                :socials="portfolio.socials"
                                :platforms="['github', 'telegram', 'tiktok']"
                                variant="compact"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Transition>
</template>

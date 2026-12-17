<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Check, Copy, Download } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import BrandMark from '@/Components/ui/BrandMark.vue';
import SocialLinks from '@/Components/ui/SocialLinks.vue';
import { useClipboard } from '@/composables/useClipboard';
import { useNavigation } from '@/composables/useNavigation';
import type { SharedPageProps } from '@/types';

const page = usePage<SharedPageProps>();
const portfolio = computed(() => page.props.portfolio);
const { navItems } = useNavigation();
const { copied, copy } = useClipboard();

const footerRef = ref<HTMLElement | null>(null);
const revealed = ref(false);
const depthProgress = ref(1);
let observer: IntersectionObserver | null = null;
let rafId: number | null = null;
let reducedMotion = false;

const currentYear = new Date().getFullYear();

function updateScrollDepth(): void {
    rafId = null;
    if (reducedMotion || !footerRef.value || typeof window === 'undefined') {
        depthProgress.value = 1;
        return;
    }

    const rect = footerRef.value.getBoundingClientRect();
    const visiblePx = Math.max(0, window.innerHeight - rect.top);
    depthProgress.value = Math.min(1, Math.max(0.15, visiblePx / Math.min(rect.height, 260)));
}

function handleScroll(): void {
    if (rafId === null) {
        rafId = requestAnimationFrame(updateScrollDepth);
    }
}

onMounted(() => {
    const el = footerRef.value;
    if (!el || typeof window === 'undefined') {
        revealed.value = true;
        return;
    }

    reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || typeof IntersectionObserver === 'undefined') {
        revealed.value = true;
        depthProgress.value = 1;
        return;
    }

    observer = new IntersectionObserver(
        (entries) => {
            if (entries[0]?.isIntersecting) {
                revealed.value = true;
            }
        },
        { threshold: 0.08 },
    );
    observer.observe(el);

    window.addEventListener('scroll', handleScroll, { passive: true });
    updateScrollDepth();
});

onBeforeUnmount(() => {
    observer?.disconnect();
    observer = null;
    if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
    }
    if (typeof window !== 'undefined') {
        window.removeEventListener('scroll', handleScroll);
    }
});
</script>

<template>
    <footer
        ref="footerRef"
        class="relative overflow-hidden bg-surface/40 pb-[calc(6.25rem+env(safe-area-inset-bottom))] md:pb-0"
    >
        <!-- Scroll-triggered top architectural rule -->
        <div
            class="h-px w-full origin-left bg-hairline-strong transition-transform duration-700 ease-out"
            :class="revealed ? 'scale-x-100' : 'scale-x-0'"
            aria-hidden="true"
        />

        <div
            class="mx-auto max-w-6xl px-5 py-12 transition-transform duration-300 ease-out sm:px-8 lg:py-16"
            :style="{
                transform: `translateY(${((1 - depthProgress) * 14).toFixed(1)}px)`,
            }"
        >
            <div class="grid grid-cols-1 gap-10 md:grid-cols-12">
                <div
                    class="space-y-3 transition-all duration-500 ease-out md:col-span-5"
                    :class="revealed ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'"
                >
                    <div class="flex items-center gap-2.5">
                        <BrandMark class="h-6 w-6 shrink-0 text-ink" />
                        <span class="font-display text-base font-semibold text-ink">
                            {{ portfolio.owner.name }}
                        </span>
                    </div>
                    <p class="max-w-sm text-sm leading-relaxed text-ink-muted">
                        {{ portfolio.owner.role }}. {{ portfolio.education.degree }} at {{ portfolio.education.institution }}, and {{ portfolio.venture.role }} at {{ portfolio.venture.organization }}.
                    </p>
                </div>

                <div
                    class="space-y-3 transition-all duration-500 ease-out md:col-span-3"
                    :class="revealed ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'"
                    style="transition-delay: 80ms"
                >
                    <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted">
                        Navigation
                    </p>
                    <ul class="space-y-2 text-sm">
                        <li v-for="item in navItems" :key="item.href">
                            <Link
                                :href="item.href"
                                class="text-ink-muted transition-colors hover:text-ink"
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                        <li v-if="portfolio.cvUrl">
                            <a
                                :href="portfolio.cvUrl"
                                download="Abebe-Getachew-CV.pdf"
                                class="inline-flex items-center gap-1.5 text-ink transition-colors hover:text-accent-ink"
                            >
                                <Download class="h-3.5 w-3.5 text-signal" aria-hidden="true" />
                                <span>Download CV</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div
                    class="space-y-4 transition-all duration-500 ease-out md:col-span-4"
                    :class="revealed ? 'translate-y-0 opacity-100' : 'translate-y-4 opacity-0'"
                    style="transition-delay: 160ms"
                >
                    <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted">
                        Direct &amp; Profiles
                    </p>
                    <div class="space-y-1.5 text-sm">
                        <div class="flex flex-wrap items-center gap-2">
                            <a
                                :href="`mailto:${portfolio.owner.email}`"
                                class="font-medium text-ink underline decoration-hairline-strong underline-offset-4 transition-colors hover:decoration-signal"
                            >
                                {{ portfolio.owner.email }}
                            </a>
                            <button
                                type="button"
                                data-cursor="copy"
                                class="inline-flex h-7 items-center gap-1 border border-hairline bg-canvas px-2 font-mono text-[11px] text-ink-muted transition-colors hover:border-hairline-strong hover:text-ink"
                                @click="copy(portfolio.owner.email)"
                            >
                                <Check v-if="copied" class="h-3 w-3 text-signal" aria-hidden="true" />
                                <Copy v-else class="h-3 w-3" aria-hidden="true" />
                                <span>{{ copied ? 'Copied' : 'Copy' }}</span>
                            </button>
                        </div>
                        <p class="font-mono text-xs text-ink-muted">
                            <a
                                :href="`tel:${portfolio.owner.phone}`"
                                class="transition-colors hover:text-ink"
                            >
                                {{ portfolio.owner.phone }}
                            </a>
                        </p>
                    </div>

                    <SocialLinks
                        :socials="portfolio.socials"
                        :platforms="['github', 'telegram', 'tiktok']"
                        variant="compact"
                    />
                </div>
            </div>

            <div
                class="mt-10 flex flex-col justify-between gap-3 border-t border-hairline pt-6 font-mono text-[11px] uppercase tracking-wider text-ink-muted transition-opacity duration-500 sm:flex-row sm:items-center"
                :class="revealed ? 'opacity-100' : 'opacity-0'"
                style="transition-delay: 220ms"
            >
                <span>&copy; {{ currentYear }} {{ portfolio.owner.name }}</span>
                <span>{{ portfolio.owner.location }} · {{ portfolio.owner.timezone }}</span>
            </div>
        </div>
    </footer>
</template>

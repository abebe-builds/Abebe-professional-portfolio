<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowUpRight } from '@lucide/vue';
import { computed } from 'vue';
import ActionArrow from '@/Components/ui/ActionArrow.vue';
import SectionHeader from '@/Components/ui/SectionHeader.vue';
import { handlePointerGlow } from '@/composables/usePointerGlow';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ProjectSummary, SharedPageProps } from '@/types';

defineOptions({
    layout: AppLayout,
});

defineProps<{
    projects: ProjectSummary[];
    activeLayer: string | null;
}>();

const page = usePage<SharedPageProps>();
const portfolio = computed(() => page.props.portfolio);

const filters = [
    { label: 'All', value: null, href: '/projects' },
    { label: 'Interface', value: 'interface', href: '/projects?layer=interface' },
    { label: 'Application', value: 'application', href: '/projects?layer=application' },
    { label: 'Persistence', value: 'persistence', href: '/projects?layer=persistence' },
];
</script>

<template>
    <Head title="Selected Work">
        <meta
            head-key="description"
            name="description"
            content="Selected full-stack software engineering work and architectural case studies by Abebe Getachew."
        >
        <meta head-key="og:title" property="og:title" content="Selected Work — Abebe Getachew">
    </Head>

    <section class="mx-auto max-w-6xl px-4 py-10 sm:px-8 md:py-16 lg:py-20">
        <div class="mb-8 flex flex-col justify-between gap-6 border-b border-hairline pb-7 sm:mb-10 sm:pb-8 md:flex-row md:items-end">
            <div class="space-y-3">
                <SectionHeader index="02" label="Archive" />
                <h1 class="font-display text-3xl font-medium tracking-[-0.03em] text-ink sm:text-4xl">
                    Selected Work
                </h1>
                <p class="max-w-xl text-base text-ink-muted">
                    Architectural case studies and technical breakdowns of real full-stack builds.
                </p>
            </div>

            <div v-if="projects.length > 0" class="flex gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible sm:pb-0">
                <Link
                    v-for="filter in filters"
                    :key="filter.label"
                    :href="filter.href"
                    class="inline-flex min-h-10 shrink-0 items-center border px-3 py-1.5 font-mono text-xs transition-colors"
                    :class="
                        activeLayer === filter.value
                            ? 'border-signal bg-surface text-ink'
                            : 'border-hairline text-ink-muted hover:border-hairline-strong hover:text-ink'
                    "
                >
                    {{ filter.label }}
                </Link>
            </div>
        </div>

        <div v-if="projects.length > 0" class="divide-y divide-hairline border-b border-hairline">
            <article
                v-for="(project, idx) in projects"
                :key="project.slug"
                v-reveal="idx * 55"
                class="reveal-up pointer-spotlight group grid grid-cols-1 gap-4 px-2 py-6 transition-colors hover:bg-surface/40 md:grid-cols-12 md:items-center"
                @pointerdown="handlePointerGlow"
                @pointermove="handlePointerGlow"
            >
                <div class="flex items-center gap-3 font-mono text-xs text-ink-muted md:col-span-2">
                    <span class="inline-flex items-center gap-1.5 text-accent-ink">
                        <span class="h-1.5 w-1.5 rounded-full bg-signal opacity-70 transition-opacity group-hover:opacity-100" aria-hidden="true" />
                        <span>{{ String(idx + 1).padStart(2, '0') }}</span>
                    </span>
                    <span v-if="project.year">{{ project.year }}</span>
                </div>

                <div class="space-y-1 md:col-span-4">
                    <h2 class="font-display text-xl font-medium text-ink transition-transform duration-200 group-hover:translate-x-1">
                        {{ project.title }}
                    </h2>
                    <p v-if="project.context" class="font-mono text-xs text-ink-muted">
                        {{ project.context }}
                    </p>
                </div>

                <p class="text-sm text-ink-muted md:col-span-4">
                    {{ project.summary }}
                </p>

                <div class="flex md:col-span-2 md:justify-end">
                    <Link
                        :href="`/projects/${project.slug}`"
                        class="group inline-flex items-center gap-1.5 font-mono text-xs uppercase tracking-wider text-ink transition-colors hover:text-accent-ink"
                    >
                        <span>Blueprint</span>
                        <ActionArrow />
                    </Link>
                </div>
            </article>
        </div>

        <div
            v-else
            v-reveal="0"
            class="reveal-up pointer-spotlight relative border border-hairline bg-surface/40 p-6 sm:p-10"
            @pointerdown="handlePointerGlow"
            @pointermove="handlePointerGlow"
        >
            <span class="pointer-events-none absolute top-2.5 left-2.5 h-2.5 w-2.5 border-t border-l border-hairline-strong" aria-hidden="true" />
            <span class="pointer-events-none absolute right-2.5 bottom-2.5 h-2.5 w-2.5 border-r border-b border-hairline-strong" aria-hidden="true" />

            <div class="max-w-xl space-y-4">
                <p class="font-mono text-xs uppercase tracking-[0.14em] text-accent-ink">
                    Standby Archive
                </p>
                <h2 class="font-display text-2xl font-medium text-ink">
                    Selected case studies are currently being curated.
                </h2>
                <p class="text-sm leading-relaxed text-ink-muted">
                    While detailed architectural write-ups are being prepared, you can explore my repositories and ongoing code directly on GitHub or reach out to discuss my work.
                </p>
                <div class="flex flex-wrap gap-3 pt-2">
                    <a
                        v-if="portfolio.socials.github.url"
                        :href="portfolio.socials.github.url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-monograph btn-monograph-primary inline-flex min-h-11 items-center gap-2 border border-ink bg-ink px-4 py-2.5 text-sm font-medium text-canvas"
                    >
                        <span>Visit GitHub</span>
                        <ArrowUpRight class="h-4 w-4" aria-hidden="true" />
                    </a>
                    <Link
                        href="/about"
                        class="btn-monograph btn-monograph-secondary inline-flex min-h-11 items-center gap-2 border border-hairline-strong bg-canvas px-4 py-2.5 text-sm font-medium text-ink"
                    >
                        <span>Read Profile</span>
                    </Link>
                </div>
            </div>
        </div>
    </section>
</template>

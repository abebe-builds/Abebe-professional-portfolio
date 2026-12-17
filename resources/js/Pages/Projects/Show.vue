<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, ArrowUpRight } from '@lucide/vue';
import SectionHeader from '@/Components/ui/SectionHeader.vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ProjectCaseStudy, ProjectSummary } from '@/types';

defineOptions({
    layout: AppLayout,
});

defineProps<{
    project: ProjectCaseStudy;
    nextProject: ProjectSummary | null;
}>();
</script>

<template>
    <Head :title="project.title">
        <meta head-key="description" name="description" :content="project.summary">
        <meta head-key="og:title" property="og:title" :content="`${project.title} — Abebe Getachew`">
        <meta head-key="og:description" property="og:description" :content="project.summary">
    </Head>

    <article class="mx-auto max-w-6xl px-4 py-10 sm:px-8 md:py-16 lg:py-20">
        <div class="mb-8">
            <Link
                href="/projects"
                class="inline-flex items-center gap-2 font-mono text-xs uppercase tracking-wider text-ink-muted transition-colors hover:text-ink"
            >
                <ArrowLeft class="h-3.5 w-3.5" aria-hidden="true" />
                <span>Back to Work</span>
            </Link>
        </div>

        <header class="space-y-6 border-b border-hairline pb-10">
            <div class="flex flex-wrap items-center gap-3 font-mono text-xs text-ink-muted">
                <span v-if="project.year" class="text-accent-ink">{{ project.year }}</span>
                <span v-if="project.context">· {{ project.context }}</span>
                <span v-if="project.layer_focus">· Focus: {{ project.layer_focus }}</span>
            </div>

            <h1 class="font-display text-3xl font-medium tracking-[-0.03em] text-ink sm:text-5xl">
                {{ project.title }}
            </h1>

            <p class="max-w-3xl text-base leading-relaxed text-ink-muted sm:text-lg">
                {{ project.summary }}
            </p>

            <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
                <div class="flex flex-wrap gap-2">
                    <span
                        v-for="tag in project.stack"
                        :key="tag"
                        class="border border-hairline bg-surface/60 px-3 py-1 font-mono text-xs text-ink"
                    >
                        {{ tag }}
                    </span>
                </div>

                <div class="flex w-full flex-col gap-2.5 sm:w-auto sm:flex-row sm:flex-wrap sm:gap-3">
                    <a
                        v-if="project.repo_url"
                        :href="project.repo_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-11 w-full items-center justify-center gap-1.5 border border-hairline-strong bg-surface/60 px-4 py-2 text-sm font-medium text-ink transition-colors hover:border-signal sm:min-h-10 sm:w-auto"
                    >
                        <span>Repository</span>
                        <ArrowUpRight class="h-4 w-4" aria-hidden="true" />
                    </a>
                    <a
                        v-if="project.live_url"
                        :href="project.live_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-11 w-full items-center justify-center gap-1.5 bg-ink px-4 py-2 text-sm font-medium text-canvas transition-colors hover:bg-ink/90 sm:min-h-10 sm:w-auto"
                    >
                        <span>Live Deployment</span>
                        <ArrowUpRight class="h-4 w-4" aria-hidden="true" />
                    </a>
                </div>
            </div>
        </header>

        <div class="grid grid-cols-1 gap-10 py-12 md:grid-cols-2">
            <section v-if="project.problem" class="space-y-3 border border-hairline bg-surface/35 p-6">
                <SectionHeader index="01" label="Problem &amp; Goal" />
                <p class="text-sm leading-relaxed text-ink-muted">
                    {{ project.problem }}
                </p>
            </section>

            <section v-if="project.architecture" class="space-y-3 border border-hairline bg-surface/35 p-6">
                <SectionHeader index="02" label="System Architecture" />
                <p class="text-sm leading-relaxed text-ink-muted">
                    {{ project.architecture }}
                </p>
            </section>

            <section v-if="project.challenge" class="space-y-3 border border-hairline bg-surface/35 p-6">
                <SectionHeader index="03" label="Key Technical Challenge" />
                <p class="text-sm leading-relaxed text-ink-muted">
                    {{ project.challenge }}
                </p>
            </section>

            <section v-if="project.outcome" class="space-y-3 border border-hairline bg-surface/35 p-6">
                <SectionHeader index="04" label="Outcome &amp; Takeaways" />
                <p class="text-sm leading-relaxed text-ink-muted">
                    {{ project.outcome }}
                </p>
            </section>
        </div>

        <footer v-if="nextProject" class="border-t border-hairline pt-8">
            <Link
                :href="`/projects/${nextProject.slug}`"
                class="group flex items-center justify-between gap-4 border border-hairline bg-surface/40 p-6 transition-colors hover:border-signal"
            >
                <div class="space-y-1">
                    <span class="font-mono text-xs uppercase tracking-wider text-ink-muted">
                        Next Blueprint
                    </span>
                    <p class="font-display text-xl font-medium text-ink">
                        {{ nextProject.title }}
                    </p>
                </div>
                <ArrowRight
                    class="h-5 w-5 text-ink-muted transition-transform duration-200 group-hover:translate-x-1 group-hover:text-signal"
                    aria-hidden="true"
                />
            </Link>
        </footer>
    </article>
</template>

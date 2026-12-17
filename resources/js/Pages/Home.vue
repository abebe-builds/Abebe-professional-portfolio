<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowUpRight, Check, Copy, Download } from '@lucide/vue';
import { computed, ref } from 'vue';
import StackMonolith from '@/Components/portfolio/StackMonolith.vue';
import TechGravityStage from '@/Components/portfolio/TechGravityStage.vue';
import ActionArrow from '@/Components/ui/ActionArrow.vue';
import ArchitecturalImage from '@/Components/ui/ArchitecturalImage.vue';
import SectionHeader from '@/Components/ui/SectionHeader.vue';
import StaggeredText from '@/Components/ui/StaggeredText.vue';
import { useClipboard } from '@/composables/useClipboard';
import { handlePointerGlow } from '@/composables/usePointerGlow';
import { STACK_LAYERS, type StackLayerId } from '@/data/stackLayers';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { ProjectSummary, SharedPageProps } from '@/types';

defineOptions({
    layout: AppLayout,
});

const props = defineProps<{
    featuredProjects: ProjectSummary[];
}>();

const page = usePage<SharedPageProps>();
const portfolio = computed(() => page.props.portfolio);
const { copied, copy } = useClipboard();

const activeLayer = ref<StackLayerId>('application');

const conversationIndex = computed(() => (props.featuredProjects.length > 0 ? '04' : '03'));
</script>

<template>
    <Head title="Software Engineer &amp; Full-Stack Developer">
        <meta
            head-key="description"
            name="description"
            content="Abebe Getachew — Aspiring Software Engineer and Full-Stack Developer studying at Wollo University (KIOT), building structured web applications with PHP, Laravel, Vue.js, JavaScript, and MySQL."
        >
        <meta
            head-key="og:title"
            property="og:title"
            content="Abebe Getachew — Software Engineer & Full-Stack Developer"
        >
        <meta
            head-key="og:description"
            property="og:description"
            content="Personal portfolio of Abebe Getachew: full-stack web engineering with Laravel, Vue.js, PHP, JavaScript, and MySQL."
        >
    </Head>

    <!-- 00 / Hero & Three-Strata Stack Monolith -->
    <section class="border-b border-hairline">
        <div class="mx-auto max-w-6xl px-4 pt-7 pb-10 sm:px-8 sm:py-12 md:py-14 lg:py-20">
            <div class="grid grid-cols-1 items-center gap-8 md:grid-cols-12 md:gap-8 lg:gap-12">
                <div class="space-y-5 sm:space-y-6 md:col-span-6 lg:col-span-7">
                    <div
                        v-reveal="0"
                        class="reveal-up inline-flex max-w-full items-start gap-2.5 border border-hairline bg-surface/60 px-3 py-1.5 font-mono text-[10px] leading-snug uppercase tracking-[0.12em] text-ink-muted sm:items-center sm:text-[11px] sm:tracking-[0.14em]"
                    >
                        <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-signal sm:mt-0" aria-hidden="true" />
                        <span>{{ portfolio.owner.name }} · {{ portfolio.education.status }}</span>
                    </div>

                    <h1
                        v-reveal="70"
                        class="font-display text-[2.05rem] leading-[1.08] font-medium tracking-[-0.035em] text-ink sm:text-5xl lg:text-[3.5rem] lg:leading-[1.05]"
                    >
                        <span class="reveal-line-wrap">
                            <span class="reveal-line">Building structured,</span>
                        </span>
                        <span class="reveal-line-wrap">
                            <span class="reveal-line" style="--reveal-delay: 130ms">practical web applications.</span>
                        </span>
                    </h1>

                    <p
                        v-reveal="130"
                        class="reveal-up max-w-xl text-[15px] leading-relaxed text-ink-muted sm:text-[17px]"
                    >
                        I am an aspiring Software Engineer and Full-Stack Developer studying at
                        <span class="text-ink">{{ portfolio.education.institution }}</span>.
                        I focus on crafting clean interfaces and reliable backend systems with
                        <span class="text-ink">PHP, Laravel, Vue.js, JavaScript, and MySQL</span>.
                    </p>

                    <div v-reveal="190" class="reveal-up grid grid-cols-2 gap-2.5 pt-1 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
                        <Link
                            href="/about"
                            class="btn-monograph btn-monograph-primary group inline-flex min-h-11 items-center justify-center gap-2 border border-ink bg-ink px-3.5 py-2.5 text-xs font-medium text-canvas sm:gap-2.5 sm:px-5 sm:text-sm"
                        >
                            <span>Profile &amp; Journey</span>
                            <ActionArrow />
                        </Link>

                        <Link
                            href="/contact"
                            class="btn-monograph btn-monograph-secondary inline-flex min-h-11 items-center justify-center gap-2 border border-hairline-strong bg-surface/60 px-3.5 py-2.5 text-xs font-medium text-ink sm:px-5 sm:text-sm"
                        >
                            <span>Get in Touch</span>
                        </Link>

                        <a
                            v-if="portfolio.socials.github.url"
                            :href="portfolio.socials.github.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="col-span-2 inline-flex min-h-11 items-center justify-center gap-1.5 border border-hairline bg-surface/35 px-3 font-mono text-xs uppercase tracking-wider text-ink-muted transition-colors hover:text-ink sm:col-span-1 sm:justify-start sm:border-0 sm:bg-transparent"
                        >
                            <span>GitHub</span>
                            <ArrowUpRight class="h-3.5 w-3.5" aria-hidden="true" />
                        </a>
                    </div>
                </div>

                <div v-reveal="120" class="reveal-up md:col-span-6 lg:col-span-5">
                    <StackMonolith
                        :active-layer="activeLayer"
                        @select-layer="activeLayer = $event"
                    />
                </div>
            </div>
        </div>
    </section>

    <!-- 01 / Engineering Approach & Portrait -->
    <section class="border-b border-hairline">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-8 sm:py-14 lg:py-20">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-12 md:gap-12">
                <div v-reveal="0" class="reveal-up space-y-5 md:col-span-4">
                    <SectionHeader index="01" label="Approach" />

                    <ArchitecturalImage
                        class="mx-auto w-full max-w-[300px] sm:max-w-[320px] md:mx-0 md:max-w-[280px]"
                        :src="portfolio.images.portrait"
                        :alt="`${portfolio.owner.name} portrait`"
                        image-class="object-cover object-top"
                        :caption-left="portfolio.owner.name"
                        caption-right="KIOT · Software Eng."
                    />
                </div>

                <div v-reveal="100" class="reveal-up flex flex-col justify-between gap-8 md:col-span-8 md:border-l md:border-hairline md:pl-12">
                    <div class="space-y-5">
                        <StaggeredText
                            as="p"
                            text="Good software starts with clear data modeling, explicit boundaries, and interfaces that stay calm under real use."
                            class="font-display text-2xl font-medium leading-snug tracking-tight text-ink sm:text-[1.75rem]"
                            :word-delay="26"
                        />

                        <p class="max-w-2xl text-base leading-relaxed text-ink-muted">
                            Alongside my BSc studies in Software Engineering at Wollo University (KIOT), I co-founded
                            <span class="text-ink">{{ portfolio.venture.organization }}</span>—an experience that pushed me to bridge classroom theory with practical web development, collaborative problem solving, and dependable full-stack delivery.
                        </p>
                    </div>

                    <div v-reveal="140" class="reveal-rule h-px w-full bg-hairline" aria-hidden="true" />

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="space-y-1">
                            <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted">
                                Education
                            </span>
                            <p class="text-sm font-medium text-ink">
                                {{ portfolio.education.degree }}
                            </p>
                            <p class="text-xs text-ink-muted">
                                {{ portfolio.education.institution }} · Expected {{ portfolio.education.expected_graduation }}
                            </p>
                        </div>

                        <div class="space-y-1">
                            <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted">
                                Builder Milestone
                            </span>
                            <p class="text-sm font-medium text-ink">
                                {{ portfolio.venture.role }}, {{ portfolio.venture.organization }}
                            </p>
                            <p class="text-xs text-ink-muted">
                                Hands-on full-stack collaboration and product engineering
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 02 / Stack Architecture & Growing Direction -->
    <section class="border-b border-hairline bg-surface/35">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-8 sm:py-14 lg:py-20">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
                <div class="space-y-4 lg:col-span-4">
                    <SectionHeader
                        index="02"
                        label="Capabilities"
                        title="Structured across the full stack."
                    />
                    <p class="text-sm leading-relaxed text-ink-muted">
                        Instead of arbitrary skill percentages, here is how my active toolkit maps onto real application layers—alongside the engineering areas I am actively learning.
                    </p>
                </div>

                <div class="space-y-6 lg:col-span-8">
                    <!-- Interactive Physics Technology Chamber -->
                    <div v-reveal="0" class="reveal-up">
                        <TechGravityStage
                            :active-layer="activeLayer"
                            @select-layer="activeLayer = $event"
                        />
                    </div>

                    <!-- Core Stack 3-Tier Interactive Architecture -->
                    <div v-reveal="60" class="reveal-up divide-y divide-hairline border border-hairline bg-canvas">
                        <button
                            v-for="layer in STACK_LAYERS"
                            :key="layer.id"
                            type="button"
                            class="pointer-spotlight group flex w-full flex-col gap-3 p-4 text-left transition-colors sm:flex-row sm:items-start sm:justify-between sm:p-6"
                            :class="
                                activeLayer === layer.id
                                    ? 'border-l-2 border-l-signal bg-surface/65 lg:border-l-0'
                                    : 'hover:bg-surface/35'
                            "
                            @pointerdown="handlePointerGlow"
                            @pointermove="handlePointerGlow"
                            @click="activeLayer = layer.id"
                        >
                            <div class="space-y-1.5 sm:max-w-md">
                                <div class="flex items-center gap-2.5">
                                    <span
                                        class="h-1.5 w-1.5 rounded-full transition-colors"
                                        :class="activeLayer === layer.id ? 'bg-signal' : 'bg-ink-muted/35'"
                                        aria-hidden="true"
                                    />
                                    <span class="font-mono text-xs text-ink-muted">{{ layer.index }}</span>
                                    <h3 class="font-display text-base font-medium text-ink">
                                        {{ layer.name }}
                                    </h3>
                                </div>
                                <p class="pl-4 text-sm leading-relaxed text-ink-muted">
                                    {{ layer.responsibility }}
                                </p>
                            </div>

                            <div class="flex flex-wrap gap-1.5 pl-4 sm:justify-end sm:pl-0">
                                <span
                                    v-for="tech in layer.technologies"
                                    :key="tech"
                                    class="border border-hairline bg-surface/70 px-2.5 py-1 font-mono text-[11px] text-ink"
                                >
                                    {{ tech }}
                                </span>
                            </div>
                        </button>
                    </div>

                    <!-- Additional Technology & Growing Interests (Honest Separation) -->
                    <div v-reveal="90" class="reveal-up grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div
                            class="pointer-spotlight space-y-3 border border-hairline bg-canvas p-5"
                            @pointerdown="handlePointerGlow"
                            @pointermove="handlePointerGlow"
                        >
                            <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted">
                                Additional Technology
                            </span>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="item in portfolio.capabilities.additional"
                                    :key="item"
                                    class="border border-hairline-strong bg-surface px-3 py-1 font-mono text-xs font-medium text-ink"
                                >
                                    {{ item }}
                                </span>
                            </div>
                            <p class="text-xs leading-relaxed text-ink-muted">
                                Used alongside coursework, problem solving, and foundational exploration.
                            </p>
                        </div>

                        <div
                            class="pointer-spotlight space-y-3 border border-hairline bg-canvas p-5"
                            @pointerdown="handlePointerGlow"
                            @pointermove="handlePointerGlow"
                        >
                            <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent-ink">
                                Growing Interests
                            </span>
                            <ul class="space-y-1.5 text-sm text-ink">
                                <li
                                    v-for="interest in portfolio.capabilities.growing_interests"
                                    :key="interest"
                                    class="flex items-center gap-2"
                                >
                                    <span class="h-1 w-1 rounded-full bg-signal" aria-hidden="true" />
                                    <span>{{ interest }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Standby 03 / Selected Work (Renders automatically when real projects are published) -->
    <section v-if="featuredProjects.length > 0" class="border-b border-hairline">
        <div class="mx-auto max-w-6xl px-5 py-14 sm:px-8 lg:py-20">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                <SectionHeader
                    index="03"
                    label="Selected Systems"
                    title="Engineering work &amp; case studies."
                />
                <Link
                    href="/projects"
                    class="group inline-flex items-center gap-1.5 font-mono text-xs uppercase tracking-wider text-ink-muted transition-colors hover:text-ink"
                >
                    <span>View All Work</span>
                    <ActionArrow />
                </Link>
            </div>

            <div class="space-y-8">
                <article
                    v-for="(project, idx) in featuredProjects"
                    :key="project.slug"
                    v-reveal="idx * 70"
                    class="reveal-up pointer-spotlight group relative grid grid-cols-1 gap-6 border border-hairline bg-surface/40 p-6 transition-all duration-300 hover:border-hairline-strong hover:bg-surface/65 md:grid-cols-12 md:items-center md:p-8"
                    @pointermove="handlePointerGlow"
                >
                    <span class="pointer-events-none absolute top-2.5 left-2.5 h-2 w-2 border-t border-l border-hairline-strong transition-colors group-hover:border-signal" aria-hidden="true" />
                    <span class="pointer-events-none absolute right-2.5 bottom-2.5 h-2 w-2 border-r border-b border-hairline-strong transition-colors group-hover:border-signal" aria-hidden="true" />

                    <div class="space-y-3 md:col-span-8">
                        <div class="flex items-center gap-3 font-mono text-xs text-ink-muted">
                            <span class="inline-flex items-center gap-1.5 text-accent-ink">
                                <span class="h-1.5 w-1.5 rounded-full bg-signal" aria-hidden="true" />
                                <span>{{ String(idx + 1).padStart(2, '0') }}</span>
                            </span>
                            <span v-if="project.year">{{ project.year }}</span>
                            <span v-if="project.context">· {{ project.context }}</span>
                        </div>
                        <h3 class="font-display text-2xl font-medium tracking-tight text-ink">
                            {{ project.title }}
                        </h3>
                        <p class="max-w-2xl text-sm leading-relaxed text-ink-muted">
                            {{ project.summary }}
                        </p>
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            <span
                                v-for="tag in project.stack"
                                :key="tag"
                                class="border border-hairline bg-canvas px-2.5 py-0.5 font-mono text-[11px] text-ink-muted"
                            >
                                {{ tag }}
                            </span>
                        </div>
                    </div>

                    <div class="flex md:col-span-4 md:justify-end">
                        <Link
                            :href="`/projects/${project.slug}`"
                            class="btn-monograph btn-monograph-secondary group inline-flex min-h-11 items-center gap-2 border border-hairline-strong bg-canvas px-4 py-2.5 text-sm font-medium text-ink"
                        >
                            <span>Read Blueprint</span>
                            <ActionArrow />
                        </Link>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Closing Invitation -->
    <section>
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-8 sm:py-16 lg:py-24">
            <div
                v-reveal="0"
                class="reveal-up pointer-spotlight grid grid-cols-1 gap-7 border border-hairline bg-surface/45 p-5 sm:gap-8 sm:p-10 lg:grid-cols-12 lg:items-center"
                @pointerdown="handlePointerGlow"
                @pointermove="handlePointerGlow"
            >
                <div class="space-y-3 lg:col-span-7">
                    <SectionHeader :index="conversationIndex" label="Conversation" />
                    <StaggeredText
                        as="h2"
                        text="Open to full-stack opportunities, internships, and meaningful engineering conversations."
                        class="font-display text-2xl font-medium tracking-tight text-ink sm:text-3xl"
                        :word-delay="28"
                    />
                    <p class="max-w-xl text-sm leading-relaxed text-ink-muted sm:text-base">
                        Whether you're looking for a committed Laravel and Vue.js developer or want to discuss a practical software idea, feel free to reach out directly.
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap lg:col-span-5 lg:justify-end">
                    <Link
                        href="/contact"
                        class="btn-monograph btn-monograph-primary group inline-flex min-h-11 items-center justify-center gap-2 border border-ink bg-ink px-5 py-2.5 text-sm font-medium text-canvas"
                    >
                        <span>Send a Message</span>
                        <ActionArrow />
                    </Link>

                    <button
                        type="button"
                        data-cursor="copy"
                        class="btn-monograph btn-monograph-secondary inline-flex min-h-11 items-center justify-center gap-2 border border-hairline-strong bg-canvas px-4 py-2.5 text-sm font-medium text-ink"
                        @click="copy(portfolio.owner.email)"
                    >
                        <Check v-if="copied" class="h-4 w-4 text-signal" aria-hidden="true" />
                        <Copy v-else class="h-4 w-4 text-ink-muted" aria-hidden="true" />
                        <span>{{ copied ? 'Email Copied' : 'Copy Email' }}</span>
                    </button>

                    <a
                        v-if="portfolio.cvUrl"
                        :href="portfolio.cvUrl"
                        download="Abebe-Getachew-CV.pdf"
                        class="btn-monograph btn-monograph-secondary inline-flex min-h-11 items-center justify-center gap-2 border border-hairline-strong bg-canvas px-4 py-2.5 text-sm font-medium text-ink"
                    >
                        <Download class="h-4 w-4 text-signal" aria-hidden="true" />
                        <span>Download CV</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>

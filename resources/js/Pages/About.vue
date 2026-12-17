<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { Download } from '@lucide/vue';
import { computed } from 'vue';
import ActionArrow from '@/Components/ui/ActionArrow.vue';
import ArchitecturalImage from '@/Components/ui/ArchitecturalImage.vue';
import SectionHeader from '@/Components/ui/SectionHeader.vue';
import SocialIcon from '@/Components/ui/SocialIcon.vue';
import SocialLinks from '@/Components/ui/SocialLinks.vue';
import StaggeredText from '@/Components/ui/StaggeredText.vue';
import { handlePointerGlow } from '@/composables/usePointerGlow';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { SharedPageProps } from '@/types';

defineOptions({
    layout: AppLayout,
});

const page = usePage<SharedPageProps>();
const portfolio = computed(() => page.props.portfolio);
</script>

<template>
    <Head title="About">
        <meta
            head-key="description"
            name="description"
            content="About Abebe Getachew: BSc Software Engineering student at Wollo University (KIOT), Co-founder at Blaze Technology, full-stack capabilities, and CV."
        >
        <meta head-key="og:title" property="og:title" content="About — Abebe Getachew">
        <meta
            head-key="og:description"
            property="og:description"
            content="Academic foundation at Wollo University (KIOT), co-founding Blaze Technology, and full-stack development capabilities."
        >
    </Head>

    <!-- Header & Primary Portrait -->
    <section class="border-b border-hairline">
        <div class="mx-auto max-w-6xl px-4 py-9 sm:px-8 sm:py-12 md:py-16 lg:py-20">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-12 md:gap-12">
                <div v-reveal="0" class="reveal-up space-y-5 sm:space-y-6 md:col-span-7">
                    <SectionHeader index="01" label="Profile &amp; Journey" />

                    <h1 class="font-display text-3xl font-medium tracking-[-0.03em] text-ink sm:text-5xl">
                        <span class="reveal-line-wrap">
                            <span class="reveal-line">{{ portfolio.owner.name }}</span>
                        </span>
                    </h1>

                    <p class="max-w-xl text-[15px] leading-relaxed text-ink-muted sm:text-[17px]">
                        I am a fourth-year Software Engineering student at
                        <span class="text-ink">{{ portfolio.education.institution }}</span>,
                        focusing on full-stack web development with PHP, Laravel, Vue.js, JavaScript, HTML, CSS, and MySQL.
                    </p>

                    <p class="max-w-xl text-[15px] leading-relaxed text-ink-muted sm:text-base">
                        I enjoy turning practical ideas into structured, working software—paying close attention to clean database relationships, predictable backend logic, and accessible user interfaces.
                    </p>

                    <div class="grid grid-cols-1 gap-2.5 pt-2 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
                        <a
                            v-if="portfolio.cvUrl"
                            :href="portfolio.cvUrl"
                            download="Abebe-Getachew-CV.pdf"
                            class="btn-monograph btn-monograph-primary inline-flex min-h-11 items-center justify-center gap-2.5 border border-ink bg-ink px-5 py-2.5 text-sm font-medium text-canvas"
                        >
                            <Download class="h-4 w-4" aria-hidden="true" />
                            <span>Download CV</span>
                        </a>

                        <Link
                            href="/contact"
                            class="btn-monograph btn-monograph-secondary group inline-flex min-h-11 items-center justify-center gap-2 border border-hairline-strong bg-surface/60 px-5 py-2.5 text-sm font-medium text-ink"
                        >
                            <span>Get in Touch</span>
                            <ActionArrow />
                        </Link>
                    </div>
                </div>

                <div v-reveal="100" class="reveal-up flex md:col-span-5 md:justify-end">
                    <ArchitecturalImage
                        class="mx-auto w-full max-w-[300px] sm:max-w-[320px] md:mx-0 md:max-w-[340px]"
                        :src="portfolio.images.portrait"
                        :alt="`${portfolio.owner.name} studio portrait`"
                        image-class="object-cover object-top"
                        loading="eager"
                        :caption-left="portfolio.owner.location"
                        caption-right="4th-Year BSc SWE"
                    />
                </div>
            </div>
        </div>
    </section>

    <!-- Education & Blaze Technology Context -->
    <section class="border-b border-hairline bg-surface/35">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-8 sm:py-14 lg:py-20">
            <div class="mb-8 sm:mb-10">
                <SectionHeader
                    index="02"
                    label="Background"
                    title="Academic foundation &amp; builder experience."
                />
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <article
                    v-reveal="0"
                    class="reveal-up pointer-spotlight flex flex-col justify-between gap-6 border border-hairline bg-canvas p-5 sm:p-8"
                    @pointerdown="handlePointerGlow"
                    @pointermove="handlePointerGlow"
                >
                    <div class="space-y-3">
                        <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent-ink">
                            Education
                        </span>
                        <h3 class="font-display text-xl font-medium text-ink">
                            {{ portfolio.education.degree }}
                        </h3>
                        <p class="text-sm font-medium text-ink-muted">
                            {{ portfolio.education.institution }}
                        </p>
                        <p class="text-sm leading-relaxed text-ink-muted">
                            Building formal software engineering foundations in data structures, relational database design, software architecture, and collaborative development workflows.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-hairline pt-4 font-mono text-xs text-ink-muted">
                        <span>{{ portfolio.education.status }}</span>
                        <span>Expected {{ portfolio.education.expected_graduation }}</span>
                    </div>
                </article>

                <article
                    v-reveal="90"
                    class="reveal-up pointer-spotlight flex flex-col justify-between gap-6 border border-hairline bg-canvas p-5 sm:p-8"
                    @pointerdown="handlePointerGlow"
                    @pointermove="handlePointerGlow"
                >
                    <div class="space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-4">
                            <span class="font-mono text-[11px] uppercase tracking-[0.14em] text-accent-ink">
                                Venture Experience
                            </span>
                            <div class="inline-flex items-center border border-hairline bg-[#F5F4F0] px-3 py-1.5">
                                <img
                                    :src="portfolio.images.blazeLogo"
                                    alt="Blaze Technology logo"
                                    class="h-6 w-auto object-contain"
                                    loading="lazy"
                                >
                            </div>
                        </div>

                        <h3 class="font-display text-xl font-medium text-ink">
                            {{ portfolio.venture.role }}, {{ portfolio.venture.organization }}
                        </h3>

                        <p class="text-sm leading-relaxed text-ink-muted">
                            Co-founding Blaze Technology alongside university studies has given me practical experience collaborating on web applications, translating user requirements into structured technical solutions, and shipping real software as a team.
                        </p>
                    </div>

                    <div class="border-t border-hairline pt-4 font-mono text-xs text-ink-muted">
                        Entrepreneurial collaboration &amp; full-stack engineering
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Working Context & Honest Capabilities -->
    <section class="border-b border-hairline">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-8 sm:py-14 lg:py-20">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
                <div v-reveal="0" class="reveal-up space-y-5 lg:col-span-4">
                    <SectionHeader index="03" label="Technical Toolkit" />

                    <ArchitecturalImage
                        class="mx-auto w-full max-w-[320px] lg:mx-0"
                        :src="portfolio.images.workspace"
                        :alt="`${portfolio.owner.name} working at laptop`"
                        image-class="object-cover"
                        caption-left="Iterative full-stack development"
                    />
                </div>

                <div v-reveal="90" class="reveal-up space-y-8 lg:col-span-8 lg:border-l lg:border-hairline lg:pl-12">
                    <div class="space-y-3">
                        <h3 class="font-mono text-xs uppercase tracking-[0.14em] text-ink-muted">
                            Core Full-Stack Technologies
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            <span
                                v-for="tech in portfolio.capabilities.core"
                                :key="tech"
                                class="border border-hairline-strong bg-surface/60 px-3.5 py-2 font-mono text-xs font-medium text-ink"
                            >
                                {{ tech }}
                            </span>
                        </div>
                        <p class="text-sm leading-relaxed text-ink-muted">
                            My primary day-to-day focus: building server-driven and reactive web applications using PHP, Laravel, Vue.js, JavaScript, HTML, CSS, and MySQL.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-6 border-t border-hairline pt-6 sm:grid-cols-2">
                        <div class="space-y-3">
                            <h3 class="font-mono text-xs uppercase tracking-[0.14em] text-ink-muted">
                                Additional Technology
                            </h3>
                            <div class="flex flex-wrap gap-2">
                                <span
                                    v-for="item in portfolio.capabilities.additional"
                                    :key="item"
                                    class="border border-hairline bg-surface/40 px-3 py-1.5 font-mono text-xs text-ink"
                                >
                                    {{ item }}
                                </span>
                            </div>
                            <p class="text-xs leading-relaxed text-ink-muted">
                                Applied in academic coursework, scripting, and algorithmic problem solving.
                            </p>
                        </div>

                        <div class="space-y-3">
                            <h3 class="font-mono text-xs uppercase tracking-[0.14em] text-accent-ink">
                                Growing Interests
                            </h3>
                            <ul class="space-y-2 text-sm text-ink">
                                <li
                                    v-for="interest in portfolio.capabilities.growing_interests"
                                    :key="interest"
                                    class="flex items-center gap-2.5"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full bg-signal" aria-hidden="true" />
                                    <span>{{ interest }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Profiles Ledger -->
    <section>
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-8 sm:py-14 lg:py-20">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-12">
                <div class="space-y-3 md:col-span-4">
                    <SectionHeader index="04" label="Profiles" />
                    <StaggeredText
                        as="h2"
                        text="Elsewhere online."
                        class="font-display text-2xl font-medium tracking-tight text-ink sm:text-3xl"
                    />
                    <p class="text-sm leading-relaxed text-ink-muted">
                        Follow my code, technical notes, and updates across verified channels.
                    </p>
                </div>

                <div class="space-y-4 md:col-span-8">
                    <SocialLinks
                        :socials="portfolio.socials"
                        :platforms="['github', 'telegram', 'tiktok']"
                        variant="row"
                    />

                    <div class="flex items-center justify-between border-b border-hairline py-3 text-sm text-ink-muted">
                        <span class="flex items-center gap-3">
                            <SocialIcon platform="linkedin" />
                            <span class="font-medium text-ink">LinkedIn</span>
                            <span class="font-mono text-xs">{{ portfolio.socials.linkedin.handle }}</span>
                        </span>
                        <span class="font-mono text-[11px] uppercase tracking-wider">Handle</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

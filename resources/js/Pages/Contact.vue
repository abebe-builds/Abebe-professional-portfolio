<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';
import { Check, Copy, Download, Mail, MapPin, Phone } from '@lucide/vue';
import { computed } from 'vue';
import ActionArrow from '@/Components/ui/ActionArrow.vue';
import SectionHeader from '@/Components/ui/SectionHeader.vue';
import SocialIcon from '@/Components/ui/SocialIcon.vue';
import SocialLinks from '@/Components/ui/SocialLinks.vue';
import { useClipboard } from '@/composables/useClipboard';
import { handlePointerGlow } from '@/composables/usePointerGlow';
import AppLayout from '@/Layouts/AppLayout.vue';
import type { SharedPageProps } from '@/types';

defineOptions({
    layout: AppLayout,
});

const page = usePage<SharedPageProps>();
const portfolio = computed(() => page.props.portfolio);
const throttleError = computed(
    () => (page.props.errors as Record<string, string | undefined> | undefined)?.throttle ?? null,
);
const { copied, copy } = useClipboard();

const form = useForm({
    name: '',
    email: '',
    subject: '',
    message: '',
    website: '',
});

function submit(): void {
    form.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
}
</script>

<template>
    <Head title="Contact">
        <meta
            head-key="description"
            name="description"
            content="Contact Abebe Getachew for software engineering internships, full-stack web development roles, and technical collaborations."
        >
        <meta head-key="og:title" property="og:title" content="Contact — Abebe Getachew">
        <meta
            head-key="og:description"
            property="og:description"
            content="Send a message or connect directly via email, phone, GitHub, and Telegram."
        >
    </Head>

    <section class="mx-auto max-w-6xl px-4 py-9 sm:px-8 sm:py-12 md:py-16 lg:py-20">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-14">
            <!-- Direct Contact Information -->
            <div v-reveal="0" class="reveal-up space-y-6 sm:space-y-8 lg:col-span-5">
                <div class="space-y-3 sm:space-y-4">
                    <SectionHeader index="01" label="Contact" />

                    <h1 class="font-display text-3xl font-medium tracking-[-0.03em] text-ink sm:text-4xl">
                        <span class="reveal-line-wrap">
                            <span class="reveal-line">Let's start a conversation.</span>
                        </span>
                    </h1>

                    <p class="text-[15px] leading-relaxed text-ink-muted sm:text-base">
                        I welcome meaningful professional conversations around full-stack web development, software engineering internships, entry-level roles, and collaborative projects.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-3 border-y border-hairline py-4 sm:grid-cols-2 lg:block lg:divide-y lg:divide-hairline lg:py-0">
                    <div class="flex flex-wrap items-center justify-between gap-3 sm:col-span-2 lg:py-4">
                        <div class="flex min-w-0 items-center gap-3">
                            <Mail class="h-4 w-4 shrink-0 text-signal" aria-hidden="true" />
                            <div class="min-w-0">
                                <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-ink-muted">
                                    Email
                                </p>
                                <a
                                    :href="`mailto:${portfolio.owner.email}`"
                                    class="block truncate text-sm font-medium text-ink underline decoration-hairline-strong underline-offset-4 transition-colors hover:decoration-signal"
                                >
                                    {{ portfolio.owner.email }}
                                </a>
                            </div>
                        </div>

                        <button
                            type="button"
                            data-cursor="copy"
                            class="inline-flex h-10 shrink-0 items-center gap-1.5 border border-hairline bg-surface px-3 font-mono text-xs text-ink transition-colors hover:border-signal active:scale-95 lg:h-9"
                            @click="copy(portfolio.owner.email)"
                        >
                            <Check v-if="copied" class="h-3.5 w-3.5 text-signal" aria-hidden="true" />
                            <Copy v-else class="h-3.5 w-3.5 text-ink-muted" aria-hidden="true" />
                            <span>{{ copied ? 'Copied' : 'Copy' }}</span>
                        </button>
                    </div>

                    <div class="flex items-center gap-3 pt-2 sm:pt-0 lg:py-4">
                        <Phone class="h-4 w-4 shrink-0 text-signal" aria-hidden="true" />
                        <div class="min-w-0">
                            <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-ink-muted">
                                Phone
                            </p>
                            <a
                                :href="`tel:${portfolio.owner.phone}`"
                                class="font-mono text-sm text-ink transition-colors hover:text-accent-ink"
                            >
                                {{ portfolio.owner.phone }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 pt-2 sm:pt-0 lg:py-4">
                        <MapPin class="h-4 w-4 shrink-0 text-ink-muted" aria-hidden="true" />
                        <div class="min-w-0">
                            <p class="font-mono text-[10px] uppercase tracking-[0.14em] text-ink-muted">
                                Location
                            </p>
                            <p class="text-sm text-ink">
                                {{ portfolio.owner.location }} · {{ portfolio.owner.timezone }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-muted">
                        Alternative Channels
                    </p>
                    <SocialLinks
                        :socials="portfolio.socials"
                        :platforms="['github', 'telegram']"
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

                <div v-if="portfolio.cvUrl">
                    <a
                        :href="portfolio.cvUrl"
                        download="Abebe-Getachew-CV.pdf"
                        class="btn-monograph btn-monograph-secondary inline-flex min-h-11 items-center gap-2.5 border border-hairline-strong bg-surface/60 px-4 py-2.5 text-sm font-medium text-ink"
                    >
                        <Download class="h-4 w-4 text-signal" aria-hidden="true" />
                        <span>Download CV (PDF)</span>
                    </a>
                </div>
            </div>

            <!-- Validated Inertia Contact Form -->
            <div v-reveal="100" class="reveal-up lg:col-span-7">
                <form
                    class="pointer-spotlight space-y-5 border border-hairline bg-surface/40 p-4 sm:p-8"
                    novalidate
                    @pointerdown="handlePointerGlow"
                    @pointermove="handlePointerGlow"
                    @submit.prevent="submit"
                >
                    <div class="flex items-center justify-between border-b border-hairline pb-4">
                        <span class="font-mono text-xs uppercase tracking-[0.14em] text-ink-muted">
                            Direct Inquiry Form
                        </span>
                        <span class="h-2 w-2 rounded-full bg-signal" aria-hidden="true" />
                    </div>

                    <!-- Honeypot field for spam bots -->
                    <div class="sr-only" aria-hidden="true">
                        <label for="contact-website">Website</label>
                        <input
                            id="contact-website"
                            v-model="form.website"
                            type="text"
                            name="website"
                            tabindex="-1"
                            autocomplete="off"
                        >
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="contact-name" class="block font-mono text-xs uppercase tracking-wider text-ink">
                                Name
                            </label>
                            <input
                                id="contact-name"
                                v-model="form.name"
                                type="text"
                                name="name"
                                required
                                autocomplete="name"
                                placeholder="Your full name"
                                :aria-invalid="Boolean(form.errors.name)"
                                :aria-describedby="form.errors.name ? 'error-name' : undefined"
                                class="w-full border border-hairline-strong bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-muted/60 focus:border-signal focus:outline-none"
                            >
                            <p v-if="form.errors.name" id="error-name" class="text-xs text-red-600 dark:text-red-400">
                                {{ form.errors.name }}
                            </p>
                        </div>

                        <div class="space-y-1.5">
                            <label for="contact-email" class="block font-mono text-xs uppercase tracking-wider text-ink">
                                Email
                            </label>
                            <input
                                id="contact-email"
                                v-model="form.email"
                                type="email"
                                name="email"
                                required
                                autocomplete="email"
                                placeholder="you@example.com"
                                :aria-invalid="Boolean(form.errors.email)"
                                :aria-describedby="form.errors.email ? 'error-email' : undefined"
                                class="w-full border border-hairline-strong bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-muted/60 focus:border-signal focus:outline-none"
                            >
                            <p v-if="form.errors.email" id="error-email" class="text-xs text-red-600 dark:text-red-400">
                                {{ form.errors.email }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="contact-subject" class="block font-mono text-xs uppercase tracking-wider text-ink">
                            Subject / Context
                        </label>
                        <input
                            id="contact-subject"
                            v-model="form.subject"
                            type="text"
                            name="subject"
                            required
                            placeholder="Opportunity, collaboration, or question"
                            :aria-invalid="Boolean(form.errors.subject)"
                            :aria-describedby="form.errors.subject ? 'error-subject' : undefined"
                            class="w-full border border-hairline-strong bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-muted/60 focus:border-signal focus:outline-none"
                        >
                        <p v-if="form.errors.subject" id="error-subject" class="text-xs text-red-600 dark:text-red-400">
                            {{ form.errors.subject }}
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <label for="contact-message" class="block font-mono text-xs uppercase tracking-wider text-ink">
                            Message
                        </label>
                        <textarea
                            id="contact-message"
                            v-model="form.message"
                            name="message"
                            rows="6"
                            required
                            placeholder="Share context about your project, role, or inquiry..."
                            :aria-invalid="Boolean(form.errors.message)"
                            :aria-describedby="form.errors.message ? 'error-message' : undefined"
                            class="w-full resize-y border border-hairline-strong bg-canvas px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-muted/60 focus:border-signal focus:outline-none"
                        />
                        <p v-if="form.errors.message" id="error-message" class="text-xs text-red-600 dark:text-red-400">
                            {{ form.errors.message }}
                        </p>
                    </div>

                    <div
                        v-if="throttleError"
                        role="alert"
                        class="border border-red-500/40 bg-red-500/5 px-4 py-3 text-xs leading-relaxed text-red-700 dark:text-red-300"
                    >
                        {{ throttleError }}
                    </div>

                    <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between sm:gap-4">
                        <p class="font-mono text-[11px] text-ink-muted">
                            Protected by server validation &amp; rate limiting.
                        </p>

                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="btn-monograph btn-monograph-primary group inline-flex min-h-11 w-full items-center justify-center gap-2.5 border border-ink bg-ink px-6 py-2.5 text-sm font-medium text-canvas disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto"
                        >
                            <span>{{ form.processing ? 'Sending...' : 'Send Message' }}</span>
                            <ActionArrow />
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</template>

<script setup lang="ts">
import { ArrowUpRight } from '@lucide/vue';
import { computed } from 'vue';
import SocialIcon from '@/Components/ui/SocialIcon.vue';
import type { SocialPlatform, SocialProfile } from '@/types';

const props = withDefaults(
    defineProps<{
        socials: Record<SocialPlatform, SocialProfile>;
        platforms?: SocialPlatform[];
        variant?: 'compact' | 'row';
    }>(),
    {
        platforms: () => ['github', 'telegram', 'tiktok', 'linkedin'],
        variant: 'compact',
    },
);

const verifiedLinks = computed(() =>
    props.platforms
        .map((key) => ({ key, profile: props.socials[key] }))
        .filter((item): item is { key: SocialPlatform; profile: SocialProfile & { url: string } } =>
            Boolean(item.profile && item.profile.url),
        ),
);
</script>

<template>
    <ul
        :class="
            variant === 'row'
                ? 'flex flex-col divide-y divide-hairline border-y border-hairline'
                : 'flex flex-wrap items-center gap-2'
        "
    >
        <li v-for="item in verifiedLinks" :key="item.key">
            <a
                v-if="variant === 'row'"
                :href="item.profile.url"
                target="_blank"
                rel="noopener noreferrer"
                class="group flex min-h-11 items-center justify-between gap-4 py-3 text-sm text-ink transition-colors hover:text-accent-ink"
            >
                <span class="flex min-w-0 items-center gap-3">
                    <SocialIcon :platform="item.key" class="shrink-0 text-ink-muted transition-colors group-hover:text-signal" />
                    <span class="shrink-0 font-medium">{{ item.profile.label }}</span>
                    <span class="truncate font-mono text-xs text-ink-muted">{{ item.profile.handle }}</span>
                </span>
                <ArrowUpRight class="h-4 w-4 shrink-0 text-ink-muted transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5 group-hover:text-signal" aria-hidden="true" />
            </a>

            <a
                v-else
                :href="item.profile.url"
                target="_blank"
                rel="noopener noreferrer"
                :aria-label="`${item.profile.label} (${item.profile.handle})`"
                :title="`${item.profile.label}: ${item.profile.handle}`"
                class="inline-flex h-10 items-center gap-2 border border-hairline bg-surface/60 px-3 text-xs font-medium text-ink-muted transition-colors hover:border-hairline-strong hover:bg-surface hover:text-ink"
            >
                <SocialIcon :platform="item.key" />
                <span>{{ item.profile.label }}</span>
            </a>
        </li>
    </ul>
</template>

<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { X } from '@lucide/vue';
import { computed, onUnmounted, ref, watch } from 'vue';
import type { SharedPageProps } from '@/types';

const page = usePage<SharedPageProps>();
const visible = ref(false);
let dismissTimer: ReturnType<typeof setTimeout> | null = null;

const message = computed(() => page.props.flash.success ?? page.props.flash.error ?? null);
const isError = computed(() => Boolean(page.props.flash.error));

function clearTimer(): void {
    if (dismissTimer !== null) {
        clearTimeout(dismissTimer);
        dismissTimer = null;
    }
}

function dismiss(): void {
    clearTimer();
    visible.value = false;
}

watch(
    message,
    (next) => {
        clearTimer();
        if (next) {
            visible.value = true;
            dismissTimer = setTimeout(() => {
                visible.value = false;
                dismissTimer = null;
            }, 6000);
        } else {
            visible.value = false;
        }
    },
    { immediate: true },
);

onUnmounted(clearTimer);
</script>

<template>
    <Transition
        enter-active-class="transition duration-200 ease-out"
        enter-from-class="translate-y-2 opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition duration-150 ease-in"
        leave-from-class="translate-y-0 opacity-100"
        leave-to-class="translate-y-2 opacity-0"
    >
        <div
            v-if="visible && message"
            role="status"
            aria-live="polite"
            class="fixed right-4 left-4 bottom-24 z-50 flex max-w-sm items-start gap-3 border border-hairline-strong bg-canvas/95 p-4 shadow-lg backdrop-blur-md sm:left-auto md:bottom-6 md:right-6"
        >
            <span
                class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full"
                :class="isError ? 'bg-red-600' : 'bg-signal'"
                aria-hidden="true"
            />
            <p class="text-sm leading-snug text-ink">
                {{ message }}
            </p>
            <button
                type="button"
                aria-label="Dismiss notification"
                class="-mr-1 -mt-1 inline-flex h-7 w-7 shrink-0 items-center justify-center text-ink-muted transition-colors hover:text-ink"
                @click="dismiss"
            >
                <X class="h-4 w-4" aria-hidden="true" />
            </button>
        </div>
    </Transition>
</template>

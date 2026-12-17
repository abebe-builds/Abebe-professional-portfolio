<script setup lang="ts">
defineProps<{
    id: string;
}>();
</script>

<template>
    <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="1.65"
        stroke-linecap="round"
        stroke-linejoin="round"
        class="h-4 w-4 shrink-0"
        aria-hidden="true"
    >
        <!-- Laravel -->
        <template v-if="id === 'laravel'">
            <path d="M4 6.5 8 4.2l4 2.3v4.6l4-2.3 4 2.3v4.6l-8 4.6-8-4.6V6.5Z" />
            <path d="M4 6.5 8 8.8l4-2.3" />
            <path d="M8 8.8v6.9" />
            <path d="m12 11.1 4 2.3 4-2.3" />
        </template>

        <!-- Vue.js -->
        <template v-else-if="id === 'vue'">
            <path d="M3 5h4.5L12 13l4.5-8H21L12 20 3 5Z" />
            <path d="M7.5 5 12 13l4.5-8" />
        </template>

        <!-- PHP -->
        <template v-else-if="id === 'php'">
            <ellipse cx="12" cy="12" rx="9" ry="5.5" />
            <path d="M7.5 14v-4h1.8a1.2 1.2 0 0 1 0 2.4H7.5" />
            <path d="M12 9v5" />
            <path d="M12 11.5h2v2.5" />
            <path d="M16 14v-4h1.8a1.2 1.2 0 0 1 0 2.4H16" />
        </template>

        <!-- JavaScript -->
        <template v-else-if="id === 'javascript'">
            <rect x="4" y="4" width="16" height="16" rx="2" />
            <path d="M10.5 10.5v4.5a1.5 1.5 0 0 1-3 0" />
            <path d="M16.5 11a1.5 1.5 0 0 0-3 0c0 1.5 3 1.2 3 3a1.5 1.5 0 0 1-3 0" />
        </template>

        <!-- HTML -->
        <template v-else-if="id === 'html'">
            <path d="m8 8-4 4 4 4" />
            <path d="m16 8 4 4-4 4" />
            <path d="m13.5 6.5-3 11" />
        </template>

        <!-- CSS -->
        <template v-else-if="id === 'css'">
            <path d="M6 7h12l-1.2 10.5L12 19l-4.8-1.5L6 7Z" />
            <path d="M9 10.5h6l-.4 3.8-2.6.9-2.6-.9" />
        </template>

        <!-- MySQL -->
        <template v-else-if="id === 'mysql'">
            <ellipse cx="12" cy="6.5" rx="6.5" ry="2.5" />
            <path d="M5.5 6.5v11c0 1.4 2.9 2.5 6.5 2.5s6.5-1.1 6.5-2.5v-11" />
            <path d="M5.5 12c0 1.4 2.9 2.5 6.5 2.5s6.5-1.1 6.5-2.5" />
        </template>

        <!-- Python -->
        <template v-else>
            <path d="M12 4c-2.5 0-3.5 1-3.5 2.8V9h3.5v1H7.2C5.4 10 4 11.2 4 13.5S5.4 17 7.2 17H9v-2c0-1.6 1.2-2.8 3-2.8h3.5c1.4 0 2.5-1.1 2.5-2.5V6.8C18 5 15.5 4 12 4Z" />
            <path d="M12 20c2.5 0 3.5-1 3.5-2.8V15H12v-1h4.8c1.8 0 3.2-1.2 3.2-3.5S18.6 7 16.8 7H15v2c0 1.6-1.2 2.8-3 2.8H8.5C7.1 11.8 6 12.9 6 14.3v2.9C6 19 8.5 20 12 20Z" />
        </template>
    </svg>
</template>

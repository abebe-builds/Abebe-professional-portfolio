import { onMounted, ref } from 'vue';

export type ThemeMode = 'light' | 'dark';

const STORAGE_KEY = 'abebe-theme';
const theme = ref<ThemeMode>('light');
let initialized = false;

function applyTheme(next: ThemeMode): void {
    if (typeof document === 'undefined') {
        return;
    }

    document.documentElement.classList.toggle('dark', next === 'dark');

    const meta = document.querySelector<HTMLMetaElement>('meta[name="theme-color"]');
    if (meta) {
        meta.content = next === 'dark' ? '#111110' : '#F5F4F0';
    }
}

export function useTheme() {
    onMounted(() => {
        if (!initialized && typeof document !== 'undefined') {
            initialized = true;
            theme.value = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
            applyTheme(theme.value);
        }
    });

    function toggleTheme(): void {
        const next: ThemeMode = theme.value === 'dark' ? 'light' : 'dark';
        theme.value = next;
        applyTheme(next);

        try {
            localStorage.setItem(STORAGE_KEY, next);
        } catch {
            // Ignore storage restrictions
        }
    }

    return {
        theme,
        toggleTheme,
    };
}

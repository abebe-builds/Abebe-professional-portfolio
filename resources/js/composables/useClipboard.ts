import { onUnmounted, ref } from 'vue';

export function useClipboard(resetDelayMs = 2200) {
    const copied = ref(false);
    let timer: ReturnType<typeof setTimeout> | null = null;

    function clearTimer(): void {
        if (timer !== null) {
            clearTimeout(timer);
            timer = null;
        }
    }

    async function copy(text: string): Promise<boolean> {
        clearTimer();

        try {
            if (navigator.clipboard && window.isSecureContext) {
                await navigator.clipboard.writeText(text);
            } else {
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.setAttribute('readonly', '');
                textarea.style.position = 'fixed';
                textarea.style.opacity = '0';
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
            }

            copied.value = true;
            timer = setTimeout(() => {
                copied.value = false;
                timer = null;
            }, resetDelayMs);

            return true;
        } catch {
            copied.value = false;
            return false;
        }
    }

    onUnmounted(clearTimer);

    return {
        copied,
        copy,
    };
}

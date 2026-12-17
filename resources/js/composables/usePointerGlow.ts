const touchTimers = new WeakMap<HTMLElement, ReturnType<typeof setTimeout>>();

export function handlePointerGlow(event: PointerEvent): void {
    const target = event.currentTarget as HTMLElement | null;
    if (!target) {
        return;
    }

    const rect = target.getBoundingClientRect();
    if (rect.width <= 0 || rect.height <= 0) {
        return;
    }

    const x = ((event.clientX - rect.left) / rect.width) * 100;
    const y = ((event.clientY - rect.top) / rect.height) * 100;

    target.style.setProperty('--glow-x', `${Math.max(0, Math.min(100, x)).toFixed(1)}%`);
    target.style.setProperty('--glow-y', `${Math.max(0, Math.min(100, y)).toFixed(1)}%`);

    if (event.pointerType === 'touch') {
        target.classList.add('is-touch-glow');
        const prev = touchTimers.get(target);
        if (prev !== undefined) {
            clearTimeout(prev);
        }
        const timer = setTimeout(() => {
            target.classList.remove('is-touch-glow');
            touchTimers.delete(target);
        }, 560);
        touchTimers.set(target, timer);
    }
}

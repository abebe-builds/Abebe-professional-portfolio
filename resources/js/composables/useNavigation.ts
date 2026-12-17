import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { SharedPageProps } from '@/types';

export interface NavItem {
    index: string;
    label: string;
    href: string;
    description: string;
}

export function useNavigation() {
    const page = usePage<SharedPageProps>();
    const hasProjects = computed(() => page.props.portfolio.hasProjects);

    const navItems = computed<NavItem[]>(() => {
        const raw: Array<Omit<NavItem, 'index'>> = [
            { label: 'Overview', href: '/', description: 'Identity, stack architecture, and engineering approach' },
        ];

        if (hasProjects.value) {
            raw.push({ label: 'Work', href: '/projects', description: 'Selected software engineering builds & case studies' });
        }

        raw.push(
            { label: 'About', href: '/about', description: 'Academic journey at KIOT, Blaze Technology, and capabilities' },
            { label: 'Contact', href: '/contact', description: 'Direct channels and project/career inquiry form' },
        );

        return raw.map((item, idx) => ({
            ...item,
            index: String(idx + 1).padStart(2, '0'),
        }));
    });

    function isActive(href: string): boolean {
        const path = page.url.split('?')[0];
        if (href === '/') {
            return path === '/';
        }

        return path === href || path.startsWith(`${href}/`);
    }

    return {
        navItems,
        isActive,
    };
}

import type { StackLayerId } from '@/data/stackLayers';

export type TechCategory = StackLayerId | 'additional';

export interface TechNodeConfig {
    id: string;
    name: string;
    category: TechCategory;
    tierLabel: string;
    isAdditional?: boolean;
}

export const TECH_NODES: TechNodeConfig[] = [
    { id: 'php', name: 'PHP', category: 'application', tierLabel: 'Application Core' },
    { id: 'laravel', name: 'Laravel', category: 'application', tierLabel: 'Application Core' },
    { id: 'vue', name: 'Vue.js', category: 'interface', tierLabel: 'Interface Layer' },
    { id: 'javascript', name: 'JavaScript', category: 'interface', tierLabel: 'Interface Layer' },
    { id: 'html', name: 'HTML', category: 'interface', tierLabel: 'Interface Layer' },
    { id: 'css', name: 'CSS', category: 'interface', tierLabel: 'Interface Layer' },
    { id: 'mysql', name: 'MySQL', category: 'persistence', tierLabel: 'Persistence Foundation' },
    { id: 'python', name: 'Python', category: 'additional', tierLabel: 'Additional Technology', isAdditional: true },
];

export type StackLayerId = 'interface' | 'application' | 'persistence';

export interface StackLayer {
    id: StackLayerId;
    index: string;
    name: string;
    technologies: string[];
    summary: string;
    responsibility: string;
}

export const STACK_LAYERS: StackLayer[] = [
    {
        id: 'interface',
        index: '01',
        name: 'Interface Layer',
        technologies: ['Vue.js', 'JavaScript', 'HTML', 'CSS'],
        summary: 'Reactive components, semantic markup, and responsive layouts built for clarity and accessibility.',
        responsibility: 'Client state, accessible interactions, and visual hierarchy across desktop and mobile.',
    },
    {
        id: 'application',
        index: '02',
        name: 'Application Core',
        technologies: ['Laravel', 'PHP'],
        summary: 'Structured routing, request validation, middleware boundaries, and predictable server logic.',
        responsibility: 'Business rules, security boundaries, form handling, and clean controller-to-model flow.',
    },
    {
        id: 'persistence',
        index: '03',
        name: 'Persistence Foundation',
        technologies: ['MySQL'],
        summary: 'Normalized relational schemas, indexed queries, and migrations designed for long-term integrity.',
        responsibility: 'Relational data modeling, query efficiency, and dependable state persistence.',
    },
];

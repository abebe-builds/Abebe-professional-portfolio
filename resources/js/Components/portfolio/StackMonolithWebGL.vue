<script setup lang="ts">
import * as THREE from 'three';
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { useTheme } from '@/composables/useTheme';
import type { StackLayerId } from '@/data/stackLayers';

const props = withDefaults(
    defineProps<{
        activeLayer: StackLayerId;
        exploded?: boolean;
        explodeProgress?: number;
    }>(),
    {
        exploded: false,
        explodeProgress: 0,
    },
);

const emit = defineEmits<{
    ready: [];
    failed: [];
    selectLayer: [id: StackLayerId];
}>();

const { theme } = useTheme();
const containerRef = ref<HTMLDivElement | null>(null);

interface StratumResources {
    id: StackLayerId;
    group: THREE.Group;
    hitMesh: THREE.Mesh;
    material: THREE.MeshPhysicalMaterial | THREE.MeshStandardMaterial;
    edgeMaterials: THREE.LineBasicMaterial[];
    baseY: number;
    targetY: number;
    floatPhase: number;
}

let renderer: THREE.WebGLRenderer | null = null;
let scene: THREE.Scene | null = null;
let camera: THREE.PerspectiveCamera | null = null;
let assembly: THREE.Group | null = null;
let resizeObserver: ResizeObserver | null = null;
let intersectionObserver: IntersectionObserver | null = null;
let rafId: number | null = null;
let isVisible = true;
let isDocumentVisible = true;
let strata: StratumResources[] = [];
const disposables: Array<{ dispose: () => void }> = [];

const pointerTarget = { x: 0, y: 0 };
const pointerCurrent = { x: 0, y: 0 };
const dragTarget = { x: 0, y: 0 };
const dragCurrent = { x: 0, y: 0 };
let isDragging = false;
let dragStart = { x: 0, y: 0 };
let dragMoved = 0;
let isTouchViewport = false;

const raycaster = new THREE.Raycaster();
const pointerNdc = new THREE.Vector2();
const startTime = performance.now();

const LAYER_YAW: Record<StackLayerId, number> = {
    interface: -0.72,
    application: -0.62,
    persistence: -0.52,
};

function paletteForTheme(mode: 'light' | 'dark') {
    if (mode === 'dark') {
        return {
            topSlab: 0x292925,
            midFrame: 0x1f1f1c,
            basePlinth: 0x2c2c27,
            neutralEdge: 0x929088,
            signalEdge: 0xf05a28,
        };
    }

    return {
        topSlab: 0xfaf9f6,
        midFrame: 0xe6e3da,
        basePlinth: 0xd6d1c4,
        neutralEdge: 0x2c2b27,
        signalEdge: 0xf05a28,
    };
}

function updateThemeColors(): void {
    const palette = paletteForTheme(theme.value);

    for (const item of strata) {
        if (item.id === 'interface') {
            item.material.color.setHex(palette.topSlab);
        } else if (item.id === 'application') {
            item.material.color.setHex(palette.midFrame);
        } else {
            item.material.color.setHex(palette.basePlinth);
        }
    }

    updateActiveHighlight();
}

function updateActiveHighlight(): void {
    const palette = paletteForTheme(theme.value);

    for (const item of strata) {
        const active = item.id === props.activeLayer;
        item.edgeMaterials.forEach((edgeMat, idx) => {
            edgeMat.color.setHex(active ? palette.signalEdge : palette.neutralEdge);
            edgeMat.opacity = active ? (idx === 0 ? 1 : 0.72) : idx === 0 ? 0.34 : 0.2;
        });
    }
}

function addWireBox(
    group: THREE.Group,
    width: number,
    height: number,
    depth: number,
    yOffset: number,
    material: THREE.Material,
    edgeMaterials: THREE.LineBasicMaterial[],
    layerId?: StackLayerId,
): THREE.Mesh {
    const geo = new THREE.BoxGeometry(width, height, depth);
    const mesh = new THREE.Mesh(geo, material);
    mesh.position.y = yOffset;
    if (layerId) {
        mesh.userData = { layerId };
    }

    const edgesGeo = new THREE.EdgesGeometry(geo);
    const edgeMat = new THREE.LineBasicMaterial({
        color: 0x2c2b27,
        transparent: true,
        opacity: 0.35,
    });
    const edges = new THREE.LineSegments(edgesGeo, edgeMat);
    edges.position.y = yOffset;

    group.add(mesh, edges);
    edgeMaterials.push(edgeMat);
    disposables.push(geo, edgesGeo, edgeMat);

    return mesh;
}

function startLoop(): void {
    if (rafId !== null || !renderer || !scene || !camera || !isVisible || !isDocumentVisible) {
        return;
    }

    const animate = () => {
        if (!renderer || !scene || !camera || !assembly || !isVisible || !isDocumentVisible) {
            rafId = null;
            return;
        }

        const elapsed = (performance.now() - startTime) * 0.001;

        pointerCurrent.x += (pointerTarget.x - pointerCurrent.x) * 0.08;
        pointerCurrent.y += (pointerTarget.y - pointerCurrent.y) * 0.08;

        if (!isDragging) {
            const dragDecay = isTouchViewport ? 0.975 : 0.94;
            dragTarget.x *= dragDecay;
            dragTarget.y *= dragDecay;
        }
        dragCurrent.x += (dragTarget.x - dragCurrent.x) * 0.1;
        dragCurrent.y += (dragTarget.y - dragCurrent.y) * 0.1;

        const touchIdleYaw = isTouchViewport ? Math.sin(elapsed * 0.55) * 0.14 : 0;
        const touchIdlePitch = isTouchViewport ? Math.cos(elapsed * 0.42) * 0.04 : 0;

        const targetBaseYaw = LAYER_YAW[props.activeLayer];
        const desiredRotY = targetBaseYaw + pointerCurrent.x * 0.22 + dragCurrent.x + touchIdleYaw;
        const desiredRotX = 0.42 + pointerCurrent.y * 0.14 + dragCurrent.y + touchIdlePitch;

        assembly.rotation.y += (desiredRotY - assembly.rotation.y) * 0.09;
        assembly.rotation.x += (desiredRotX - assembly.rotation.x) * 0.09;

        const spreadFactor = props.exploded ? 1 : Math.min(1, Math.max(0, props.explodeProgress));
        const extraSpread = spreadFactor * 0.52;

        for (const item of strata) {
            const activeBump = item.id === props.activeLayer ? 0.07 : 0;
            const idleFloat = item.id === 'persistence' ? 0 : Math.sin(elapsed * 1.15 + item.floatPhase) * 0.022;

            if (item.id === 'interface') {
                item.targetY = item.baseY + extraSpread + activeBump + idleFloat;
            } else if (item.id === 'application') {
                item.targetY = item.baseY + activeBump * 0.5 + idleFloat * 0.6;
            } else {
                item.targetY = item.baseY - extraSpread - activeBump * 0.4;
            }

            item.group.position.y += (item.targetY - item.group.position.y) * 0.1;

            const targetScale = item.id === props.activeLayer ? 1.03 : 1;
            const nextScale = item.group.scale.x + (targetScale - item.group.scale.x) * 0.12;
            item.group.scale.set(nextScale, 1, nextScale);
        }

        renderer.render(scene, camera);
        rafId = requestAnimationFrame(animate);
    };

    rafId = requestAnimationFrame(animate);
}

function stopLoop(): void {
    if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
    }
}

function handlePointerDown(event: PointerEvent): void {
    isDragging = true;
    dragMoved = 0;
    dragStart = { x: event.clientX, y: event.clientY };
}

function handlePointerMove(event: PointerEvent): void {
    const el = containerRef.value;
    if (!el) {
        return;
    }

    if (isDragging) {
        const dx = event.clientX - dragStart.x;
        const dy = event.clientY - dragStart.y;
        dragMoved += Math.abs(dx) + Math.abs(dy);
        dragStart = { x: event.clientX, y: event.clientY };

        dragTarget.x = Math.max(-0.55, Math.min(0.55, dragTarget.x + dx * 0.0055));
        dragTarget.y = Math.max(-0.28, Math.min(0.28, dragTarget.y + dy * 0.004));
        return;
    }

    if (event.pointerType === 'touch') {
        return;
    }

    const rect = el.getBoundingClientRect();
    const normX = ((event.clientX - rect.left) / rect.width) * 2 - 1;
    const normY = ((event.clientY - rect.top) / rect.height) * 2 - 1;

    pointerTarget.x = Math.max(-1, Math.min(1, normX));
    pointerTarget.y = Math.max(-1, Math.min(1, normY));
}

function handlePointerUp(event: PointerEvent): void {
    const wasClick = isDragging && dragMoved < 8;
    isDragging = false;

    if (!wasClick) {
        return;
    }

    const el = containerRef.value;
    if (!el || !camera) {
        return;
    }

    const rect = el.getBoundingClientRect();
    pointerNdc.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
    pointerNdc.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

    raycaster.setFromCamera(pointerNdc, camera);
    const hits = raycaster.intersectObjects(
        strata.map((s) => s.hitMesh),
        false,
    );

    const hitLayer = hits[0]?.object?.userData?.layerId as StackLayerId | undefined;
    if (hitLayer) {
        emit('selectLayer', hitLayer);
    }
}

function handlePointerLeave(): void {
    isDragging = false;
    pointerTarget.x = 0;
    pointerTarget.y = 0;
}

function handleVisibilityChange(): void {
    isDocumentVisible = !document.hidden;
    if (isDocumentVisible && isVisible) {
        startLoop();
    } else {
        stopLoop();
    }
}

onMounted(() => {
    const el = containerRef.value;
    if (!el) {
        emit('failed');
        return;
    }

    try {
        const width = Math.max(el.clientWidth, 240);
        const height = Math.max(el.clientHeight, 240);
        isTouchViewport = window.matchMedia('(hover: none)').matches || width < 640;

        scene = new THREE.Scene();
        camera = new THREE.PerspectiveCamera(34, width / height, 0.1, 50);
        camera.position.set(0, 0.12, width < 420 ? 7.05 : 6.4);

        renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            powerPreference: 'high-performance',
        });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, width < 520 ? 1.5 : 2));
        renderer.setSize(width, height);
        el.appendChild(renderer.domElement);

        const ambientLight = new THREE.AmbientLight(0xffffff, 1.35);
        const keyLight = new THREE.DirectionalLight(0xfffaf2, 1.45);
        keyLight.position.set(4, 6, 5);
        const rimLight = new THREE.DirectionalLight(0xd9e2ec, 0.7);
        rimLight.position.set(-5, -2, -3);

        scene.add(ambientLight, keyLight, rimLight);

        assembly = new THREE.Group();
        assembly.rotation.set(0.42, LAYER_YAW[props.activeLayer], 0);

        const palette = paletteForTheme(theme.value);

        // 01 Interface Stratum: Frosted top plane + crisp UI viewport bezel
        const interfaceGroup = new THREE.Group();
        interfaceGroup.position.y = 0.7;
        const interfaceMat = new THREE.MeshPhysicalMaterial({
            color: palette.topSlab,
            roughness: 0.2,
            metalness: 0.04,
            transparent: true,
            opacity: 0.78,
        });
        const interfaceEdges: THREE.LineBasicMaterial[] = [];
        const interfaceHit = addWireBox(interfaceGroup, 2.08, 0.16, 2.08, 0, interfaceMat, interfaceEdges, 'interface');
        addWireBox(interfaceGroup, 1.42, 0.03, 1.42, 0.095, interfaceMat, interfaceEdges);
        disposables.push(interfaceMat);

        // 02 Application Core: Structural open-stepped frame + inner signal spine
        const appGroup = new THREE.Group();
        appGroup.position.y = 0;
        const appMat = new THREE.MeshStandardMaterial({
            color: palette.midFrame,
            roughness: 0.44,
            metalness: 0.08,
            transparent: true,
            opacity: 0.9,
        });
        const appEdges: THREE.LineBasicMaterial[] = [];
        const appHit = addWireBox(appGroup, 1.96, 0.28, 1.96, 0, appMat, appEdges, 'application');
        addWireBox(appGroup, 0.88, 0.22, 0.88, 0, appMat, appEdges);
        disposables.push(appMat);

        // 03 Persistence Foundation: Heavy grounded plinth + recessed upper datum
        const persistenceGroup = new THREE.Group();
        persistenceGroup.position.y = -0.74;
        const persistenceMat = new THREE.MeshStandardMaterial({
            color: palette.basePlinth,
            roughness: 0.65,
            metalness: 0.06,
        });
        const persistenceEdges: THREE.LineBasicMaterial[] = [];
        const persistenceHit = addWireBox(persistenceGroup, 2.16, 0.36, 2.16, 0, persistenceMat, persistenceEdges, 'persistence');
        addWireBox(persistenceGroup, 1.66, 0.08, 1.66, 0.22, persistenceMat, persistenceEdges);
        disposables.push(persistenceMat);

        strata = [
            {
                id: 'interface',
                group: interfaceGroup,
                hitMesh: interfaceHit,
                material: interfaceMat,
                edgeMaterials: interfaceEdges,
                baseY: 0.7,
                targetY: 0.7,
                floatPhase: 0,
            },
            {
                id: 'application',
                group: appGroup,
                hitMesh: appHit,
                material: appMat,
                edgeMaterials: appEdges,
                baseY: 0,
                targetY: 0,
                floatPhase: 1.4,
            },
            {
                id: 'persistence',
                group: persistenceGroup,
                hitMesh: persistenceHit,
                material: persistenceMat,
                edgeMaterials: persistenceEdges,
                baseY: -0.74,
                targetY: -0.74,
                floatPhase: 0,
            },
        ];

        for (const stratum of strata) {
            assembly.add(stratum.group);
        }

        scene.add(assembly);
        updateThemeColors();

        renderer.render(scene, camera);
        emit('ready');

        resizeObserver = new ResizeObserver((entries) => {
            const entry = entries[0];
            if (!entry || !renderer || !camera) {
                return;
            }
            const nextWidth = Math.max(Math.round(entry.contentRect.width), 200);
            const nextHeight = Math.max(Math.round(entry.contentRect.height), 200);
            isTouchViewport = window.matchMedia('(hover: none)').matches || nextWidth < 640;
            camera.aspect = nextWidth / nextHeight;
            camera.position.z = nextWidth < 420 ? 7.05 : 6.4;
            camera.updateProjectionMatrix();
            renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, nextWidth < 520 ? 1.5 : 2));
            renderer.setSize(nextWidth, nextHeight);
        });
        resizeObserver.observe(el);

        intersectionObserver = new IntersectionObserver(
            (entries) => {
                isVisible = entries[0]?.isIntersecting ?? true;
                if (isVisible && isDocumentVisible) {
                    startLoop();
                } else {
                    stopLoop();
                }
            },
            { threshold: 0.05 },
        );
        intersectionObserver.observe(el);

        document.addEventListener('visibilitychange', handleVisibilityChange);
        startLoop();
    } catch {
        emit('failed');
    }
});

watch(() => props.activeLayer, updateActiveHighlight);
watch(theme, updateThemeColors);

onBeforeUnmount(() => {
    stopLoop();
    document.removeEventListener('visibilitychange', handleVisibilityChange);
    resizeObserver?.disconnect();
    intersectionObserver?.disconnect();

    for (const item of disposables) {
        item.dispose();
    }

    if (renderer) {
        renderer.dispose();
        renderer.domElement.remove();
        renderer = null;
    }

    scene = null;
    camera = null;
    assembly = null;
    strata = [];
});
</script>

<template>
    <div
        ref="containerRef"
        class="h-full w-full cursor-grab touch-pan-y active:cursor-grabbing"
        aria-hidden="true"
        @pointerdown="handlePointerDown"
        @pointermove="handlePointerMove"
        @pointerup="handlePointerUp"
        @pointercancel="handlePointerLeave"
        @pointerleave="handlePointerLeave"
    />
</template>

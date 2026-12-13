<script setup lang="ts">
import { onMounted, onUnmounted, ref, watch } from 'vue';
import { prefersReducedMotion } from '@/lib/motion';

const props = withDefaults(
    defineProps<{
        value: number;
        duration?: number;
        suffix?: string;
        prefix?: string;
    }>(),
    {
        duration: 750,
        suffix: '',
        prefix: '',
    },
);

const el = ref<HTMLElement | null>(null);
const displayValue = ref(0);
let rafId: number | null = null;
let observer: IntersectionObserver | null = null;
let hasAnimated = false;

const animateTo = (target: number, from = 0) => {
    if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
    }

    if (prefersReducedMotion() || props.duration <= 0) {
        displayValue.value = target;
        return;
    }

    const start = performance.now();
    const step = (now: number) => {
        const progress = Math.min((now - start) / props.duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        displayValue.value = Math.round(from + (target - from) * eased);

        if (progress < 1) {
            rafId = requestAnimationFrame(step);
        } else {
            displayValue.value = target;
            rafId = null;
        }
    };

    rafId = requestAnimationFrame(step);
};

onMounted(() => {
    if (!el.value || prefersReducedMotion()) {
        displayValue.value = props.value;
        hasAnimated = true;
        return;
    }

    observer = new IntersectionObserver(
        (entries) => {
            if (entries.some((e) => e.isIntersecting) && !hasAnimated) {
                hasAnimated = true;
                animateTo(props.value, 0);
                observer?.disconnect();
            }
        },
        { threshold: 0.1 },
    );

    observer.observe(el.value);
});

watch(
    () => props.value,
    (next, prev) => {
        if (hasAnimated) {
            animateTo(next, prev ?? 0);
        }
    },
);

onUnmounted(() => {
    if (rafId !== null) cancelAnimationFrame(rafId);
    observer?.disconnect();
});
</script>

<template>
    <span ref="el" class="tabular-nums"
        >{{ prefix }}{{ displayValue.toLocaleString('en-US')
        }}{{ suffix }}</span
    >
</template>

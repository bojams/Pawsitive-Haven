<script setup lang="ts">
import { PawPrint } from '@lucide/vue';

withDefaults(
    defineProps<{
        size?: number;
        radius?: string;
        class?: string;
    }>(),
    { size: 40, radius: 'rounded-xl', class: '' },
);
</script>

<template>
    <div
        class="flex shrink-0 items-center justify-center bg-logo ring-1 ring-logo-line"
        :class="[radius, $props.class]"
        :style="{ width: `${size}px`, height: `${size}px` }"
    >
        <PawPrint
            :style="{ width: `${size / 2}px`, height: `${size / 2}px` }"
            class="text-logo-ink"
        />
    </div>
</template>

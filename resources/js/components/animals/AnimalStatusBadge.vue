<script setup lang="ts">
import StatusPill from '@/components/StatusPill.vue';
import { animalStatusLabels } from '@/lib/labels';
import type { AnimalStatus } from '@/types';

const props = defineProps<{ status: AnimalStatus; class?: string }>();

const tones = {
    available: 'mint',
    reserved: 'amber',
    adopted: 'rose',
    foster: 'leaf',
} as const;
</script>

<template>
    <StatusPill
        :label="animalStatusLabels[props.status]"
        :tone="tones[props.status]"
        :class="props.class"
    />
</template>

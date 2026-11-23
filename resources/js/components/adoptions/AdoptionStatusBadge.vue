<script setup lang="ts">
import StatusPill from '@/components/StatusPill.vue';
import { adoptionStatusLabels } from '@/lib/labels';
import type { AdoptionStatus } from '@/types';

const props = defineProps<{ status: AdoptionStatus; class?: string }>();

const tones = {
    pending: 'amber',
    approved: 'mint',
    rejected: 'rose',
    cancelled: 'neutral',
} as const;
</script>

<template>
    <StatusPill
        :label="adoptionStatusLabels[props.status]"
        :tone="tones[props.status]"
        :class="props.class"
    />
</template>

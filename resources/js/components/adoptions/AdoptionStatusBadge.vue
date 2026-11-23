<script setup lang="ts">
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import { adoptionStatusLabels } from '@/lib/labels';
import type { AdoptionStatus } from '@/types';

const props = defineProps<{ status: AdoptionStatus }>();

const variantClasses: Record<AdoptionStatus, string> = {
    pending:
        'border-transparent bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300',
    approved:
        'border-transparent bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300',
    rejected:
        'border-transparent bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300',
    cancelled:
        'border-transparent bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',
};

const label = computed(() => adoptionStatusLabels[props.status]);
</script>

<template>
    <Badge :class="variantClasses[status]">{{ label }}</Badge>
</template>
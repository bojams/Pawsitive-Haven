<script setup lang="ts">
import { computed } from 'vue';
import { Badge } from '@/components/ui/badge';
import { animalStatusLabels } from '@/lib/labels';
import type { AnimalStatus } from '@/types';

const props = defineProps<{ status: AnimalStatus }>();

const variantClasses: Record<AnimalStatus, string> = {
    available:
        'border-transparent bg-emerald-100 text-emerald-800 dark:bg-emerald-900/50 dark:text-emerald-300',
    reserved:
        'border-transparent bg-amber-100 text-amber-800 dark:bg-amber-900/50 dark:text-amber-300',
    adopted:
        'border-transparent bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-300',
    foster: 'border-transparent bg-purple-100 text-purple-800 dark:bg-purple-900/50 dark:text-purple-300',
};

const label = computed(() => animalStatusLabels[props.status]);
</script>

<template>
    <Badge :class="variantClasses[status]">{{ label }}</Badge>
</template>
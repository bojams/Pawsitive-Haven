<script setup lang="ts">
import type { HTMLAttributes } from 'vue';
import { cn } from '@/lib/utils';

const model = defineModel<string | number>();

defineProps<{ class?: HTMLAttributes['class'] }>();
</script>

<template>
    <textarea
        v-model="model"
        data-slot="textarea"
        :class="
            cn(
                'border-line bg-card text-heading placeholder:text-faint flex min-h-[82px] w-full rounded-lg border px-3.5 py-2.5 text-sm leading-5 shadow-card transition-colors outline-none focus-visible:border-brand focus-visible:ring-2 focus-visible:ring-brand/20 disabled:cursor-not-allowed disabled:opacity-50',
                $props.class,
            )
        "
    />
</template>

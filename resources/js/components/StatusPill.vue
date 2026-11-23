<script setup lang="ts">
import { cn } from '@/lib/utils';

const props = withDefaults(
    defineProps<{
        label: string;
        tone?:
            | 'mint'
            | 'amber'
            | 'rose'
            | 'leaf'
            | 'brand'
            | 'neutral'
            | 'logo';
        dot?: boolean;
        class?: string;
    }>(),
    { tone: 'mint', dot: true, class: '' },
);

const tones = {
    mint: 'bg-mint-soft text-mint-ink',
    amber: 'bg-amber-soft text-amber-ink',
    rose: 'bg-rose-soft text-rose-ink',
    leaf: 'bg-leaf-soft text-leaf',
    brand: 'bg-brand-soft text-brand',
    neutral: 'bg-neutral-soft text-body',
    logo: 'bg-logo text-logo-ink',
};

const dots = {
    mint: 'bg-mint-dot',
    amber: 'bg-amber-dot',
    rose: 'bg-rose-dot',
    leaf: 'bg-leaf',
    brand: 'bg-brand',
    neutral: 'bg-faint',
    logo: 'bg-logo-ink',
};
</script>

<template>
    <span
        :class="
            cn(
                'inline-flex h-[26px] items-center gap-1.5 rounded-full px-3 text-sm leading-[18px] font-medium tracking-[0.1px] whitespace-nowrap',
                tones[props.tone],
                props.class,
            )
        "
    >
        <span
            v-if="dot"
            class="size-2 rounded-full"
            :class="dots[props.tone]"
        />
        {{ label }}
    </span>
</template>

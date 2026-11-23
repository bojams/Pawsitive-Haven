<script setup lang="ts">
import { ChevronDown } from '@lucide/vue';
import { cn } from '@/lib/utils';
import type { SelectOption } from '@/types';

withDefaults(
    defineProps<{
        id?: string;
        options?: Array<SelectOption | string>;
        placeholder?: string;
        class?: string;
        name?: string;
    }>(),
    { options: () => [], placeholder: undefined, class: '', name: undefined },
);

const value = defineModel<string>({ default: '' });

const normalized = (option: SelectOption | string): SelectOption =>
    typeof option === 'string' ? { value: option, label: option } : option;
</script>

<template>
    <div class="relative">
        <select
            :id="id"
            :name="name"
            v-model="value"
            :class="
                cn(
                    'h-11 w-full appearance-none rounded-lg border border-line bg-card py-2.5 pr-9 pl-3.5 text-sm leading-5 text-heading shadow-card outline-none focus:border-brand focus:ring-2 focus:ring-brand/20',
                    $props.class,
                )
            "
        >
            <option v-if="placeholder" value="">{{ placeholder }}</option>
            <option
                v-for="option in options"
                :key="normalized(option).value"
                :value="normalized(option).value"
            >
                {{ normalized(option).label }}
            </option>
        </select>
        <ChevronDown
            class="pointer-events-none absolute top-1/2 right-3.5 size-4 -translate-y-1/2 text-faint"
        />
    </div>
</template>

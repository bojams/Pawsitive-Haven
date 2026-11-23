<script setup lang="ts">
import type { Component } from 'vue';
import { cn } from '@/lib/utils';

withDefaults(
    defineProps<{
        id?: string;
        name?: string;
        type?: string;
        placeholder?: string;
        icon?: Component;
        autocomplete?: string;
        tabindex?: number;
        required?: boolean;
        class?: string;
        inputClass?: string;
    }>(),
    {
        type: 'text',
        class: '',
        inputClass: '',
    },
);

const value = defineModel<string>({ default: '' });
</script>

<template>
    <div class="relative" :class="$props.class">
        <input
            :id="id"
            :name="name"
            :type="type"
            v-model="value"
            :placeholder="placeholder"
            :autocomplete="autocomplete"
            :tabindex="tabindex"
            :required="required"
            :class="
                cn(
                    'h-11 w-full rounded-lg border border-line bg-card py-2 pr-11 pl-3.5 text-sm leading-5 text-heading shadow-card outline-none placeholder:text-faint focus:border-brand focus:ring-2 focus:ring-brand/20',
                    inputClass,
                )
            "
        />
        <component
            :is="icon"
            v-if="icon"
            class="pointer-events-none absolute top-1/2 right-3.5 size-[18px] -translate-y-1/2 text-faint"
            aria-hidden="true"
        />
    </div>
</template>

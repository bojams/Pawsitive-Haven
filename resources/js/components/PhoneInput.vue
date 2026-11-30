<script setup lang="ts">
import type { Component } from 'vue';
import { ChevronDown } from '@lucide/vue';
import { computed, onMounted, ref, watch } from 'vue';
import { cn } from '@/lib/utils';

type Country = {
    dial: string;
    flag: string;
    name: string;
    example: string;
};

// Dial codes only — the visible input holds national digits and the hidden
// field submits dial code + national number as one digits-only value.
const countries: Country[] = [
    { dial: '62', flag: '🇮🇩', name: 'Indonesia', example: '81234567890' },
    { dial: '65', flag: '🇸🇬', name: 'Singapore', example: '91234567' },
    { dial: '60', flag: '🇲🇾', name: 'Malaysia', example: '1234567890' },
    { dial: '63', flag: '🇵🇭', name: 'Philippines', example: '9123456789' },
    { dial: '66', flag: '🇹🇭', name: 'Thailand', example: '812345678' },
    { dial: '84', flag: '🇻🇳', name: 'Vietnam', example: '912345678' },
    { dial: '1', flag: '🇺🇸', name: 'United States', example: '4155552671' },
    { dial: '44', flag: '🇬🇧', name: 'United Kingdom', example: '7412345678' },
    { dial: '61', flag: '🇦🇺', name: 'Australia', example: '412345678' },
    { dial: '64', flag: '🇳🇿', name: 'New Zealand', example: '212345678' },
    { dial: '91', flag: '🇮🇳', name: 'India', example: '9876543210' },
    { dial: '81', flag: '🇯🇵', name: 'Japan', example: '9012345678' },
    { dial: '82', flag: '🇰🇷', name: 'South Korea', example: '1012345678' },
    { dial: '86', flag: '🇨🇳', name: 'China', example: '13800138000' },
    { dial: '49', flag: '🇩🇪', name: 'Germany', example: '15123456789' },
    { dial: '33', flag: '🇫🇷', name: 'France', example: '612345678' },
    { dial: '31', flag: '🇳🇱', name: 'Netherlands', example: '612345678' },
    {
        dial: '971',
        flag: '🇦🇪',
        name: 'United Arab Emirates',
        example: '501234567',
    },
    { dial: '966', flag: '🇸🇦', name: 'Saudi Arabia', example: '501234567' },
    { dial: '55', flag: '🇧🇷', name: 'Brazil', example: '11987654321' },
    { dial: '27', flag: '🇿🇦', name: 'South Africa', example: '821234567' },
    { dial: '', flag: '🌐', name: 'Other', example: '1234567890' },
];

const MAX_DIGITS = 13;

const props = withDefaults(
    defineProps<{
        id?: string;
        name?: string;
        type?: string;
        icon?: Component;
        autocomplete?: string;
        tabindex?: number;
        required?: boolean;
        class?: string;
        inputClass?: string;
        modelValue?: string;
        defaultValue?: string | null;
    }>(),
    {
        type: 'tel',
        class: '',
        inputClass: '',
        modelValue: undefined,
        defaultValue: '',
    },
);

const emit = defineEmits<{
    'update:modelValue': [value: string];
}>();

const parse = (raw: string): { dial: string; national: string } => {
    const digits = raw.replace(/\D/g, '');
    const match = [...countries]
        .filter((country) => country.dial !== '')
        .sort((a, b) => b.dial.length - a.dial.length)
        .find((country) => digits.startsWith(country.dial));

    if (match) {
        let national = digits.slice(match.dial.length);
        if (match.dial === '62') national = national.replace(/^0/, '');

        return {
            dial: match.dial,
            national: national.slice(0, MAX_DIGITS - match.dial.length),
        };
    }

    // A leading 0 is an Indonesian local number; keep other codes untouched.
    if (!digits || digits.startsWith('0')) {
        return {
            dial: '62',
            national: digits.replace(/^0/, '').slice(0, MAX_DIGITS - 2),
        };
    }

    // Unknown country code: preserve the raw digits instead of guessing +62.
    return { dial: '', national: digits.slice(0, MAX_DIGITS) };
};

const initial = parse(props.modelValue ?? props.defaultValue ?? '');
const dialCode = ref(initial.dial);
const national = ref(initial.national);

const selected = computed(
    () =>
        countries.find((country) => country.dial === dialCode.value) ??
        countries[0],
);
const maxNational = computed(() => MAX_DIGITS - dialCode.value.length);
const fullValue = computed(() =>
    national.value ? `${dialCode.value}${national.value}` : '',
);

watch(
    () => props.modelValue,
    (next) => {
        if (next === undefined || next === fullValue.value) return;
        const parsed = parse(next);
        dialCode.value = parsed.dial;
        national.value = parsed.national;
    },
);

watch(
    () => props.defaultValue,
    (next) => {
        if (props.modelValue !== undefined || next === fullValue.value) return;
        const parsed = parse(next ?? '');
        dialCode.value = parsed.dial;
        national.value = parsed.national;
    },
);

// Keep v-model in sync with the normalized initial value (e.g. legacy "0812…").
onMounted(() => {
    if (
        props.modelValue !== undefined &&
        props.modelValue !== fullValue.value
    ) {
        emit('update:modelValue', fullValue.value);
    }
});

const sanitizeNational = (raw: string): { dial: string; national: string } => {
    // "+62 ..." pasted into the local field is a full international number.
    if (raw.trim().startsWith('+')) return parse(raw);

    let digits = raw.replace(/\D/g, '');

    // Accept both "0812..." and "62812..." without duplicating the code.
    if (digits.startsWith(dialCode.value)) {
        digits = digits.slice(dialCode.value.length);
    }
    if (dialCode.value === '62') digits = digits.replace(/^0/, '');

    return {
        dial: dialCode.value,
        national: digits.slice(0, maxNational.value),
    };
};

const onInput = (event: Event) => {
    const input = event.target as HTMLInputElement;
    const next = sanitizeNational(input.value);
    dialCode.value = next.dial;
    national.value = next.national;
    input.value = next.national;
    emit('update:modelValue', fullValue.value);
};

const onCountryChange = (event: Event) => {
    dialCode.value = (event.target as HTMLSelectElement).value;
    national.value = sanitizeNational(national.value).national;
    emit('update:modelValue', fullValue.value);
};
</script>

<template>
    <div :class="props.class">
        <div
            class="relative flex h-11 w-full items-stretch overflow-hidden rounded-lg border border-line bg-card shadow-card transition-colors outline-none focus-within:border-brand focus-within:ring-2 focus-within:ring-brand/20"
        >
            <div
                class="relative flex shrink-0 items-center border-r border-line bg-subtle"
            >
                <select
                    :id="id ? `${id}-country` : undefined"
                    :value="dialCode"
                    @change="onCountryChange"
                    aria-label="Country code"
                    class="h-full w-[104px] appearance-none bg-transparent pr-7 pl-3 text-sm leading-5 font-semibold text-heading outline-none"
                >
                    <option
                        v-for="country in countries"
                        :key="country.dial"
                        :value="country.dial"
                    >
                        {{
                            country.dial
                                ? `${country.flag} +${country.dial}`
                                : `${country.flag} Other`
                        }}
                    </option>
                </select>
                <ChevronDown
                    class="pointer-events-none absolute top-1/2 right-2 size-3.5 -translate-y-1/2 text-faint"
                    aria-hidden="true"
                />
            </div>
            <input
                :id="id"
                :type="type"
                :value="national"
                @input="onInput"
                :placeholder="selected.example"
                :autocomplete="autocomplete"
                :required="required"
                inputmode="numeric"
                pattern="[0-9]*"
                :tabindex="tabindex"
                :class="
                    cn(
                        'min-w-0 flex-1 bg-transparent px-3 text-sm leading-5 text-heading outline-none placeholder:text-faint',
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
        <input type="hidden" :name="name" :value="fullValue" />
    </div>
</template>

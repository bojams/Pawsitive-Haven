<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { PawPrint } from '@lucide/vue';
import { computed } from 'vue';
import StatusPill from '@/components/StatusPill.vue';
import {
    animalStatusLabels,
    formatAge,
    genderLabels,
    sizeLabels,
} from '@/lib/labels';
import { show } from '@/routes/catalog';
import type { Animal, AnimalStatus } from '@/types';

const props = defineProps<{ animal: Animal }>();

const photoUrl = computed(
    () => props.animal.photo_url ?? props.animal.photos?.[0]?.photo_url ?? null,
);

const tones: Record<AnimalStatus, 'mint' | 'amber' | 'rose' | 'leaf'> = {
    available: 'mint',
    reserved: 'amber',
    adopted: 'rose',
    foster: 'leaf',
};
</script>

<template>
    <article
        class="card-hover flex h-full flex-col overflow-hidden rounded-xl border border-line bg-card shadow-card hover:border-brand/30 hover:shadow-lg motion-reduce:transform-none"
    >
        <Link :href="show(animal.id)" class="group block">
            <div class="relative aspect-[4/3] w-full overflow-hidden bg-subtle">
                <img
                    v-if="photoUrl"
                    :src="photoUrl"
                    :alt="animal.name"
                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                />
                <div
                    v-else
                    class="flex h-full w-full items-center justify-center"
                >
                    <PawPrint class="size-12 text-faint/40" />
                </div>
                <StatusPill
                    class="absolute top-3 left-3"
                    :label="animalStatusLabels[animal.status]"
                    :tone="tones[animal.status]"
                />
            </div>
            <div class="flex flex-col gap-2 p-5">
                <div class="flex items-baseline justify-between gap-3">
                    <h3
                        class="font-display text-lg leading-[26px] font-semibold text-heading"
                    >
                        {{ animal.name }}
                    </h3>
                    <span class="text-sm leading-5 whitespace-nowrap text-body">
                        {{ formatAge(animal.age_months) }} •
                        {{ genderLabels[animal.gender] }}
                    </span>
                </div>
                <p class="truncate text-sm leading-5 text-body">
                    {{ animal.breed ?? 'Mixed breed' }}
                    <span v-if="animal.size">
                        • {{ sizeLabels[animal.size] }}</span
                    >
                </p>
            </div>
        </Link>
        <div class="mt-auto px-5 pt-2 pb-5">
            <Link
                :href="show(animal.id)"
                class="inline-flex h-11 w-full items-center justify-center rounded-lg bg-brand px-4 text-sm leading-5 font-semibold tracking-[0.1px] text-white shadow-card transition-colors hover:bg-brand/90"
            >
                Meet {{ animal.name }}
            </Link>
        </div>
    </article>
</template>

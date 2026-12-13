<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, Heart, PawPrint, Scale } from '@lucide/vue';
import { computed } from 'vue';
import StatusPill from '@/components/StatusPill.vue';
import { useCompare } from '@/composables/useCompare';
import { useFavorites } from '@/composables/useFavorites';
import {
    animalStatusLabels,
    formatAge,
    genderLabels,
    sizeLabels,
} from '@/lib/labels';
import { show } from '@/routes/catalog';
import type { Animal, AnimalStatus } from '@/types';

const props = defineProps<{ animal: Animal }>();

const { isFavorited, poppingId, toggleFavorite } = useFavorites();
const { isCompared, isFull, toggleCompare } = useCompare();

const photoUrl = computed(
    () => props.animal.photo_url ?? props.animal.photos?.[0]?.photo_url ?? null,
);

const favorited = computed(() => isFavorited(props.animal.id));
const compared = computed(() => isCompared(props.animal.id));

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
        <div class="relative aspect-[4/3] w-full overflow-hidden bg-subtle">
            <Link :href="show(animal.id)" class="group block h-full w-full">
                <img
                    v-if="photoUrl"
                    :src="photoUrl"
                    :alt="animal.name"
                    class="h-full w-full object-cover transition-transform duration-500 ease-out group-hover:scale-105"
                />
                <div
                    v-else
                    class="flex h-full w-full items-center justify-center"
                >
                    <PawPrint class="size-12 text-faint/40" />
                </div>
            </Link>
            <StatusPill
                class="pointer-events-none absolute top-3 left-3"
                :label="animalStatusLabels[animal.status]"
                :tone="tones[animal.status]"
            />
            <button
                type="button"
                class="absolute top-3 right-3 inline-flex h-9 items-center gap-1 rounded-full bg-card/90 px-2.5 text-xs font-semibold shadow-sm backdrop-blur transition-all hover:scale-105 active:scale-95"
                :class="[
                    favorited ? 'text-danger' : 'text-body hover:text-danger',
                    poppingId === animal.id ? 'animate-heart-pop' : '',
                ]"
                :aria-label="
                    favorited
                        ? `Remove ${animal.name} from favorites`
                        : `Save ${animal.name} to favorites`
                "
                :aria-pressed="favorited"
                @click.stop="toggleFavorite(animal.id)"
            >
                <Heart
                    class="size-4"
                    :class="favorited ? 'fill-current' : ''"
                />
                <span v-if="(animal.likes ?? 0) > 0" class="tabular-nums">{{
                    animal.likes
                }}</span>
            </button>
        </div>

        <Link :href="show(animal.id)" class="flex flex-col gap-2 p-5">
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
                <span v-if="animal.size"> • {{ sizeLabels[animal.size] }}</span>
            </p>
        </Link>

        <div class="mt-auto flex items-center gap-2 px-5 pt-2 pb-5">
            <Link
                :href="show(animal.id)"
                class="group inline-flex h-11 flex-1 items-center justify-center gap-1.5 rounded-lg bg-brand px-4 text-sm leading-5 font-semibold tracking-[0.1px] text-white shadow-card transition-all hover:bg-brand/90 active:scale-[0.98]"
            >
                Meet {{ animal.name }}
                <ArrowRight
                    class="size-4 transition-transform group-hover:translate-x-0.5"
                />
            </Link>
            <button
                type="button"
                class="inline-flex size-11 shrink-0 items-center justify-center rounded-lg border transition-all active:scale-95"
                :class="
                    compared
                        ? 'border-brand bg-brand-soft text-brand'
                        : 'border-line bg-card text-body hover:bg-subtle hover:text-heading disabled:opacity-40'
                "
                :disabled="!compared && isFull"
                :title="
                    compared
                        ? `Remove ${animal.name} from compare`
                        : isFull
                          ? 'Maximum 3 companions in compare tray'
                          : `Compare ${animal.name}`
                "
                :aria-label="
                    compared
                        ? `Remove ${animal.name} from comparison`
                        : `Compare ${animal.name}`
                "
                :aria-pressed="compared"
                @click="toggleCompare(animal)"
            >
                <Scale class="size-4" />
            </button>
        </div>
    </article>
</template>

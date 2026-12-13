<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ChevronLeft,
    ChevronRight,
    Expand,
    Heart,
    HeartHandshake,
    MapPin,
    PawPrint,
    ShieldCheck,
    Stethoscope,
    X,
} from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref, Transition } from 'vue';
import AdoptionStatusBadge from '@/components/adoptions/AdoptionStatusBadge.vue';
import AnimalStatusBadge from '@/components/animals/AnimalStatusBadge.vue';
import { useFavorites } from '@/composables/useFavorites';
import {
    animalStatusLabels,
    formatAgeLong,
    formatDate,
    genderLabels,
    sizeLabels,
} from '@/lib/labels';
import { create as applyCreate } from '@/routes/adoptions';
import { index as catalogIndex } from '@/routes/catalog';
import type { AdoptionStatus, Animal } from '@/types';

const props = defineProps<{
    animal: Animal;
    userApplication: {
        id: string;
        status: AdoptionStatus;
        review_notes: string | null;
        reviewed_by: string | null;
        updated_at: string;
        reviewer?: { id: string; name: string } | null;
    } | null;
}>();

const page = usePage();
const authUser = computed(
    () =>
        (page.props.auth as { user?: { role?: string } | null } | undefined)
            ?.user ?? null,
);
const canApply = computed(
    () => !authUser.value || authUser.value.role === 'adopter',
);
const isStaff = computed(
    () => authUser.value?.role === 'admin' || authUser.value?.role === 'staff',
);

const { isFavorited, poppingId, toggleFavorite } = useFavorites();
const favorited = computed(() => isFavorited(props.animal.id));

const photos = computed(() => props.animal.photos ?? []);
const activePhoto = ref(0);
const lightboxOpen = ref(false);

const photoUrl = computed(
    () =>
        photos.value[activePhoto.value]?.photo_url ??
        props.animal.photo_url ??
        null,
);

const prevPhoto = () => {
    if (photos.value.length < 2) return;
    activePhoto.value =
        (activePhoto.value - 1 + photos.value.length) % photos.value.length;
};

const nextPhoto = () => {
    if (photos.value.length < 2) return;
    activePhoto.value = (activePhoto.value + 1) % photos.value.length;
};

const onKeyDown = (event: KeyboardEvent) => {
    if (!lightboxOpen.value) return;
    if (event.key === 'Escape') lightboxOpen.value = false;
    if (event.key === 'ArrowLeft') prevPhoto();
    if (event.key === 'ArrowRight') nextPhoto();
};

onMounted(() => window.addEventListener('keydown', onKeyDown));
onUnmounted(() => window.removeEventListener('keydown', onKeyDown));

const hasWeight = computed(
    () =>
        props.animal.weight_kg !== null &&
        props.animal.weight_kg !== undefined &&
        props.animal.weight_kg !== '',
);

const meta = computed(() =>
    [
        props.animal.breed ?? 'Mixed breed',
        formatAgeLong(props.animal.age_months),
        genderLabels[props.animal.gender],
        props.animal.size
            ? hasWeight.value
                ? `${sizeLabels[props.animal.size]} (${Number(props.animal.weight_kg)} kg)`
                : sizeLabels[props.animal.size]
            : hasWeight.value
              ? `${Number(props.animal.weight_kg)} kg`
              : null,
    ]
        .filter(Boolean)
        .join(' • '),
);
</script>

<template>
    <Head :title="`Meet ${animal.name}`" />

    <div class="mx-auto max-w-[1280px] px-6 py-8">
        <Link
            :href="catalogIndex().url"
            class="mb-6 inline-flex h-11 items-center gap-2 px-2.5 text-sm leading-5 font-semibold tracking-[0.1px] text-brand hover:bg-brand-soft"
        >
            <ArrowLeft class="size-4" />
            Back to Animal Catalog
        </Link>

        <div class="grid gap-8 lg:grid-cols-2">
            <section class="flex flex-col gap-4">
                <div
                    class="group relative aspect-[4/3] overflow-hidden rounded-xl border border-line bg-subtle shadow-card"
                >
                    <Transition name="gallery-fade" mode="out-in">
                        <img
                            v-if="photoUrl"
                            :key="photoUrl"
                            :src="photoUrl"
                            :alt="animal.name"
                            class="h-full w-full cursor-zoom-in object-cover"
                            @click="lightboxOpen = true"
                        />
                        <div
                            v-else
                            key="placeholder"
                            class="flex h-full items-center justify-center"
                        >
                            <PawPrint class="size-16 text-faint/40" />
                        </div>
                    </Transition>
                    <AnimalStatusBadge
                        class="absolute top-4 left-4"
                        :status="animal.status"
                    />
                    <div class="absolute top-4 right-4 flex items-center gap-2">
                        <button
                            type="button"
                            class="inline-flex h-10 items-center gap-1.5 rounded-full bg-card/90 px-3 text-sm font-semibold shadow-sm backdrop-blur transition-all hover:scale-105 active:scale-95"
                            :class="[
                                favorited
                                    ? 'text-danger'
                                    : 'text-body hover:text-danger',
                                poppingId === animal.id
                                    ? 'animate-heart-pop'
                                    : '',
                            ]"
                            :aria-label="
                                favorited
                                    ? `Remove ${animal.name} from favorites`
                                    : `Save ${animal.name} to favorites`
                            "
                            :aria-pressed="favorited"
                            @click="toggleFavorite(animal.id)"
                        >
                            <Heart
                                class="size-4"
                                :class="favorited ? 'fill-current' : ''"
                            />
                            <span class="tabular-nums">{{
                                animal.likes ?? 0
                            }}</span>
                        </button>
                        <button
                            v-if="photoUrl"
                            type="button"
                            class="flex size-10 items-center justify-center rounded-full bg-card/90 text-body shadow-sm backdrop-blur transition-all hover:scale-105 hover:text-heading active:scale-95"
                            aria-label="Open fullscreen photo"
                            @click="lightboxOpen = true"
                        >
                            <Expand class="size-4" />
                        </button>
                    </div>
                </div>
                <div v-if="photos.length > 1" class="flex gap-3">
                    <button
                        v-for="(photo, index) in photos"
                        :key="photo.id"
                        type="button"
                        class="h-28 flex-1 overflow-hidden rounded-lg border-2 bg-subtle transition-all duration-200 hover:opacity-100 active:scale-[0.98]"
                        :class="
                            index === activePhoto
                                ? 'border-brand ring-2 ring-brand/20'
                                : 'border-line opacity-80'
                        "
                        @click="activePhoto = index"
                    >
                        <img
                            :src="photo.photo_url"
                            :alt="`${animal.name} photo ${index + 1}`"
                            class="h-full w-full object-cover"
                        />
                    </button>
                </div>
            </section>

            <section
                class="flex flex-col gap-6 rounded-xl border border-line bg-card p-8 shadow-card"
            >
                <div class="flex flex-col gap-2">
                    <div class="flex items-baseline justify-between gap-4">
                        <h1
                            class="font-display text-[32px] leading-10 font-bold tracking-[-0.25px] text-heading"
                        >
                            {{ animal.name }}
                        </h1>
                        <span class="text-sm leading-5 text-body">
                            ID #{{ animal.registry_code ?? animal.id }}
                        </span>
                    </div>
                    <p class="text-base leading-6 text-body">{{ meta }}</p>
                </div>

                <p class="text-base leading-6 text-heading">
                    {{
                        animal.description ??
                        'A welcoming companion awaiting a forever home.'
                    }}
                </p>

                <div
                    class="grid gap-4 border-t border-line pt-4 sm:grid-cols-2"
                >
                    <div class="flex items-start gap-3">
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-mint-soft"
                        >
                            <ShieldCheck class="size-5 text-mint-ink" />
                        </span>
                        <div class="flex flex-col">
                            <span
                                class="text-sm leading-[18px] font-medium tracking-[0.1px] text-heading"
                            >
                                Vaccination Status
                            </span>
                            <span class="text-sm leading-5 text-body">
                                {{
                                    animal.health_status ??
                                    (animal.vaccinated
                                        ? 'Complete (Up to date)'
                                        : 'Pending vaccination')
                                }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-leaf-soft"
                        >
                            <HeartHandshake class="size-5 text-leaf" />
                        </span>
                        <div class="flex flex-col">
                            <span
                                class="text-sm leading-[18px] font-medium tracking-[0.1px] text-heading"
                            >
                                Sterilization
                            </span>
                            <span class="text-sm leading-5 text-body">
                                {{
                                    animal.sterilized
                                        ? animal.microchipped
                                            ? 'Neutered & Microchipped'
                                            : 'Neutered & Spayed'
                                        : 'Awaiting sterilization'
                                }}
                            </span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 sm:col-span-2">
                        <span
                            class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-brand-soft"
                        >
                            <MapPin class="size-5 text-brand" />
                        </span>
                        <div class="flex flex-col">
                            <span
                                class="text-sm leading-[18px] font-medium tracking-[0.1px] text-heading"
                            >
                                Shelter Location
                            </span>
                            <span class="text-sm leading-5 text-body">
                                {{
                                    animal.shelter_location ??
                                    'Pawsitive Haven South Jakarta Sanctuary'
                                }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3 border-t border-line pt-4">
                    <div
                        v-if="userApplication"
                        class="flex flex-col gap-2 rounded-lg bg-subtle p-3"
                    >
                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm text-body">
                                You already applied for {{ animal.name }}.
                            </span>
                            <AdoptionStatusBadge
                                :status="userApplication.status"
                            />
                        </div>
                        <div
                            v-if="userApplication.status !== 'pending'"
                            class="border-t border-line pt-2"
                        >
                            <p
                                class="text-xs font-semibold tracking-[0.1px] text-body uppercase"
                            >
                                Shelter review
                            </p>
                            <p
                                class="mt-1 text-sm leading-5 whitespace-pre-line text-heading"
                            >
                                {{
                                    userApplication.review_notes ||
                                    'No review notes were provided.'
                                }}
                            </p>
                            <p class="mt-1 text-xs text-faint">
                                Reviewed
                                <template v-if="userApplication.reviewer">
                                    by {{ userApplication.reviewer.name }}
                                </template>
                                on {{ formatDate(userApplication.updated_at) }}
                            </p>
                        </div>
                    </div>
                    <div
                        v-else-if="!canApply"
                        class="rounded-lg bg-subtle p-3 text-center text-sm text-body"
                    >
                        Staff and admin accounts cannot submit adoption
                        applications.
                    </div>
                    <Link
                        v-else-if="animal.status === 'available'"
                        :href="applyCreate(animal.id).url"
                        class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-brand px-6 text-sm leading-5 font-semibold tracking-[0.1px] text-white shadow-card transition-colors hover:bg-brand/90"
                    >
                        <PawPrint class="size-5" />
                        Apply to Adopt {{ animal.name }}
                    </Link>
                    <div
                        v-else
                        class="rounded-lg bg-subtle p-3 text-center text-sm text-body"
                    >
                        {{ animal.name }} is currently
                        {{ animalStatusLabels[animal.status].toLowerCase() }}
                        and not accepting new adoption applications.
                    </div>
                    <p class="text-center text-sm leading-5 text-body">
                        No adoption fee • Includes starter health record &amp;
                        post-adoption support
                    </p>
                </div>
            </section>
        </div>

        <section
            v-if="isStaff"
            class="mt-8 rounded-xl border border-line bg-card p-6 shadow-card"
            aria-label="Staff veterinary medical notes"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span
                        class="flex size-9 items-center justify-center rounded-lg bg-brand-soft text-brand"
                    >
                        <Stethoscope class="size-5" />
                    </span>
                    <div>
                        <h2
                            class="font-display text-lg font-semibold text-heading"
                        >
                            Staff Veterinary Notes
                        </h2>
                        <p class="text-xs text-faint">
                            Visible only to shelter staff &amp; administrators
                            <template v-if="animal.creator">
                                • Added by {{ animal.creator.name }}
                            </template>
                        </p>
                    </div>
                </div>
            </div>

            <div
                v-if="animal.medical_notes?.length"
                class="mt-4 divide-y divide-line"
            >
                <div
                    v-for="note in animal.medical_notes"
                    :key="note.id"
                    class="flex flex-col gap-1 py-3 sm:flex-row sm:items-baseline sm:gap-4"
                >
                    <span
                        class="shrink-0 text-xs font-semibold tracking-wide text-brand uppercase"
                    >
                        {{ formatDate(note.note_date) }}
                    </span>
                    <p class="text-sm leading-6 text-heading">
                        {{ note.note }}
                    </p>
                </div>
            </div>
            <p v-else class="mt-4 text-sm text-faint">
                No veterinary notes have been recorded for
                {{ animal.name }} yet.
            </p>
        </section>

        <Transition
            enter-active-class="transition-opacity duration-200"
            leave-active-class="transition-opacity duration-150"
            enter-from-class="opacity-0"
            leave-to-class="opacity-0"
        >
            <div
                v-if="lightboxOpen && photoUrl"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4 backdrop-blur-sm"
                role="dialog"
                aria-modal="true"
                :aria-label="`${animal.name} photo viewer`"
                @click.self="lightboxOpen = false"
            >
                <button
                    type="button"
                    class="absolute top-4 right-4 flex size-11 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20"
                    aria-label="Close photo viewer"
                    @click="lightboxOpen = false"
                >
                    <X class="size-5" />
                </button>

                <button
                    v-if="photos.length > 1"
                    type="button"
                    class="absolute left-4 flex size-11 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20"
                    aria-label="Previous photo"
                    @click="prevPhoto"
                >
                    <ChevronLeft class="size-6" />
                </button>

                <div
                    class="flex max-h-[85vh] max-w-4xl flex-col items-center gap-3"
                >
                    <Transition name="gallery-fade" mode="out-in">
                        <img
                            :key="photoUrl"
                            :src="photoUrl"
                            :alt="animal.name"
                            class="max-h-[78vh] w-auto rounded-xl object-contain shadow-2xl"
                        />
                    </Transition>
                    <p
                        v-if="photos.length > 1"
                        class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white"
                    >
                        {{ activePhoto + 1 }} / {{ photos.length }}
                    </p>
                </div>

                <button
                    v-if="photos.length > 1"
                    type="button"
                    class="absolute right-4 flex size-11 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20"
                    aria-label="Next photo"
                    @click="nextPhoto"
                >
                    <ChevronRight class="size-6" />
                </button>
            </div>
        </Transition>
    </div>
</template>

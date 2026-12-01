<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    HeartHandshake,
    MapPin,
    PawPrint,
    ShieldCheck,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import AnimalStatusBadge from '@/components/animals/AnimalStatusBadge.vue';
import AdoptionStatusBadge from '@/components/adoptions/AdoptionStatusBadge.vue';
import {
    formatAgeLong,
    formatDate,
    genderLabels,
    sizeLabels,
} from '@/lib/labels';
import { index as catalogIndex } from '@/routes/catalog';
import { create as applyCreate } from '@/routes/adoptions';
import type { Animal, AdoptionStatus } from '@/types';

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
const authUser = computed(() => (page.props.auth as { user?: { role?: string } | null } | undefined)?.user ?? null);
const canApply = computed(() => !authUser.value || authUser.value.role === 'adopter');

const photos = computed(() => props.animal.photos ?? []);
const activePhoto = ref(0);
const photoUrl = computed(
    () =>
        photos.value[activePhoto.value]?.photo_url ??
        props.animal.photo_url ??
        null,
);

const meta = computed(() =>
    [
        props.animal.breed ?? 'Mixed breed',
        formatAgeLong(props.animal.age_months),
        genderLabels[props.animal.gender],
        props.animal.size
            ? `${sizeLabels[props.animal.size]} (${Number(props.animal.weight_kg ?? 0)} kg)`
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
                    class="relative aspect-[4/3] overflow-hidden rounded-xl border border-line bg-subtle shadow-card"
                >
                    <img
                        v-if="photoUrl"
                        :src="photoUrl"
                        :alt="animal.name"
                        class="h-full w-full object-cover"
                    />
                    <div v-else class="flex h-full items-center justify-center">
                        <PawPrint class="size-16 text-faint/40" />
                    </div>
                    <AnimalStatusBadge
                        class="absolute top-4 left-4"
                        :status="animal.status"
                    />
                </div>
                <div v-if="photos.length > 1" class="flex gap-3">
                    <button
                        v-for="(photo, index) in photos"
                        :key="photo.id"
                        type="button"
                        class="h-28 flex-1 overflow-hidden rounded-lg border-2 bg-subtle"
                        :class="
                            index === activePhoto
                                ? 'border-brand'
                                : 'border-line'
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
                    <Link
                        v-if="canApply && !userApplication"
                        :href="applyCreate(animal.id).url"
                        class="inline-flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-brand px-6 text-sm leading-5 font-semibold tracking-[0.1px] text-white shadow-card transition-colors hover:bg-brand/90"
                    >
                        <PawPrint class="size-5" />
                        Apply to Adopt {{ animal.name }}
                    </Link>
                    <div
                        v-else-if="userApplication"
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
                        v-else
                        class="rounded-lg bg-subtle p-3 text-center text-sm text-body"
                    >
                        Staff and admin accounts cannot submit adoption
                        applications.
                    </div>
                    <p class="text-center text-sm leading-5 text-body">
                        No adoption fee • Includes starter health record &amp;
                        post-adoption support
                    </p>
                </div>
            </section>
        </div>
    </div>
</template>

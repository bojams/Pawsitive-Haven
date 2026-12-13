<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Check, PawPrint, Scale, X } from '@lucide/vue';
import { Transition } from 'vue';
import AnimalStatusBadge from '@/components/animals/AnimalStatusBadge.vue';
import {
    Button,
    Dialog,
    DialogDescription,
    DialogHeader,
    DialogScrollContent,
    DialogTitle,
} from '@/components/ui';
import { useCompare } from '@/composables/useCompare';
import { formatAge, genderLabels, sizeLabels } from '@/lib/labels';
import { show as catalogShow } from '@/routes/catalog';
import type { Animal } from '@/types';

const {
    comparedAnimals,
    compareCount,
    compareOpen,
    maxCompare,
    removeCompare,
    clearCompare,
} = useCompare();

const photoOf = (animal: Animal) =>
    animal.photo_url ?? animal.photos?.[0]?.photo_url ?? null;
</script>

<template>
    <Transition
        enter-active-class="transition-all duration-300 ease-out"
        leave-active-class="transition-all duration-200 ease-in"
        enter-from-class="translate-y-6 opacity-0"
        leave-to-class="translate-y-6 opacity-0"
    >
        <div
            v-if="compareCount > 0"
            class="fixed inset-x-4 bottom-4 z-40 mx-auto max-w-[760px] rounded-2xl border border-line bg-card/95 p-3 shadow-xl backdrop-blur sm:inset-x-6"
            role="region"
            aria-label="Compare companions tray"
        >
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-brand-soft px-3 py-1 text-xs font-semibold text-brand"
                    >
                        <Scale class="size-3.5" />
                        Compare ({{ compareCount }}/{{ maxCompare }})
                    </span>

                    <div
                        v-for="animal in comparedAnimals"
                        :key="animal.id"
                        class="flex items-center gap-2 rounded-full border border-line bg-subtle py-1 pr-2 pl-1.5"
                    >
                        <img
                            v-if="photoOf(animal)"
                            :src="photoOf(animal)!"
                            :alt="animal.name"
                            class="size-6 rounded-full object-cover"
                        />
                        <span
                            v-else
                            class="flex size-6 items-center justify-center rounded-full bg-card"
                        >
                            <PawPrint class="size-3.5 text-faint" />
                        </span>
                        <span class="text-xs font-semibold text-heading">
                            {{ animal.name }}
                        </span>
                        <button
                            type="button"
                            class="rounded-full p-0.5 text-faint transition-colors hover:bg-card hover:text-heading"
                            :aria-label="`Remove ${animal.name} from comparison`"
                            @click="removeCompare(animal.id)"
                        >
                            <X class="size-3.5" />
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        @click="clearCompare"
                    >
                        Clear
                    </Button>
                    <Button
                        type="button"
                        size="sm"
                        :disabled="compareCount < 2"
                        @click="compareOpen = true"
                    >
                        <Scale class="size-4" />
                        Compare Now
                    </Button>
                </div>
            </div>
        </div>
    </Transition>

    <Dialog v-model:open="compareOpen">
        <DialogScrollContent class="sm:max-w-4xl">
            <DialogHeader>
                <DialogTitle>Compare Companions Side-by-Side</DialogTitle>
                <DialogDescription>
                    Review health status, size, age, and shelter details side by
                    side to find your best fit.
                </DialogDescription>
            </DialogHeader>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="w-36 py-3 pr-4 font-semibold text-body">
                                Attribute
                            </th>
                            <th
                                v-for="animal in comparedAnimals"
                                :key="animal.id"
                                class="min-w-[180px] px-3 py-3 align-top"
                            >
                                <div class="flex flex-col gap-2">
                                    <div
                                        class="relative aspect-[4/3] overflow-hidden rounded-lg bg-subtle"
                                    >
                                        <img
                                            v-if="photoOf(animal)"
                                            :src="photoOf(animal)!"
                                            :alt="animal.name"
                                            class="h-full w-full object-cover"
                                        />
                                        <div
                                            v-else
                                            class="flex h-full items-center justify-center"
                                        >
                                            <PawPrint
                                                class="size-8 text-faint/40"
                                            />
                                        </div>
                                        <button
                                            type="button"
                                            class="absolute top-2 right-2 rounded-full bg-black/60 p-1 text-white transition-colors hover:bg-black/80"
                                            :aria-label="`Remove ${animal.name}`"
                                            @click="removeCompare(animal.id)"
                                        >
                                            <X class="size-3.5" />
                                        </button>
                                    </div>
                                    <div
                                        class="flex items-center justify-between gap-2"
                                    >
                                        <span
                                            class="font-display text-base font-bold text-heading"
                                        >
                                            {{ animal.name }}
                                        </span>
                                        <AnimalStatusBadge
                                            :status="animal.status"
                                        />
                                    </div>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        <tr>
                            <td class="py-3 pr-4 font-medium text-body">
                                Species &amp; Breed
                            </td>
                            <td
                                v-for="animal in comparedAnimals"
                                :key="animal.id"
                                class="px-3 py-3 text-heading"
                            >
                                {{ animal.species }}
                                <span v-if="animal.breed" class="text-body">
                                    • {{ animal.breed }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 pr-4 font-medium text-body">Age</td>
                            <td
                                v-for="animal in comparedAnimals"
                                :key="animal.id"
                                class="px-3 py-3 text-heading"
                            >
                                {{ formatAge(animal.age_months) }}
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 pr-4 font-medium text-body">
                                Gender
                            </td>
                            <td
                                v-for="animal in comparedAnimals"
                                :key="animal.id"
                                class="px-3 py-3 text-heading"
                            >
                                {{ genderLabels[animal.gender] }}
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 pr-4 font-medium text-body">
                                Size &amp; Weight
                            </td>
                            <td
                                v-for="animal in comparedAnimals"
                                :key="animal.id"
                                class="px-3 py-3 text-heading"
                            >
                                {{
                                    animal.size ? sizeLabels[animal.size] : '—'
                                }}
                                <template
                                    v-if="
                                        animal.weight_kg !== null &&
                                        animal.weight_kg !== ''
                                    "
                                >
                                    ({{ Number(animal.weight_kg) }} kg)
                                </template>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 pr-4 font-medium text-body">
                                Vaccinated
                            </td>
                            <td
                                v-for="animal in comparedAnimals"
                                :key="animal.id"
                                class="px-3 py-3"
                            >
                                <span
                                    v-if="animal.vaccinated"
                                    class="inline-flex items-center gap-1 font-medium text-approve"
                                >
                                    <Check class="size-4" /> Yes
                                </span>
                                <span v-else class="text-faint">Pending</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 pr-4 font-medium text-body">
                                Sterilized
                            </td>
                            <td
                                v-for="animal in comparedAnimals"
                                :key="animal.id"
                                class="px-3 py-3"
                            >
                                <span
                                    v-if="animal.sterilized"
                                    class="inline-flex items-center gap-1 font-medium text-approve"
                                >
                                    <Check class="size-4" /> Yes
                                </span>
                                <span v-else class="text-faint">Awaiting</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 pr-4 font-medium text-body">
                                Microchipped
                            </td>
                            <td
                                v-for="animal in comparedAnimals"
                                :key="animal.id"
                                class="px-3 py-3"
                            >
                                <span
                                    v-if="animal.microchipped"
                                    class="inline-flex items-center gap-1 font-medium text-approve"
                                >
                                    <Check class="size-4" /> Yes
                                </span>
                                <span v-else class="text-faint">No</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="py-3 pr-4 font-medium text-body">
                                Location
                            </td>
                            <td
                                v-for="animal in comparedAnimals"
                                :key="animal.id"
                                class="px-3 py-3 text-body"
                            >
                                {{
                                    animal.shelter_location ??
                                    'South Jakarta Sanctuary'
                                }}
                            </td>
                        </tr>
                        <tr>
                            <td class="py-4 pr-4" />
                            <td
                                v-for="animal in comparedAnimals"
                                :key="animal.id"
                                class="px-3 py-4"
                            >
                                <Link
                                    :href="catalogShow(animal.id).url"
                                    class="inline-flex h-10 w-full items-center justify-center rounded-lg bg-brand px-4 text-sm font-semibold text-white transition-all hover:bg-brand/90 active:scale-[0.98]"
                                    @click="compareOpen = false"
                                >
                                    Meet {{ animal.name }}
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </DialogScrollContent>
    </Dialog>
</template>

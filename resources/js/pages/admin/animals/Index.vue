<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Eye, Pencil, Plus, Trash2 } from '@lucide/vue';
import AppLayout from '@/layouts/AppLayout.vue';
import AnimalFormPanel from './AnimalFormPanel.vue';
import AnimalStatusBadge from '@/components/animals/AnimalStatusBadge.vue';
import Pagination from '@/components/Pagination.vue';
import { Button } from '@/components/ui/button';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { index, destroy, edit } from '@/routes/admin/animals';
import { show as catalogShow } from '@/routes/catalog';
import type { Animal, Paginated, SelectOption } from '@/types';

const props = defineProps<{
    animals: Paginated<Animal>;
    filters: { search?: string; status?: string };
    statusOptions: SelectOption[];
    options: {
        genders: SelectOption[];
        sizes: SelectOption[];
        statuses: SelectOption[];
    };
    editingAnimal?: Animal | null;
}>();

const healthSummary = (animal: Animal) =>
    [
        animal.vaccinated ? 'Vaccinated' : 'Not vaccinated',
        animal.sterilized
            ? animal.gender === 'female'
                ? 'Spayed'
                : 'Neutered'
            : 'Not sterilized',
    ].join(' • ');

const deleteAnimal = (animal: Animal) => {
    if (window.confirm(`Delete ${animal.name} from the registry?`)) {
        router.delete(destroy.url(animal.id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Animal Registry" />

    <AppLayout title="Animal Registry">
        <template #actions>
            <Button as-child>
                <Link :href="index().url">
                    <Plus class="size-[14px]" />
                    Add Animal
                </Link>
            </Button>
        </template>

        <section
            class="overflow-hidden rounded-xl border border-line bg-card shadow-card"
        >
            <Table>
                <TableHeader>
                    <TableRow class="bg-subtle">
                        <TableHead class="h-[52px] px-6">Animal</TableHead>
                        <TableHead class="h-[52px] px-6"
                            >Species &amp; Breed</TableHead
                        >
                        <TableHead class="h-[52px] px-6">Health</TableHead>
                        <TableHead class="h-[52px] px-6">Status</TableHead>
                        <TableHead class="h-[52px] px-6 text-right"
                            >Actions</TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="animal in animals.data" :key="animal.id">
                        <TableCell class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <img
                                    v-if="animal.photos?.[0]"
                                    :src="animal.photos[0].photo_url"
                                    :alt="animal.name"
                                    class="size-11 shrink-0 rounded-lg border border-line object-cover"
                                />
                                <span
                                    v-else
                                    class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-subtle text-xs text-faint"
                                >
                                    {{ animal.registry_code ?? 'PH' }}
                                </span>
                                <div class="flex flex-col">
                                    <span class="font-medium text-heading">{{
                                        animal.name
                                    }}</span>
                                    <span class="text-xs text-body">
                                        {{
                                            animal.registry_code ??
                                            `ID #${animal.id}`
                                        }}
                                    </span>
                                </div>
                            </div>
                        </TableCell>
                        <TableCell class="px-6 py-4 text-body">
                            {{ animal.species }}
                            <template v-if="animal.breed">
                                • {{ animal.breed }}</template
                            >
                        </TableCell>
                        <TableCell class="px-6 py-4 text-body">
                            {{ healthSummary(animal) }}
                        </TableCell>
                        <TableCell class="px-6 py-4">
                            <AnimalStatusBadge :status="animal.status" />
                        </TableCell>
                        <TableCell class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <Link
                                    :href="catalogShow(animal.id).url"
                                    class="inline-flex size-11 items-center justify-center rounded-lg border border-line bg-card text-heading transition-colors hover:bg-subtle"
                                    :aria-label="`View ${animal.name}`"
                                >
                                    <Eye class="size-[18px]" />
                                </Link>
                                <Link
                                    :href="edit(animal.id).url"
                                    class="inline-flex size-11 items-center justify-center rounded-lg border border-line bg-card text-brand transition-colors hover:bg-subtle"
                                    :aria-label="`Edit ${animal.name}`"
                                >
                                    <Pencil class="size-[18px]" />
                                </Link>
                                <button
                                    type="button"
                                    class="inline-flex size-11 items-center justify-center rounded-lg border border-line bg-card text-danger transition-colors hover:bg-subtle"
                                    :aria-label="`Delete ${animal.name}`"
                                    @click="deleteAnimal(animal)"
                                >
                                    <Trash2 class="size-[18px]" />
                                </button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="animals.data.length === 0">
                        <TableCell
                            colspan="5"
                            class="px-6 py-12 text-center text-body"
                        >
                            No animals in the registry yet.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </section>

        <Pagination
            class="mt-6"
            :paginator="animals"
            variant="simple"
            noun="animals"
        />

        <AnimalFormPanel
            class="mt-6"
            :key="editingAnimal?.id ?? 'new'"
            :animal="editingAnimal"
            :status-options="statusOptions"
            :options="options"
        />
    </AppLayout>
</template>

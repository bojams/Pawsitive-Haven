<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { Search, RefreshCw } from '@lucide/vue';
import { useDebounceFn, useMediaQuery } from '@vueuse/core';
import { computed, reactive, watch } from 'vue';
import AnimalCard from '@/components/animals/AnimalCard.vue';
import IconInput from '@/components/IconInput.vue';
import Pagination from '@/components/Pagination.vue';
import SelectField from '@/components/SelectField.vue';
import { Button, Label } from '@/components/ui';
import { index } from '@/routes/catalog';
import type { Animal, Paginated, SelectOption } from '@/types';

const props = defineProps<{
    animals: Paginated<Animal>;
    filters: {
        search?: string;
        species?: string;
        gender?: string;
        size?: string;
        status?: string;
        sort?: string;
    };
    speciesOptions: string[];
    options: {
        genders: SelectOption[];
        sizes: SelectOption[];
        statuses: SelectOption[];
    };
}>();

// Laravel's `$request->only()` returns a JSON array when there are no query
// params, so treat that as "no filters" instead of reading Array.prototype.sort.
const initialFilters: Partial<{
    search: string;
    species: string;
    gender: string;
    size: string;
    status: string;
    sort: string;
}> = Array.isArray(props.filters) ? {} : props.filters;

const form = reactive({
    search: initialFilters.search ?? '',
    species: initialFilters.species ?? '',
    gender: initialFilters.gender ?? '',
    size: initialFilters.size ?? '',
    status: initialFilters.status ?? '',
    sort: initialFilters.sort ?? 'newest',
});

const sortOptions = [
    { value: 'newest', label: 'Newest Arrivals' },
    { value: 'oldest', label: 'Oldest Arrivals' },
    { value: 'name', label: 'Name (A–Z)' },
    { value: 'popular', label: 'Most Viewed' },
];

const submit = () => {
    router.visit(index().url, {
        data: { ...form },
        preserveState: true,
        preserveScroll: true,
        only: ['animals', 'filters'],
    });
};

const debouncedSubmit = useDebounceFn(submit, 300);
const isDesktop = useMediaQuery('(min-width: 640px)');
const searchPlaceholder = computed(() =>
    isDesktop.value ? 'e.g. Barnaby, Tabby, Beagle...' : 'Name or breed...',
);

watch(
    () => ({ ...form }),
    () => debouncedSubmit(),
    { deep: true },
);

const clearFilters = () => {
    form.search = '';
    form.species = '';
    form.gender = '';
    form.size = '';
    form.status = '';
    form.sort = 'newest';
};
</script>

<template>
    <Head title="Find your new best friend" />

    <div class="mx-auto max-w-[1280px] px-4 py-8 sm:px-6">
        <section class="mb-8 flex max-w-[720px] flex-col gap-2">
            <h1
                class="font-display text-[28px] leading-[34px] font-bold tracking-[-0.25px] text-heading sm:text-[36px] sm:leading-[44px] sm:tracking-[-0.5px]"
            >
                Find your new best friend
            </h1>
            <p class="text-sm leading-5 text-body sm:text-base sm:leading-6">
                <span class="sm:hidden">
                    Health-checked rescue dogs and cats ready for adoption.
                </span>
                <span class="hidden sm:inline">
                    Every dog and cat in our care is vaccinated, health-checked,
                    and ready to bring warmth to a loving home.
                </span>
            </p>
        </section>

        <section
            class="mb-8 rounded-xl border border-line bg-card p-5 shadow-card"
            aria-label="Search and filter animals"
        >
            <div
                class="grid gap-3 sm:grid-cols-2 md:grid-cols-[minmax(0,1.6fr)_repeat(4,minmax(0,1fr))] md:gap-4"
            >
                <div class="flex flex-col gap-1.5 sm:col-span-2 md:col-span-1">
                    <Label for="catalog-search">Search by name or breed</Label>
                    <IconInput
                        id="catalog-search"
                        v-model="form.search"
                        :icon="Search"
                        :placeholder="searchPlaceholder"
                    />
                </div>
                <div class="flex flex-col gap-1.5">
                    <Label for="catalog-species">Species</Label>
                    <SelectField
                        id="catalog-species"
                        v-model="form.species"
                        :options="speciesOptions"
                        placeholder="All Species"
                    />
                </div>
                <div class="flex flex-col gap-1.5">
                    <Label for="catalog-gender">Gender</Label>
                    <SelectField
                        id="catalog-gender"
                        v-model="form.gender"
                        :options="options.genders"
                        placeholder="Any Gender"
                    />
                </div>
                <div class="flex flex-col gap-1.5">
                    <Label for="catalog-size">Size</Label>
                    <SelectField
                        id="catalog-size"
                        v-model="form.size"
                        :options="options.sizes"
                        placeholder="All Sizes"
                    />
                </div>
                <div class="flex flex-col gap-1.5">
                    <Label for="catalog-status">Status</Label>
                    <SelectField
                        id="catalog-status"
                        v-model="form.status"
                        :options="options.statuses"
                        placeholder="All Statuses"
                    />
                </div>
            </div>

            <div
                class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-3"
            >
                <p class="text-sm leading-5 text-body">
                    Showing {{ animals.total }}
                    {{
                        animals.total === 1
                            ? 'rescue companion'
                            : 'rescue companions'
                    }}
                </p>
                <div class="flex items-center gap-3">
                    <Label for="catalog-sort" class="text-body">Sort by</Label>
                    <SelectField
                        id="catalog-sort"
                        v-model="form.sort"
                        :options="sortOptions"
                        class="w-[150px]"
                    />
                </div>
            </div>
        </section>

        <section
            class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
            aria-label="Rescue animal catalog"
        >
            <div
                v-for="(animal, index) in animals.data"
                :key="animal.id"
                v-reveal="index * 60"
                class="h-full"
            >
                <AnimalCard :animal="animal" />
            </div>
        </section>

        <div
            v-if="animals.data.length === 0"
            class="mt-6 rounded-xl border border-line bg-card p-12 text-center shadow-card"
        >
            <p class="font-display text-lg font-semibold text-heading">
                No companions found
            </p>
            <p class="mt-1 text-sm text-body">
                Try adjusting your search or filters.
            </p>
            <div class="mt-4">
                <Button @click="clearFilters">
                    <RefreshCw class="size-4" />
                    Clear filters
                </Button>
            </div>
        </div>

        <Pagination
            class="mt-8 border-none pt-0"
            :paginator="animals"
            variant="pages"
        />
    </div>
</template>

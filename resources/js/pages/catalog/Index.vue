<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { RefreshCw, Search, Sparkles } from '@lucide/vue';
import { useDebounceFn, useMediaQuery } from '@vueuse/core';
import { computed, reactive, ref, TransitionGroup, watch } from 'vue';
import AnimalCard from '@/components/animals/AnimalCard.vue';
import CompareBar from '@/components/animals/CompareBar.vue';
import IconInput from '@/components/IconInput.vue';
import Pagination from '@/components/Pagination.vue';
import SelectField from '@/components/SelectField.vue';
import { Button, Label } from '@/components/ui';
import { index } from '@/routes/catalog';
import { index as matchmakerIndex } from '@/routes/matchmaker';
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

const normalizeFilters = (
    raw: typeof props.filters | unknown[],
): Record<string, string> => (Array.isArray(raw) ? {} : (raw ?? {}));

const initialFilters = normalizeFilters(props.filters);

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

const isLoading = ref(false);
let syncingFromProps = false;

const submit = () => {
    router.visit(index().url, {
        data: { ...form },
        preserveState: true,
        preserveScroll: true,
        only: ['animals', 'filters'],
        onStart: () => {
            isLoading.value = true;
        },
        onFinish: () => {
            isLoading.value = false;
        },
    });
};

const debouncedSubmit = useDebounceFn(submit, 300);
const isDesktop = useMediaQuery('(min-width: 640px)');
const searchPlaceholder = computed(() =>
    isDesktop.value ? 'e.g. Barnaby, Tabby, Beagle...' : 'Name or breed...',
);

watch(
    () => ({ ...form }),
    () => {
        if (syncingFromProps) return;
        debouncedSubmit();
    },
    { deep: true },
);

watch(
    () => props.filters,
    (next) => {
        const parsed = normalizeFilters(next);
        const nextSearch = parsed.search ?? '';
        const nextSpecies = parsed.species ?? '';
        const nextGender = parsed.gender ?? '';
        const nextSize = parsed.size ?? '';
        const nextStatus = parsed.status ?? '';
        const nextSort = parsed.sort ?? 'newest';

        if (
            form.search === nextSearch &&
            form.species === nextSpecies &&
            form.gender === nextGender &&
            form.size === nextSize &&
            form.status === nextStatus &&
            form.sort === nextSort
        ) {
            return;
        }

        syncingFromProps = true;
        form.search = nextSearch;
        form.species = nextSpecies;
        form.gender = nextGender;
        form.size = nextSize;
        form.status = nextStatus;
        form.sort = nextSort;
        queueMicrotask(() => {
            syncingFromProps = false;
        });
    },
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
        <section class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div class="flex max-w-[720px] flex-col gap-2">
                <h1
                    class="font-display text-[28px] leading-[34px] font-bold tracking-[-0.25px] text-heading sm:text-[36px] sm:leading-[44px] sm:tracking-[-0.5px]"
                >
                    Find your new best friend
                </h1>
                <p
                    class="text-sm leading-5 text-body sm:text-base sm:leading-6"
                >
                    <span class="sm:hidden">
                        Health-checked rescue dogs and cats ready for adoption.
                    </span>
                    <span class="hidden sm:inline">
                        Every dog and cat in our care is vaccinated,
                        health-checked, and ready to bring warmth to a loving
                        home.
                    </span>
                </p>
            </div>
            <Link
                :href="matchmakerIndex().url"
                class="inline-flex h-11 items-center gap-2 rounded-xl border border-brand/25 bg-brand-soft px-4 text-sm font-semibold text-brand shadow-card transition-all hover:bg-brand hover:text-white active:scale-[0.98]"
            >
                <Sparkles class="size-4" />
                Find Your Match Quiz
            </Link>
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

        <div v-if="isLoading" class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <div
                v-for="n in 6"
                :key="n"
                class="overflow-hidden rounded-xl border border-line bg-card shadow-card"
            >
                <div class="skeleton-shimmer aspect-[4/3] w-full" />
                <div class="flex flex-col gap-3 p-5">
                    <div class="skeleton-shimmer h-5 w-2/5 rounded" />
                    <div class="skeleton-shimmer h-4 w-3/4 rounded" />
                    <div class="skeleton-shimmer mt-2 h-11 w-full rounded-lg" />
                </div>
            </div>
        </div>

        <TransitionGroup
            v-else
            tag="section"
            name="catalog-list"
            class="relative grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
            aria-label="Rescue animal catalog"
        >
            <div
                v-for="(animal, index) in animals.data"
                :key="animal.id"
                v-reveal="index * 50"
                class="h-full"
            >
                <AnimalCard :animal="animal" />
            </div>
        </TransitionGroup>

        <div
            v-if="!isLoading && animals.data.length === 0"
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

        <CompareBar />
    </div>
</template>

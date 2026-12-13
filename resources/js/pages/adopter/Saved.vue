<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Heart, PawPrint, Sparkles } from '@lucide/vue';
import { TransitionGroup } from 'vue';
import AnimalCard from '@/components/animals/AnimalCard.vue';
import CompareBar from '@/components/animals/CompareBar.vue';
import Pagination from '@/components/Pagination.vue';
import { index as catalogIndex } from '@/routes/catalog';
import { index as matchmakerIndex } from '@/routes/matchmaker';
import type { Animal, Paginated } from '@/types';

defineProps<{
    animals: Paginated<Animal>;
}>();
</script>

<template>
    <Head title="Saved Companions" />

    <div class="mx-auto max-w-[1280px] px-4 py-8 sm:px-6">
        <div
            class="mb-8 flex flex-wrap items-end justify-between gap-4 border-b border-line pb-6"
        >
            <div class="flex flex-col gap-1.5">
                <span
                    class="inline-flex w-fit items-center gap-1.5 rounded-full bg-rose-soft px-3 py-1 text-xs font-semibold text-rose-ink"
                >
                    <Heart class="size-3.5 fill-current" />
                    Your Wishlist
                </span>
                <h1
                    class="font-display text-[28px] leading-[34px] font-bold tracking-[-0.25px] text-heading sm:text-[34px] sm:leading-[42px]"
                >
                    Saved Companions
                </h1>
                <p class="text-sm leading-5 text-body sm:text-base">
                    Keep track of rescue companions you love and compare them
                    side-by-side before applying.
                </p>
            </div>
            <Link
                :href="matchmakerIndex().url"
                class="inline-flex h-11 items-center gap-2 rounded-lg border border-line bg-card px-4 text-sm font-semibold text-heading shadow-card transition-all hover:bg-subtle active:scale-[0.98]"
            >
                <Sparkles class="size-4 text-brand" />
                Try Pet Matchmaker
            </Link>
        </div>

        <TransitionGroup
            v-if="animals.data.length > 0"
            tag="section"
            name="catalog-list"
            class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"
            aria-label="Saved animals"
        >
            <div v-for="animal in animals.data" :key="animal.id" class="h-full">
                <AnimalCard :animal="animal" />
            </div>
        </TransitionGroup>

        <div
            v-else
            class="flex flex-col items-center rounded-2xl border border-line bg-card px-6 py-16 text-center shadow-card"
        >
            <span
                class="flex size-16 items-center justify-center rounded-2xl bg-rose-soft text-rose-ink"
            >
                <Heart class="size-8" />
            </span>
            <h2 class="mt-4 font-display text-xl font-bold text-heading">
                No saved companions yet
            </h2>
            <p class="mt-1.5 max-w-md text-sm leading-6 text-body">
                Tap the heart icon on any animal card in our catalog to save
                your favorites here for easy comparison.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <Link
                    :href="catalogIndex().url"
                    class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand px-5 text-sm font-semibold text-white shadow-card transition-all hover:bg-brand/90 active:scale-[0.98]"
                >
                    <PawPrint class="size-4" />
                    Browse Catalog
                </Link>
                <Link
                    :href="matchmakerIndex().url"
                    class="inline-flex h-11 items-center gap-2 rounded-lg border border-line bg-card px-5 text-sm font-semibold text-heading transition-all hover:bg-subtle active:scale-[0.98]"
                >
                    <Sparkles class="size-4 text-brand" />
                    Take Matchmaker Quiz
                </Link>
            </div>
        </div>

        <Pagination
            v-if="animals.last_page > 1"
            class="mt-8 border-none pt-0"
            :paginator="animals"
            variant="pages"
        />

        <CompareBar />
    </div>
</template>

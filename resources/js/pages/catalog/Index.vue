<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core';
import { Search } from '@lucide/vue';
import { reactive, watch } from 'vue';
import AnimalCard from '@/components/animals/AnimalCard.vue';
import Pagination from '@/components/Pagination.vue';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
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

const form = reactive({
    search: props.filters.search ?? '',
    species: props.filters.species ?? 'all',
    gender: props.filters.gender ?? 'all',
    size: props.filters.size ?? 'all',
    status: props.filters.status ?? 'all',
    sort: props.filters.sort ?? 'newest',
});

const applyFilters = useDebounceFn(() => {
    router.get(
        index.url({
            query: {
                search: form.search || undefined,
                species: form.species === 'all' ? undefined : form.species,
                gender: form.gender === 'all' ? undefined : form.gender,
                size: form.size === 'all' ? undefined : form.size,
                status: form.status === 'all' ? undefined : form.status,
                sort: form.sort === 'newest' ? undefined : form.sort,
            },
        }),
        {},
        { preserveState: true, preserveScroll: true, replace: true },
    );
}, 300);

watch(form, applyFilters);
</script>

<template>
    <Head title="Katalog Hewan" />

    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Katalog Hewan</h1>
            <p class="text-sm text-muted-foreground">
                {{ animals.total }} hewan rescue menunggu rumah baru.
            </p>
        </div>

        <div class="grid gap-3 md:grid-cols-6">
            <div class="relative md:col-span-2">
                <Search
                    class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                />
                <Input
                    v-model="form.search"
                    placeholder="Cari nama, ras, spesies..."
                    class="pl-9"
                />
            </div>
            <Select v-model="form.species">
                <SelectTrigger class="w-full">
                    <SelectValue placeholder="Spesies" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="all">Semua spesies</SelectItem>
                    <SelectItem
                        v-for="species in speciesOptions"
                        :key="species"
                        :value="species"
                    >
                        {{ species }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <Select v-model="form.gender">
                <SelectTrigger class="w-full">
                    <SelectValue placeholder="Kelamin" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="all">Semua kelamin</SelectItem>
                    <SelectItem
                        v-for="option in options.genders"
                        :key="option.value"
                        :value="option.value"
                    >
                        {{ option.label }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <Select v-model="form.status">
                <SelectTrigger class="w-full">
                    <SelectValue placeholder="Status" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="all">Semua status</SelectItem>
                    <SelectItem
                        v-for="option in options.statuses"
                        :key="option.value"
                        :value="option.value"
                    >
                        {{ option.label }}
                    </SelectItem>
                </SelectContent>
            </Select>
            <Select v-model="form.sort">
                <SelectTrigger class="w-full">
                    <SelectValue placeholder="Urutkan" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="newest">Terbaru</SelectItem>
                    <SelectItem value="oldest">Terlama</SelectItem>
                    <SelectItem value="name">Nama A-Z</SelectItem>
                    <SelectItem value="popular">Terpopuler</SelectItem>
                </SelectContent>
            </Select>
        </div>

        <div
            v-if="animals.data.length"
            class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4"
        >
            <AnimalCard
                v-for="animal in animals.data"
                :key="animal.id"
                :animal="animal"
            />
        </div>
        <div
            v-else
            class="rounded-xl border border-dashed py-16 text-center text-muted-foreground"
        >
            Tidak ada hewan yang cocok dengan pencarian Anda.
        </div>

        <Pagination :paginator="animals" />
    </div>
</template>
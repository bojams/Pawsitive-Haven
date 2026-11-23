<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core';
import { Pencil, Plus, Search, Trash2 } from '@lucide/vue';
import { reactive, watch } from 'vue';
import AnimalStatusBadge from '@/components/animals/AnimalStatusBadge.vue';
import Pagination from '@/components/Pagination.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { formatAge } from '@/lib/labels';
import { create, destroy, edit, index } from '@/routes/admin/animals';
import type { Animal, Paginated, SelectOption } from '@/types';

const props = defineProps<{
    animals: Paginated<Animal>;
    filters: { search?: string; status?: string };
    statusOptions: SelectOption[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Data Hewan', href: index() }],
    },
});

const form = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? 'all',
});

const applyFilters = useDebounceFn(() => {
    router.get(
        index.url({
            query: {
                search: form.search || undefined,
                status: form.status === 'all' ? undefined : form.status,
            },
        }),
        {},
        { preserveState: true, preserveScroll: true, replace: true },
    );
}, 300);

watch(form, applyFilters);

function deleteAnimal(animal: Animal) {
    if (confirm(`Hapus data hewan "${animal.name}"?`)) {
        router.delete(destroy.url(animal.id), { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Data Hewan" />

    <div class="space-y-6 p-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Data Hewan Rescue</h1>
                <p class="text-sm text-muted-foreground">
                    Kelola data hewan, foto, dan rekam kesehatan.
                </p>
            </div>
            <Button as-child>
                <Link :href="create()">
                    <Plus /> Tambah Hewan
                </Link>
            </Button>
        </div>

        <div class="flex flex-wrap gap-3">
            <div class="relative w-full sm:w-72">
                <Search
                    class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                />
                <Input
                    v-model="form.search"
                    placeholder="Cari nama / spesies / ras..."
                    class="pl-9"
                />
            </div>
            <Select v-model="form.status">
                <SelectTrigger class="w-44">
                    <SelectValue placeholder="Status" />
                </SelectTrigger>
                <SelectContent>
                    <SelectItem value="all">Semua status</SelectItem>
                    <SelectItem
                        v-for="option in statusOptions"
                        :key="option.value"
                        :value="option.value"
                    >
                        {{ option.label }}
                    </SelectItem>
                </SelectContent>
            </Select>
        </div>

        <div class="rounded-xl border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Hewan</TableHead>
                        <TableHead>Spesies / Ras</TableHead>
                        <TableHead>Umur</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead>Pengajuan Pending</TableHead>
                        <TableHead class="text-right">Aksi</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="animal in animals.data"
                        :key="animal.id"
                    >
                        <TableCell>
                            <div class="flex items-center gap-3">
                                <div
                                    class="size-10 shrink-0 overflow-hidden rounded-lg bg-muted"
                                >
                                    <img
                                        v-if="animal.photos?.[0]"
                                        :src="animal.photos[0].photo_url"
                                        :alt="animal.name"
                                        class="h-full w-full object-cover"
                                    />
                                </div>
                                <span class="font-medium">{{ animal.name }}</span>
                            </div>
                        </TableCell>
                        <TableCell>
                            {{ animal.species }}
                            <span class="text-muted-foreground">
                                / {{ animal.breed ?? '-' }}
                            </span>
                        </TableCell>
                        <TableCell>{{ formatAge(animal.age_months) }}</TableCell>
                        <TableCell>
                            <AnimalStatusBadge :status="animal.status" />
                        </TableCell>
                        <TableCell>
                            {{ animal.pending_applications_count ?? 0 }}
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button as-child variant="ghost" size="icon">
                                    <Link :href="edit(animal.id)">
                                        <Pencil class="size-4" />
                                    </Link>
                                </Button>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    class="text-destructive hover:text-destructive"
                                    @click="deleteAnimal(animal)"
                                >
                                    <Trash2 class="size-4" />
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="!animals.data.length">
                        <TableCell
                            colspan="6"
                            class="py-10 text-center text-muted-foreground"
                        >
                            Tidak ada data hewan.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <Pagination :paginator="animals" />
    </div>
</template>
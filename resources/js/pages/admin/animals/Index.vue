<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { onMounted, reactive, ref, watch } from 'vue';
import {
    Download,
    Eye,
    Pencil,
    Plus,
    RefreshCw,
    Search,
    Trash2,
} from '@lucide/vue';
import { useDebounceFn } from '@vueuse/core';
import AppLayout from '@/layouts/AppLayout.vue';
import AnimalFormPanel from './AnimalFormPanel.vue';
import AnimalStatusBadge from '@/components/animals/AnimalStatusBadge.vue';
import IconInput from '@/components/IconInput.vue';
import Pagination from '@/components/Pagination.vue';
import SelectField from '@/components/SelectField.vue';
import {
    Button,
    Dialog,
    DialogContent,
    DialogScrollContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui';
import { create, destroy, edit, index } from '@/routes/admin/animals';
import { animals as exportAnimals } from '@/routes/admin/export';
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

const normalizeFilters = (
    raw: typeof props.filters | unknown[],
): Record<string, string> => (Array.isArray(raw) ? {} : (raw ?? {}));

const initialFilters = normalizeFilters(props.filters);

const filterForm = reactive({
    search: initialFilters.search ?? '',
    status: initialFilters.status ?? '',
});

let syncingFromProps = false;

const submitFilters = () => {
    router.visit(index().url, {
        data: {
            search: filterForm.search || undefined,
            status: filterForm.status || undefined,
        },
        preserveState: true,
        preserveScroll: true,
        only: ['animals', 'filters'],
    });
};

const debouncedFilterSubmit = useDebounceFn(submitFilters, 300);

watch(
    () => ({ ...filterForm }),
    () => {
        if (syncingFromProps) return;
        debouncedFilterSubmit();
    },
    { deep: true },
);

watch(
    () => props.filters,
    (next) => {
        const parsed = normalizeFilters(next);
        const nextSearch = parsed.search ?? '';
        const nextStatus = parsed.status ?? '';

        if (
            filterForm.search === nextSearch &&
            filterForm.status === nextStatus
        ) {
            return;
        }

        syncingFromProps = true;
        filterForm.search = nextSearch;
        filterForm.status = nextStatus;
        queueMicrotask(() => {
            syncingFromProps = false;
        });
    },
);

const clearFilters = () => {
    filterForm.search = '';
    filterForm.status = '';
};

const healthSummary = (animal: Animal) =>
    [
        animal.vaccinated ? 'Vaccinated' : 'Not vaccinated',
        animal.sterilized
            ? animal.gender === 'female'
                ? 'Spayed'
                : 'Neutered'
            : 'Not sterilized',
    ].join(' • ');

const formOpen = ref(false);
// Stable per-dialog key: bumping it on open gives the form a fresh instance
// without re-keying it mid-save (which used to lose the `saved` event).
const formKey = ref(0);
const saving = ref(false);
const registryUrl = ref(index().url);
const openRequestId = ref(0);

const rememberRegistryUrl = () => {
    const indexPath = new URL(index().url, window.location.origin).pathname;
    if (window.location.pathname !== indexPath) return;

    const url = new URL(window.location.href);
    url.searchParams.delete('add');
    registryUrl.value = `${url.pathname}${url.search}`;
};

const restoreRegistryUrl = () => {
    const current = `${window.location.pathname}${window.location.search}`;
    if (current === registryUrl.value) return;

    router.visit(registryUrl.value, {
        replace: true,
        only: ['editingAnimal'],
        preserveState: true,
        preserveScroll: true,
    });
};

onMounted(() => {
    rememberRegistryUrl();
    const createPath = new URL(create().url, window.location.origin).pathname;
    if (
        props.editingAnimal ||
        window.location.pathname === createPath ||
        new URLSearchParams(window.location.search).has('add')
    ) {
        formOpen.value = true;
    }
});

const openVisit = (url: string) => {
    rememberRegistryUrl();
    formKey.value++;
    const requestId = ++openRequestId.value;
    router.get(
        url,
        {},
        {
            replace: true,
            only: ['editingAnimal'],
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                if (requestId === openRequestId.value) {
                    formOpen.value = true;
                }
            },
        },
    );
};

const openCreate = () => openVisit(create().url);
const openEdit = (animal: Animal) => openVisit(edit(animal.id).url);

const closeForm = () => {
    openRequestId.value++;
    formOpen.value = false;
    restoreRegistryUrl();
};

const cancelForm = () => {
    if (saving.value) return;
    closeForm();
};

const savedForm = () => {
    openRequestId.value++;
    saving.value = false;
    formOpen.value = false;
};

const deleteConfirm = ref(false);
const deleteTarget = ref<Animal | null>(null);

const deleteAnimal = (animal: Animal) => {
    deleteTarget.value = animal;
    deleteConfirm.value = true;
};

const cancelDelete = () => {
    deleteConfirm.value = false;
    deleteTarget.value = null;
};

const handleDeleteConfirm = () => {
    if (deleteTarget.value) {
        router.delete(destroy.url(deleteTarget.value.id), {
            preserveScroll: true,
            onFinish: cancelDelete,
        });
    }
};
</script>
<template>
    <Head title="Animal Registry" />

    <AppLayout title="Animal Registry">
        <template #actions>
            <a
                :href="exportAnimals().url"
                class="inline-flex h-10 items-center gap-2 rounded-lg border border-line bg-card px-3.5 text-sm font-semibold text-heading transition-colors hover:bg-subtle"
            >
                <Download class="size-4" />
                Export CSV
            </a>
            <Button type="button" @click="openCreate">
                <Plus class="size-[14px]" />
                Add Animal
            </Button>
        </template>

        <section
            class="mb-6 flex flex-wrap items-center gap-4 rounded-xl border border-line bg-card p-4 shadow-card"
            aria-label="Filter animals"
        >
            <IconInput
                v-model="filterForm.search"
                :icon="Search"
                class="min-w-[240px] flex-1"
                placeholder="Search by name, code, species, or breed..."
            />
            <SelectField
                v-model="filterForm.status"
                :options="statusOptions"
                placeholder="All Statuses"
                class="w-[160px]"
            />
            <Button
                v-if="filterForm.search || filterForm.status"
                type="button"
                variant="outline"
                @click="clearFilters"
            >
                <RefreshCw class="size-4" />
                Clear
            </Button>
        </section>

        <section
            class="overflow-hidden rounded-xl border border-line bg-card shadow-card"
        >
            <Table>
                <TableHeader>
                    <TableRow class="bg-subtle">
                        <TableHead class="h-[52px] px-4">Animal</TableHead>
                        <TableHead class="h-[52px] px-4"
                            >Species &amp; Breed</TableHead
                        >
                        <TableHead class="h-[52px] px-4">Health</TableHead>
                        <TableHead class="h-[52px] px-4">Status</TableHead>
                        <TableHead class="h-[52px] px-4 text-right"
                            >Actions</TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="animal in animals.data" :key="animal.id">
                        <TableCell class="px-4 py-4">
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
                                            `ID #${animal.id.slice(0, 8)}`
                                        }}
                                    </span>
                                </div>
                            </div>
                        </TableCell>
                        <TableCell
                            class="max-w-[180px] px-4 py-4 whitespace-normal text-body"
                        >
                            {{ animal.species }}
                            <template v-if="animal.breed">
                                • {{ animal.breed }}</template
                            >
                        </TableCell>
                        <TableCell class="px-4 py-4 text-body">
                            {{ healthSummary(animal) }}
                        </TableCell>
                        <TableCell class="px-4 py-4">
                            <AnimalStatusBadge :status="animal.status" />
                        </TableCell>
                        <TableCell class="px-4 py-4">
                            <div class="flex justify-end gap-2">
                                <Link
                                    :href="catalogShow(animal.id).url"
                                    class="inline-flex size-11 items-center justify-center rounded-lg border border-line bg-card text-heading transition-colors hover:bg-subtle"
                                    :aria-label="`View ${animal.name}`"
                                >
                                    <Eye class="size-[18px]" />
                                </Link>
                                <Button
                                    type="button"
                                    variant="ghost"
                                    size="icon"
                                    class="size-11 rounded-lg border border-line bg-card text-brand transition-colors hover:bg-subtle"
                                    :aria-label="`Edit ${animal.name}`"
                                    @click="openEdit(animal)"
                                >
                                    <Pencil class="size-[18px]" />
                                </Button>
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
                            class="px-4 py-12 text-center text-body"
                        >
                            <div
                                v-if="filterForm.search || filterForm.status"
                                class="flex flex-col items-center gap-3"
                            >
                                <p class="text-body">
                                    No animals match your filters.
                                </p>
                                <Button
                                    type="button"
                                    variant="outline"
                                    @click="clearFilters"
                                >
                                    <RefreshCw class="size-[14px]" />
                                    Clear filters
                                </Button>
                            </div>
                            <div
                                v-else
                                class="flex flex-col items-center gap-3"
                            >
                                <p class="text-body">
                                    No animals in the registry yet.
                                </p>
                                <Button
                                    type="button"
                                    variant="outline"
                                    @click="openCreate"
                                >
                                    <Plus class="size-[14px]" />
                                    Add Animal
                                </Button>
                            </div>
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

        <Dialog
            :open="formOpen"
            @update:open="
                (open) => {
                    if (!open) cancelForm();
                }
            "
        >
            <DialogScrollContent class="sm:max-w-3xl">
                <DialogHeader>
                    <DialogTitle>
                        {{
                            editingAnimal
                                ? `Edit ${editingAnimal.name}`
                                : 'Add Animal'
                        }}
                    </DialogTitle>
                    <DialogDescription>
                        {{
                            editingAnimal
                                ? 'Update this animal record and its health notes.'
                                : 'Add a new animal to the shelter registry.'
                        }}
                    </DialogDescription>
                </DialogHeader>
                <AnimalFormPanel
                    :key="formKey"
                    :animal="editingAnimal"
                    :status-options="statusOptions"
                    :options="options"
                    @cancel="cancelForm"
                    @saved="savedForm"
                    @saving="saving = $event"
                />
            </DialogScrollContent>
        </Dialog>

        <Dialog v-model:open="deleteConfirm">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Confirm Delete</DialogTitle>
                    <DialogDescription>
                        Are you sure you want to delete
                        <strong>{{ deleteTarget?.name }}</strong> from the
                        registry? This action cannot be undone.
                    </DialogDescription>
                </DialogHeader>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        @click="cancelDelete"
                    >
                        Cancel
                    </Button>
                    <Button
                        type="button"
                        variant="destructive"
                        @click="handleDeleteConfirm"
                    >
                        Delete
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>

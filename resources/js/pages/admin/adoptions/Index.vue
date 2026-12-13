<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core';
import { Download, PawPrint } from '@lucide/vue';
import { reactive, watch } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import IconInput from '@/components/IconInput.vue';
import Pagination from '@/components/Pagination.vue';
import SelectField from '@/components/SelectField.vue';
import StatusPill from '@/components/StatusPill.vue';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui';
import { adoptionStatusTone } from '@/lib/statusTone';
import { formatDate, shortReference } from '@/lib/labels';
import { index, show } from '@/routes/admin/adoptions';
import { adoptions as exportAdoptions } from '@/routes/admin/export';
import { show as catalogShow } from '@/routes/catalog';
import type {
    AdoptionApplication,
    AdoptionStatus,
    Paginated,
    SelectOption,
} from '@/types';

const props = defineProps<{
    applications: Paginated<AdoptionApplication>;
    filters: { search?: string; status?: string; species?: string };
    statusOptions: SelectOption[];
    speciesOptions: string[];
    pendingCount: number;
}>();

const form = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    species: props.filters.species ?? '',
});

const submit = () => {
    router.visit(index().url, {
        data: { ...form },
        preserveState: true,
        preserveScroll: true,
        only: ['applications', 'filters', 'pendingCount'],
    });
};

const debouncedSubmit = useDebounceFn(submit, 300);

watch(
    () => ({ ...form }),
    () => debouncedSubmit(),
    { deep: true },
);

const photoUrl = (application: AdoptionApplication) =>
    application.animal?.photos?.[0]?.photo_url ??
    application.animal?.photo_url ??
    null;
</script>

<template>
    <Head title="Adoption Applications" />

    <AppLayout title="Adoption Applications">
        <template #actions>
            <span class="hidden text-sm leading-5 text-body sm:inline">
                {{ pendingCount }} pending review
            </span>
            <a
                :href="exportAdoptions().url"
                class="inline-flex h-10 items-center gap-2 rounded-lg border border-line bg-card px-3.5 text-sm font-semibold text-heading transition-colors hover:bg-subtle"
            >
                <Download class="size-4" />
                Export CSV
            </a>
        </template>

        <section
            class="flex flex-wrap items-center gap-4 rounded-xl border border-line bg-card p-4 shadow-card"
            aria-label="Filter adoption applications"
        >
            <IconInput
                v-model="form.search"
                class="min-w-[240px] flex-1"
                placeholder="Search by applicant, animal, or ID..."
            />
            <SelectField
                v-model="form.species"
                :options="speciesOptions"
                placeholder="All Species"
                class="w-[140px]"
            />
            <SelectField
                v-model="form.status"
                :options="statusOptions"
                placeholder="All Statuses"
                class="w-[140px]"
            />
        </section>

        <section
            class="mt-6 overflow-x-auto rounded-xl border border-line bg-card shadow-card"
        >
            <Table>
                <TableHeader>
                    <TableRow class="bg-subtle">
                        <TableHead class="hidden h-[52px] px-4 xl:table-cell"
                            >ID</TableHead
                        >
                        <TableHead class="h-[52px] px-4">Applicant</TableHead>
                        <TableHead class="h-[52px] px-4">Animal</TableHead>
                        <TableHead class="hidden h-[52px] px-4 xl:table-cell"
                            >Submitted</TableHead
                        >
                        <TableHead class="h-[52px] px-4">Status</TableHead>
                        <TableHead class="h-[52px] px-4">Review</TableHead>
                        <TableHead class="h-[52px] px-4 text-right"
                            >Action</TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="application in applications.data"
                        :key="application.id"
                    >
                        <TableCell
                            class="hidden px-4 py-4 text-body xl:table-cell"
                        >
                            {{ shortReference(application.id) }}
                        </TableCell>
                        <TableCell class="px-4 py-4">
                            <div class="flex flex-col">
                                <span class="font-medium text-heading">
                                    {{
                                        application.applicant?.name ??
                                        'Applicant'
                                    }}
                                </span>
                                <span class="text-sm text-body">
                                    {{
                                        application.contact_phone ??
                                        application.applicant?.phone ??
                                        '—'
                                    }}
                                </span>
                            </div>
                        </TableCell>
                        <TableCell class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <Link
                                    v-if="application.animal"
                                    :href="
                                        catalogShow(application.animal.id).url
                                    "
                                    class="size-11 shrink-0 overflow-hidden rounded-lg bg-subtle"
                                >
                                    <img
                                        v-if="photoUrl(application)"
                                        :src="photoUrl(application)!"
                                        :alt="application.animal.name"
                                        class="h-full w-full object-cover"
                                    />
                                    <span
                                        v-else
                                        class="flex h-full items-center justify-center"
                                    >
                                        <PawPrint
                                            class="size-5 text-faint/40"
                                        />
                                    </span>
                                </Link>
                                <div class="flex flex-col">
                                    <span class="font-medium text-heading">
                                        {{
                                            application.animal?.name ?? 'Animal'
                                        }}
                                    </span>
                                    <span class="text-sm text-body">
                                        {{
                                            application.animal?.species ?? 'Pet'
                                        }}
                                        <template
                                            v-if="application.animal?.breed"
                                        >
                                            • {{ application.animal.breed }}
                                        </template>
                                    </span>
                                </div>
                            </div>
                        </TableCell>
                        <TableCell class="hidden px-4 py-4 xl:table-cell">
                            {{ formatDate(application.created_at) }}
                        </TableCell>
                        <TableCell class="px-4 py-4">
                            <StatusPill
                                :label="
                                    application.status.charAt(0).toUpperCase() +
                                    application.status.slice(1)
                                "
                                :tone="adoptionStatusTone(application.status)"
                            />
                        </TableCell>
                        <TableCell class="px-4 py-4 align-top">
                            <div class="flex min-w-0 flex-col gap-1">
                                <template
                                    v-if="application.status === 'pending'"
                                >
                                    <span
                                        class="inline-flex w-fit rounded-md bg-subtle px-2 py-1 text-xs leading-4 text-faint"
                                    >
                                        Not reviewed yet
                                    </span>
                                </template>
                                <template v-else>
                                    <p
                                        class="line-clamp-2 w-full text-sm leading-5 break-words whitespace-normal text-heading"
                                        :title="
                                            application.review_notes ||
                                            'No review notes provided.'
                                        "
                                    >
                                        {{
                                            application.review_notes ||
                                            'No review notes provided.'
                                        }}
                                    </p>
                                    <p
                                        class="w-full text-xs leading-4 break-words whitespace-normal text-faint"
                                    >
                                        <template v-if="application.reviewer"
                                            >by
                                            {{ application.reviewer.name }}
                                            · </template
                                        >{{
                                            formatDate(application.updated_at)
                                        }}
                                    </p>
                                </template>
                            </div>
                        </TableCell>
                        <TableCell class="px-4 py-4 text-right">
                            <Link
                                :href="show(application.id).url"
                                class="inline-flex h-11 items-center justify-center rounded-lg border px-4 text-sm leading-5 font-semibold tracking-[0.1px] transition-colors"
                                :class="
                                    application.status === 'pending'
                                        ? 'border-brand bg-brand text-white hover:bg-brand/90'
                                        : 'border-line bg-card text-heading hover:bg-subtle'
                                "
                            >
                                {{
                                    application.status === 'pending'
                                        ? 'Review'
                                        : 'View'
                                }}
                            </Link>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="applications.data.length === 0">
                        <TableCell
                            colspan="7"
                            class="px-4 py-12 text-center text-body"
                        >
                            No applications match your filters.
                            <Link
                                :href="index().url"
                                class="font-medium text-brand hover:text-brand/90"
                            >
                                Clear filters
                            </Link>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </section>

        <Pagination
            class="mt-6"
            :paginator="applications"
            variant="simple"
            noun="applications"
        />
    </AppLayout>
</template>

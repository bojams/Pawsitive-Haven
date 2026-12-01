<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    PawPrint,
    Plus,
    ShieldCheck,
    ClipboardList,
    HeartHandshake,
} from '@lucide/vue';
import AppLayout from '@/layouts/AppLayout.vue';
import AdoptionStatusBadge from '@/components/adoptions/AdoptionStatusBadge.vue';
import { Button } from '@/components/ui';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui';
import { formatDate } from '@/lib/labels';
import { index as indexAnimal } from '@/routes/admin/animals';
import {
    index as applicationsIndex,
    show as applicationShow,
} from '@/routes/admin/adoptions';
import type { AdoptionApplication, DashboardStats } from '@/types';

const props = defineProps<{
    stats: DashboardStats;
    recentApplications: AdoptionApplication[];
}>();

const adoptionDelta =
    props.stats.adoptions_this_month - props.stats.adoptions_last_month;

const cards = [
    {
        title: 'Total Animals',
        hint: 'Dogs & cats in registry',
        value: props.stats.total_animals,
        icon: PawPrint,
        tone: 'bg-brand-soft text-brand',
    },
    {
        title: 'Available for Adoption',
        hint: 'Cleared for public catalog',
        value: props.stats.available_animals,
        icon: ShieldCheck,
        tone: 'bg-leaf-soft text-leaf',
    },
    {
        title: 'Pending Applications',
        hint: 'Awaiting staff review',
        value: props.stats.pending_applications,
        icon: ClipboardList,
        tone: 'bg-logo text-logo-ink',
    },
    {
        title: 'Adoptions This Month',
        hint:
            adoptionDelta === 0
                ? 'Same as last month'
                : `${adoptionDelta > 0 ? '+' : ''}${adoptionDelta} compared to last month`,
        value: props.stats.adoptions_this_month,
        icon: HeartHandshake,
        tone: 'bg-mint-soft text-mint-ink',
    },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout title="Dashboard">
        <template #actions>
            <Link :href="`${indexAnimal().url}?add=1`">
                <Button>
                    <Plus class="size-[14px]" />
                    Add Animal
                </Button>
            </Link>
        </template>

        <section
            class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4"
            aria-label="Key shelter metrics"
        >
            <article
                v-for="(card, index) in cards"
                :key="card.title"
                v-reveal="index * 70"
                class="card-hover flex flex-col gap-8 rounded-xl border border-line bg-card p-6 shadow-card hover:border-brand/30 hover:shadow-lg motion-reduce:transform-none"
            >
                <div class="flex items-center justify-between gap-4">
                    <span
                        class="flex size-10 items-center justify-center rounded-lg"
                        :class="card.tone"
                    >
                        <component :is="card.icon" class="size-5" />
                    </span>
                    <span
                        class="font-display text-[32px] leading-10 font-bold tracking-[-0.25px] text-heading"
                    >
                        {{ card.value }}
                    </span>
                </div>
                <div class="flex flex-col gap-1">
                    <h2
                        class="text-sm leading-[18px] font-medium tracking-[0.1px] text-heading"
                    >
                        {{ card.title }}
                    </h2>
                    <p class="text-sm leading-5 text-body">{{ card.hint }}</p>
                </div>
            </article>
        </section>

        <section class="mt-8">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2
                    class="font-display text-2xl leading-8 font-semibold text-heading"
                >
                    Recent Applications
                </h2>
                <Link
                    :href="applicationsIndex().url"
                    class="text-sm leading-5 font-semibold tracking-[0.1px] text-brand hover:underline"
                >
                    View all applications
                </Link>
            </div>

            <div
                class="overflow-hidden rounded-xl border border-line bg-card shadow-card"
            >
                <Table>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Applicant</TableHead>
                            <TableHead>Animal</TableHead>
                            <TableHead>Submitted</TableHead>
                            <TableHead>Status</TableHead>
                            <TableHead class="text-right">Action</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow
                            v-for="application in recentApplications"
                            :key="application.id"
                        >
                            <TableCell class="font-medium text-heading">
                                {{ application.applicant?.name ?? 'Applicant' }}
                            </TableCell>
                            <TableCell>
                                {{ application.animal?.name ?? 'Animal' }}
                                ({{ application.animal?.species ?? 'Pet' }})
                            </TableCell>
                            <TableCell>{{
                                formatDate(application.created_at)
                            }}</TableCell>
                            <TableCell>
                                <AdoptionStatusBadge
                                    :status="application.status"
                                />
                            </TableCell>
                            <TableCell class="text-right">
                                <Link
                                    :href="applicationShow(application.id).url"
                                >
                                    <Button variant="outline" size="sm">
                                        {{
                                            application.status === 'pending'
                                                ? 'Review'
                                                : 'View'
                                        }}
                                    </Button>
                                </Link>
                            </TableCell>
                        </TableRow>
                        <TableRow v-if="recentApplications.length === 0">
                            <TableCell
                                colspan="5"
                                class="py-10 text-center text-body"
                            >
                                No applications yet.
                            </TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </section>
    </AppLayout>
</template>

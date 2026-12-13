<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    BarChart3,
    ClipboardList,
    HeartHandshake,
    PawPrint,
    Plus,
    ShieldCheck,
    TrendingUp,
} from '@lucide/vue';
import { computed } from 'vue';
import AdoptionStatusBadge from '@/components/adoptions/AdoptionStatusBadge.vue';
import AnimatedNumber from '@/components/AnimatedNumber.vue';
import {
    Button,
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui';
import AppLayout from '@/layouts/AppLayout.vue';
import { formatDate } from '@/lib/labels';
import {
    index as applicationsIndex,
    show as applicationShow,
} from '@/routes/admin/adoptions';
import { index as indexAnimal } from '@/routes/admin/animals';
import type {
    AdoptionApplication,
    DashboardAnalytics,
    DashboardStats,
} from '@/types';

const props = defineProps<{
    stats: DashboardStats;
    recentApplications: AdoptionApplication[];
    analytics?: DashboardAnalytics;
}>();

const monthlyAdoptions = computed(
    () => props.analytics?.monthly_adoptions ?? [],
);
const maxMonthlyCount = computed(() =>
    Math.max(1, ...monthlyAdoptions.value.map((m) => m.count)),
);
const speciesBreakdown = computed(
    () => props.analytics?.species_breakdown ?? [],
);
const maxSpeciesCount = computed(() =>
    Math.max(1, ...speciesBreakdown.value.map((s) => s.count)),
);
const statusBreakdown = computed(() => props.analytics?.status_breakdown ?? []);
const approvalRate = computed(() => props.analytics?.approval_rate ?? 0);
const reviewedTotal = computed(() => props.analytics?.reviewed_total ?? 0);

const adoptionDelta = computed(
    () => props.stats.adoptions_this_month - props.stats.adoptions_last_month,
);

const cards = computed(() => [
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
            adoptionDelta.value === 0
                ? 'Same as last month'
                : `${adoptionDelta.value > 0 ? '+' : ''}${adoptionDelta.value} compared to last month`,
        value: props.stats.adoptions_this_month,
        icon: HeartHandshake,
        tone: 'bg-mint-soft text-mint-ink',
    },
]);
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
                        <AnimatedNumber :value="card.value" />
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

        <section
            v-if="analytics"
            class="mt-8 grid gap-6 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]"
            aria-label="Shelter adoption analytics"
        >
            <div
                v-reveal="40"
                class="flex flex-col gap-5 rounded-xl border border-line bg-card p-6 shadow-card"
            >
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <span
                            class="flex size-9 items-center justify-center rounded-lg bg-brand-soft text-brand"
                        >
                            <TrendingUp class="size-5" />
                        </span>
                        <div>
                            <h2
                                class="font-display text-lg font-semibold text-heading"
                            >
                                Adoption Trend (6 Months)
                            </h2>
                            <p class="text-xs text-body">
                                Approved adoptions completed per month
                            </p>
                        </div>
                    </div>
                    <span
                        class="rounded-full bg-mint-soft px-3 py-1 text-xs font-semibold text-mint-ink"
                    >
                        {{ approvalRate }}% approval rate
                    </span>
                </div>

                <div
                    class="grid h-44 grid-cols-6 items-end gap-3 border-b border-line pt-4 pb-2"
                >
                    <div
                        v-for="item in monthlyAdoptions"
                        :key="item.month"
                        class="flex h-full flex-col items-center justify-end gap-2"
                    >
                        <span
                            class="text-xs font-semibold text-heading tabular-nums"
                        >
                            {{ item.count }}
                        </span>
                        <div
                            class="flex w-full max-w-11 flex-1 items-end rounded-t-lg bg-subtle/70"
                        >
                            <div
                                class="w-full rounded-t-lg bg-brand transition-all duration-700 ease-out"
                                :style="{
                                    height: `${item.count === 0 ? 6 : Math.max(14, Math.round((item.count / maxMonthlyCount) * 100))}%`,
                                }"
                            />
                        </div>
                        <span class="text-xs font-medium text-faint">
                            {{ item.month }}
                        </span>
                    </div>
                </div>
                <p class="text-xs text-faint">
                    Based on {{ reviewedTotal }} reviewed adoption
                    {{ reviewedTotal === 1 ? 'application' : 'applications' }}.
                </p>
            </div>

            <div
                v-reveal="100"
                class="flex flex-col gap-5 rounded-xl border border-line bg-card p-6 shadow-card"
            >
                <div class="flex items-center gap-2.5">
                    <span
                        class="flex size-9 items-center justify-center rounded-lg bg-leaf-soft text-leaf"
                    >
                        <BarChart3 class="size-5" />
                    </span>
                    <div>
                        <h2
                            class="font-display text-lg font-semibold text-heading"
                        >
                            Registry Breakdown
                        </h2>
                        <p class="text-xs text-body">
                            Species distribution &amp; current statuses
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-3">
                    <div
                        v-for="item in speciesBreakdown"
                        :key="item.species"
                        class="flex flex-col gap-1"
                    >
                        <div
                            class="flex items-center justify-between text-xs font-medium"
                        >
                            <span class="text-heading">{{ item.species }}</span>
                            <span class="text-body tabular-nums">{{
                                item.count
                            }}</span>
                        </div>
                        <div class="h-2 overflow-hidden rounded-full bg-subtle">
                            <div
                                class="h-full rounded-full bg-leaf transition-all duration-700 ease-out"
                                :style="{
                                    width: `${Math.round((item.count / maxSpeciesCount) * 100)}%`,
                                }"
                            />
                        </div>
                    </div>
                    <p
                        v-if="speciesBreakdown.length === 0"
                        class="text-sm text-faint"
                    >
                        No animals registered yet.
                    </p>
                </div>

                <div
                    class="mt-auto grid grid-cols-2 gap-2 border-t border-line pt-4"
                >
                    <div
                        v-for="item in statusBreakdown"
                        :key="item.status"
                        class="flex items-center justify-between rounded-lg bg-subtle px-3 py-2 text-xs"
                    >
                        <span class="font-medium text-body">{{
                            item.label
                        }}</span>
                        <span
                            class="font-display text-sm font-bold text-heading tabular-nums"
                        >
                            {{ item.count }}
                        </span>
                    </div>
                </div>
            </div>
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

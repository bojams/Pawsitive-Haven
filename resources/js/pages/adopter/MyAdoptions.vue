<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { Award, PawPrint } from '@lucide/vue';
import { computed, ref, TransitionGroup } from 'vue';
import AdoptionStatusBadge from '@/components/adoptions/AdoptionStatusBadge.vue';
import Pagination from '@/components/Pagination.vue';
import {
    Button,
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui';
import { formatDate } from '@/lib/labels';
import {
    index as adoptionsIndex,
    cancel,
    certificate,
} from '@/routes/adoptions';
import { index as catalogIndex, show as catalogShow } from '@/routes/catalog';
import type { AdoptionApplication, Paginated } from '@/types';

const props = defineProps<{
    applications: Paginated<AdoptionApplication>;
    tab: 'active' | 'history';
    counts: { active: number; history: number };
}>();

const tab = computed(() => props.tab);

const statusMessage = (application: AdoptionApplication): string => {
    switch (application.status) {
        case 'approved':
            return 'Approved! Ready to schedule your shelter meet-and-greet.';
        case 'rejected':
            return 'This request was not approved. See the shelter review below.';
        case 'cancelled':
            return 'You cancelled this request.';
        default:
            return 'Our team is reviewing your home environment details.';
    }
};

const activeCount = computed(() => props.counts.active);
const historyCount = computed(() => props.counts.history);
const visible = computed(() => props.applications.data);

const switching = ref(false);

const switchTab = (next: 'active' | 'history') => {
    if (next === tab.value) {
        return;
    }

    router.get(
        adoptionsIndex().url,
        { tab: next },
        {
            preserveState: true,
            preserveScroll: true,
            only: ['applications', 'tab', 'counts'],
            onStart: () => {
                switching.value = true;
            },
            onFinish: () => {
                switching.value = false;
            },
        },
    );
};

const photoUrl = (application: AdoptionApplication) =>
    application.animal?.photos?.[0]?.photo_url ??
    application.animal?.photo_url ??
    null;

const cancelOpen = ref(false);
const cancelTarget = ref<AdoptionApplication | null>(null);

const cancelRequest = (application: AdoptionApplication) => {
    cancelTarget.value = application;
    cancelOpen.value = true;
};

const closeCancel = () => {
    cancelOpen.value = false;
    cancelTarget.value = null;
};

const confirmCancel = () => {
    if (!cancelTarget.value) {
        return;
    }

    router.patch(
        cancel(cancelTarget.value.id).url,
        {},
        {
            preserveScroll: true,
            onFinish: closeCancel,
        },
    );
};
</script>

<template>
    <Head title="My Applications" />

    <div class="mx-auto max-w-[896px] px-6 py-8">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1
                    class="font-display text-[32px] leading-10 font-bold tracking-[-0.25px] text-heading"
                >
                    My Applications
                </h1>
                <p class="text-base leading-6 text-body">
                    Track the review status of your adoption requests.
                </p>
            </div>
            <div
                class="flex items-center gap-1 rounded-lg border border-line bg-card p-1"
            >
                <button
                    type="button"
                    class="inline-flex h-11 items-center justify-center rounded-lg px-4 text-sm leading-5 font-semibold tracking-[0.1px] transition-colors"
                    :class="
                        tab === 'active'
                            ? 'bg-brand-soft text-brand'
                            : 'text-body hover:bg-subtle'
                    "
                    @click="switchTab('active')"
                >
                    Active Requests ({{ activeCount }})
                </button>
                <button
                    type="button"
                    class="inline-flex h-11 items-center justify-center rounded-lg px-4 text-sm leading-5 font-semibold tracking-[0.1px] transition-colors"
                    :class="
                        tab === 'history'
                            ? 'bg-brand-soft text-brand'
                            : 'text-body hover:bg-subtle'
                    "
                    @click="switchTab('history')"
                >
                    History ({{ historyCount }})
                </button>
            </div>
        </div>

        <TransitionGroup
            tag="section"
            name="catalog-list"
            class="relative flex flex-col gap-4 transition-opacity duration-200"
            :class="switching ? 'opacity-60' : 'opacity-100'"
            aria-label="Adoption application list"
        >
            <article
                v-for="application in visible"
                :key="application.id"
                class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-line bg-card p-5 shadow-card"
            >
                <div class="flex min-w-0 items-center gap-4">
                    <Link
                        v-if="application.animal"
                        :href="catalogShow(application.animal.id).url"
                        class="size-20 shrink-0 overflow-hidden rounded-lg bg-subtle"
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
                            <PawPrint class="size-8 text-faint/40" />
                        </span>
                    </Link>
                    <div class="flex min-w-0 flex-col gap-1">
                        <h2
                            class="font-display text-lg leading-[26px] font-semibold text-heading"
                        >
                            {{ application.animal?.name ?? 'Animal' }}
                        </h2>
                        <p class="truncate text-sm leading-5 text-body">
                            {{ application.animal?.breed ?? 'Mixed breed' }} •
                            Applied
                            {{ formatDate(application.created_at) }}
                        </p>
                        <p class="text-sm leading-5 text-body">
                            {{ statusMessage(application) }}
                        </p>
                        <div
                            v-if="
                                application.status === 'approved' ||
                                application.status === 'rejected'
                            "
                            class="mt-1 rounded-lg bg-subtle px-3 py-2"
                        >
                            <p
                                class="text-xs font-semibold tracking-[0.1px] text-body uppercase"
                            >
                                Shelter review
                            </p>
                            <p
                                class="mt-1 text-sm leading-5 whitespace-pre-line text-heading"
                            >
                                {{
                                    application.review_notes ||
                                    'No additional notes were provided.'
                                }}
                            </p>
                            <p class="mt-1 text-xs text-faint">
                                Reviewed
                                <template v-if="application.reviewer"
                                    >by
                                    {{ application.reviewer.name }}</template
                                >
                                on {{ formatDate(application.updated_at) }}
                            </p>
                        </div>
                        <div
                            v-if="application.status === 'approved'"
                            class="mt-1.5"
                        >
                            <Link
                                :href="certificate(application.id).url"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-mint-soft px-3 py-1.5 text-xs font-semibold text-mint-ink transition-all hover:opacity-90 active:scale-[0.98]"
                            >
                                <Award class="size-3.5" />
                                View Adoption Certificate
                            </Link>
                        </div>
                        <button
                            v-if="application.status === 'pending'"
                            type="button"
                            class="w-fit text-sm leading-5 font-semibold text-danger hover:underline"
                            @click="cancelRequest(application)"
                        >
                            Cancel request
                        </button>
                    </div>
                </div>
                <AdoptionStatusBadge :status="application.status" />
            </article>

            <div
                v-if="visible.length === 0"
                key="empty-state"
                class="rounded-xl border border-line bg-card p-12 text-center shadow-card"
            >
                <p class="font-display text-lg font-semibold text-heading">
                    {{
                        tab === 'active'
                            ? 'No active requests'
                            : 'No application history yet'
                    }}
                </p>
                <p class="mt-1 text-sm text-body">
                    {{
                        tab === 'active'
                            ? 'Browse the catalog and apply for a companion you love.'
                            : 'Your completed applications will appear here.'
                    }}
                </p>
                <Link
                    v-if="tab === 'active'"
                    :href="catalogIndex().url"
                    class="mt-4 inline-flex h-11 items-center rounded-lg bg-brand px-5 text-sm font-semibold text-white"
                >
                    Browse Animals
                </Link>
            </div>
        </TransitionGroup>

        <Pagination
            class="mt-6"
            :paginator="applications"
            variant="simple"
            noun="applications"
        />

        <Dialog v-model:open="cancelOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Cancel adoption request</DialogTitle>
                    <DialogDescription>
                        Are you sure you want to cancel this adoption request
                        for
                        <strong>{{
                            cancelTarget?.animal?.name ?? 'this animal'
                        }}</strong
                        >? This cannot be undone.
                    </DialogDescription>
                </DialogHeader>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        @click="closeCancel"
                    >
                        Keep Request
                    </Button>
                    <Button
                        type="button"
                        variant="destructive"
                        @click="confirmCancel"
                    >
                        Cancel Request
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    </div>
</template>

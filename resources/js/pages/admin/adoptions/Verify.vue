<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, PawPrint } from '@lucide/vue';
import { computed, ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import InputError from '@/components/InputError.vue';
import StatusPill from '@/components/StatusPill.vue';
import {
    Button,
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    Label,
    Textarea,
} from '@/components/ui';
import { formatDate, shortReference } from '@/lib/labels';
import { adoptionStatusTone } from '@/lib/statusTone';
import { review } from '@/routes/admin/adoptions';
import { index as applicationsIndex } from '@/routes/admin/adoptions';
import type { AdoptionApplication } from '@/types';

const props = defineProps<{
    application: AdoptionApplication;
}>();

const form = useForm({
    status: 'approved',
    review_notes: props.application.review_notes ?? '',
});

const title = computed(() => `Verify ${shortReference(props.application.id)}`);

const photoUrl = computed(
    () =>
        props.application.animal?.photos?.[0]?.photo_url ??
        props.application.animal?.photo_url ??
        null,
);

const contact = computed(
    () =>
        props.application.contact_phone ??
        props.application.applicant?.phone ??
        props.application.applicant?.email ??
        'Not provided',
);

const confirmOpen = ref(false);
const confirmAction = ref<'approved' | 'rejected' | null>(null);

const confirmApprove = () => {
    confirmAction.value = 'approved';
    confirmOpen.value = true;
};

const confirmReject = () => {
    confirmAction.value = 'rejected';
    confirmOpen.value = true;
};

const cancelConfirm = () => {
    confirmOpen.value = false;
    confirmAction.value = null;
};

const handleConfirm = () => {
    if (confirmAction.value === 'approved') {
        form.status = 'approved';
        form.patch(review(props.application.id).url, {
            preserveScroll: true,
            preserveState: true,
        });
    } else if (confirmAction.value === 'rejected') {
        form.status = 'rejected';
        form.patch(review(props.application.id).url, {
            preserveScroll: true,
            preserveState: true,
        });
    }

    cancelConfirm();
};
</script>

<template>
    <Head :title="title" />

    <AppLayout :title="title">
        <template #header-lead>
            <Link
                :href="applicationsIndex().url"
                class="inline-flex h-11 items-center gap-1.5 px-2 text-sm leading-5 font-semibold tracking-[0.1px] text-brand hover:bg-subtle"
            >
                <ArrowLeft class="size-4" />
                Back
            </Link>
        </template>

        <template #actions>
            <StatusPill
                :label="
                    application.status.charAt(0).toUpperCase() +
                    application.status.slice(1)
                "
                :tone="adoptionStatusTone(application.status)"
            />
        </template>

        <section
            class="flex flex-wrap items-center gap-4 rounded-xl border border-line bg-card p-6 shadow-card"
        >
            <img
                v-if="photoUrl"
                :src="photoUrl"
                :alt="application.animal?.name ?? 'Animal'"
                class="size-20 shrink-0 rounded-lg border border-line object-cover"
            />
            <span
                v-else
                class="flex size-20 shrink-0 items-center justify-center rounded-lg bg-subtle"
            >
                <PawPrint class="size-8 text-faint/40" />
            </span>
            <div class="flex min-w-0 flex-col gap-1">
                <h2
                    class="font-display text-lg leading-[26px] font-semibold text-heading"
                >
                    {{ application.applicant?.name ?? 'Applicant' }} applying
                    for
                    {{ application.animal?.name ?? 'Animal' }}
                </h2>
                <p class="text-sm leading-5 text-body">
                    Submitted {{ formatDate(application.created_at) }} • Phone:
                    {{ contact }}
                </p>
            </div>
        </section>

        <section
            class="mt-6 flex flex-col gap-5 rounded-xl border border-line bg-card p-6 shadow-card"
        >
            <h2
                class="font-display text-lg leading-[26px] font-semibold text-heading"
            >
                Applicant Details
            </h2>

            <div class="flex flex-col gap-1.5">
                <span
                    class="text-sm leading-[18px] font-medium tracking-[0.1px] text-body"
                >
                    Reason for Adoption
                </span>
                <p class="text-base leading-6 text-heading">
                    {{ application.reason ?? 'Not provided.' }}
                </p>
            </div>

            <div class="flex flex-col gap-1.5 border-t border-line pt-4">
                <span
                    class="text-sm leading-[18px] font-medium tracking-[0.1px] text-body"
                >
                    Living Conditions
                </span>
                <p class="text-base leading-6 text-heading">
                    {{ application.living_condition ?? 'Not provided.' }}
                </p>
            </div>

            <div class="flex flex-col gap-1.5 border-t border-line pt-4">
                <span
                    class="text-sm leading-[18px] font-medium tracking-[0.1px] text-body"
                >
                    Pet Care Experience
                </span>
                <p class="text-base leading-6 text-heading">
                    {{ application.experience ?? 'Not provided.' }}
                </p>
            </div>
        </section>

        <Dialog v-model:open="confirmOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Confirm Action</DialogTitle>
                    <DialogDescription>
                        Are you sure you want to
                        {{
                            confirmAction === 'approved' ? 'approve' : 'reject'
                        }}
                        this adoption application?
                    </DialogDescription>
                </DialogHeader>

                <DialogFooter>
                    <Button
                        type="button"
                        variant="outline"
                        @click="cancelConfirm"
                    >
                        Cancel
                    </Button>
                    <Button
                        type="button"
                        :variant="
                            confirmAction === 'approved'
                                ? 'default'
                                : 'destructive'
                        "
                        :disabled="form.processing"
                        @click="handleConfirm"
                    >
                        {{
                            confirmAction === 'approved' ? 'Approve' : 'Reject'
                        }}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <section
            class="mt-6 flex flex-col gap-5 rounded-xl border border-line bg-card p-6 shadow-card"
        >
            <template v-if="application.status === 'pending'">
                <div class="flex flex-col gap-1.5">
                    <Label for="review_notes">Review Notes</Label>
                    <Textarea
                        id="review_notes"
                        v-model="form.review_notes"
                        placeholder="Add verification notes for the adopter and shelter log (e.g., home check scheduled or reason for decision)..."
                        class="min-h-[82px]"
                    />
                    <InputError :message="form.errors.review_notes" />
                    <InputError :message="form.errors.status" />
                </div>

                <div class="flex flex-wrap justify-end gap-3">
                    <Button
                        type="button"
                        variant="destructive"
                        :disabled="form.processing"
                        @click="confirmReject"
                    >
                        Reject Application
                    </Button>
                    <Button
                        type="button"
                        class="bg-approve text-white hover:bg-approve/90"
                        :disabled="form.processing"
                        @click="confirmApprove"
                    >
                        Approve Application
                    </Button>
                </div>
            </template>

            <div v-else class="flex flex-col gap-2 rounded-lg bg-subtle p-4">
                <span
                    class="text-xs font-semibold tracking-[0.1px] text-body uppercase"
                >
                    Review Notes
                </span>
                <p class="text-base leading-6 whitespace-pre-line text-heading">
                    {{
                        application.review_notes ||
                        'No review notes were provided.'
                    }}
                </p>
                <p class="text-sm leading-5 text-body">
                    Reviewed
                    <template v-if="application.reviewer"
                        >by {{ application.reviewer.name }}</template
                    >
                    on {{ formatDate(application.updated_at) }}.
                </p>
            </div>
        </section>
    </AppLayout>
</template>

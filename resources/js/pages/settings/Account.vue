<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import Heading from '@/components/Heading.vue';
import {
    accountStatusLabels,
    formatDate,
    roleLabels,
} from '@/lib/labels';
import { edit } from '@/routes/account';
import type { User } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Account settings',
                href: edit(),
            },
        ],
    },
});

const user = computed(() => usePage<{ auth: { user: User } }>().props.auth.user);

const roleLabel = computed(() =>
    user.value.role ? roleLabels[user.value.role] : '—',
);
const statusLabel = computed(() =>
    user.value.account_status
        ? accountStatusLabels[user.value.account_status]
        : '—',
);
const memberSince = computed(() => formatDate(user.value.created_at));
</script>

<template>
    <Head title="Account settings" />

    <h1 class="sr-only">Account settings</h1>

    <div class="space-y-6">
        <Heading
            variant="small"
            title="Account"
            description="Your account details and contact information"
        />

        <dl class="divide-y rounded-lg border text-sm">
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="text-muted-foreground">Role</dt>
                <dd class="font-medium">{{ roleLabel }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="text-muted-foreground">Account status</dt>
                <dd class="font-medium">{{ statusLabel }}</dd>
            </div>
            <div class="flex justify-between gap-4 px-4 py-3">
                <dt class="text-muted-foreground">Member since</dt>
                <dd class="font-medium">{{ memberSince }}</dd>
            </div>
        </dl>
    </div>
</template>

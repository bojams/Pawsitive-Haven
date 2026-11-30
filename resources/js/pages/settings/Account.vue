<script setup lang="ts">
import { Form, Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AccountController from '@/actions/App/Http/Controllers/Settings/AccountController';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button, Input, Label } from '@/components/ui';
import { accountStatusLabels, formatDate, roleLabels } from '@/lib/labels';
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

const user = computed(
    () => usePage<{ auth: { user: User } }>().props.auth.user,
);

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

        <Heading
            variant="small"
            title="Contact details"
            description="Update your phone number and address"
        />

        <Form
            v-bind="AccountController.update.form()"
            class="space-y-6"
            v-slot="{ errors, processing }"
        >
            <div class="grid gap-2">
                <Label for="phone">Phone number</Label>
                <Input
                    id="phone"
                    class="mt-1 block w-full"
                    name="phone"
                    :default-value="user.phone ?? ''"
                    autocomplete="tel"
                    placeholder="Phone number"
                    maxlength="20"
                />
                <InputError class="mt-2" :message="errors.phone" />
            </div>

            <div class="grid gap-2">
                <Label for="address">Address</Label>
                <Input
                    id="address"
                    class="mt-1 block w-full"
                    name="address"
                    :default-value="user.address ?? ''"
                    autocomplete="street-address"
                    placeholder="Address"
                    maxlength="1000"
                />
                <InputError class="mt-2" :message="errors.address" />
            </div>

            <div class="flex items-center gap-4">
                <Button :disabled="processing" data-test="update-account-button"
                    >Save</Button
                >
            </div>
        </Form>
    </div>
</template>

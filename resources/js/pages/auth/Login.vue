<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { LockKeyhole, Mail, ShieldCheck } from '@lucide/vue';
import IconInput from '@/components/IconInput.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { index as catalogIndex } from '@/routes/catalog';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineOptions({
    layout: {
        title: 'Sign In',
        description:
            'Sign in to track your adoption applications or manage shelter care.',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <Head title="Sign In" />

    <div
        v-if="status"
        class="rounded-lg bg-mint-soft px-3 py-2 text-center text-sm font-medium text-mint-ink"
    >
        {{ status }}
    </div>

    <div class="flex h-[52px] items-center gap-1 rounded-lg bg-subtle p-1">
        <span
            class="flex h-11 flex-1 items-center justify-center rounded-lg bg-card text-sm leading-5 font-semibold tracking-[0.1px] text-brand shadow-card"
        >
            Sign In
        </span>
        <Link
            :href="register().url"
            class="flex h-11 flex-1 items-center justify-center rounded-lg text-sm leading-5 font-semibold tracking-[0.1px] text-body transition-colors hover:text-heading"
        >
            Create Account
        </Link>
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-4"
    >
        <div class="flex flex-col gap-1.5">
            <Label for="email">Email address</Label>
            <IconInput
                id="email"
                name="email"
                type="email"
                :icon="Mail"
                placeholder="clara@example.com"
                autocomplete="email"
                :tabindex="1"
                required
                v-focus
            />
            <InputError :message="errors.email" />
        </div>

        <div class="flex flex-col gap-1.5">
            <div class="flex items-center justify-between gap-3">
                <Label for="password">Password</Label>
                <Link
                    v-if="canResetPassword"
                    :href="request().url"
                    class="text-sm leading-5 text-brand hover:underline"
                    :tabindex="5"
                >
                    Forgot password?
                </Link>
            </div>
            <div class="relative">
                <PasswordInput
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    placeholder="Enter your password"
                    :tabindex="2"
                    class="pr-10"
                    required
                />
                <LockKeyhole
                    class="pointer-events-none absolute top-1/2 left-3.5 size-[18px] -translate-y-1/2 text-faint"
                />
            </div>
            <InputError :message="errors.password" />
        </div>

        <Button
            type="submit"
            class="mt-2 w-full"
            :tabindex="4"
            :disabled="processing"
            data-test="login-button"
        >
            <Spinner v-if="processing" />
            {{ processing ? 'Signing in...' : 'Sign In to Account' }}
        </Button>
    </Form>

    <div
        class="flex items-center justify-center gap-2 border-t border-line pt-4 text-sm leading-5 text-faint"
    >
        <ShieldCheck class="size-4 text-leaf" />
        Protected with encrypted JWT session
    </div>

    <Link
        :href="catalogIndex().url"
        class="-mt-2 block text-center text-sm leading-5 font-semibold tracking-[0.1px] text-brand hover:underline"
    >
        Back to Animal Catalog
    </Link>
</template>

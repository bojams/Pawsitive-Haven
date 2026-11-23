<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Mail, Phone, ShieldCheck, UserRound } from '@lucide/vue';
import IconInput from '@/components/IconInput.vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

const props = defineProps<{
    passwordRules: string;
}>();

defineOptions({
    layout: {
        title: 'Create Account',
        description:
            'Create an account to apply for adoption or track your shelter updates.',
    },
});

const form = useForm({
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.password_confirmation = form.password;
    form.post(store.url(), {
        onSuccess: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Create Account" />

    <div class="flex h-[52px] items-center gap-1 rounded-lg bg-subtle p-1">
        <Link
            :href="login().url"
            class="flex h-11 flex-1 items-center justify-center rounded-lg text-sm leading-5 font-semibold tracking-[0.1px] text-body transition-colors hover:text-heading"
        >
            Sign In
        </Link>
        <span
            class="flex h-11 flex-1 items-center justify-center rounded-lg bg-card text-sm leading-5 font-semibold tracking-[0.1px] text-brand shadow-card"
        >
            Create Account
        </span>
    </div>

    <form class="flex flex-col gap-4" @submit.prevent="submit">
        <div class="flex flex-col gap-1.5">
            <Label for="name">Full name</Label>
            <IconInput
                id="name"
                v-model="form.name"
                name="name"
                :icon="UserRound"
                placeholder="Clara Wijaya"
                autocomplete="name"
                :tabindex="1"
                required
                v-focus
            />
            <InputError :message="form.errors.name" />
        </div>

        <div class="flex flex-col gap-1.5">
            <Label for="email">Email address</Label>
            <IconInput
                id="email"
                v-model="form.email"
                name="email"
                type="email"
                :icon="Mail"
                placeholder="clara@example.com"
                autocomplete="email"
                :tabindex="2"
                required
            />
            <InputError :message="form.errors.email" />
        </div>

        <div class="flex flex-col gap-1.5">
            <Label for="phone">Phone number</Label>
            <IconInput
                id="phone"
                v-model="form.phone"
                name="phone"
                type="tel"
                :icon="Phone"
                placeholder="+62 812 3456 7890"
                autocomplete="tel"
                :tabindex="3"
                required
            />
            <InputError :message="form.errors.phone" />
        </div>

        <div class="flex flex-col gap-1.5">
            <Label for="password">Password</Label>
            <PasswordInput
                id="password"
                v-model="form.password"
                name="password"
                autocomplete="new-password"
                placeholder="Minimum 8 characters"
                :tabindex="4"
                :passwordrules="props.passwordRules"
                required
            />
            <InputError :message="form.errors.password" />
        </div>

        <label for="terms" class="flex cursor-pointer items-start gap-3 pt-1">
            <input
                id="terms"
                name="terms"
                type="checkbox"
                required
                class="mt-0.5 size-5 shrink-0 rounded border-line text-brand focus:ring-brand"
            />
            <span class="text-sm leading-5 text-body">
                I agree to Pawsitive Haven's adoption guidelines and privacy
                policy.
            </span>
        </label>

        <Button
            type="submit"
            class="mt-1 w-full"
            :tabindex="5"
            :disabled="form.processing"
            data-test="register-user-button"
        >
            <Spinner v-if="form.processing" />
            {{
                form.processing
                    ? 'Creating account...'
                    : 'Create Adopter Account'
            }}
        </Button>
    </form>

    <div
        class="flex items-center justify-center gap-2 border-t border-line pt-4 text-sm leading-5 text-faint"
    >
        <ShieldCheck class="size-4 text-leaf" />
        Protected with encrypted JWT session
    </div>
</template>

<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { PawPrint } from '@lucide/vue';
import InputError from '@/components/InputError.vue';
import PhoneInput from '@/components/PhoneInput.vue';
import SelectField from '@/components/SelectField.vue';
import AnimalStatusBadge from '@/components/animals/AnimalStatusBadge.vue';
import { Button } from '@/components/ui';
import { Label } from '@/components/ui';
import { Textarea } from '@/components/ui';
import { formatAge, genderLabels } from '@/lib/labels';
import { store } from '@/routes/adoptions';
import { show as catalogShow } from '@/routes/catalog';
import type { Animal, User } from '@/types';

const props = defineProps<{
    animal: Animal;
}>();

const page = usePage<{ auth: { user: User } }>();

const livingOptions = [
    {
        value: 'House with fenced yard • No young children • Quiet residential street',
        label: 'House with fenced yard',
    },
    {
        value: 'Apartment • Pet-friendly building • No young children',
        label: 'Apartment (pet-friendly)',
    },
    {
        value: 'House with shared yard • Older children in household',
        label: 'House with shared yard',
    },
    { value: 'Other living arrangement', label: 'Other' },
];

const meta = [
    props.animal.breed ?? 'Mixed breed',
    formatAge(props.animal.age_months),
    genderLabels[props.animal.gender],
    props.animal.shelter_location ?? 'South Jakarta Sanctuary',
].join(' • ');

const form = useForm({
    animal_id: props.animal.id,
    reason: '',
    living_condition: '',
    experience: '',
    contact_phone: page.props.auth.user?.phone ?? '',
});

const submit = () => {
    form.post(store.url(), { preserveScroll: true, preserveState: true });
};
</script>

<template>
    <Head :title="`Applying for ${animal.name}`" />

    <div class="mx-auto max-w-[896px] px-6 py-8">
        <section
            class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-xl border border-line bg-card p-5 shadow-card"
        >
            <div class="flex min-w-0 items-center gap-4">
                <img
                    v-if="animal.photo_url ?? animal.photos?.[0]?.photo_url"
                    :src="animal.photo_url ?? animal.photos?.[0]?.photo_url"
                    :alt="animal.name"
                    class="size-16 shrink-0 rounded-lg object-cover"
                />
                <span
                    v-else
                    class="flex size-16 shrink-0 items-center justify-center rounded-lg bg-subtle"
                >
                    <PawPrint class="size-8 text-faint/40" />
                </span>
                <div class="flex min-w-0 flex-col">
                    <h1
                        class="font-display text-2xl leading-8 font-semibold text-heading"
                    >
                        Applying for {{ animal.name }}
                    </h1>
                    <p class="truncate text-sm leading-5 text-body">
                        {{ meta }}
                    </p>
                </div>
            </div>
            <AnimalStatusBadge :status="animal.status" />
        </section>

        <form
            class="flex flex-col gap-6 rounded-xl border border-line bg-card p-8 shadow-card"
            @submit.prevent="submit"
        >
            <div class="flex flex-col gap-1">
                <h2
                    class="font-display text-lg leading-[26px] font-semibold text-heading"
                >
                    Tell us about your home
                </h2>
                <p class="text-sm leading-5 text-body">
                    Your answers help our staff match each rescue companion with
                    a safe, supportive environment.
                </p>
            </div>

            <div class="flex flex-col gap-1.5">
                <Label for="apply-reason">Reason for adoption</Label>
                <div class="flex flex-col gap-1">
                    <Textarea
                        id="apply-reason"
                        v-model="form.reason"
                        :placeholder="`Share why you would like to adopt ${animal.name} and what daily routine you can offer...`"
                        class="min-h-[82px]"
                        maxlength="500"
                    />
                    <p class="text-xs text-faint">
                        {{ form.reason.length }} / 500 characters
                    </p>
                </div>
                <InputError :message="form.errors.reason" />
            </div>

            <div class="flex flex-col gap-1.5">
                <Label for="apply-living">Living conditions</Label>
                <SelectField
                    id="apply-living"
                    v-model="form.living_condition"
                    :options="livingOptions"
                    placeholder="Select your housing type"
                />
                <InputError :message="form.errors.living_condition" />
            </div>

            <div class="flex flex-col gap-1.5">
                <Label for="apply-experience">Pet care experience</Label>
                <div class="flex flex-col gap-1">
                    <Textarea
                        id="apply-experience"
                        v-model="form.experience"
                        placeholder="Have you cared for dogs or cats before? Mention any current pets at home..."
                        class="min-h-[82px]"
                        maxlength="1000"
                    />
                    <p class="text-xs text-faint">
                        {{ form.experience.length }} / 1000 characters
                    </p>
                </div>
                <InputError :message="form.errors.experience" />
            </div>

            <div class="flex flex-col gap-1.5">
                <Label for="apply-phone">Phone number</Label>
                <PhoneInput
                    id="apply-phone"
                    v-model="form.contact_phone"
                    name="contact_phone"
                    autocomplete="tel"
                />
                <InputError :message="form.errors.contact_phone" />
            </div>

            <InputError
                v-if="(form.errors as Record<string, string>).animal"
                class="text-sm"
                :message="(form.errors as Record<string, string>).animal"
            />

            <div
                class="flex flex-wrap items-center justify-end gap-3 border-t border-line pt-4"
            >
                <Link
                    :href="catalogShow(animal.id).url"
                    class="inline-flex h-11 items-center justify-center rounded-lg border border-line bg-card px-5 text-sm leading-5 font-semibold tracking-[0.1px] text-heading transition-colors hover:bg-subtle"
                >
                    Cancel
                </Link>
                <Button
                    type="submit"
                    :disabled="form.processing"
                    class="min-w-[222px]"
                >
                    {{
                        form.processing
                            ? 'Submitting...'
                            : 'Submit Adoption Request'
                    }}
                </Button>
            </div>
        </form>
    </div>
</template>

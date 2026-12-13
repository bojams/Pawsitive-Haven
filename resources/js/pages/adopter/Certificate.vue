<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Award,
    CheckCircle2,
    PawPrint,
    Printer,
    ShieldCheck,
} from '@lucide/vue';
import PawLogo from '@/components/PawLogo.vue';
import { Button } from '@/components/ui';
import {
    formatAgeLong,
    formatDate,
    genderLabels,
    shortReference,
    sizeLabels,
} from '@/lib/labels';
import { index as adoptionsIndex } from '@/routes/adoptions';
import type { AdoptionApplication } from '@/types';

defineProps<{
    application: AdoptionApplication;
}>();

const printCertificate = () => {
    window.print();
};
</script>

<template>
    <Head
        :title="`Adoption Certificate - ${application.animal?.name ?? 'Companion'}`"
    />

    <div class="mx-auto max-w-[860px] px-4 py-8 sm:px-6">
        <div
            class="mb-6 flex flex-wrap items-center justify-between gap-3 print:hidden"
        >
            <Link
                :href="adoptionsIndex().url"
                class="inline-flex h-10 items-center gap-2 rounded-lg px-3 text-sm font-semibold text-brand transition-colors hover:bg-brand-soft"
            >
                <ArrowLeft class="size-4" />
                Back to My Applications
            </Link>
            <Button type="button" @click="printCertificate">
                <Printer class="size-4" />
                Print / Save as PDF
            </Button>
        </div>

        <article
            class="certificate-sheet relative overflow-hidden rounded-2xl border-2 border-brand/30 bg-card p-8 shadow-lg sm:p-12 print:rounded-none print:border-brand/40 print:shadow-none"
        >
            <div
                class="flex flex-col items-center border-b border-line pb-6 text-center"
            >
                <div class="flex items-center gap-3">
                    <PawLogo :size="44" />
                    <div class="text-left">
                        <p class="font-display text-lg font-bold text-heading">
                            Pawsitive Haven
                        </p>
                        <p class="text-xs font-medium text-body">
                            South Jakarta Animal Rescue &amp; Sanctuary
                        </p>
                    </div>
                </div>

                <span
                    class="mt-6 inline-flex items-center gap-1.5 rounded-full bg-mint-soft px-3.5 py-1 text-xs font-semibold tracking-wider text-mint-ink uppercase"
                >
                    <Award class="size-3.5" />
                    Official Adoption Certificate
                </span>

                <h1
                    class="mt-3 font-display text-3xl font-bold tracking-tight text-heading sm:text-4xl"
                >
                    Certificate of Forever Home
                </h1>
                <p class="mt-2 max-w-lg text-sm text-body">
                    This certifies that the rescue companion below has been
                    officially approved for adoption and cleared by our shelter
                    care team.
                </p>
                <p class="mt-2 text-xs font-semibold text-faint">
                    Reference {{ shortReference(application.id) }} • Approved on
                    {{ formatDate(application.updated_at) }}
                </p>
            </div>

            <div
                class="mt-8 grid gap-6 sm:grid-cols-[140px_1fr] sm:items-center"
            >
                <div
                    class="mx-auto size-36 overflow-hidden rounded-2xl border-2 border-line bg-subtle sm:mx-0"
                >
                    <img
                        v-if="application.animal?.photos?.[0]?.photo_url"
                        :src="application.animal.photos[0].photo_url"
                        :alt="application.animal?.name"
                        class="h-full w-full object-cover"
                    />
                    <div v-else class="flex h-full items-center justify-center">
                        <PawPrint class="size-10 text-faint/40" />
                    </div>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold text-faint uppercase">
                            Companion Name
                        </p>
                        <p class="font-display text-2xl font-bold text-heading">
                            {{ application.animal?.name }}
                        </p>
                        <p class="text-sm text-body">
                            {{ application.animal?.species }} •
                            {{ application.animal?.breed ?? 'Mixed breed' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-faint uppercase">
                            Adopted By
                        </p>
                        <p class="font-display text-xl font-bold text-heading">
                            {{ application.applicant?.name }}
                        </p>
                        <p class="text-sm text-body">
                            {{ application.applicant?.email }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-faint uppercase">
                            Profile
                        </p>
                        <p class="text-sm text-heading">
                            {{
                                application.animal
                                    ? formatAgeLong(
                                          application.animal.age_months,
                                      )
                                    : ''
                            }}
                            •
                            {{
                                application.animal
                                    ? genderLabels[application.animal.gender]
                                    : ''
                            }}
                            <template v-if="application.animal?.size">
                                • {{ sizeLabels[application.animal.size] }}
                            </template>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-faint uppercase">
                            Registry ID
                        </p>
                        <p class="text-sm font-medium text-heading">
                            {{
                                application.animal?.registry_code ??
                                application.animal?.id.slice(0, 8).toUpperCase()
                            }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="mt-8 rounded-xl border border-line bg-subtle/60 p-5">
                <div class="flex items-center gap-2">
                    <ShieldCheck class="size-5 text-approve" />
                    <h2 class="font-display text-base font-bold text-heading">
                        Starter Health &amp; Clearance Record
                    </h2>
                </div>

                <div class="mt-3 flex flex-wrap gap-3 text-sm">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-card px-3 py-1 font-medium text-heading"
                    >
                        <CheckCircle2
                            class="size-4"
                            :class="
                                application.animal?.vaccinated
                                    ? 'text-approve'
                                    : 'text-faint'
                            "
                        />
                        {{
                            application.animal?.health_status ??
                            (application.animal?.vaccinated
                                ? 'Vaccinated'
                                : 'Vaccination pending')
                        }}
                    </span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-card px-3 py-1 font-medium text-heading"
                    >
                        <CheckCircle2
                            class="size-4"
                            :class="
                                application.animal?.sterilized
                                    ? 'text-approve'
                                    : 'text-faint'
                            "
                        />
                        {{
                            application.animal?.sterilized
                                ? 'Sterilized'
                                : 'Sterilization pending'
                        }}
                    </span>
                    <span
                        v-if="application.animal?.microchipped"
                        class="inline-flex items-center gap-1.5 rounded-full bg-card px-3 py-1 font-medium text-heading"
                    >
                        <CheckCircle2 class="size-4 text-approve" />
                        Microchipped
                    </span>
                </div>

                <div
                    v-if="application.animal?.medical_notes?.length"
                    class="mt-4 space-y-2 border-t border-line pt-4"
                >
                    <p class="text-xs font-semibold text-faint uppercase">
                        Veterinary Notes
                    </p>
                    <div
                        v-for="note in application.animal.medical_notes"
                        :key="note.id"
                        class="flex flex-col gap-0.5 text-sm sm:flex-row sm:gap-3"
                    >
                        <span class="shrink-0 font-semibold text-heading">
                            {{ formatDate(note.note_date) }}
                        </span>
                        <span class="text-body">{{ note.note }}</span>
                    </div>
                </div>
            </div>

            <div
                class="mt-8 grid gap-6 border-t border-line pt-6 sm:grid-cols-2"
            >
                <div>
                    <p class="text-xs font-semibold text-faint uppercase">
                        Approved &amp; Verified By
                    </p>
                    <p
                        class="mt-2 font-display text-base font-bold text-heading"
                    >
                        {{
                            application.reviewer?.name ??
                            'Pawsitive Haven Care Team'
                        }}
                    </p>
                    <p class="text-xs text-body">
                        Pawsitive Haven South Jakarta Sanctuary
                    </p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs font-semibold text-faint uppercase">
                        Sanctuary Location
                    </p>
                    <p class="mt-2 text-sm font-medium text-heading">
                        {{
                            application.animal?.shelter_location ??
                            'Pawsitive Haven South Jakarta Sanctuary'
                        }}
                    </p>
                    <p class="text-xs text-body">
                        Jl. Kemang Selatan No. 48 • care@pawsitivehaven.org
                    </p>
                </div>
            </div>
        </article>
    </div>
</template>

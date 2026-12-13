<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { Clock, Mail, MapPin, ShieldCheck } from '@lucide/vue';
import PawLogo from '@/components/PawLogo.vue';
import { about } from '@/routes';
import { index as catalogIndex } from '@/routes/catalog';
import { index as applicationsIndex } from '@/routes/adoptions';
import { login } from '@/routes';

const links = [
    { label: 'Adopt a Pet', href: catalogIndex().url },
    { label: 'My Applications', href: applicationsIndex().url },
    { label: 'About Shelter', href: about().url },
    { label: 'Sign In', href: login().url },
];
</script>

<template>
    <footer class="border-t border-line bg-card print:hidden">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-6 px-6 py-8">
            <div
                class="grid gap-8 md:grid-cols-[minmax(0,1.6fr)_minmax(0,1fr)_minmax(0,1.3fr)]"
            >
                <div class="flex flex-col gap-3">
                    <div class="flex items-center gap-2.5">
                        <PawLogo :size="32" />
                        <div class="flex flex-col">
                            <span
                                class="font-display text-sm leading-5 font-bold tracking-[0.1px] text-heading"
                            >
                                Pawsitive Haven
                            </span>
                            <span class="text-xs leading-[15px] text-body">
                                Animal Rescue &amp; Adoption
                            </span>
                        </div>
                    </div>
                    <p class="max-w-[448px] text-sm leading-[23px] text-body">
                        Pawsitive Haven connects rescued dogs and cats with
                        loving forever homes. Every pet in our care is
                        vet-checked, vaccinated, and socialized before adoption.
                    </p>
                </div>

                <div class="flex flex-col gap-2.5">
                    <h3
                        class="font-display text-sm leading-5 font-semibold tracking-[0.1px] text-heading"
                    >
                        Explore
                    </h3>
                    <Link
                        v-for="link in links"
                        :key="link.label"
                        :href="link.href"
                        class="text-sm leading-5 text-body transition-colors hover:text-brand"
                    >
                        {{ link.label }}
                    </Link>
                </div>

                <div class="flex flex-col gap-2.5">
                    <h3
                        class="font-display text-sm leading-5 font-semibold tracking-[0.1px] text-heading"
                    >
                        Shelter &amp; Pet Care
                    </h3>
                    <div
                        class="flex items-start gap-2 text-sm leading-5 text-body"
                    >
                        <MapPin
                            class="mt-0.5 size-[18px] shrink-0 text-brand"
                        />
                        <span>Jl. Kemang Selatan No. 48, South Jakarta</span>
                    </div>
                    <div
                        class="flex items-start gap-2 text-sm leading-5 text-body"
                    >
                        <Clock class="mt-0.5 size-[18px] shrink-0 text-brand" />
                        <span>Tue–Sun, 09:00–17:00 WIB</span>
                    </div>
                    <div
                        class="flex items-start gap-2 text-sm leading-5 text-body"
                    >
                        <ShieldCheck
                            class="mt-0.5 size-[18px] shrink-0 text-leaf"
                        />
                        <span
                            >All pets vaccinated, spayed/neutered &amp;
                            microchipped</span
                        >
                    </div>
                </div>
            </div>

            <div
                class="flex flex-wrap items-center justify-between gap-2 border-t border-line pt-4 text-xs leading-[18px] text-body"
            >
                <span
                    >© {{ new Date().getFullYear() }} Pawsitive Haven. Ethical
                    rescue &amp; adoption sanctuary.</span
                >
                <a
                    href="mailto:hello@pawsitivehaven.org"
                    class="hover:text-brand"
                >
                    hello@pawsitivehaven.org
                </a>
            </div>
        </div>
    </footer>
</template>

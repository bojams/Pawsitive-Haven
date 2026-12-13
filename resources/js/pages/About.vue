<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ChevronDown,
    Clock,
    HeartHandshake,
    Mail,
    MapPin,
    PawPrint,
    Phone,
    ShieldCheck,
    Stethoscope,
} from '@lucide/vue';
import { ref } from 'vue';
import AnimatedNumber from '@/components/AnimatedNumber.vue';
import { index as catalogIndex } from '@/routes/catalog';

const openFaq = ref<number | null>(0);
const toggleFaq = (idx: number) => {
    openFaq.value = openFaq.value === idx ? null : idx;
};

const impact = [
    {
        value: '1,240+',
        numeric: 1240,
        suffix: '+',
        label: 'Companions rehomed since 2019',
        icon: PawPrint,
        tone: 'bg-brand-soft text-brand',
    },
    {
        value: '100%',
        numeric: 100,
        suffix: '%',
        label: 'Vaccinated & vet-cleared before adoption',
        icon: ShieldCheck,
        tone: 'bg-mint-soft text-mint-ink',
    },
    {
        value: '45',
        numeric: 45,
        suffix: '',
        label: 'Dedicated caregivers & volunteers',
        icon: HeartHandshake,
        tone: 'bg-leaf-soft text-leaf',
    },
    {
        value: '24–48h',
        numeric: null,
        suffix: '',
        label: 'Average adoption application review',
        icon: Clock,
        tone: 'bg-logo text-logo-ink',
    },
];

const steps = [
    {
        title: '1. Health & Socialization',
        body: 'Every rescue receives vaccinations, sterilization, microchipping, and gentle socialization.',
        icon: ShieldCheck,
    },
    {
        title: '2. Online Application',
        body: 'Share your home environment and daily routine so our coordinators can verify a great fit.',
        icon: PawPrint,
    },
    {
        title: '3. Sanctuary Meet & Greet',
        body: 'Spend unhurried time together in our Kemang courtyard with guidance from our care team.',
        icon: HeartHandshake,
    },
    {
        title: '4. Post-Adoption Support',
        body: 'Our staff checks in during the first 30 days with nutrition, training, and vet advice.',
        icon: Stethoscope,
    },
];

const leaders = [
    {
        initials: 'MS',
        name: 'Dr. Maya Sari',
        role: 'Lead Veterinarian & Shelter Director',
        tone: 'bg-leaf-soft text-leaf',
    },
    {
        initials: 'RP',
        name: 'Raka Pratama',
        role: 'Adoption & Home-Match Coordinator',
        tone: 'bg-brand-soft text-brand',
    },
    {
        initials: 'SN',
        name: 'Siti Nurhaliza',
        role: 'Behavior & Daily Care Lead',
        tone: 'bg-logo text-logo-ink',
    },
];

const faqs = [
    {
        question: 'What is included in the adoption fee?',
        answer: 'Every companion is vaccinated, spayed or neutered, microchipped, and vet-cleared with full medical records before going home.',
    },
    {
        question: 'How long does application review take?',
        answer: 'Most applications are reviewed within 24–48 hours during shelter opening days.',
    },
    {
        question: 'Can I visit before submitting an application?',
        answer: 'Yes. Walk-in visits are welcome Tuesday through Sunday, 09:00–17:00 WIB.',
    },
    {
        question: 'What if my pet needs help adjusting at home?',
        answer: 'Our care team stays in touch for the first 30 days and can connect you with our partner clinic for follow-up support.',
    },
];
</script>

<template>
    <Head title="About Shelter" />

    <div class="mx-auto max-w-[1280px] px-6 py-12">
        <section class="grid gap-8 lg:grid-cols-2 lg:items-center">
            <div class="flex flex-col gap-5">
                <span
                    class="inline-flex w-fit items-center gap-2 rounded-full bg-leaf-soft px-3 py-1 text-sm leading-[18px] font-medium tracking-[0.1px] text-leaf"
                >
                    <MapPin class="size-4" />
                    South Jakarta Sanctuary • Est. 2019
                </span>
                <h1
                    class="font-display text-[36px] leading-[44px] font-bold tracking-[-0.5px] text-heading"
                >
                    A safe haven where every rescue story begins
                </h1>
                <p class="text-base leading-6 text-body">
                    Pawsitive Haven rescues, rehabilitates, and rehomes
                    abandoned dogs and cats across Greater Jakarta. Every
                    companion receives full veterinary care, behavioral
                    socialization, and a thoughtful match with a loving family.
                </p>
                <div class="flex flex-wrap gap-3">
                    <Link
                        :href="catalogIndex().url"
                        class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand px-6 text-sm leading-5 font-semibold tracking-[0.1px] text-white shadow-card transition-colors hover:bg-brand/90"
                    >
                        <PawPrint class="size-[18px]" />
                        Browse Available Pets
                    </Link>
                    <a
                        href="mailto:care@pawsitivehaven.org"
                        class="inline-flex h-11 items-center gap-2 rounded-lg border border-line bg-card px-5 text-sm leading-5 font-semibold tracking-[0.1px] text-heading transition-colors hover:bg-subtle"
                    >
                        <MapPin class="size-[18px]" />
                        Visit Sanctuary
                    </a>
                </div>
            </div>
            <img
                src="/images/about/courtyard.jpg"
                alt="Pawsitive Haven sunlit sanctuary courtyard"
                class="aspect-[16/10] w-full rounded-xl border border-line bg-subtle object-cover shadow-card"
            />
        </section>

        <section
            class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4"
            aria-label="Sanctuary impact"
        >
            <article
                v-for="(item, index) in impact"
                :key="item.value"
                v-reveal="index * 70"
                class="card-hover flex flex-col gap-7 rounded-xl border border-line bg-card p-6 shadow-card hover:border-brand/30 hover:shadow-lg motion-reduce:transform-none"
            >
                <span
                    class="flex size-10 items-center justify-center rounded-lg"
                    :class="item.tone"
                >
                    <component :is="item.icon" class="size-5" />
                </span>
                <div class="flex flex-col gap-1">
                    <p
                        class="font-display text-[32px] leading-10 font-bold tracking-[-0.25px] text-heading"
                    >
                        <AnimatedNumber
                            v-if="item.numeric !== null"
                            :value="item.numeric"
                            :suffix="item.suffix"
                        />
                        <template v-else>{{ item.value }}</template>
                    </p>
                    <p class="text-sm leading-5 text-body">{{ item.label }}</p>
                </div>
            </article>
        </section>

        <section
            class="mt-12 grid gap-8 rounded-xl border border-line bg-card p-8 shadow-card lg:grid-cols-2"
        >
            <img
                src="/images/about/clinic.jpg"
                alt="Veterinarian examining a rescued tabby cat"
                class="aspect-[4/3] w-full rounded-xl border border-line bg-subtle object-cover"
            />
            <div class="flex flex-col gap-5">
                <div class="flex flex-col gap-1.5">
                    <h2
                        class="font-display text-[32px] leading-10 font-bold tracking-[-0.25px] text-heading"
                    >
                        How our adoption journey works
                    </h2>
                    <p class="text-base leading-6 text-body">
                        We guide every adopter step by step so both you and your
                        new companion feel confident from day one.
                    </p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div
                        v-for="(step, index) in steps"
                        :key="step.title"
                        v-reveal="index * 60"
                        class="flex flex-col gap-1.5 rounded-lg bg-subtle p-4"
                    >
                        <div class="flex items-center gap-2">
                            <component
                                :is="step.icon"
                                class="size-5 text-brand"
                            />
                            <h3
                                class="font-display text-lg leading-[26px] font-semibold text-heading"
                            >
                                {{ step.title }}
                            </h3>
                        </div>
                        <p class="text-sm leading-5 text-body">
                            {{ step.body }}
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section
            class="mt-12 grid gap-8 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]"
        >
            <div
                class="flex flex-col gap-5 rounded-xl border border-line bg-card p-7 shadow-card"
            >
                <div class="flex flex-col gap-1">
                    <h2
                        class="font-display text-2xl leading-8 font-semibold text-heading"
                    >
                        Meet our sanctuary leadership
                    </h2>
                    <p class="text-sm leading-5 text-body">
                        Experienced veterinarians and coordinators dedicated to
                        every animal in our care.
                    </p>
                </div>
                <div class="grid gap-4 sm:grid-cols-3">
                    <article
                        v-for="(leader, index) in leaders"
                        :key="leader.initials"
                        v-reveal="index * 60"
                        class="flex flex-col gap-2 rounded-lg bg-subtle p-4"
                    >
                        <span
                            class="flex size-11 items-center justify-center rounded-full font-display text-sm font-bold"
                            :class="leader.tone"
                        >
                            {{ leader.initials }}
                        </span>
                        <h3
                            class="font-display text-lg leading-[26px] font-semibold text-heading"
                        >
                            {{ leader.name }}
                        </h3>
                        <p class="text-sm leading-5 text-body">
                            {{ leader.role }}
                        </p>
                    </article>
                </div>
            </div>

            <aside
                class="flex flex-col gap-5 rounded-xl border border-line bg-card p-7 shadow-card"
            >
                <h2
                    class="font-display text-2xl leading-8 font-semibold text-heading"
                >
                    Visit Pawsitive Haven
                </h2>
                <div class="flex flex-col gap-3">
                    <div class="flex items-start gap-3">
                        <MapPin class="mt-0.5 size-5 shrink-0 text-brand" />
                        <div class="flex flex-col">
                            <span
                                class="text-sm leading-[18px] font-medium text-heading"
                            >
                                South Jakarta Sanctuary
                            </span>
                            <span class="text-sm leading-5 text-body">
                                Jl. Kemang Selatan No. 48, Jakarta Selatan
                            </span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <Clock class="mt-0.5 size-5 shrink-0 text-brand" />
                        <div class="flex flex-col">
                            <span
                                class="text-sm leading-[18px] font-medium text-heading"
                                >Visiting Hours</span
                            >
                            <span class="text-sm leading-5 text-body">
                                Tuesday – Sunday, 09:00 – 17:00 WIB
                            </span>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <Mail class="mt-0.5 size-5 shrink-0 text-brand" />
                        <div class="flex flex-col">
                            <span
                                class="text-sm leading-[18px] font-medium text-heading"
                                >Sanctuary Desk</span
                            >
                            <span class="text-sm leading-5 text-body">
                                +62 21 719 4820 • care@pawsitivehaven.org
                            </span>
                        </div>
                    </div>
                </div>
                <Link
                    :href="catalogIndex().url"
                    class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-brand px-5 text-sm leading-5 font-semibold tracking-[0.1px] text-white shadow-card transition-colors hover:bg-brand/90"
                >
                    <PawPrint class="size-[18px]" />
                    Meet Our Animals
                </Link>
            </aside>
        </section>

        <section
            class="mt-12 grid gap-8 lg:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)]"
        >
            <div
                class="flex flex-col gap-4 rounded-xl border border-line bg-card p-7 shadow-card"
            >
                <div class="flex flex-col gap-1">
                    <h2
                        class="font-display text-2xl leading-8 font-semibold text-heading"
                    >
                        Adoption FAQ
                    </h2>
                    <p class="text-sm leading-5 text-body">
                        Quick answers about our adoption process, fees, and
                        post-adoption care.
                    </p>
                </div>
                <div
                    v-for="(faq, idx) in faqs"
                    :key="faq.question"
                    class="rounded-lg bg-subtle transition-colors"
                >
                    <button
                        type="button"
                        class="flex w-full items-center justify-between gap-4 p-4 text-left font-display text-sm leading-5 font-semibold text-heading"
                        :aria-expanded="openFaq === idx"
                        @click="toggleFaq(idx)"
                    >
                        <span>{{ faq.question }}</span>
                        <ChevronDown
                            class="size-4 shrink-0 text-body transition-transform duration-300 ease-out"
                            :class="openFaq === idx ? 'rotate-180' : ''"
                        />
                    </button>
                    <div
                        class="grid transition-[grid-template-rows] duration-300 ease-out"
                        :class="
                            openFaq === idx
                                ? 'grid-rows-[1fr]'
                                : 'grid-rows-[0fr]'
                        "
                    >
                        <div class="overflow-hidden">
                            <p
                                class="px-4 pb-4 text-sm leading-[23px] text-body"
                            >
                                {{ faq.answer }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <aside
                class="flex flex-col gap-5 rounded-xl border border-line bg-card p-7 shadow-card"
            >
                <span
                    class="inline-flex w-fit items-center gap-2 rounded-full bg-rose-soft px-3 py-1 text-sm leading-[18px] font-semibold text-rose-ink"
                >
                    <Phone class="size-4" />
                    24/7 Rescue Support
                </span>
                <div class="flex flex-col gap-1">
                    <h2
                        class="font-display text-2xl leading-8 font-semibold text-heading"
                    >
                        Emergency Rescue Contact
                    </h2>
                    <p class="text-sm leading-5 text-body">
                        Found an injured stray or need urgent post-adoption
                        veterinary guidance? Reach our on-call team anytime.
                    </p>
                </div>
                <div class="flex flex-col gap-3">
                    <div
                        v-for="contact in [
                            {
                                label: '24/7 Rescue Hotline',
                                value: '+62 811 9482 019',
                                icon: Phone,
                            },
                            {
                                label: 'On-Call Partner Clinic',
                                value: 'Kemang Pet Clinic • 24h Emergency Triage',
                                icon: Stethoscope,
                            },
                            {
                                label: 'Foster & Intake Desk',
                                value: 'rescue@pawsitivehaven.org',
                                icon: Mail,
                            },
                        ]"
                        :key="contact.label"
                        class="flex items-center gap-3 rounded-lg bg-subtle p-3.5"
                    >
                        <component
                            :is="contact.icon"
                            class="size-5 shrink-0 text-danger"
                        />
                        <div class="flex flex-col">
                            <span
                                class="text-sm leading-[18px] font-medium text-heading"
                            >
                                {{ contact.label }}
                            </span>
                            <span class="text-sm leading-5 text-body">{{
                                contact.value
                            }}</span>
                        </div>
                    </div>
                </div>
            </aside>
        </section>
    </div>
</template>

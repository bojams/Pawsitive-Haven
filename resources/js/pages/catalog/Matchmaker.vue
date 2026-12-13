<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    ArrowRight,
    Check,
    Heart,
    Home,
    PawPrint,
    RefreshCw,
    Sparkles,
    Users,
} from '@lucide/vue';
import { computed, reactive, ref, Transition } from 'vue';
import AnimalStatusBadge from '@/components/animals/AnimalStatusBadge.vue';
import { Button } from '@/components/ui';
import { useFavorites } from '@/composables/useFavorites';
import { formatAge, genderLabels, sizeLabels } from '@/lib/labels';
import { index as catalogIndex, show as catalogShow } from '@/routes/catalog';
import type { Animal } from '@/types';

const props = defineProps<{
    animals: Animal[];
}>();

const { isFavorited, poppingId, toggleFavorite } = useFavorites();

const step = ref(0);
const finished = ref(false);

const answers = reactive({
    home: '' as '' | 'apartment' | 'house_yard' | 'shared_house',
    activity: '' as '' | 'calm' | 'moderate' | 'active',
    species: '' as '' | 'any' | 'Dog' | 'Cat',
    size: '' as '' | 'any' | 'small' | 'medium' | 'large',
});

const questions = [
    {
        key: 'home' as const,
        icon: Home,
        title: 'What best describes your home?',
        subtitle: 'Helps us recommend companions comfortable with your space.',
        options: [
            {
                value: 'apartment',
                label: 'Apartment / Condo',
                hint: 'Cozy indoor space, ideal for cats or small/calm dogs',
            },
            {
                value: 'shared_house',
                label: 'House with Shared Yard',
                hint: 'Room to stretch with neighborhood walks',
            },
            {
                value: 'house_yard',
                label: 'House with Fenced Yard',
                hint: 'Great for playful, medium-to-large energetic companions',
            },
        ],
    },
    {
        key: 'activity' as const,
        icon: Sparkles,
        title: 'What is your daily pace?',
        subtitle: 'Match energy levels so both you and your pet thrive.',
        options: [
            {
                value: 'calm',
                label: 'Relaxed & Cozy',
                hint: 'Quiet work-from-home days, lap naps, gentle strolls',
            },
            {
                value: 'moderate',
                label: 'Balanced Routine',
                hint: 'Morning walks, interactive play sessions, relaxed evenings',
            },
            {
                value: 'active',
                label: 'Outdoorsy & Active',
                hint: 'Daily runs, weekend hikes, plenty of exercise and training',
            },
        ],
    },
    {
        key: 'species' as const,
        icon: PawPrint,
        title: 'Do you have a companion preference?',
        subtitle: 'Open to anyone, or dreaming of a dog or cat?',
        options: [
            {
                value: 'any',
                label: 'Surprise Me (Dogs & Cats)',
                hint: 'Show the highest overall match across all rescues',
            },
            {
                value: 'Dog',
                label: 'Loyal Dog',
                hint: 'Walks, companionship, and wagging greetings',
            },
            {
                value: 'Cat',
                label: 'Affectionate Cat',
                hint: 'Curious, gentle, and purring indoor company',
            },
        ],
    },
    {
        key: 'size' as const,
        icon: Users,
        title: 'Preferred companion size?',
        subtitle: 'Select the size that fits your lifestyle best.',
        options: [
            {
                value: 'any',
                label: 'Any Size',
                hint: 'Small, medium, or large — personality matters most',
            },
            {
                value: 'small',
                label: 'Small',
                hint: 'Easy to carry and cozy in compact spaces',
            },
            {
                value: 'medium',
                label: 'Medium',
                hint: 'Versatile size for both home comfort and outdoor walks',
            },
            {
                value: 'large',
                label: 'Large',
                hint: 'Sturdy adventure buddy with a big heart',
            },
        ],
    },
];

const currentQuestion = computed(() => questions[step.value]);
const currentValue = computed(() => answers[currentQuestion.value.key]);
const progressPercent = computed(() =>
    finished.value
        ? 100
        : Math.round(((step.value + 1) / questions.length) * 100),
);

const selectOption = (value: string) => {
    const key = currentQuestion.value.key;
    (answers as Record<string, string>)[key] = value;

    if (step.value < questions.length - 1) {
        window.setTimeout(() => {
            step.value++;
        }, 180);
    } else {
        window.setTimeout(() => {
            finished.value = true;
        }, 180);
    }
};

const goBack = () => {
    if (finished.value) {
        finished.value = false;
        return;
    }
    if (step.value > 0) {
        step.value--;
    }
};

const resetQuiz = () => {
    answers.home = '';
    answers.activity = '';
    answers.species = '';
    answers.size = '';
    step.value = 0;
    finished.value = false;
};

type ScoredAnimal = {
    animal: Animal;
    score: number;
    reasons: string[];
};

const matches = computed<ScoredAnimal[]>(() => {
    return props.animals
        .map((animal) => {
            let score = 50;
            const reasons: string[] = [];

            // Species preference (up to +24)
            if (answers.species === 'any' || !answers.species) {
                score += 14;
            } else if (
                animal.species.toLowerCase() === answers.species.toLowerCase()
            ) {
                score += 24;
                reasons.push(
                    `Matches your ${answers.species.toLowerCase()} preference`,
                );
            } else {
                score -= 22;
            }

            // Size preference (up to +14)
            if (answers.size === 'any' || !answers.size) {
                score += 10;
            } else if (animal.size === answers.size) {
                score += 14;
                reasons.push(`${sizeLabels[animal.size]} size match`);
            } else if (
                (answers.size === 'small' && animal.size === 'large') ||
                (answers.size === 'large' && animal.size === 'small')
            ) {
                score -= 10;
            } else {
                score += 4;
            }

            // Home environment fit (up to +12)
            if (answers.home === 'apartment') {
                if (
                    animal.species.toLowerCase() === 'cat' ||
                    animal.size === 'small'
                ) {
                    score += 12;
                    reasons.push('Apartment-friendly companion');
                } else if (animal.size === 'large') {
                    score -= 14;
                } else {
                    score += 4;
                }
            } else if (answers.home === 'house_yard') {
                if (animal.size === 'large' || animal.size === 'medium') {
                    score += 12;
                    reasons.push('Thrives with your fenced yard');
                } else {
                    score += 9;
                    reasons.push('Comfortable in a home with yard');
                }
            } else if (answers.home === 'shared_house') {
                score += animal.size === 'large' ? 4 : 10;
                if (animal.size !== 'large') {
                    reasons.push('Great fit for neighborhood living');
                }
            }

            // Activity level fit (up to +10)
            const desc = (animal.description ?? '').toLowerCase();
            const age = animal.age_months ?? 24;
            if (answers.activity === 'calm') {
                if (
                    desc.includes('calm') ||
                    desc.includes('quiet') ||
                    desc.includes('gentle') ||
                    desc.includes('lap') ||
                    age >= 24
                ) {
                    score += 10;
                    reasons.push('Matches a relaxed pace');
                } else {
                    score += 3;
                }
            } else if (answers.activity === 'active') {
                if (
                    desc.includes('active') ||
                    desc.includes('playful') ||
                    desc.includes('energy') ||
                    desc.includes('walk') ||
                    animal.species.toLowerCase() === 'dog'
                ) {
                    score += 10;
                    reasons.push('Loves active outings');
                } else {
                    score += 4;
                }
            } else if (answers.activity === 'moderate') {
                score += 9;
                reasons.push('Balanced daily routine fit');
            }

            if (animal.vaccinated && animal.sterilized) {
                reasons.push('Vaccinated & vet-cleared');
            }

            const clamped = Math.max(45, Math.min(99, score));
            return {
                animal,
                score: clamped,
                reasons: reasons.slice(0, 3),
            };
        })
        .sort((a, b) => b.score - a.score);
});
</script>

<template>
    <Head title="Pet Matchmaker" />

    <div class="mx-auto max-w-[980px] px-4 py-10 sm:px-6">
        <div class="mb-8 flex flex-col items-center text-center">
            <span
                class="inline-flex items-center gap-1.5 rounded-full bg-brand-soft px-3.5 py-1 text-xs font-semibold text-brand"
            >
                <Sparkles class="size-3.5" />
                Smart Pet Matchmaker
            </span>
            <h1
                class="mt-3 font-display text-[30px] leading-[38px] font-bold tracking-[-0.25px] text-heading sm:text-[38px] sm:leading-[46px]"
            >
                Find Your Ideal Rescue Companion
            </h1>
            <p class="mt-2 max-w-xl text-sm leading-6 text-body sm:text-base">
                Answer 4 quick questions about your home and daily routine to
                see which available companions fit you best.
            </p>
        </div>

        <div
            class="mx-auto mb-8 max-w-xl overflow-hidden rounded-full bg-subtle"
            role="progressbar"
            :aria-valuenow="progressPercent"
            aria-valuemin="0"
            aria-valuemax="100"
        >
            <div
                class="h-2 rounded-full bg-brand transition-all duration-500 ease-out"
                :style="{ width: `${progressPercent}%` }"
            />
        </div>

        <Transition
            mode="out-in"
            enter-active-class="transition-all duration-300 ease-out"
            leave-active-class="transition-all duration-200 ease-in"
            enter-from-class="translate-y-3 opacity-0"
            leave-to-class="-translate-y-2 opacity-0"
        >
            <section
                v-if="!finished"
                :key="step"
                class="mx-auto max-w-2xl rounded-2xl border border-line bg-card p-6 shadow-card sm:p-8"
            >
                <div class="mb-6 flex items-center justify-between gap-4">
                    <span
                        class="inline-flex items-center gap-2 text-xs font-semibold tracking-wider text-brand uppercase"
                    >
                        <component :is="currentQuestion.icon" class="size-4" />
                        Step {{ step + 1 }} of {{ questions.length }}
                    </span>
                    <button
                        v-if="step > 0"
                        type="button"
                        class="inline-flex items-center gap-1 text-xs font-semibold text-body hover:text-heading"
                        @click="goBack"
                    >
                        <ArrowLeft class="size-3.5" />
                        Previous
                    </button>
                </div>

                <h2
                    class="font-display text-2xl leading-8 font-bold text-heading"
                >
                    {{ currentQuestion.title }}
                </h2>
                <p class="mt-1 text-sm text-body">
                    {{ currentQuestion.subtitle }}
                </p>

                <div class="mt-6 grid gap-3">
                    <button
                        v-for="option in currentQuestion.options"
                        :key="option.value"
                        type="button"
                        class="group flex items-center justify-between gap-4 rounded-xl border p-4 text-left transition-all duration-200 active:scale-[0.99]"
                        :class="
                            currentValue === option.value
                                ? 'border-brand bg-brand-soft/60 shadow-sm'
                                : 'border-line bg-card hover:border-brand/40 hover:bg-subtle/60'
                        "
                        @click="selectOption(option.value)"
                    >
                        <div class="flex flex-col gap-0.5">
                            <span
                                class="font-display text-base font-semibold text-heading"
                            >
                                {{ option.label }}
                            </span>
                            <span class="text-sm text-body">
                                {{ option.hint }}
                            </span>
                        </div>
                        <span
                            class="flex size-8 shrink-0 items-center justify-center rounded-full border transition-all"
                            :class="
                                currentValue === option.value
                                    ? 'border-brand bg-brand text-white'
                                    : 'border-line bg-subtle text-faint group-hover:border-brand/40 group-hover:text-brand'
                            "
                        >
                            <Check
                                v-if="currentValue === option.value"
                                class="size-4"
                            />
                            <ArrowRight v-else class="size-4" />
                        </span>
                    </button>
                </div>
            </section>

            <section v-else key="results" class="flex flex-col gap-6">
                <div
                    class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-line bg-card p-5 shadow-card"
                >
                    <div>
                        <h2 class="font-display text-xl font-bold text-heading">
                            Your Top Companion Matches
                        </h2>
                        <p class="text-sm text-body">
                            Ranked from {{ matches.length }} available rescue
                            companions based on your lifestyle.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <Button variant="outline" size="sm" @click="goBack">
                            <ArrowLeft class="size-4" />
                            Adjust Answers
                        </Button>
                        <Button variant="ghost" size="sm" @click="resetQuiz">
                            <RefreshCw class="size-4" />
                            Retake
                        </Button>
                    </div>
                </div>

                <div
                    v-if="matches.length === 0"
                    class="rounded-2xl border border-line bg-card p-12 text-center shadow-card"
                >
                    <p class="font-display text-lg font-semibold text-heading">
                        No available companions right now
                    </p>
                    <p class="mt-1 text-sm text-body">
                        Check back soon or browse our full catalog.
                    </p>
                    <Link
                        :href="catalogIndex().url"
                        class="mt-4 inline-flex h-11 items-center rounded-lg bg-brand px-5 text-sm font-semibold text-white"
                    >
                        View Full Catalog
                    </Link>
                </div>

                <div v-else class="grid gap-6 md:grid-cols-2">
                    <article
                        v-for="(item, idx) in matches"
                        :key="item.animal.id"
                        class="card-hover flex flex-col overflow-hidden rounded-2xl border bg-card shadow-card"
                        :class="
                            idx === 0
                                ? 'border-brand/50 ring-1 ring-brand/20'
                                : 'border-line'
                        "
                    >
                        <div
                            class="relative aspect-[16/10] w-full overflow-hidden bg-subtle"
                        >
                            <img
                                v-if="item.animal.photo_url"
                                :src="item.animal.photo_url"
                                :alt="item.animal.name"
                                class="h-full w-full object-cover transition-transform duration-500 hover:scale-105"
                            />
                            <div
                                v-else
                                class="flex h-full items-center justify-center"
                            >
                                <PawPrint class="size-12 text-faint/40" />
                            </div>

                            <span
                                class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-brand px-3 py-1 text-xs font-bold text-white shadow-md"
                            >
                                <Sparkles class="size-3.5" />
                                {{ item.score }}% Match
                            </span>

                            <button
                                type="button"
                                class="absolute top-3 right-3 flex size-9 items-center justify-center rounded-full bg-card/90 shadow-md backdrop-blur transition-transform hover:scale-110 active:scale-95"
                                :class="[
                                    isFavorited(item.animal.id)
                                        ? 'text-danger'
                                        : 'text-body hover:text-danger',
                                    poppingId === item.animal.id
                                        ? 'animate-heart-pop'
                                        : '',
                                ]"
                                :aria-label="
                                    isFavorited(item.animal.id)
                                        ? `Remove ${item.animal.name} from favorites`
                                        : `Save ${item.animal.name} to favorites`
                                "
                                @click="toggleFavorite(item.animal.id)"
                            >
                                <Heart
                                    class="size-4"
                                    :class="
                                        isFavorited(item.animal.id)
                                            ? 'fill-current'
                                            : ''
                                    "
                                />
                            </button>
                        </div>

                        <div class="flex flex-1 flex-col gap-3 p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3
                                        class="font-display text-xl font-bold text-heading"
                                    >
                                        {{ item.animal.name }}
                                    </h3>
                                    <p class="text-sm text-body">
                                        {{ item.animal.breed ?? 'Mixed breed' }}
                                        •
                                        {{ formatAge(item.animal.age_months) }}
                                        •
                                        {{ genderLabels[item.animal.gender] }}
                                    </p>
                                </div>
                                <AnimalStatusBadge
                                    :status="item.animal.status"
                                />
                            </div>

                            <div class="flex flex-wrap gap-1.5">
                                <span
                                    v-for="reason in item.reasons"
                                    :key="reason"
                                    class="inline-flex items-center gap-1 rounded-full bg-leaf-soft px-2.5 py-1 text-xs font-medium text-leaf"
                                >
                                    <Check class="size-3" />
                                    {{ reason }}
                                </span>
                            </div>

                            <div class="mt-auto pt-2">
                                <Link
                                    :href="catalogShow(item.animal.id).url"
                                    class="group inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand px-4 text-sm font-semibold text-white shadow-card transition-all hover:bg-brand/90 active:scale-[0.98]"
                                >
                                    Meet {{ item.animal.name }}
                                    <ArrowRight
                                        class="size-4 transition-transform group-hover:translate-x-0.5"
                                    />
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>
            </section>
        </Transition>
    </div>
</template>

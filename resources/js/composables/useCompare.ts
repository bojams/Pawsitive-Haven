import { computed, ref } from 'vue';
import type { Animal } from '@/types';

const STORAGE_KEY = 'pawsitive_haven_compare';
const MAX_COMPARE = 3;

function loadInitial(): Animal[] {
    if (typeof window === 'undefined') return [];
    try {
        const raw = window.sessionStorage.getItem(STORAGE_KEY);
        if (!raw) return [];
        const parsed = JSON.parse(raw);
        return Array.isArray(parsed) ? parsed.slice(0, MAX_COMPARE) : [];
    } catch {
        return [];
    }
}

const comparedAnimals = ref<Animal[]>(loadInitial());
const compareOpen = ref(false);

function persist(): void {
    if (typeof window === 'undefined') return;
    try {
        window.sessionStorage.setItem(
            STORAGE_KEY,
            JSON.stringify(comparedAnimals.value),
        );
    } catch {
        // Ignore storage quota errors.
    }
}

export function useCompare() {
    const compareCount = computed(() => comparedAnimals.value.length);
    const isFull = computed(() => comparedAnimals.value.length >= MAX_COMPARE);

    const isCompared = (animalId: string): boolean =>
        comparedAnimals.value.some((a) => a.id === animalId);

    const toggleCompare = (animal: Animal): void => {
        if (isCompared(animal.id)) {
            comparedAnimals.value = comparedAnimals.value.filter(
                (a) => a.id !== animal.id,
            );
            persist();
            return;
        }

        if (comparedAnimals.value.length >= MAX_COMPARE) {
            return;
        }

        comparedAnimals.value = [...comparedAnimals.value, animal];
        persist();
    };

    const removeCompare = (animalId: string): void => {
        comparedAnimals.value = comparedAnimals.value.filter(
            (a) => a.id !== animalId,
        );
        if (comparedAnimals.value.length < 2) {
            compareOpen.value = false;
        }
        persist();
    };

    const clearCompare = (): void => {
        comparedAnimals.value = [];
        compareOpen.value = false;
        persist();
    };

    return {
        comparedAnimals,
        compareCount,
        compareOpen,
        isFull,
        maxCompare: MAX_COMPARE,
        isCompared,
        toggleCompare,
        removeCompare,
        clearCompare,
    };
}

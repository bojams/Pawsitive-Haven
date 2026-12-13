import { router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { login } from '@/routes';
import { toggle } from '@/routes/favorites';
import type { User } from '@/types';

const poppingId = ref<string | null>(null);
const pendingIds = ref<Set<string>>(new Set());

export function useFavorites() {
    const page = usePage<{
        auth: { user: User | null };
        favoriteAnimalIds?: string[];
    }>();

    const favoriteIds = computed<string[]>(
        () => page.props.favoriteAnimalIds ?? [],
    );

    const favoriteCount = computed(() => favoriteIds.value.length);

    const isFavorited = (animalId: string): boolean =>
        favoriteIds.value.includes(animalId);

    const isPending = (animalId: string): boolean =>
        pendingIds.value.has(animalId);

    const toggleFavorite = (animalId: string): void => {
        if (!page.props.auth.user) {
            router.visit(login().url);
            return;
        }

        if (pendingIds.value.has(animalId)) {
            return;
        }

        poppingId.value = animalId;
        window.setTimeout(() => {
            if (poppingId.value === animalId) {
                poppingId.value = null;
            }
        }, 420);

        const nextPending = new Set(pendingIds.value);
        nextPending.add(animalId);
        pendingIds.value = nextPending;

        router.post(
            toggle(animalId).url,
            {},
            {
                preserveScroll: true,
                onFinish: () => {
                    const updated = new Set(pendingIds.value);
                    updated.delete(animalId);
                    pendingIds.value = updated;
                },
            },
        );
    };

    return {
        favoriteIds,
        favoriteCount,
        poppingId,
        isFavorited,
        isPending,
        toggleFavorite,
    };
}

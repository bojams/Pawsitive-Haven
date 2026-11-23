<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { PawPrint } from '@lucide/vue';
import { computed } from 'vue';
import AnimalStatusBadge from '@/components/animals/AnimalStatusBadge.vue';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent } from '@/components/ui/card';
import { formatAge, genderLabels, sizeLabels } from '@/lib/labels';
import { show } from '@/routes/catalog';
import type { Animal } from '@/types';

const props = defineProps<{ animal: Animal }>();

const photoUrl = computed(
    () => props.animal.photo_url ?? props.animal.photos?.[0]?.photo_url ?? null,
);
</script>

<template>
    <Link :href="show(animal.id)" class="group block">
        <Card
            class="h-full overflow-hidden py-0 transition-shadow group-hover:shadow-md"
        >
            <div
                class="relative aspect-[4/3] w-full overflow-hidden bg-muted"
            >
                <img
                    v-if="photoUrl"
                    :src="photoUrl"
                    :alt="animal.name"
                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                />
                <div
                    v-else
                    class="flex h-full w-full items-center justify-center"
                >
                    <PawPrint class="size-12 text-muted-foreground/40" />
                </div>
                <AnimalStatusBadge
                    :status="animal.status"
                    class="absolute top-2 right-2"
                />
            </div>
            <CardContent class="space-y-2 p-4">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-semibold">{{ animal.name }}</h3>
                    <span class="text-xs text-muted-foreground">
                        {{ animal.species }}
                    </span>
                </div>
                <p class="text-sm text-muted-foreground">
                    {{ animal.breed ?? 'Ras campuran' }} ·
                    {{ genderLabels[animal.gender] }} ·
                    {{ formatAge(animal.age_months) }}
                </p>
                <div class="flex flex-wrap gap-1">
                    <Badge v-if="animal.size" variant="outline">
                        {{ sizeLabels[animal.size] }}
                    </Badge>
                    <Badge v-if="animal.vaccinated" variant="secondary">
                        Vaksin
                    </Badge>
                    <Badge v-if="animal.sterilized" variant="secondary">
                        Steril
                    </Badge>
                </div>
            </CardContent>
        </Card>
    </Link>
</template>
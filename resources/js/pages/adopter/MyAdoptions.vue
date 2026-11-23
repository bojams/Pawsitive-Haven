<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { PawPrint } from '@lucide/vue';
import AdoptionStatusBadge from '@/components/adoptions/AdoptionStatusBadge.vue';
import Pagination from '@/components/Pagination.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import { formatDate } from '@/lib/labels';
import { index as catalogIndex } from '@/routes/catalog';
import { show } from '@/routes/catalog';
import { cancel, index } from '@/routes/adoptions';
import type { AdoptionApplication, Paginated } from '@/types';

defineProps<{ applications: Paginated<AdoptionApplication> }>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Pengajuan Saya', href: index() }],
    },
});

function cancelApplication(application: AdoptionApplication) {
    if (confirm('Batalkan pengajuan adopsi ini?')) {
        router.patch(cancel.url(application.id), {}, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Pengajuan Saya" />

    <div class="space-y-6 p-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Pengajuan Adopsi Saya</h1>
            <p class="text-sm text-muted-foreground">
                Pantau status pengajuan adopsi Anda di sini.
            </p>
        </div>

        <div v-if="applications.data.length" class="space-y-4">
            <Card v-for="application in applications.data" :key="application.id">
                <CardContent class="flex flex-col gap-4 sm:flex-row sm:items-center">
                    <div
                        class="size-20 shrink-0 overflow-hidden rounded-lg bg-muted"
                    >
                        <img
                            v-if="application.animal?.photos?.[0]"
                            :src="application.animal.photos[0].photo_url"
                            :alt="application.animal.name"
                            class="h-full w-full object-cover"
                        />
                        <div
                            v-else
                            class="flex h-full items-center justify-center"
                        >
                            <PawPrint class="size-8 text-muted-foreground/40" />
                        </div>
                    </div>
                    <div class="min-w-0 flex-1 space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <Link
                                :href="show(application.animal_id)"
                                class="font-semibold hover:underline"
                            >
                                {{ application.animal?.name }}
                            </Link>
                            <AdoptionStatusBadge :status="application.status" />
                        </div>
                        <p class="text-xs text-muted-foreground">
                            Diajukan {{ formatDate(application.created_at) }}
                        </p>
                        <p
                            v-if="application.review_notes"
                            class="text-sm text-muted-foreground"
                        >
                            Catatan review: {{ application.review_notes }}
                        </p>
                    </div>
                    <Button
                        v-if="application.status === 'pending'"
                        variant="outline"
                        size="sm"
                        @click="cancelApplication(application)"
                    >
                        Batalkan
                    </Button>
                </CardContent>
            </Card>

            <Pagination :paginator="applications" />
        </div>

        <div
            v-else
            class="rounded-xl border border-dashed py-16 text-center"
        >
            <p class="text-muted-foreground">
                Anda belum memiliki pengajuan adopsi.
            </p>
            <Button as-child class="mt-4">
                <Link :href="catalogIndex()">Jelajahi Katalog</Link>
            </Button>
        </div>
    </div>
</template>
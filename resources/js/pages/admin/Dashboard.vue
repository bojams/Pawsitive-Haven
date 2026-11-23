<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import {
    CalendarCheck,
    ClipboardList,
    HeartHandshake,
    PawPrint,
    Store,
} from '@lucide/vue';
import {
    Card,
    CardAction,
    CardContent,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { formatDate } from '@/lib/labels';
import { dashboard } from '@/routes/admin';
import { index as adoptionsIndex } from '@/routes/admin/adoptions';
import type { AdoptionApplication, DashboardStats } from '@/types';

defineProps<{
    stats: DashboardStats;
    recentApplications: AdoptionApplication[];
    speciesCounts: { species: string; total: number }[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="space-y-6 p-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Dashboard Shelter</h1>
            <p class="text-sm text-muted-foreground">
                Ringkasan data hewan dan pengajuan adopsi.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <Card>
                <CardHeader>
                    <CardTitle class="text-sm font-medium">Total Hewan</CardTitle>
                    <CardAction>
                        <PawPrint class="size-4 text-muted-foreground" />
                    </CardAction>
                </CardHeader>
                <CardContent>
                    <p class="text-2xl font-bold">{{ stats.total_animals }}</p>
                </CardContent>
            </Card>
            <Card>
                <CardHeader>
                    <CardTitle class="text-sm font-medium">Tersedia</CardTitle>
                    <CardAction>
                        <Store class="size-4 text-emerald-500" />
                    </CardAction>
                </CardHeader>
                <CardContent>
                    <p class="text-2xl font-bold">{{ stats.available_animals }}</p>
                </CardContent>
            </Card>
            <Card>
                <CardHeader>
                    <CardTitle class="text-sm font-medium">Diadopsi</CardTitle>
                    <CardAction>
                        <HeartHandshake class="size-4 text-blue-500" />
                    </CardAction>
                </CardHeader>
                <CardContent>
                    <p class="text-2xl font-bold">{{ stats.adopted_animals }}</p>
                </CardContent>
            </Card>
            <Card>
                <CardHeader>
                    <CardTitle class="text-sm font-medium">Pengajuan Pending</CardTitle>
                    <CardAction>
                        <ClipboardList class="size-4 text-amber-500" />
                    </CardAction>
                </CardHeader>
                <CardContent>
                    <p class="text-2xl font-bold">{{ stats.pending_applications }}</p>
                </CardContent>
            </Card>
            <Card>
                <CardHeader>
                    <CardTitle class="text-sm font-medium">Adopsi Bulan Ini</CardTitle>
                    <CardAction>
                        <CalendarCheck class="size-4 text-purple-500" />
                    </CardAction>
                </CardHeader>
                <CardContent>
                    <p class="text-2xl font-bold">{{ stats.adoptions_this_month }}</p>
                </CardContent>
            </Card>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <Card class="lg:col-span-2">
                <CardHeader>
                    <CardTitle>Pengajuan Terbaru (Pending)</CardTitle>
                    <CardAction>
                        <Link
                            :href="adoptionsIndex()"
                            class="text-sm text-muted-foreground hover:text-foreground"
                        >
                            Lihat semua &rarr;
                        </Link>
                    </CardAction>
                </CardHeader>
                <CardContent>
                    <ul v-if="recentApplications.length" class="divide-y">
                        <li
                            v-for="application in recentApplications"
                            :key="application.id"
                            class="flex items-center justify-between gap-4 py-3 text-sm"
                        >
                            <div>
                                <p class="font-medium">
                                    {{ application.applicant?.name }}
                                    <span class="text-muted-foreground">
                                        ingin mengadopsi
                                    </span>
                                    {{ application.animal?.name }}
                                </p>
                                <p class="text-xs text-muted-foreground">
                                    {{ application.animal?.species }} ·
                                    {{ formatDate(application.created_at) }}
                                </p>
                            </div>
                        </li>
                    </ul>
                    <p v-else class="text-sm text-muted-foreground">
                        Tidak ada pengajuan yang menunggu verifikasi.
                    </p>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Hewan per Spesies</CardTitle>
                </CardHeader>
                <CardContent>
                    <ul class="space-y-2 text-sm">
                        <li
                            v-for="item in speciesCounts"
                            :key="item.species"
                            class="flex items-center justify-between"
                        >
                            <span>{{ item.species }}</span>
                            <span class="font-semibold">{{ item.total }}</span>
                        </li>
                    </ul>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
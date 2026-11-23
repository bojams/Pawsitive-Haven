<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { HeartHandshake, PawPrint, Search, ShieldCheck } from '@lucide/vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import { Button } from '@/components/ui/button';
import { index as catalogIndex } from '@/routes/catalog';
</script>

<template>
    <Head title="Beranda" />

    <PublicLayout>
        <section class="py-16 text-center">
            <div
                class="mx-auto mb-6 flex size-16 items-center justify-center rounded-2xl bg-orange-100 dark:bg-orange-900/40"
            >
                <PawPrint class="size-8 text-orange-500" />
            </div>
            <h1 class="mx-auto max-w-2xl text-4xl font-bold tracking-tight">
                Temukan Sahabat Baru di Pawsitive Haven
            </h1>
            <p class="mx-auto mt-4 max-w-xl text-muted-foreground">
                Shelter rescue hewan komunitas. Jelajahi katalog hewan yang siap
                diadopsi, ajukan adopsi secara online, dan bantu mereka
                menemukan rumah yang layak.
            </p>
            <div class="mt-8 flex justify-center gap-3">
                <Button as-child size="lg">
                    <Link :href="catalogIndex()">Jelajahi Katalog</Link>
                </Button>
            </div>
        </section>

        <section class="grid gap-6 pb-16 sm:grid-cols-3">
            <div class="rounded-xl border p-6">
                <Search class="mb-3 size-6 text-orange-500" />
                <h3 class="font-semibold">Katalog Publik</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Cari hewan berdasarkan spesies, kelamin, ukuran, dan status
                    tanpa perlu datang ke shelter.
                </p>
            </div>
            <div class="rounded-xl border p-6">
                <HeartHandshake class="mb-3 size-6 text-orange-500" />
                <h3 class="font-semibold">Adopsi Online</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Ajukan adopsi lewat formulir online dan pantau status
                    verifikasinya secara transparan.
                </p>
            </div>
            <div class="rounded-xl border p-6">
                <ShieldCheck class="mb-3 size-6 text-orange-500" />
                <h3 class="font-semibold">Rekam Kesehatan</h3>
                <p class="mt-1 text-sm text-muted-foreground">
                    Setiap hewan memiliki catatan medis, status vaksinasi, dan
                    sterilisasi yang terdokumentasi.
                </p>
            </div>
        </section>
    </PublicLayout>
</template>

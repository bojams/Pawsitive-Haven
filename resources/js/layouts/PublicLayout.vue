<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { PawPrint } from '@lucide/vue';
import { computed } from 'vue';
import { Toaster } from '@/components/ui/sonner';
import { Button } from '@/components/ui/button';
import { dashboard, login, register } from '@/routes';
import { index as catalogIndex } from '@/routes/catalog';

const page = usePage();
const user = computed(() => page.props.auth?.user);
</script>

<template>
    <div class="flex min-h-screen flex-col bg-background text-foreground">
        <header
            class="sticky top-0 z-40 border-b border-sidebar-border/70 bg-background/90 backdrop-blur"
        >
            <div
                class="mx-auto flex h-16 w-full max-w-6xl items-center justify-between px-4"
            >
                <div class="flex items-center gap-8">
                    <Link href="/" class="flex items-center gap-2 font-semibold">
                        <PawPrint class="size-6 text-orange-500" />
                        <span>Pawsitive Haven</span>
                    </Link>
                    <nav class="hidden items-center gap-4 text-sm sm:flex">
                        <Link
                            :href="catalogIndex()"
                            class="text-muted-foreground transition-colors hover:text-foreground"
                        >
                            Katalog Hewan
                        </Link>
                    </nav>
                </div>
                <div class="flex items-center gap-2">
                    <template v-if="user">
                        <Button as-child size="sm">
                            <Link :href="dashboard()">Dashboard</Link>
                        </Button>
                    </template>
                    <template v-else>
                        <Button as-child variant="ghost" size="sm">
                            <Link :href="login()">Masuk</Link>
                        </Button>
                        <Button as-child size="sm">
                            <Link :href="register()">Daftar</Link>
                        </Button>
                    </template>
                </div>
            </div>
        </header>

        <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
            <slot />
        </main>

        <footer
            class="border-t border-sidebar-border/70 py-6 text-center text-sm text-muted-foreground"
        >
            Pawsitive Haven — Sistem Manajemen Shelter &amp; Adopsi Hewan Rescue
        </footer>

        <Toaster />
    </div>
</template>
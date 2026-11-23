<script setup lang="ts">
import { ArrowLeft } from '@lucide/vue';
import PublicFooter from '@/components/PublicFooter.vue';
import { Toaster } from '@/components/ui/sonner';

const goBack = () => window.history.back();
</script>

<template>
    <div class="flex min-h-screen flex-col bg-page">
        <header class="border-b border-line bg-card">
            <div
                class="mx-auto flex h-16 max-w-[896px] items-center gap-4 px-6"
            >
                <button
                    type="button"
                    class="inline-flex h-11 items-center gap-2 px-2.5 text-sm leading-5 font-semibold tracking-[0.1px] text-brand hover:bg-subtle"
                    @click="goBack"
                >
                    <ArrowLeft class="size-4" />
                    Back
                </button>
                <h1
                    class="font-display text-lg leading-[26px] font-semibold text-heading"
                >
                    Adoption Application
                </h1>
            </div>
        </header>
        <main class="flex-1">
            <slot />
        </main>
        <PublicFooter />
        <Toaster />
    </div>
</template>

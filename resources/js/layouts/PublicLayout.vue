<script setup lang="ts">
import PublicFooter from '@/components/PublicFooter.vue';
import PublicHeader from '@/components/PublicHeader.vue';
import { Toaster } from '@/components/ui';
</script>

<template>
    <div class="flex min-h-screen flex-col bg-page">
        <PublicHeader />
        <main id="main-content" class="flex-1">
            <slot />
        </main>
        <PublicFooter />
        <Toaster />
    </div>
</template>

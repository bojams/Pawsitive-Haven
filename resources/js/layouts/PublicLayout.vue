<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import PublicFooter from '@/components/PublicFooter.vue';
import PublicHeader from '@/components/PublicHeader.vue';
import { Toaster } from '@/components/ui';

const isSettingsPage = computed(() =>
    usePage().component.startsWith('settings/'),
);
</script>

<template>
    <div class="flex min-h-screen flex-col bg-page">
        <PublicHeader />
        <main class="flex-1">
            <slot />
        </main>
        <PublicFooter v-if="!isSettingsPage" />
        <Toaster />
    </div>
</template>

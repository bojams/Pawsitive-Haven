<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import PublicLayout from '@/layouts/PublicLayout.vue';
import type { User } from '@/types';

const page = usePage<{ auth: { user: User | null } }>();

const role = computed(() => page.props.auth.user?.role);
// Role di luar admin/staff sengaja memakai shell publik.
const isStaff = computed(
    () => role.value === 'admin' || role.value === 'staff',
);
const shell = computed(() => (isStaff.value ? AppLayout : PublicLayout));
</script>

<template>
    <component :is="shell">
        <slot />
    </component>
</template>

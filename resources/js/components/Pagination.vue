<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { cn } from '@/lib/utils';
import type { Paginated } from '@/types';

defineProps<{ paginator: Paginated<unknown> }>();
</script>

<template>
    <nav
        v-if="paginator.last_page > 1"
        class="flex flex-wrap items-center justify-center gap-1"
        aria-label="Pagination"
    >
        <template v-for="(link, index) in paginator.links" :key="index">
            <span
                v-if="link.url === null"
                :class="
                    cn(
                        'rounded-md px-3 py-1.5 text-sm text-muted-foreground',
                    )
                "
                v-html="link.label"
            />
            <Link
                v-else
                :href="link.url"
                preserve-scroll
                :class="
                    cn(
                        'rounded-md px-3 py-1.5 text-sm transition-colors hover:bg-accent',
                        link.active
                            ? 'bg-primary text-primary-foreground hover:bg-primary/90'
                            : 'text-foreground',
                    )
                "
                v-html="link.label"
            />
        </template>
    </nav>
</template>
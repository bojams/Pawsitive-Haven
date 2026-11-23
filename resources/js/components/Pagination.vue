<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronLeft, ChevronRight } from '@lucide/vue';
import { cn } from '@/lib/utils';
import type { Paginated } from '@/types';

const props = withDefaults(
    defineProps<{
        paginator: Paginated<unknown>;
        variant?: 'pages' | 'simple';
        noun?: string;
    }>(),
    { variant: 'pages', noun: 'applications' },
);

const clean = (label: string) =>
    label.replace(/&laquo;|&raquo;|&amp;/g, '').trim();

const isPrev = (label: string) =>
    clean(label).toLowerCase().includes('previous');
const isNext = (label: string) => clean(label).toLowerCase().includes('next');
const isPage = (label: string) => /^\d+$/.test(clean(label));
</script>

<template>
    <nav
        class="flex flex-wrap items-center justify-between gap-4 border-t border-line pt-6"
        aria-label="Pagination"
    >
        <p class="text-sm leading-5 text-body">
            <template v-if="variant === 'pages'">
                Page {{ paginator.current_page }} of
                {{ Math.max(paginator.last_page, 1) }}
            </template>
            <template v-else>
                Showing {{ paginator.from ?? 0 }}–{{ paginator.to ?? 0 }} of
                {{ paginator.total }} {{ noun }}
            </template>
        </p>

        <div
            v-if="paginator.last_page > 1"
            class="flex flex-wrap items-center gap-2"
        >
            <template v-for="(link, index) in paginator.links" :key="index">
                <span
                    v-if="link.url === null"
                    :class="
                        cn(
                            'inline-flex h-11 items-center justify-center gap-1.5 rounded-lg border px-4 text-sm leading-5 font-semibold text-faint',
                            isPage(link.label) ? 'w-11 px-0' : '',
                            isPrev(link.label)
                                ? 'border-line bg-subtle'
                                : 'border-line bg-card',
                        )
                    "
                >
                    <ChevronLeft v-if="isPrev(link.label)" class="size-4" />
                    {{ clean(link.label) }}
                    <ChevronRight v-if="isNext(link.label)" class="size-4" />
                </span>
                <Link
                    v-else
                    :href="link.url"
                    preserve-scroll
                    :class="
                        cn(
                            'inline-flex h-11 items-center justify-center gap-1.5 rounded-lg border text-sm leading-5 font-semibold transition-colors',
                            isPage(link.label) ? 'w-11 px-0' : 'px-4',
                            link.active
                                ? 'border-brand bg-brand text-white'
                                : isPrev(link.label)
                                  ? 'border-line bg-subtle text-body hover:bg-line/60'
                                  : 'border-line bg-card text-heading hover:bg-subtle',
                        )
                    "
                >
                    <ChevronLeft v-if="isPrev(link.label)" class="size-4" />
                    {{ clean(link.label) }}
                    <ChevronRight v-if="isNext(link.label)" class="size-4" />
                </Link>
            </template>
        </div>
    </nav>
</template>

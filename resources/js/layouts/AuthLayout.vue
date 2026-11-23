<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import PawLogo from '@/components/PawLogo.vue';
import { Toaster } from '@/components/ui/sonner';
import { login } from '@/routes';
import { index as catalogIndex } from '@/routes/catalog';

const props = defineProps<{ title?: string; description?: string }>();

const page = usePage();
const isRegister = computed(() => page.component === 'auth/Register');
const subtitle = props.description ?? 'Pawsitive Haven shelter account.';
</script>

<template>
    <div
        class="flex min-h-screen items-center justify-center bg-page px-6 py-12"
    >
        <div class="flex w-full max-w-[448px] flex-col gap-6">
            <div class="flex flex-col items-center gap-2 text-center">
                <Link :href="catalogIndex().url">
                    <PawLogo :size="48" />
                </Link>
                <h1
                    class="font-display text-[32px] leading-10 font-bold tracking-[-0.25px] text-heading"
                >
                    Pawsitive Haven
                </h1>
                <p class="px-6 text-sm leading-5 text-body">
                    {{ subtitle }}
                </p>
            </div>

            <section
                class="mx-auto flex w-full max-w-[400px] flex-col gap-6 rounded-2xl border border-line bg-card p-8 shadow-card"
            >
                <slot />
            </section>

            <div
                class="text-center text-sm leading-5 font-semibold tracking-[0.1px]"
            >
                <template v-if="isRegister">
                    <span class="text-body">Already have an account? </span>
                    <Link
                        :href="login().url"
                        class="text-brand hover:underline"
                    >
                        Sign In
                    </Link>
                </template>
                <Link
                    v-else
                    :href="catalogIndex().url"
                    class="text-brand hover:underline"
                >
                    Back to Animal Catalog
                </Link>
            </div>
        </div>
        <Toaster />
    </div>
</template>

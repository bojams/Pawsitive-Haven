<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { IdCard, Palette, ShieldCheck, UserRound } from '@lucide/vue';
import { computed } from 'vue';
import PublicFooter from '@/components/PublicFooter.vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui';
import { Separator } from '@/components/ui';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { toUrl } from '@/lib/utils';
import { edit as editAccount } from '@/routes/account';
import { edit as editAppearance } from '@/routes/appearance';
import { edit as editProfile } from '@/routes/profile';
import { edit as editSecurity } from '@/routes/security';
import type { NavItem, User } from '@/types';

const sidebarNavItems: NavItem[] = [
    {
        title: 'Profile',
        href: editProfile(),
        icon: UserRound,
    },
    {
        title: 'Account',
        href: editAccount(),
        icon: IdCard,
    },
    {
        title: 'Security',
        href: editSecurity(),
        icon: ShieldCheck,
    },
    {
        title: 'Appearance',
        href: editAppearance(),
        icon: Palette,
    },
];

const { isCurrentOrParentUrl } = useCurrentUrl();
const page = usePage<{ auth: { user: User | null } }>();
const role = computed(() => page.props.auth.user?.role);
</script>

<template>
    <div class="px-4 py-6">
        <div class="flex flex-col lg:flex-row lg:space-x-12">
            <aside class="w-full max-w-xl lg:w-48 lg:shrink-0">
                <nav
                    class="flex flex-col space-y-1 space-x-0 lg:sticky lg:top-24"
                    aria-label="Settings"
                >
                    <Button
                        v-for="item in sidebarNavItems"
                        :key="toUrl(item.href)"
                        variant="ghost"
                        :class="[
                            'w-full justify-start',
                            { 'bg-muted': isCurrentOrParentUrl(item.href) },
                        ]"
                        as-child
                    >
                        <Link :href="item.href">
                            <component :is="item.icon" class="h-4 w-4" />
                            {{ item.title }}
                        </Link>
                    </Button>
                </nav>
            </aside>

            <Separator class="my-6 lg:hidden" />

            <div class="flex min-w-0 flex-1 flex-col">
                <Heading
                    title="Settings"
                    description="Manage your profile and account settings"
                />

                <section class="my-12 max-w-xl space-y-12">
                    <slot />
                </section>

                <PublicFooter
                    v-if="role !== 'admin' && role !== 'staff'"
                    class="mt-auto"
                />
            </div>
        </div>
    </div>
</template>

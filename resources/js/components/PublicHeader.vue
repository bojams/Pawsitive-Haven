<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRightLeft,
    ClipboardList,
    Heart,
    HeartHandshake,
    LayoutDashboard,
    LogOut,
    Menu,
    PawPrint,
    Settings,
    Sparkles,
} from '@lucide/vue';
import { computed } from 'vue';
import PawLogo from '@/components/PawLogo.vue';
import { resetAppearance } from '@/composables/useAppearance';
import { useFavorites } from '@/composables/useFavorites';
import { initials } from '@/lib/labels';
import { logout } from '@/routes';
import { about } from '@/routes';
import { index as catalogIndex } from '@/routes/catalog';
import { index as applicationsIndex } from '@/routes/adoptions';
import { dashboard as adminDashboard } from '@/routes/admin';
import { index as favoritesIndex } from '@/routes/favorites';
import { index as matchmakerIndex } from '@/routes/matchmaker';
import { edit as profileEdit } from '@/routes/profile';
import { login, register } from '@/routes';
import type { User } from '@/types';

const page = usePage<{ auth: { user: User | null } }>();
const user = computed(() => page.props.auth.user);
const isStaff = computed(
    () => user.value?.role === 'admin' || user.value?.role === 'staff',
);
const isAdopter = computed(() => user.value?.role === 'adopter');
const { favoriteCount } = useFavorites();

const nav = computed(() => [
    {
        label: 'Adopt a Pet',
        href: catalogIndex().url,
        icon: PawPrint,
        active: () =>
            page.component === 'catalog/Index' ||
            page.component === 'catalog/Show',
        badge: 0,
    },
    {
        label: 'Matchmaker',
        href: matchmakerIndex().url,
        icon: Sparkles,
        active: () => page.component === 'catalog/Matchmaker',
        badge: 0,
    },
    ...(user.value
        ? [
              {
                  label: 'Saved',
                  href: favoritesIndex().url,
                  icon: Heart,
                  active: () => page.component === 'adopter/Saved',
                  badge: favoriteCount.value,
              },
          ]
        : []),
    ...(isAdopter.value
        ? [
              {
                  label: 'My Applications',
                  href: applicationsIndex().url,
                  icon: ClipboardList,
                  active: () =>
                      page.component === 'adopter/MyAdoptions' ||
                      page.component === 'adopter/Certificate',
                  badge: 0,
              },
          ]
        : []),
    {
        label: 'About Shelter',
        href: about().url,
        icon: HeartHandshake,
        active: () => page.component === 'About',
        badge: 0,
    },
]);

const itemClass = (active: boolean) =>
    [
        'inline-flex h-10 items-center gap-2 rounded-full px-4 text-sm leading-5 font-semibold tracking-[0.1px] transition-colors',
        active
            ? 'bg-card text-brand shadow-card'
            : 'text-body hover:bg-card/70 hover:text-heading',
    ].join(' ');
</script>

<template>
    <header
        class="sticky top-0 z-50 w-full border-b border-line bg-card/95 shadow-header backdrop-blur print:hidden"
    >
        <a
            href="#main-content"
            class="sr-only rounded-lg bg-card px-4 py-2 text-sm font-semibold text-brand shadow-card focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50"
        >
            Skip to main content
        </a>
        <div
            class="mx-auto flex h-[72px] max-w-[1280px] items-center justify-between gap-4 px-6"
        >
            <Link :href="catalogIndex().url" class="flex items-center gap-3">
                <PawLogo :size="40" />
                <span class="flex flex-col">
                    <span
                        class="font-display text-[18px] leading-[26px] font-semibold text-heading"
                    >
                        Pawsitive Haven
                    </span>
                    <span class="text-xs leading-[15px] font-medium text-body">
                        Animal Rescue &amp; Adoption
                    </span>
                </span>
            </Link>

            <nav
                class="hidden items-center gap-1 rounded-full border border-line bg-subtle p-1 md:flex"
                aria-label="Primary navigation"
            >
                <Link
                    v-for="item in nav"
                    :key="item.label"
                    :href="item.href"
                    :class="itemClass(item.active())"
                >
                    <component :is="item.icon" class="size-[18px]" />
                    {{ item.label }}
                    <span
                        v-if="item.badge > 0"
                        class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-rose-soft px-1.5 text-[11px] font-bold text-rose-ink"
                    >
                        {{ item.badge }}
                    </span>
                </Link>
            </nav>

            <div v-if="!user" class="hidden items-center gap-2.5 md:flex">
                <Link
                    :href="login().url"
                    class="inline-flex h-11 items-center justify-center rounded-full px-4 text-sm leading-5 font-semibold tracking-[0.1px] text-heading transition-colors hover:bg-subtle"
                >
                    Sign In
                </Link>
                <Link
                    :href="register().url"
                    class="inline-flex h-11 items-center justify-center rounded-full bg-brand px-5 text-sm leading-5 font-semibold tracking-[0.1px] text-white shadow-card transition-colors hover:bg-brand/90"
                >
                    Create Account
                </Link>
            </div>

            <details v-else class="relative hidden md:block">
                <summary
                    aria-label="User menu"
                    class="flex h-11 cursor-pointer list-none items-center gap-3 rounded-full border border-line bg-card py-1.5 pr-4 pl-1.5 [&::-webkit-details-marker]:hidden"
                >
                    <span
                        class="flex size-8 items-center justify-center rounded-full bg-brand-soft font-display text-[13px] leading-5 font-bold text-brand"
                    >
                        {{ initials(user.name) }}
                    </span>
                    <span
                        class="text-sm leading-5 font-semibold tracking-[0.1px] text-heading"
                    >
                        {{ user.name }}
                    </span>
                </summary>
                <div
                    class="absolute top-full right-0 mt-2 w-56 rounded-xl border border-line bg-card p-1.5 shadow-lg"
                >
                    <Link
                        v-if="isAdopter"
                        :href="applicationsIndex().url"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-body hover:bg-subtle"
                    >
                        <ClipboardList class="size-4" /> My Applications
                    </Link>
                    <Link
                        v-if="isStaff"
                        :href="adminDashboard().url"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-body hover:bg-subtle"
                    >
                        <LayoutDashboard class="size-4" /> Shelter Admin
                    </Link>
                    <Link
                        :href="profileEdit().url"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-body hover:bg-subtle"
                    >
                        <Settings class="size-4" /> Settings
                    </Link>
                    <Link
                        :href="logout().url"
                        method="post"
                        class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm text-danger hover:bg-subtle"
                        @click="resetAppearance"
                    >
                        <LogOut class="size-4" /> Log out
                    </Link>
                </div>
            </details>

            <details class="relative md:hidden">
                <summary
                    aria-label="Main navigation"
                    class="flex size-10 cursor-pointer list-none items-center justify-center rounded-lg border border-line bg-card [&::-webkit-details-marker]:hidden"
                >
                    <Menu class="size-5 text-body" />
                </summary>
                <div
                    class="absolute top-full right-0 mt-2 w-64 rounded-xl border border-line bg-card p-2 shadow-lg"
                >
                    <Link
                        v-for="item in nav"
                        :key="item.label"
                        :href="item.href"
                        class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold text-body hover:bg-subtle"
                    >
                        <component :is="item.icon" class="size-[18px]" />
                        {{ item.label }}
                    </Link>
                    <template v-if="user">
                        <Link
                            v-if="isStaff"
                            :href="adminDashboard().url"
                            class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold text-body hover:bg-subtle"
                        >
                            <LayoutDashboard class="size-[18px]" /> Shelter
                            Admin
                        </Link>
                        <Link
                            :href="profileEdit().url"
                            class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold text-body hover:bg-subtle"
                        >
                            <Settings class="size-[18px]" /> Settings
                        </Link>
                        <Link
                            :href="logout().url"
                            method="post"
                            class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold text-danger hover:bg-subtle"
                            @click="resetAppearance"
                        >
                            <LogOut class="size-[18px]" /> Log out
                        </Link>
                    </template>
                    <template v-else>
                        <Link
                            :href="login().url"
                            class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold text-body hover:bg-subtle"
                        >
                            <ArrowRightLeft class="size-[18px]" /> Sign In
                        </Link>
                        <Link
                            :href="register().url"
                            class="flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold text-brand hover:bg-subtle"
                        >
                            <PawPrint class="size-[18px]" /> Create Account
                        </Link>
                    </template>
                </div>
            </details>
        </div>
    </header>
</template>

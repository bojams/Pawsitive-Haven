<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRightLeft,
    ClipboardList,
    LayoutDashboard,
    LogOut,
    Menu,
    PawPrint,
    Settings,
    Users,
    X,
} from '@lucide/vue';
import { computed, ref, Transition } from 'vue';
import PawLogo from '@/components/PawLogo.vue';
import { Toaster } from '@/components/ui';
import { resetAppearance } from '@/composables/useAppearance';
import { initials, shortReference } from '@/lib/labels';
import { logout } from '@/routes';
import { dashboard as adminDashboard } from '@/routes/admin';
import { index as adminAdoptions } from '@/routes/admin/adoptions';
import { index as adminAnimals } from '@/routes/admin/animals';
import { index as adminUsers } from '@/routes/admin/users';
import { index as catalogIndex } from '@/routes/catalog';
import { edit as profileEdit } from '@/routes/profile';
import type { User } from '@/types';

const props = withDefaults(
    defineProps<{
        title?: string;
    }>(),
    { title: '' },
);

const page = usePage<{
    auth: { user: User };
    pendingApplicationsCount: number;
}>();

const user = computed(() => page.props.auth.user);
const pendingCount = computed(() => page.props.pendingApplicationsCount ?? 0);
const mobileOpen = ref(false);

const resolvedTitle = computed(() => {
    if (props.title) return props.title;
    const component = page.component;
    if (component === 'admin/Dashboard') return 'Dashboard';
    if (component.startsWith('admin/animals')) return 'Animal Registry';
    if (component === 'admin/adoptions/Index') return 'Adoption Applications';
    if (component === 'admin/adoptions/Verify') {
        const id = page.url.match(/\/([0-9a-f-]{36})(?:\?|$)/i)?.[1];
        return id ? shortReference(id) : 'Verify Application';
    }
    if (component.startsWith('admin/users')) return 'Users';
    if (component.startsWith('settings/')) return 'Settings';
    return 'Shelter Admin';
});

const nav = computed(() => [
    {
        label: 'Dashboard',
        href: adminDashboard().url,
        icon: LayoutDashboard,
        active: page.component === 'admin/Dashboard',
    },
    {
        label: 'Animals',
        href: adminAnimals().url,
        icon: PawPrint,
        active: page.component.startsWith('admin/animals'),
    },
    {
        label: 'Adoptions',
        href: adminAdoptions().url,
        icon: ClipboardList,
        active: page.component.startsWith('admin/adoptions'),
        badge: pendingCount.value,
    },
    ...(user.value.role === 'admin'
        ? [
              {
                  label: 'Users',
                  href: adminUsers().url,
                  icon: Users,
                  active: page.component.startsWith('admin/users'),
              },
          ]
        : []),
]);

const itemClass = (active: boolean) =>
    [
        'flex h-11 w-full items-center gap-3 rounded-lg px-3.5 text-sm leading-5 font-semibold tracking-[0.1px] transition-colors',
        active
            ? 'bg-brand-soft text-brand'
            : 'text-body hover:bg-subtle hover:text-heading',
    ].join(' ');
</script>

<template>
    <div class="flex min-h-screen bg-page">
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col border-r border-line bg-card transition-transform duration-300 ease-out motion-reduce:transition-none lg:translate-x-0"
            :class="mobileOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex flex-col gap-6 p-5">
                <Link
                    :href="adminDashboard().url"
                    class="flex items-center gap-3"
                >
                    <PawLogo :size="40" radius="rounded-lg" />
                    <span class="flex flex-col">
                        <span
                            class="font-display text-[18px] leading-[22px] font-semibold text-heading"
                        >
                            Pawsitive Haven
                        </span>
                        <span class="text-sm leading-5 text-body"
                            >Shelter Admin</span
                        >
                    </span>
                </Link>

                <nav
                    class="flex flex-col gap-1.5"
                    aria-label="Staff navigation"
                >
                    <Link
                        v-for="item in nav"
                        :key="item.label"
                        :href="item.href"
                        :class="itemClass(item.active)"
                        @click="mobileOpen = false"
                    >
                        <component
                            :is="item.icon"
                            class="size-[18px] shrink-0"
                        />
                        <span>{{ item.label }}</span>
                        <span
                            v-if="item.badge"
                            class="ml-auto inline-flex h-6 min-w-6 items-center justify-center rounded-full bg-amber-soft px-2 text-sm leading-[18px] font-medium text-amber-ink"
                        >
                            {{ item.badge }}
                        </span>
                    </Link>
                </nav>
            </div>

            <div class="mt-auto border-t border-line p-5">
                <div class="mb-3 flex flex-col gap-1">
                    <Link
                        :href="profileEdit().url"
                        :class="
                            itemClass(page.component.startsWith('settings/'))
                        "
                        @click="mobileOpen = false"
                    >
                        <Settings class="size-[18px] shrink-0" />
                        <span>Settings</span>
                    </Link>
                    <Link
                        :href="catalogIndex().url"
                        :class="itemClass(false)"
                        @click="mobileOpen = false"
                    >
                        <ArrowRightLeft class="size-[18px] shrink-0" />
                        <span>Public Catalog</span>
                    </Link>
                </div>
                <div class="mb-3 flex items-center gap-3 px-2">
                    <span
                        class="flex size-10 items-center justify-center rounded-full bg-leaf-soft font-display text-sm leading-5 font-semibold text-leaf"
                    >
                        {{ initials(user.name) }}
                    </span>
                    <span class="flex min-w-0 flex-col">
                        <span
                            class="truncate text-sm leading-5 font-semibold text-heading"
                        >
                            {{ user.name }}
                        </span>
                        <span class="text-sm leading-5 text-body">
                            {{
                                user.role === 'admin'
                                    ? 'Lead Staff'
                                    : 'Shelter Staff'
                            }}
                        </span>
                    </span>
                </div>
                <Link
                    :href="logout().url"
                    method="post"
                    :class="
                        itemClass(false) +
                        ' text-danger hover:bg-rose-soft hover:text-danger'
                    "
                    @click="resetAppearance"
                >
                    <LogOut class="size-[18px]" />
                    Logout
                </Link>
            </div>
        </aside>

        <Transition
            enter-active-class="transition-opacity duration-200 motion-reduce:transition-none"
            leave-active-class="transition-opacity duration-200 motion-reduce:transition-none"
            enter-from-class="opacity-0"
            leave-to-class="opacity-0"
        >
            <div
                v-if="mobileOpen"
                class="fixed inset-0 z-40 bg-black/30 lg:hidden"
                @click="mobileOpen = false"
            />
        </Transition>

        <div class="flex min-w-0 flex-1 flex-col lg:ml-64">
            <header
                class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-line bg-card px-5 sm:px-8"
            >
                <div class="flex min-w-0 items-center gap-3">
                    <slot name="header-lead" />
                    <button
                        type="button"
                        class="inline-flex size-10 items-center justify-center rounded-lg text-body hover:bg-subtle lg:hidden"
                        aria-label="Toggle navigation"
                        @click="mobileOpen = !mobileOpen"
                    >
                        <X v-if="mobileOpen" class="size-5" />
                        <Menu v-else class="size-5" />
                    </button>
                    <h1
                        class="truncate font-display text-2xl leading-8 font-semibold text-heading"
                    >
                        {{ resolvedTitle }}
                    </h1>
                </div>
                <div class="flex shrink-0 items-center gap-3">
                    <slot name="actions" />
                </div>
            </header>

            <main class="min-w-0 p-5 sm:p-8">
                <slot />
            </main>
        </div>

        <Toaster />
    </div>
</template>

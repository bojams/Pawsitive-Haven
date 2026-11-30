<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { useDebounceFn } from '@vueuse/core';
import { reactive, ref, watch } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import IconInput from '@/components/IconInput.vue';
import InputError from '@/components/InputError.vue';
import Pagination from '@/components/Pagination.vue';
import SelectField from '@/components/SelectField.vue';
import StatusPill from '@/components/StatusPill.vue';
import { Button } from '@/components/ui';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui';
import { Label } from '@/components/ui';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui';
import { formatDate, initials, roleLabels } from '@/lib/labels';
import { register } from '@/routes';
import { index, resend, update } from '@/routes/admin/users';
import type { Paginated, SelectOption, User, UserRole } from '@/types';

const props = defineProps<{
    users: Paginated<User>;
    filters: { search?: string; role?: string; status?: string };
    roleOptions: SelectOption[];
}>();

const form = reactive({
    search: props.filters.search ?? '',
    role: props.filters.role ?? '',
    status: props.filters.status ?? '',
});

const submit = () => {
    router.visit(index().url, {
        data: { ...form },
        preserveState: true,
        preserveScroll: true,
        only: ['users', 'filters'],
    });
};

const debouncedSubmit = useDebounceFn(submit, 300);

watch(
    () => ({ ...form }),
    () => debouncedSubmit(),
    { deep: true },
);

const selected = ref<User | null>(null);
const manageOpen = ref(false);
const manageForm = useForm({
    role: 'adopter',
    account_status: 'active',
});

const openManage = (user: User) => {
    selected.value = user;
    // Guard against null role - only set role if present
    if (user.role) {
        manageForm.role = user.role;
    }
    manageForm.account_status = user.account_status ?? 'active';
    manageForm.clearErrors();
    manageOpen.value = true;
};

const saveManage = () => {
    if (!selected.value) return;

    manageForm.patch(update(selected.value.id).url, {
        preserveScroll: true,
        onSuccess: () => {
            manageOpen.value = false;
        },
    });
};

const resendInvite = (user: User) => {
    // Confirm before resending invite
    if (
        window.confirm(
            'Are you sure you want to resend the invitation to this user?',
        )
    ) {
        router.post(resend(user.id).url, {}, { preserveScroll: true });
    }
};

const roleTone = (role: UserRole) =>
    role === 'admin' ? 'brand' : role === 'staff' ? 'leaf' : 'neutral';

const statusTone = (status: 'active' | 'pending') =>
    status === 'active' ? 'mint' : 'amber';
</script>

<template>
    <Head title="Users" />

    <AppLayout title="Users">
        <template #actions>
            <Button as-child>
                <Link :href="register().url">Invite Staff</Link>
            </Button>
        </template>

        <section
            class="flex flex-wrap items-center gap-4 rounded-xl border border-line bg-card p-4 shadow-card"
            aria-label="Filter users"
        >
            <IconInput
                v-model="form.search"
                class="min-w-[240px] flex-1"
                placeholder="Search by name or email..."
            />
            <SelectField
                v-model="form.role"
                :options="roleOptions"
                placeholder="All Roles"
                class="w-[130px]"
            />
            <SelectField
                v-model="form.status"
                :options="[
                    { value: 'active', label: 'Active' },
                    { value: 'pending', label: 'Pending' },
                ]"
                placeholder="All Statuses"
                class="w-[140px]"
            />
        </section>

        <section
            class="mt-6 overflow-hidden rounded-xl border border-line bg-card shadow-card"
        >
            <Table>
                <TableHeader>
                    <TableRow class="bg-subtle">
                        <TableHead class="h-[52px] px-6">User</TableHead>
                        <TableHead class="h-[52px] px-6">Role</TableHead>
                        <TableHead class="h-[52px] px-6">Joined</TableHead>
                        <TableHead class="h-[52px] px-6">Status</TableHead>
                        <TableHead class="h-[52px] px-6 text-right"
                            >Action</TableHead
                        >
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow v-for="user in users.data" :key="user.id">
                        <TableCell class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <span
                                    class="flex size-10 shrink-0 items-center justify-center rounded-full font-display text-sm leading-5 font-semibold"
                                    :class="
                                        (user.account_status ?? 'active') ===
                                        'pending'
                                            ? 'bg-amber-soft text-amber-ink'
                                            : user.role === 'admin'
                                              ? 'bg-brand-soft text-brand'
                                              : user.role === 'staff'
                                                ? 'bg-leaf-soft text-leaf'
                                                : 'bg-logo text-logo-ink'
                                    "
                                >
                                    {{ initials(user.name) }}
                                </span>
                                <div class="flex min-w-0 flex-col">
                                    <span class="font-medium text-heading">{{
                                        user.name
                                    }}</span>
                                    <span class="truncate text-sm text-body">{{
                                        user.email
                                    }}</span>
                                </div>
                            </div>
                        </TableCell>
                        <TableCell class="px-6 py-4">
                            <StatusPill
                                :label="roleLabels[user.role]"
                                :tone="roleTone(user.role)"
                                :dot="false"
                            />
                        </TableCell>
                        <TableCell class="px-6 py-4 text-body">
                            {{ formatDate(user.created_at) }}
                        </TableCell>
                        <TableCell class="px-6 py-4">
                            <StatusPill
                                :label="
                                    (user.account_status ?? 'active') ===
                                    'active'
                                        ? 'Active'
                                        : 'Pending'
                                "
                                :tone="
                                    statusTone(user.account_status ?? 'active')
                                "
                            />
                        </TableCell>
                        <TableCell class="px-6 py-4">
                            <div class="flex justify-end gap-2">
                                <Button
                                    v-if="
                                        (user.account_status ?? 'active') ===
                                        'pending'
                                    "
                                    variant="link"
                                    class="h-11 px-3 text-brand"
                                    @click="resendInvite(user)"
                                >
                                    Resend
                                </Button>
                                <Button
                                    variant="outline"
                                    class="h-11"
                                    @click="openManage(user)"
                                >
                                    Manage
                                </Button>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="users.data.length === 0">
                        <TableCell
                            colspan="5"
                            class="px-6 py-12 text-center text-body"
                        >
                            No users match your filters.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </section>

        <Pagination
            class="mt-6"
            :paginator="users"
            variant="simple"
            noun="users"
        />

        <Dialog v-model:open="manageOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Manage {{ selected?.name }}</DialogTitle>
                    <DialogDescription>{{ selected?.email }}</DialogDescription>
                </DialogHeader>

                <form class="flex flex-col gap-4" @submit.prevent="saveManage">
                    <div class="flex flex-col gap-1.5">
                        <Label for="manage-role">Role</Label>
                        <SelectField
                            id="manage-role"
                            v-model="manageForm.role"
                            :options="roleOptions"
                        />
                        <InputError :message="manageForm.errors.role" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <Label for="manage-status">Account status</Label>
                        <SelectField
                            id="manage-status"
                            v-model="manageForm.account_status"
                            :options="[
                                { value: 'active', label: 'Active' },
                                { value: 'pending', label: 'Pending' },
                            ]"
                        />
                        <InputError
                            :message="manageForm.errors.account_status"
                        />
                    </div>
                    <DialogFooter>
                        <Button type="submit" :disabled="manageForm.processing">
                            Save Changes
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </AppLayout>
</template>

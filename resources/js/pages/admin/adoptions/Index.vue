<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { Check, Eye, X } from '@lucide/vue';
import { ref } from 'vue';
import AdoptionStatusBadge from '@/components/adoptions/AdoptionStatusBadge.vue';
import InputError from '@/components/InputError.vue';
import Pagination from '@/components/Pagination.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Table,
    TableBody,
    TableCell,
    TableHead,
    TableHeader,
    TableRow,
} from '@/components/ui/table';
import { Textarea } from '@/components/ui/textarea';
import { formatDate } from '@/lib/labels';
import { index, review } from '@/routes/admin/adoptions';
import type { AdoptionApplication, Paginated, SelectOption } from '@/types';

const props = defineProps<{
    applications: Paginated<AdoptionApplication>;
    filters: { search?: string; status?: string };
    statusOptions: SelectOption[];
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Verifikasi Adopsi', href: index() }],
    },
});

const selected = ref<AdoptionApplication | null>(null);
const detailOpen = ref(false);
const reviewOpen = ref(false);

const form = useForm({
    status: 'approved',
    review_notes: '',
});

function openDetail(application: AdoptionApplication) {
    selected.value = application;
    detailOpen.value = true;
}

function openReview(application: AdoptionApplication, status: string) {
    selected.value = application;
    form.status = status;
    form.review_notes = '';
    reviewOpen.value = true;
}

function submitReview() {
    if (!selected.value) return;

    form.patch(review.url(selected.value.id), {
        preserveScroll: true,
        onSuccess: () => {
            reviewOpen.value = false;
            detailOpen.value = false;
        },
    });
}
</script>

<template>
    <Head title="Verifikasi Adopsi" />

    <div class="space-y-6 p-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Verifikasi Adopsi</h1>
            <p class="text-sm text-muted-foreground">
                Tinjau dan verifikasi pengajuan adopsi dari calon adopter.
            </p>
        </div>

        <div class="rounded-xl border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead>Hewan</TableHead>
                        <TableHead>Pengaju</TableHead>
                        <TableHead>Tanggal</TableHead>
                        <TableHead>Status</TableHead>
                        <TableHead class="text-right">Aksi</TableHead>
                    </TableRow>
                </TableHeader>
                <TableBody>
                    <TableRow
                        v-for="application in applications.data"
                        :key="application.id"
                    >
                        <TableCell class="font-medium">
                            {{ application.animal?.name }}
                            <span class="text-xs text-muted-foreground">
                                ({{ application.animal?.species }})
                            </span>
                        </TableCell>
                        <TableCell>
                            {{ application.applicant?.name }}
                            <p class="text-xs text-muted-foreground">
                                {{ application.contact_phone }}
                            </p>
                        </TableCell>
                        <TableCell>
                            {{ formatDate(application.created_at) }}
                        </TableCell>
                        <TableCell>
                            <AdoptionStatusBadge :status="application.status" />
                        </TableCell>
                        <TableCell class="text-right">
                            <div class="flex justify-end gap-1">
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    @click="openDetail(application)"
                                >
                                    <Eye class="size-4" />
                                </Button>
                                <template v-if="application.status === 'pending'">
                                    <Button
                                        variant="ghost"
                                        size="icon"
                                        class="text-emerald-600 hover:text-emerald-600"
                                        @click="openReview(application, 'approved')"
                                    >
                                        <Check class="size-4" />
                                    </Button>
                                    <Button
                                        variant="ghost"
                                        size="icon"
                                        class="text-destructive hover:text-destructive"
                                        @click="openReview(application, 'rejected')"
                                    >
                                        <X class="size-4" />
                                    </Button>
                                </template>
                            </div>
                        </TableCell>
                    </TableRow>
                    <TableRow v-if="!applications.data.length">
                        <TableCell
                            colspan="5"
                            class="py-10 text-center text-muted-foreground"
                        >
                            Belum ada pengajuan adopsi.
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <Pagination :paginator="applications" />

        <!-- Detail pengajuan -->
        <Dialog v-model:open="detailOpen">
            <DialogContent class="max-h-[85vh] overflow-y-auto sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle>
                        Pengajuan: {{ selected?.animal?.name }}
                    </DialogTitle>
                    <DialogDescription>
                        Diajukan oleh {{ selected?.applicant?.name }} pada
                        {{ selected ? formatDate(selected.created_at) : '' }}
                    </DialogDescription>
                </DialogHeader>
                <div v-if="selected" class="space-y-4 text-sm">
                    <div>
                        <p class="font-medium">Alasan adopsi</p>
                        <p class="text-muted-foreground">{{ selected.reason }}</p>
                    </div>
                    <div>
                        <p class="font-medium">Kondisi tempat tinggal</p>
                        <p class="text-muted-foreground">
                            {{ selected.living_condition }}
                        </p>
                    </div>
                    <div v-if="selected.experience">
                        <p class="font-medium">Pengalaman merawat hewan</p>
                        <p class="text-muted-foreground">
                            {{ selected.experience }}
                        </p>
                    </div>
                    <div>
                        <p class="font-medium">Kontak</p>
                        <p class="text-muted-foreground">
                            {{ selected.contact_phone }} ·
                            {{ selected.applicant?.email }}
                        </p>
                    </div>
                    <div v-if="selected.review_notes">
                        <p class="font-medium">Catatan review</p>
                        <p class="text-muted-foreground">
                            {{ selected.review_notes }}
                        </p>
                    </div>
                </div>
                <DialogFooter v-if="selected?.status === 'pending'">
                    <Button
                        variant="outline"
                        class="text-destructive"
                        @click="openReview(selected!, 'rejected')"
                    >
                        Tolak
                    </Button>
                    <Button @click="openReview(selected!, 'approved')">
                        Setujui
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>

        <!-- Form review -->
        <Dialog v-model:open="reviewOpen">
            <DialogContent class="sm:max-w-md">
                <DialogHeader>
                    <DialogTitle>Verifikasi Pengajuan</DialogTitle>
                    <DialogDescription>
                        {{ selected?.applicant?.name }} —
                        {{ selected?.animal?.name }}
                    </DialogDescription>
                </DialogHeader>
                <form class="space-y-4" @submit.prevent="submitReview">
                    <InputError :message="form.errors.status" />
                    <div class="grid gap-2">
                        <Label>Keputusan</Label>
                        <Select v-model="form.status">
                            <SelectTrigger class="w-full">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="approved">Setujui</SelectItem>
                                <SelectItem value="rejected">Tolak</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    <div class="grid gap-2">
                        <Label for="review_notes">Catatan review</Label>
                        <Textarea
                            id="review_notes"
                            v-model="form.review_notes"
                            rows="3"
                            placeholder="Catatan untuk calon adopter (opsional)"
                        />
                        <InputError :message="form.errors.review_notes" />
                    </div>
                    <DialogFooter>
                        <Button type="submit" :disabled="form.processing">
                            Simpan Keputusan
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
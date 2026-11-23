<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import {
    CalendarDays,
    Check,
    Eye,
    MapPin,
    PawPrint,
    Syringe,
    X,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import AdoptionStatusBadge from '@/components/adoptions/AdoptionStatusBadge.vue';
import AnimalStatusBadge from '@/components/animals/AnimalStatusBadge.vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import { Textarea } from '@/components/ui/textarea';
import { formatAge, formatDate, genderLabels, sizeLabels } from '@/lib/labels';
import { login } from '@/routes';
import { store } from '@/routes/adoptions';
import type { AdoptionApplication, Animal } from '@/types';

const props = defineProps<{
    animal: Animal & {
        medical_notes?: { id: number; note_date: string; note: string }[];
    };
    userApplication: Pick<AdoptionApplication, 'id' | 'status'> | null;
}>();

const page = usePage();
const user = computed(() => page.props.auth?.user);
const isAdopter = computed(() => user.value?.role === 'adopter');

const activePhoto = ref(0);
const photos = computed(() => props.animal.photos ?? []);
const dialogOpen = ref(false);

const form = useForm({
    animal_id: props.animal.id,
    reason: '',
    living_condition: '',
    experience: '',
    contact_phone: user.value?.phone ?? '',
});

// Error validasi dari server dengan key "animal" (bukan field formulir).
const animalError = computed(
    () => (form.errors as Record<string, string | undefined>).animal,
);

function submit() {
    form.post(store.url(), {
        preserveScroll: true,
        onSuccess: () => {
            dialogOpen.value = false;
            form.reset('reason', 'living_condition', 'experience');
        },
    });
}
</script>

<template>
    <Head :title="animal.name" />

    <div class="space-y-6">
        <Link
            href="/catalog"
            class="text-sm text-muted-foreground hover:text-foreground"
        >
            &larr; Kembali ke katalog
        </Link>

        <div class="grid gap-6 lg:grid-cols-2">
            <!-- Foto -->
            <div class="space-y-3">
                <div
                    class="aspect-[4/3] overflow-hidden rounded-xl border bg-muted"
                >
                    <img
                        v-if="photos[activePhoto]"
                        :src="photos[activePhoto].photo_url"
                        :alt="animal.name"
                        class="h-full w-full object-cover"
                    />
                    <div
                        v-else
                        class="flex h-full items-center justify-center"
                    >
                        <PawPrint class="size-16 text-muted-foreground/40" />
                    </div>
                </div>
                <div v-if="photos.length > 1" class="flex gap-2">
                    <button
                        v-for="(photo, i) in photos"
                        :key="photo.id"
                        type="button"
                        class="size-16 overflow-hidden rounded-lg border"
                        :class="i === activePhoto ? 'ring-2 ring-primary' : ''"
                        @click="activePhoto = i"
                    >
                        <img
                            :src="photo.photo_url"
                            :alt="`${animal.name} ${i + 1}`"
                            class="h-full w-full object-cover"
                        />
                    </button>
                </div>
            </div>

            <!-- Informasi -->
            <div class="space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h1 class="text-3xl font-bold">{{ animal.name }}</h1>
                        <p class="text-muted-foreground">
                            {{ animal.species }} ·
                            {{ animal.breed ?? 'Ras campuran' }}
                        </p>
                    </div>
                    <AnimalStatusBadge :status="animal.status" />
                </div>

                <div class="flex flex-wrap gap-2">
                    <Badge variant="outline">
                        {{ genderLabels[animal.gender] }}
                    </Badge>
                    <Badge variant="outline">
                        {{ formatAge(animal.age_months) }}
                    </Badge>
                    <Badge v-if="animal.size" variant="outline">
                        {{ sizeLabels[animal.size] }}
                    </Badge>
                    <Badge variant="secondary">
                        <Syringe />
                        {{ animal.vaccinated ? 'Sudah vaksin' : 'Belum vaksin' }}
                    </Badge>
                    <Badge variant="secondary">
                        <component :is="animal.sterilized ? Check : X" />
                        {{ animal.sterilized ? 'Sudah steril' : 'Belum steril' }}
                    </Badge>
                </div>

                <p v-if="animal.description" class="text-sm leading-relaxed">
                    {{ animal.description }}
                </p>

                <div class="space-y-1 text-sm text-muted-foreground">
                    <p v-if="animal.health_status" class="flex items-center gap-2">
                        <CalendarDays class="size-4" />
                        Status kesehatan: {{ animal.health_status }}
                    </p>
                    <p v-if="animal.shelter_location" class="flex items-center gap-2">
                        <MapPin class="size-4" />
                        {{ animal.shelter_location }}
                    </p>
                    <p class="flex items-center gap-2">
                        <Eye class="size-4" />
                        Dilihat {{ animal.views }} kali
                    </p>
                </div>

                <Separator />

                <!-- Aksi adopsi -->
                <div v-if="userApplication" class="flex items-center gap-3">
                    <p class="text-sm text-muted-foreground">
                        Status pengajuan Anda:
                    </p>
                    <AdoptionStatusBadge :status="userApplication.status" />
                </div>
                <template v-else-if="animal.status === 'available'">
                    <Dialog v-if="isAdopter" v-model:open="dialogOpen">
                        <DialogTrigger as-child>
                            <Button size="lg">Ajukan Adopsi</Button>
                        </DialogTrigger>
                        <DialogContent class="max-h-[85vh] overflow-y-auto sm:max-w-lg">
                            <DialogHeader>
                                <DialogTitle>
                                    Formulir Adopsi {{ animal.name }}
                                </DialogTitle>
                                <DialogDescription>
                                    Isi formulir berikut. Pengajuan Anda akan
                                    diverifikasi oleh admin/staff shelter.
                                </DialogDescription>
                            </DialogHeader>
                            <form class="space-y-4" @submit.prevent="submit">
                                <InputError :message="animalError" />
                                <div class="grid gap-2">
                                    <Label for="reason">Alasan adopsi</Label>
                                    <Textarea
                                        id="reason"
                                        v-model="form.reason"
                                        rows="3"
                                        required
                                    />
                                    <InputError :message="form.errors.reason" />
                                </div>
                                <div class="grid gap-2">
                                    <Label for="living_condition">
                                        Kondisi tempat tinggal
                                    </Label>
                                    <Textarea
                                        id="living_condition"
                                        v-model="form.living_condition"
                                        rows="2"
                                        placeholder="Contoh: rumah dengan halaman berpagar"
                                        required
                                    />
                                    <InputError
                                        :message="form.errors.living_condition"
                                    />
                                </div>
                                <div class="grid gap-2">
                                    <Label for="experience">
                                        Pengalaman merawat hewan (opsional)
                                    </Label>
                                    <Textarea
                                        id="experience"
                                        v-model="form.experience"
                                        rows="2"
                                    />
                                    <InputError
                                        :message="form.errors.experience"
                                    />
                                </div>
                                <div class="grid gap-2">
                                    <Label for="contact_phone">
                                        Nomor telepon yang bisa dihubungi
                                    </Label>
                                    <Input
                                        id="contact_phone"
                                        v-model="form.contact_phone"
                                        required
                                    />
                                    <InputError
                                        :message="form.errors.contact_phone"
                                    />
                                </div>
                                <DialogFooter>
                                    <Button
                                        type="submit"
                                        :disabled="form.processing"
                                    >
                                        Kirim Pengajuan
                                    </Button>
                                </DialogFooter>
                            </form>
                        </DialogContent>
                    </Dialog>
                    <Button v-else-if="!user" as-child size="lg">
                        <Link :href="login()">Masuk untuk Mengadopsi</Link>
                    </Button>
                    <p v-else class="text-sm text-muted-foreground">
                        Hanya akun adopter yang dapat mengajukan adopsi.
                    </p>
                </template>
                <p v-else class="text-sm text-muted-foreground">
                    Hewan ini sedang tidak tersedia untuk diadopsi.
                </p>
            </div>
        </div>

        <!-- Rekam kesehatan -->
        <Card>
            <CardHeader>
                <CardTitle>Riwayat Kesehatan</CardTitle>
            </CardHeader>
            <CardContent>
                <ul
                    v-if="animal.medical_notes?.length"
                    class="space-y-3 text-sm"
                >
                    <li
                        v-for="note in animal.medical_notes"
                        :key="note.id"
                        class="flex gap-4"
                    >
                        <span
                            class="w-24 shrink-0 font-medium text-muted-foreground"
                        >
                            {{ formatDate(note.note_date) }}
                        </span>
                        <span>{{ note.note }}</span>
                    </li>
                </ul>
                <p v-else class="text-sm text-muted-foreground">
                    Belum ada catatan medis.
                </p>
            </CardContent>
        </Card>
    </div>
</template>
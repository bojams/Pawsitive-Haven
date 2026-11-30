<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ImagePlus, Plus, Trash2, X } from '@lucide/vue';
import { computed, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui';
import { Checkbox } from '@/components/ui';
import { Input } from '@/components/ui';
import { Label } from '@/components/ui';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui';
import { Textarea } from '@/components/ui';
import { index, store, update } from '@/routes/admin/animals';
import type { Animal, SelectOption } from '@/types';

const props = defineProps<{
    animal?: Animal;
    options: {
        genders: SelectOption[];
        sizes: SelectOption[];
        statuses: SelectOption[];
    };
}>();

const isEditing = computed(() => !!props.animal);

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Data Hewan', href: index() }],
    },
});

type MedicalNoteForm = { id?: string; note_date: string; note: string };

const form = useForm({
    _method: isEditing.value ? 'PUT' : 'POST',
    name: props.animal?.name ?? '',
    species: props.animal?.species ?? '',
    breed: props.animal?.breed ?? '',
    gender: props.animal?.gender ?? 'male',
    age_months: props.animal?.age_months ?? null,
    size: props.animal?.size ?? 'medium',
    description: props.animal?.description ?? '',
    health_status: props.animal?.health_status ?? '',
    vaccinated: props.animal?.vaccinated ?? false,
    sterilized: props.animal?.sterilized ?? false,
    status: props.animal?.status ?? 'available',
    shelter_location: props.animal?.shelter_location ?? '',
    photos: [] as File[],
    removed_photo_ids: [] as string[],
    medical_notes: (props.animal?.medical_notes ?? []).map(
        (note): MedicalNoteForm => ({
            id: note.id,
            note_date: note.note_date,
            note: note.note,
        }),
    ) as MedicalNoteForm[],
});

// Foto lama yang belum ditandai hapus.
const existingPhotos = computed(
    () =>
        props.animal?.photos?.filter(
            (photo) => !form.removed_photo_ids.includes(photo.id),
        ) ?? [],
);

// Preview foto baru.
const newPhotoPreviews = ref<string[]>([]);
const photoInput = ref<HTMLInputElement>();

function onPhotosSelected(event: Event) {
    const files = Array.from((event.target as HTMLInputElement).files ?? []);
    form.photos.push(...files);
    newPhotoPreviews.value.push(
        ...files.map((file) => URL.createObjectURL(file)),
    );
    if (photoInput.value) photoInput.value.value = '';
}

function removeNewPhoto(index: number) {
    URL.revokeObjectURL(newPhotoPreviews.value[index]);
    form.photos.splice(index, 1);
    newPhotoPreviews.value.splice(index, 1);
}

function removeExistingPhoto(id: string) {
    form.removed_photo_ids.push(id);
}

function addMedicalNote() {
    form.medical_notes.push({
        note_date: new Date().toISOString().slice(0, 10),
        note: '',
    });
}

function removeMedicalNote(index: number) {
    form.medical_notes.splice(index, 1);
}

function submit() {
    const url = isEditing.value ? update.url(props.animal!.id) : store.url();

    form.post(url, {
        forceFormData: true,
        preserveScroll: true,
    });
}
</script>

<template>
    <Head :title="isEditing ? `Edit ${animal?.name}` : 'Tambah Hewan Rescue'" />

    <div class="space-y-6 p-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">
                {{
                    isEditing
                        ? `Edit Hewan: ${animal?.name}`
                        : 'Tambah Hewan Rescue'
                }}
            </h1>
            <p class="text-sm text-muted-foreground">
                Lengkapi data hewan, foto, dan rekam kesehatan.
            </p>
        </div>

        <form class="space-y-6" @submit.prevent="submit">
            <Card>
                <CardHeader>
                    <CardTitle>Data Utama</CardTitle>
                </CardHeader>
                <CardContent class="grid gap-4 sm:grid-cols-2">
                    <div class="grid gap-2">
                        <Label for="name">Nama hewan</Label>
                        <Input
                            id="name"
                            v-model="form.name"
                            required
                            maxlength="100"
                        />
                        <InputError :message="form.errors.name" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="species">Spesies</Label>
                        <Input
                            id="species"
                            v-model="form.species"
                            placeholder="Kucing / Anjing / Kelinci"
                            required
                        />
                        <InputError :message="form.errors.species" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="breed">Ras</Label>
                        <Input
                            id="breed"
                            v-model="form.breed"
                            maxlength="100"
                        />
                        <InputError :message="form.errors.breed" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Jenis kelamin</Label>
                        <Select v-model="form.gender">
                            <SelectTrigger class="w-full">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="option in options.genders"
                                    :key="option.value"
                                    :value="option.value"
                                >
                                    {{ option.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.gender" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="age_months">Umur (bulan)</Label>
                        <Input
                            id="age_months"
                            :model-value="form.age_months ?? ''"
                            type="number"
                            min="0"
                            @update:model-value="
                                form.age_months =
                                    $event === '' || $event === null
                                        ? null
                                        : Number($event)
                            "
                        />
                        <InputError :message="form.errors.age_months" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Ukuran</Label>
                        <Select v-model="form.size">
                            <SelectTrigger class="w-full">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="option in options.sizes"
                                    :key="option.value"
                                    :value="option.value"
                                >
                                    {{ option.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.size" />
                    </div>
                    <div class="grid gap-2 sm:col-span-2">
                        <Label for="description">Deskripsi</Label>
                        <Textarea
                            id="description"
                            v-model="form.description"
                            rows="3"
                            maxlength="500"
                        />
                        <InputError :message="form.errors.description" />
                    </div>
                    <div class="grid gap-2">
                        <Label for="shelter_location">Lokasi shelter</Label>
                        <Input
                            id="shelter_location"
                            v-model="form.shelter_location"
                        />
                        <InputError :message="form.errors.shelter_location" />
                    </div>
                    <div class="grid gap-2">
                        <Label>Status adopsi</Label>
                        <Select v-model="form.status">
                            <SelectTrigger class="w-full">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem
                                    v-for="option in options.statuses"
                                    :key="option.value"
                                    :value="option.value"
                                >
                                    {{ option.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="form.errors.status" />
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Kesehatan</CardTitle>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div class="grid gap-2 sm:max-w-sm">
                        <Label for="health_status">Status kesehatan</Label>
                        <Input
                            id="health_status"
                            v-model="form.health_status"
                            placeholder="Sehat / Dalam perawatan / Pemulihan"
                        />
                        <InputError :message="form.errors.health_status" />
                    </div>
                    <div class="flex gap-6">
                        <label class="flex items-center gap-2 text-sm">
                            <Checkbox v-model="form.vaccinated" />
                            Sudah vaksinasi
                        </label>
                        <label class="flex items-center gap-2 text-sm">
                            <Checkbox v-model="form.sterilized" />
                            Sudah steril
                        </label>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <Label>Catatan medis</Label>
                            <Button
                                type="button"
                                variant="outline"
                                size="sm"
                                @click="addMedicalNote"
                            >
                                <Plus /> Tambah Catatan
                            </Button>
                        </div>
                        <div
                            v-for="(note, i) in form.medical_notes"
                            :key="note.id ?? `new-${i}`"
                            class="flex flex-col gap-2 rounded-lg border p-3 sm:flex-row"
                        >
                            <div class="grid gap-1 sm:w-44">
                                <Input
                                    v-model="note.note_date"
                                    type="date"
                                    required
                                />
                                <InputError
                                    :message="
                                        form.errors[
                                            `medical_notes.${i}.note_date`
                                        ]
                                    "
                                />
                            </div>
                            <div class="grid flex-1 gap-1">
                                <Input
                                    v-model="note.note"
                                    placeholder="Catatan pemeriksaan / tindakan medis"
                                    required
                                />
                                <InputError
                                    :message="
                                        form.errors[`medical_notes.${i}.note`]
                                    "
                                />
                            </div>
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                class="self-start text-destructive hover:text-destructive"
                                @click="removeMedicalNote(i)"
                            >
                                <Trash2 class="size-4" />
                            </Button>
                        </div>
                        <p
                            v-if="!form.medical_notes.length"
                            class="text-sm text-muted-foreground"
                        >
                            Belum ada catatan medis.
                        </p>
                    </div>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle>Foto</CardTitle>
                </CardHeader>
                <CardContent class="space-y-3">
                    <div class="flex flex-wrap gap-3">
                        <div
                            v-for="photo in existingPhotos"
                            :key="photo.id"
                            class="relative size-24 overflow-hidden rounded-lg border"
                        >
                            <img
                                :src="photo.photo_url"
                                alt="Foto hewan"
                                class="h-full w-full object-cover"
                            />
                            <button
                                type="button"
                                class="absolute top-1 right-1 rounded-full bg-black/60 p-1 text-white"
                                @click="removeExistingPhoto(photo.id)"
                            >
                                <X class="size-3" />
                            </button>
                        </div>
                        <div
                            v-for="(preview, i) in newPhotoPreviews"
                            :key="preview"
                            class="relative size-24 overflow-hidden rounded-lg border"
                        >
                            <img
                                :src="preview"
                                alt="Foto baru"
                                class="h-full w-full object-cover"
                            />
                            <button
                                type="button"
                                class="absolute top-1 right-1 rounded-full bg-black/60 p-1 text-white"
                                @click="removeNewPhoto(i)"
                            >
                                <X class="size-3" />
                            </button>
                        </div>
                        <button
                            type="button"
                            class="flex size-24 flex-col items-center justify-center gap-1 rounded-lg border border-dashed text-xs text-muted-foreground hover:bg-accent"
                            @click="photoInput?.click()"
                        >
                            <ImagePlus class="size-5" />
                            Tambah foto
                        </button>
                        <input
                            ref="photoInput"
                            type="file"
                            accept="image/*"
                            multiple
                            class="hidden"
                            @change="onPhotosSelected"
                        />
                    </div>
                    <InputError :message="form.errors.photos" />
                    <p class="text-xs text-muted-foreground">
                        Format gambar, maksimal 2 MB per foto.
                    </p>
                </CardContent>
            </Card>

            <div class="flex gap-3">
                <Button type="submit" :disabled="form.processing">
                    {{ isEditing ? 'Simpan Perubahan' : 'Simpan Hewan' }}
                </Button>
                <Button as-child variant="outline">
                    <Link :href="index()">Batal</Link>
                </Button>
            </div>
        </form>
    </div>
</template>

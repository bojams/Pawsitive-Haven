<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ImagePlus, X } from '@lucide/vue';
import { computed, onUnmounted, ref } from 'vue';
import InputError from '@/components/InputError.vue';
import SelectField from '@/components/SelectField.vue';
import { Button } from '@/components/ui';
import { Input } from '@/components/ui';
import { Label } from '@/components/ui';
import { Textarea } from '@/components/ui';
import { store, update } from '@/routes/admin/animals';
import type { Animal, SelectOption } from '@/types';

type MedicalNote = {
    id?: string;
    note_date: string;
    note: string;
};

const props = defineProps<{
    animal?: Animal | null;
    statusOptions: SelectOption[];
    options: {
        genders: SelectOption[];
        sizes: SelectOption[];
    };
}>();

const emit = defineEmits<{
    cancel: [];
    saved: [];
    saving: [value: boolean];
}>();

const existingNotes: MedicalNote[] = (props.animal?.medical_notes ?? []).map(
    (note) => ({
        id: note.id,
        note_date: note.note_date,
        note: note.note,
    }),
);

// Age: typed as number | null, default to null via ??
const form = useForm({
    name: props.animal?.name ?? '',
    registry_code: props.animal?.registry_code ?? '',
    species: props.animal?.species ?? 'Dog',
    breed: props.animal?.breed ?? '',
    gender: props.animal?.gender ?? 'male',
    age_months: props.animal?.age_months ?? null,
    size: props.animal?.size ?? 'medium',
    weight_kg: props.animal?.weight_kg ?? '',
    description: props.animal?.description ?? '',
    health_status: props.animal?.health_status ?? 'Complete (Up to date)',
    vaccinated: props.animal?.vaccinated ?? true,
    sterilized: props.animal?.sterilized ?? true,
    microchipped: props.animal?.microchipped ?? true,
    status: props.animal?.status ?? 'available',
    shelter_location: props.animal?.shelter_location ?? '',
    photos: [] as File[],
    removed_photo_ids: [] as string[],
    medical_notes: existingNotes,
    new_note: '',
});

const healthOptions = [
    'Complete (Up to date)',
    'Complete (Rabies & DHPP)',
    'Pending vaccination',
];

const sterilizationOptions = [
    'Neutered & Microchipped',
    'Neutered / Spayed',
    'Awaiting sterilization',
];

const speciesOptions = computed(() => {
    const values = ['Dog', 'Cat', 'Other'];
    if (props.animal?.species && !values.includes(props.animal.species)) {
        values.push(props.animal.species);
    }
    return values;
});

const vaccinationModel = computed({
    get: () =>
        healthOptions.includes(form.health_status)
            ? form.health_status
            : form.vaccinated
              ? 'Complete (Up to date)'
              : 'Pending vaccination',
    set: (value: string) => {
        form.health_status = value;
        form.vaccinated = value !== 'Pending vaccination';
    },
});

const sterilizationModel = computed({
    get: () =>
        form.sterilized
            ? form.microchipped
                ? 'Neutered & Microchipped'
                : 'Neutered / Spayed'
            : 'Awaiting sterilization',
    set: (value: string) => {
        form.sterilized = value !== 'Awaiting sterilization';
        form.microchipped = value === 'Neutered & Microchipped';
    },
});

const existingPhotos = computed(
    () =>
        props.animal?.photos?.filter(
            (photo) => !form.removed_photo_ids.includes(photo.id),
        ) ?? [],
);

const photoInput = ref<HTMLInputElement | null>(null);
const photoPreviews = ref<string[]>([]);

onUnmounted(() => {
    photoPreviews.value.forEach((url) => URL.revokeObjectURL(url));
});

function onPhotosSelected(event: Event) {
    const files = Array.from((event.target as HTMLInputElement).files ?? []);
    form.photos.push(...files);
    photoPreviews.value.push(...files.map((file) => URL.createObjectURL(file)));
    if (photoInput.value) photoInput.value.value = '';
}

function removeNewPhoto(index: number) {
    if (index >= 0 && index < photoPreviews.value.length) {
        URL.revokeObjectURL(photoPreviews.value[index]);
    }
    form.photos.splice(index, 1);
    photoPreviews.value.splice(index, 1);
}

const removeExistingPhoto = (id: string) => {
    form.removed_photo_ids.push(id);
};

const submit = () => {
    emit('saving', true);
    const note = form.new_note.trim();

    if (note) {
        form.medical_notes.push({
            note_date: new Date().toISOString().slice(0, 10),
            note,
        });
        form.new_note = '';
    }

    const options = {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => emit('saved'),
        onFinish: () => emit('saving', false),
    };

    if (props.animal) {
        form.put(update.url(props.animal.id), options);
    } else {
        form.post(store.url(), options);
    }
};
</script>

<template>
    <div>
        <form class="mt-5 flex flex-col gap-5" @submit.prevent="submit">
            <div class="grid gap-5 md:grid-cols-2">
                <div class="flex flex-col gap-1.5">
                    <Label for="animal-name">Animal Name</Label>
                    <Input id="animal-name" v-model="form.name" required />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <Label for="animal-species">Species</Label>
                    <SelectField
                        id="animal-species"
                        v-model="form.species"
                        :options="speciesOptions"
                    />
                    <InputError :message="form.errors.species" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <Label for="animal-breed">Breed</Label>
                    <Input id="animal-breed" v-model="form.breed" />
                    <InputError :message="form.errors.breed" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <Label for="animal-vaccination">Vaccination Status</Label>
                    <SelectField
                        id="animal-vaccination"
                        v-model="vaccinationModel"
                        :options="healthOptions"
                    />
                    <InputError :message="form.errors.health_status" />
                </div>

                <div class="flex flex-col gap-1.5">
                    <Label for="animal-sterilization"
                        >Sterilization Status</Label
                    >
                    <SelectField
                        id="animal-sterilization"
                        v-model="sterilizationModel"
                        :options="sterilizationOptions"
                    />
                    <InputError :message="form.errors.sterilized" />
                </div>

                <div class="flex flex-col gap-1.5 md:col-span-2">
                    <Label for="animal-status">Adoption Status</Label>
                    <SelectField
                        id="animal-status"
                        v-model="form.status"
                        :options="statusOptions"
                    />
                    <InputError :message="form.errors.status" />
                </div>

                <div class="flex flex-col gap-1.5 md:col-span-2">
                    <Label for="animal-notes">Medical Notes</Label>
                    <Textarea
                        id="animal-notes"
                        v-model="form.new_note"
                        placeholder="Add a new veterinary note for this animal..."
                        class="min-h-[82px]"
                    />
                    <p v-if="existingNotes.length" class="text-xs text-faint">
                        {{ existingNotes.length }} existing medical note(s)
                        retained.
                    </p>
                    <InputError
                        :message="form.errors['medical_notes.0.note']"
                    />
                </div>
            </div>

            <details class="rounded-lg border border-line bg-subtle p-4">
                <summary
                    class="cursor-pointer text-sm font-semibold text-heading"
                >
                    More details
                </summary>
                <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <div class="flex flex-col gap-1.5">
                        <Label for="animal-registry">Registry Code</Label>
                        <Input
                            id="animal-registry"
                            v-model="form.registry_code"
                        />
                        <InputError :message="form.errors.registry_code" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <Label for="animal-gender">Gender</Label>
                        <SelectField
                            id="animal-gender"
                            v-model="form.gender"
                            :options="options.genders"
                        />
                        <InputError :message="form.errors.gender" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <Label for="animal-age">Age (months)</Label>
                        <Input
                            id="animal-age"
                            type="number"
                            min="0"
                            :model-value="form.age_months ?? ''"
                            @update:model-value="
                                form.age_months =
                                    $event === '' || $event === null
                                        ? null
                                        : Number($event)
                            "
                        />
                        <InputError :message="form.errors.age_months" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <Label for="animal-size">Size</Label>
                        <SelectField
                            id="animal-size"
                            v-model="form.size"
                            :options="options.sizes"
                        />
                        <InputError :message="form.errors.size" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <Label for="animal-weight">Weight (kg)</Label>
                        <Input
                            id="animal-weight"
                            type="number"
                            min="0"
                            step="0.1"
                            :model-value="form.weight_kg"
                            @update:model-value="form.weight_kg = $event"
                        />
                        <InputError :message="form.errors.weight_kg" />
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <Label for="animal-location">Shelter Location</Label>
                        <Input
                            id="animal-location"
                            v-model="form.shelter_location"
                        />
                        <InputError :message="form.errors.shelter_location" />
                    </div>
                    <div
                        class="flex flex-col gap-1.5 sm:col-span-2 lg:col-span-3"
                    >
                        <Label for="animal-description">Description</Label>
                        <Textarea
                            id="animal-description"
                            v-model="form.description"
                        />
                        <InputError :message="form.errors.description" />
                    </div>
                    <div
                        class="flex flex-col gap-1.5 sm:col-span-2 lg:col-span-3"
                    >
                        <Label>Photos</Label>
                        <div class="flex flex-wrap gap-3">
                            <div
                                v-for="photo in existingPhotos"
                                :key="photo.id"
                                class="relative size-20 overflow-hidden rounded-lg border border-line"
                            >
                                <img
                                    :src="photo.photo_url"
                                    :alt="form.name"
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
                                v-for="(preview, index) in photoPreviews"
                                :key="preview"
                                class="relative size-20 overflow-hidden rounded-lg border border-line"
                            >
                                <img
                                    :src="preview"
                                    :alt="form.name"
                                    class="h-full w-full object-cover"
                                />
                                <button
                                    type="button"
                                    class="absolute top-1 right-1 rounded-full bg-black/60 p-1 text-white"
                                    @click="removeNewPhoto(index)"
                                >
                                    <X class="size-3" />
                                </button>
                            </div>
                            <button
                                type="button"
                                class="flex size-20 flex-col items-center justify-center gap-1 rounded-lg border border-dashed border-line text-xs text-faint hover:bg-card"
                                @click="photoInput?.click()"
                            >
                                <ImagePlus class="size-5" />
                                Add photo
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
                    </div>
                </div>
            </details>

            <div
                class="flex flex-wrap justify-end gap-3 border-t border-line pt-4"
            >
                <Button
                    type="button"
                    variant="outline"
                    :disabled="form.processing"
                    @click="emit('cancel')"
                >
                    Cancel
                </Button>
                <Button
                    type="submit"
                    :disabled="form.processing"
                    class="min-w-[185px]"
                >
                    {{ form.processing ? 'Saving...' : 'Save Animal Record' }}
                </Button>
            </div>
        </form>
    </div>
</template>

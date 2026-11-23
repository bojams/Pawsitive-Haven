import type { AdoptionStatus, AnimalGender, AnimalSize, AnimalStatus } from '@/types';

export const animalStatusLabels: Record<AnimalStatus, string> = {
    available: 'Tersedia',
    reserved: 'Dipesan',
    adopted: 'Diadopsi',
    foster: 'Foster',
};

export const adoptionStatusLabels: Record<AdoptionStatus, string> = {
    pending: 'Menunggu',
    approved: 'Disetujui',
    rejected: 'Ditolak',
    cancelled: 'Dibatalkan',
};

export const genderLabels: Record<AnimalGender, string> = {
    male: 'Jantan',
    female: 'Betina',
};

export const sizeLabels: Record<AnimalSize, string> = {
    small: 'Kecil',
    medium: 'Sedang',
    large: 'Besar',
};

export function formatAge(months: number | null): string {
    if (months === null) return 'Umur tidak diketahui';
    if (months < 12) return `${months} bulan`;

    const years = Math.floor(months / 12);
    const rest = months % 12;

    return rest > 0 ? `${years} th ${rest} bln` : `${years} tahun`;
}

export function formatDate(value: string): string {
    return new Date(value).toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}
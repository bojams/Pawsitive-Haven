import type {
    AdoptionStatus,
    AnimalGender,
    AnimalSize,
    AnimalStatus,
    UserRole,
} from '@/types';

export const animalStatusLabels: Record<AnimalStatus, string> = {
    available: 'Available',
    reserved: 'Reserved',
    adopted: 'Adopted',
    foster: 'Foster',
};

export const adoptionStatusLabels: Record<AdoptionStatus, string> = {
    pending: 'Pending',
    approved: 'Approved',
    rejected: 'Rejected',
    cancelled: 'Cancelled',
};

export const genderLabels: Record<AnimalGender, string> = {
    male: 'Male',
    female: 'Female',
};

export const sizeLabels: Record<AnimalSize, string> = {
    small: 'Small',
    medium: 'Medium',
    large: 'Large',
};

export const roleLabels: Record<UserRole, string> = {
    admin: 'Admin',
    staff: 'Staff',
    adopter: 'Adopter',
};

export const accountStatusLabels: Record<'active' | 'pending', string> = {
    active: 'Active',
    pending: 'Pending',
};

export function formatAge(months: number | null): string {
    if (months === null) return 'Age unknown';
    if (months < 12) return `${months} mos`;

    const years = Math.floor(months / 12);
    const rest = months % 12;

    return rest > 0
        ? `${years} yrs ${rest} mos`
        : `${years} ${years === 1 ? 'yr' : 'yrs'}`;
}

export function formatAgeLong(months: number | null): string {
    if (months === null) return 'Age unknown';
    if (months < 12)
        return `${months} ${months === 1 ? 'Month' : 'Months'} Old`;

    const years = Math.floor(months / 12);

    return `${years} ${years === 1 ? 'Year' : 'Years'} Old`;
}

export function formatDate(value: string | null | undefined): string {
    if (!value) return '';

    return new Date(value).toLocaleDateString('en-US', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    });
}

export function shortReference(id: string): string {
    return `#APP-${id.replace(/-/g, '').slice(0, 8).toUpperCase()}`;
}

export function initials(name: string): string {
    return name
        .split(/\s+/)
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase() ?? '')
        .join('');
}

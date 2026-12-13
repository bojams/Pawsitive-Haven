import type { User } from './auth';

export type UserRole = 'admin' | 'staff' | 'adopter';

export type AnimalStatus = 'available' | 'reserved' | 'adopted' | 'foster';

export type AnimalGender = 'male' | 'female';

export type AnimalSize = 'small' | 'medium' | 'large';

export type AdoptionStatus = 'pending' | 'approved' | 'rejected' | 'cancelled';

export type AnimalPhoto = {
    id: string;
    animal_id: string;
    photo_url: string;
};

export type AnimalMedicalNote = {
    id: string;
    animal_id: string;
    note_date: string;
    note: string;
};

export type Animal = {
    id: string;
    name: string;
    registry_code: string | null;
    species: string;
    breed: string | null;
    gender: AnimalGender;
    age_months: number | null;
    size: AnimalSize | null;
    weight_kg: number | string | null;
    description: string | null;
    health_status: string | null;
    vaccinated: boolean;
    sterilized: boolean;
    microchipped: boolean;
    status: AnimalStatus;
    shelter_location: string | null;
    views: number;
    likes: number;
    created_by: string;
    created_at: string;
    updated_at: string;
    photos?: AnimalPhoto[];
    medical_notes?: AnimalMedicalNote[];
    photo_url?: string | null;
    pending_applications_count?: number;
    creator?: Pick<User, 'id' | 'name'>;
};

export type AdoptionApplication = {
    id: string;
    animal_id: string;
    applicant_id: string;
    reason: string | null;
    living_condition: string | null;
    experience: string | null;
    contact_phone: string | null;
    status: AdoptionStatus;
    reviewed_by: string | null;
    review_notes: string | null;
    created_at: string;
    updated_at: string;
    animal?: Animal;
    applicant?: User;
    reviewer?: Pick<User, 'id' | 'name'> | null;
};

export type Paginated<T> = {
    data: T[];
    links: { url: string | null; label: string; active: boolean }[];
    current_page: number;
    last_page: number;
    from: number | null;
    to: number | null;
    total: number;
};

export type SelectOption = {
    value: string;
    label: string;
};

export type DashboardStats = {
    total_animals: number;
    available_animals: number;
    adopted_animals: number;
    pending_applications: number;
    adoptions_this_month: number;
    adoptions_last_month: number;
};

export type DashboardAnalytics = {
    monthly_adoptions: { month: string; count: number }[];
    species_breakdown: { species: string; count: number }[];
    status_breakdown: { status: AnimalStatus; label: string; count: number }[];
    approval_rate: number;
    reviewed_total: number;
};

import type { AdoptionStatus } from '@/types';

export function adoptionStatusTone(
    status: AdoptionStatus,
): 'amber' | 'mint' | 'rose' | 'neutral' {
    return status === 'pending'
        ? 'amber'
        : status === 'approved'
          ? 'mint'
          : status === 'rejected'
            ? 'rose'
            : 'neutral';
}

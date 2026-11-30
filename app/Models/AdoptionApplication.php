<?php

namespace App\Models;

use App\Enums\AdoptionStatus;
use Database\Factories\AdoptionApplicationFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property AdoptionStatus $status
 * @property string $animal_id
 * @property string $applicant_id
 * @property string|null $reviewed_by
 */
class AdoptionApplication extends Model
{
    /** @use HasFactory<AdoptionApplicationFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        'animal_id',
        'applicant_id',
        'reason',
        'living_condition',
        'experience',
        'contact_phone',
        'status',
        'reviewed_by',
        'review_notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => AdoptionStatus::class,
        ];
    }

    /** @return BelongsTo<Animal, $this> */
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }

    /** @return BelongsTo<User, $this> */
    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'applicant_id');
    }

    /** @return BelongsTo<User, $this> */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === AdoptionStatus::Pending;
    }

    public function isApproved(): bool
    {
        return $this->status === AdoptionStatus::Approved;
    }

    public function isRejected(): bool
    {
        return $this->status === AdoptionStatus::Rejected;
    }
}

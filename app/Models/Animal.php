<?php

namespace App\Models;

use App\Enums\AnimalGender;
use App\Enums\AnimalSize;
use App\Enums\AnimalStatus;
use Database\Factories\AnimalFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Animal extends Model
{
    /** @use HasFactory<AnimalFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'species',
        'breed',
        'gender',
        'age_months',
        'size',
        'description',
        'health_status',
        'vaccinated',
        'sterilized',
        'status',
        'shelter_location',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'gender' => AnimalGender::class,
            'size' => AnimalSize::class,
            'status' => AnimalStatus::class,
            'vaccinated' => 'boolean',
            'sterilized' => 'boolean',
            'age_months' => 'integer',
            'views' => 'integer',
            'likes' => 'integer',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** @return HasMany<AnimalPhoto, $this> */
    public function photos(): HasMany
    {
        return $this->hasMany(AnimalPhoto::class);
    }

    /** @return HasMany<AnimalMedicalNote, $this> */
    public function medicalNotes(): HasMany
    {
        return $this->hasMany(AnimalMedicalNote::class)->orderByDesc('note_date');
    }

    /** @return HasMany<AdoptionApplication, $this> */
    public function adoptionApplications(): HasMany
    {
        return $this->hasMany(AdoptionApplication::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === AnimalStatus::Available;
    }

    public function getPrimaryPhotoUrlAttribute(): ?string
    {
        return $this->photos->first()?->photo_url;
    }
}

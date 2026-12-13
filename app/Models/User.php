<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property string $id
 * @property UserRole|null $role
 * @property string $account_status
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property string|null $theme
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
// role dan account_status sengaja tidak masuk fillable: hanya admin yang boleh
// mengubahnya, lewat forceFill di Admin\UserController.
#[Fillable(['name', 'email', 'password', 'phone', 'address', 'theme'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasUuids, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
            'role' => UserRole::class,
        ];
    }

    public function isStaff(): bool
    {
        return $this->role?->isStaff() ?? false;
    }

    /** @return HasMany<AdoptionApplication, $this> */
    public function adoptionApplications(): HasMany
    {
        return $this->hasMany(AdoptionApplication::class, 'applicant_id');
    }

    /** @return HasMany<Animal, $this> */
    public function createdAnimals(): HasMany
    {
        return $this->hasMany(Animal::class, 'created_by');
    }

    /** @return BelongsToMany<Animal, $this> */
    public function favoriteAnimals(): BelongsToMany
    {
        return $this->belongsToMany(Animal::class, 'animal_favorites', 'user_id', 'animal_id');
    }
}

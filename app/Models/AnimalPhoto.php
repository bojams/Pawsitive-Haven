<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $animal_id
 */
class AnimalPhoto extends Model
{
    use HasUuids;

    public $timestamps = false;

    protected $fillable = ['animal_id', 'photo_url', 'photo_data', 'mime_type'];

    /** @var array<int, string> */
    protected $hidden = ['photo_data'];

    /** @return BelongsTo<Animal, $this> */
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }
}

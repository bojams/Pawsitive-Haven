<?php

namespace App\Models;

use Database\Factories\AnimalMedicalNoteFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $animal_id
 */
class AnimalMedicalNote extends Model
{
    /** @use HasFactory<AnimalMedicalNoteFactory> */
    use HasFactory, HasUuids;

    public $timestamps = false;

    protected $fillable = ['animal_id', 'note_date', 'note'];

    protected function casts(): array
    {
        return [
            'note_date' => 'date:Y-m-d',
        ];
    }

    /** @return BelongsTo<Animal, $this> */
    public function animal(): BelongsTo
    {
        return $this->belongsTo(Animal::class);
    }
}

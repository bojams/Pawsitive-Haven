<?php

namespace App\Models;

use Database\Factories\AnimalMedicalNoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnimalMedicalNote extends Model
{
    /** @use HasFactory<AnimalMedicalNoteFactory> */
    use HasFactory;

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

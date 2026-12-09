<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Option extends Model
{
    protected $fillable = [
        'section_id',
        'nom',
        'description',
        'statut',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    // Matières enseignées dans cette option
    public function matieres(): BelongsToMany
    {
        return $this->belongsToMany(Matiere::class, 'matiere_option')
            ->withTimestamps();
    }
}

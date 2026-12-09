<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Niveau extends Model
{
    protected $fillable = [
        'nom',
        'ordre',
        'description',
        'statut',
    ];

    public function classes(): HasMany
    {
        return $this->hasMany(Classe::class);
    }

    // Matières enseignées dans ce niveau
    public function matieres(): BelongsToMany
    {
        return $this->belongsToMany(Matiere::class, 'matiere_niveau')
            ->withTimestamps();
    }
}

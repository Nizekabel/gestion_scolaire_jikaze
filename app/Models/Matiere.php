<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matiere extends Model
{
    protected $fillable = [
        'code',
        'nom',
        'description',
        'conversion_sur_dix',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'conversion_sur_dix' => 'boolean',
            'statut' => 'boolean',
        ];
    }

    // Niveaux auxquels cette matière est enseignée
    public function niveaux(): BelongsToMany
    {
        return $this->belongsToMany(Niveau::class, 'matiere_niveau')
            ->withTimestamps();
    }

    // Options auxquelles cette matière est enseignée
    public function options(): BelongsToMany
    {
        return $this->belongsToMany(Option::class, 'matiere_option')
            ->withTimestamps();
    }

    // Une matière peut avoir plusieurs évaluations.
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function affectationsEnseignants(): HasMany
    {
        return $this->hasMany(AffectationEnseignant::class);
    }
}

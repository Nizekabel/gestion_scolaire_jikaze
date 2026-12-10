<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classe extends Model
{
    protected $fillable = [
        'niveau_id',
        'option_id',
        'nom',
        'description',
        'statut',
    ];

    public function niveau(): BelongsTo
    {
        return $this->belongsTo(Niveau::class);
    }

    public function option(): BelongsTo
    {
        return $this->belongsTo(Option::class);
    }

    // Une classe peut avoir plusieurs inscriptions au fil des années.
    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }

    // Une classe peut avoir plusieurs évaluations.
    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class);
    }

    public function affectationsEnseignants(): HasMany
    {
        return $this->hasMany(AffectationEnseignant::class);
    }
}

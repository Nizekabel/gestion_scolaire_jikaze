<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inscription extends Model
{
    protected $fillable = [
        'eleve_id',
        'classe_id',
        'annee_scolaire_id',
        'date_inscription',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_inscription' => 'date',
        ];
    }

    // Un élève est concerné par cette inscription
    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    // Une inscription concerne une classe
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    // Une inscription appartient à une année scolaire
    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    // Une inscription peut avoir plusieurs paiements
    public function paiements(): HasMany
    {
        return $this->hasMany(PaiementFraisScolaire::class);
    }

    // Une inscription peut avoir plusieurs notes
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }
}

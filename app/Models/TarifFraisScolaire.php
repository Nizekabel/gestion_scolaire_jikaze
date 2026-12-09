<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TarifFraisScolaire extends Model
{
    protected $table = 'tarif_frais_scolaires';

    protected $fillable = [
        'type_frais_scolaire_id',
        'niveau_id',
        'annee_scolaire_id',
        'montant',
        'devise',
        'periodicite',
        'reference_officielle',
        'date_reference',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'montant' => 'decimal:2',
            'date_reference' => 'date',
            'statut' => 'boolean',
        ];
    }

    // Un tarif appartient à un type de frais
    public function typeFraisScolaire(): BelongsTo
    {
        return $this->belongsTo(TypeFraisScolaire::class);
    }

    // Un tarif concerne un degré (niveau)
    public function niveau(): BelongsTo
    {
        return $this->belongsTo(Niveau::class);
    }

    // Un tarif concerne une année scolaire
    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    // Un tarif peut être concerné par plusieurs paiements
    public function paiements(): HasMany
    {
        return $this->hasMany(PaiementFraisScolaire::class);
    }
}

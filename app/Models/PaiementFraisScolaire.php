<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaiementFraisScolaire extends Model
{
    protected $table = 'paiement_frais_scolaires';

    protected $fillable = [
        'inscription_id',
        'tarif_frais_scolaire_id',
        'numero_recu',
        'date_paiement',
        'montant_paye',
        'devise',
        'mode_paiement',
        'reference_transaction',
        'observation',
    ];

    protected function casts(): array
    {
        return [
            'date_paiement' => 'date',
            'montant_paye' => 'decimal:2',
        ];
    }

    // Le paiement appartient à une inscription annuelle
    public function inscription(): BelongsTo
    {
        return $this->belongsTo(Inscription::class);
    }

    // Le paiement concerne un tarif scolaire
    public function tarifFraisScolaire(): BelongsTo
    {
        return $this->belongsTo(TarifFraisScolaire::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnneeScolaire extends Model
{
    protected $fillable = [
        'nom',
        'date_debut',
        'date_fin',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'statut' => 'boolean',
        ];
    }

    // Une année scolaire peut avoir plusieurs inscriptions.
    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }

    // Une année scolaire comporte plusieurs périodes.
    public function periodes(): HasMany
    {
        return $this->hasMany(PeriodeScolaire::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeFraisScolaire extends Model
{
    protected $table = 'type_frais_scolaires';

    protected $fillable = [
        'nom',
        'description',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'statut' => 'boolean',
        ];
    }

    // Un type de frais peut être utilisé dans plusieurs tarifs scolaires
    public function tarifs(): HasMany
    {
        return $this->hasMany(TarifFraisScolaire::class);
    }
}

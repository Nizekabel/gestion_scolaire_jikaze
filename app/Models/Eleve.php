<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Eleve extends Model
{
    protected $fillable = [
        'nom',
        'postnom',
        'prenom',
        'date_naissance',
        'lieu_naissance',
        'sexe',
        'adresse',
        'telephone',
        'nom_pere',
        'nom_mere',
        'telephone_parent',
        'classe_id',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'statut' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Eleve $eleve) {
            if (empty($eleve->matricule)) {
                $annee = now()->year;

                $dernierEleve = static::whereYear('created_at', $annee)
                    ->orderByDesc('id')
                    ->first();

                $numero = $dernierEleve
                    ? ((int) substr($dernierEleve->matricule, -4)) + 1
                    : 1;

                $eleve->matricule = 'JIK-'.$annee.'-'
                    .str_pad($numero, 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    // Un élève peut avoir plusieurs inscriptions au fil des années.
    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class);
    }

    // Historique des changements de classe.
    public function changementsClasses(): HasMany
    {
        return $this->hasMany(ChangementClasse::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}

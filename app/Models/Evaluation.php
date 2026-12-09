<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluation extends Model
{
    protected $fillable = [
        'periode_scolaire_id',
        'classe_id',
        'matiere_id',
        'titre',
        'type',
        'date_evaluation',
        'bareme',
        'coefficient',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            'date_evaluation' => 'date',
            'bareme' => 'decimal:2',
            'coefficient' => 'decimal:2',
            'statut' => 'boolean',
        ];
    }

    public function periodeScolaire(): BelongsTo
    {
        return $this->belongsTo(PeriodeScolaire::class);
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }
}

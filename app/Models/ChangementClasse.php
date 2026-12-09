<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChangementClasse extends Model
{
    protected $table = 'changements_classes';

    protected $fillable = [
        'eleve_id',
        'annee_scolaire_id',
        'ancienne_classe_id',
        'nouvelle_classe_id',
        'date_changement',
        'motif',
        'user_id',
    ];

    protected $casts = [
        'date_changement' => 'date',
    ];

    // Élève concerné par le changement
    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }

    // Année scolaire concernée
    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    // Ancienne classe
    public function ancienneClasse()
    {
        return $this->belongsTo(Classe::class, 'ancienne_classe_id');
    }

    // Nouvelle classe
    public function nouvelleClasse()
    {
        return $this->belongsTo(Classe::class, 'nouvelle_classe_id');
    }

    // Utilisateur ayant effectué le changement
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
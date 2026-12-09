<?php

namespace App\Http\Controllers;

use App\Models\Inscription;

class CertificatInscriptionController extends Controller
{
    // Afficher le certificat d'inscription d'un élève
    public function show(Inscription $inscription)
    {
        $inscription->load([
            'eleve',
            'classe.niveau',
            'classe.option',
            'anneeScolaire',
        ]);

        // Un certificat ne peut être délivré que pour une inscription active.
        if ($inscription->statut !== 'active') {
            abort(404, 'Cette inscription ne permet pas de délivrer un certificat.');
        }

        return view('certificats_inscriptions.show', compact('inscription'));
    }
}

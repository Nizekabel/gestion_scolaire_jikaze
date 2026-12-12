@extends('layouts.app')

@section('title')
Enregistrer un paiement - Institut JIKAZE
@endsection

@push('page-styles')
    <link href="{{ asset('css/accounting.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-2 accounting-page">
    <div class="accounting-page-header">
        <p class="text-uppercase small fw-bold text-primary mb-1">Finances</p>
        <h1 class="h2 mb-0">Enregistrer un paiement des frais scolaires</h1>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="card accounting-panel accounting-form-card" action="{{ route('paiements_frais_scolaires.store') }}" method="POST">
        @csrf
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-12 col-lg-6">
                    <label class="form-label fw-semibold" for="inscription_id">Élève et inscription</label>
                    <select class="form-select" name="inscription_id" id="inscription_id" required>
                        <option value="">Sélectionner un élève</option>
                        @foreach ($inscriptions as $inscription)
                            <option value="{{ $inscription->id }}" @selected(old('inscription_id') == $inscription->id)>
                                {{ $inscription->eleve->matricule }} —
                                {{ trim($inscription->eleve->nom.' '.$inscription->eleve->postnom.' '.$inscription->eleve->prenom) }}
                                — {{ $inscription->classe->niveau->nom }} {{ $inscription->classe->nom }}
                                — {{ $inscription->anneeScolaire->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-lg-6">
                    <label class="form-label fw-semibold" for="tarif_frais_scolaire_id">Type de frais / Tarif</label>
                    <select class="form-select" name="tarif_frais_scolaire_id" id="tarif_frais_scolaire_id" required>
                        <option value="">Sélectionner un tarif</option>
                        @foreach ($tarifs as $tarif)
                            <option value="{{ $tarif->id }}" @selected(old('tarif_frais_scolaire_id') == $tarif->id)>
                                {{ $tarif->typeFraisScolaire->nom }} — {{ $tarif->niveau->nom }} —
                                {{ $tarif->anneeScolaire->nom }} — {{ number_format($tarif->montant, 2, ',', ' ') }} {{ $tarif->devise }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="date_paiement">Date du paiement</label>
                    <input class="form-control" type="date" name="date_paiement" id="date_paiement"
                        value="{{ old('date_paiement', date('Y-m-d')) }}" max="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="montant_paye">Montant payé</label>
                    <input class="form-control" type="number" name="montant_paye" id="montant_paye"
                        min="0.01" step="0.01" value="{{ old('montant_paye') }}" required>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold" for="mode_paiement">Mode de paiement</label>
                    <select class="form-select" name="mode_paiement" id="mode_paiement" required>
                        <option value="">Sélectionner</option>
                        <option value="especes" @selected(old('mode_paiement') == 'especes')>Espèces</option>
                        <option value="banque" @selected(old('mode_paiement') == 'banque')>Banque</option>
                        <option value="mobile_money" @selected(old('mode_paiement') == 'mobile_money')>Mobile Money</option>
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold" for="reference_transaction">Référence de transaction (facultatif)</label>
                    <input class="form-control" type="text" name="reference_transaction" id="reference_transaction"
                        value="{{ old('reference_transaction') }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label fw-semibold" for="observation">Observation (facultatif)</label>
                    <textarea class="form-control" name="observation" id="observation" rows="3">{{ old('observation') }}</textarea>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2 mt-4 accounting-actions">
                <button class="btn btn-primary" type="submit">Enregistrer le paiement</button>
                <a class="btn btn-outline-secondary" href="{{ route('paiements_frais_scolaires.index') }}">Retour à la liste</a>
            </div>
        </div>
    </form>
</div>
@endsection

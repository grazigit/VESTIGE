@extends('layouts.app')
@section('title', 'Effectuer un paiement')
@section('page-title', 'Nouveau paiement')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center gap-2 mb-1">
        <a href="{{ route('paiements.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h1 class="mb-0">Effectuer un paiement</h1>
    </div>
    <p>Réglez votre consultation en toute sécurité</p>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="vc-card">
            <div class="card-header"><i class="bi bi-credit-card text-primary me-2"></i>Détails du paiement</div>
            <div class="card-body">
                <form method="POST" action="{{ route('paiements.store') }}">
                    @csrf

                    @if($rendezVous)
                    <input type="hidden" name="rendez_vous_id" value="{{ $rendezVous->id }}">
                    <div class="p-3 rounded-3 mb-4" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-calendar-check text-success"></i>
                            <span class="fw-semibold text-success">Rendez-vous associé</span>
                        </div>
                        <div class="row g-2" style="font-size:13px;">
                            <div class="col-sm-6">
                                <span class="text-muted">Médecin :</span>
                                <strong> Dr. {{ $rendezVous->medecin->name }}</strong>
                            </div>
                            <div class="col-sm-6">
                                <span class="text-muted">Date :</span>
                                <strong> {{ $rendezVous->date_heure->format('d/m/Y à H:i') }}</strong>
                            </div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Montant (XAF)</label>
                        <input type="number" name="montant" class="form-control" value="{{ $rendezVous->tarif }}" readonly>
                    </div>
                    @else
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Montant (XAF) <span class="text-danger">*</span></label>
                        <input type="number" name="montant" class="form-control @error('montant') is-invalid @enderror"
                               value="{{ old('montant') }}" min="0" step="100" required placeholder="Ex: 15000">
                        @error('montant')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Description</label>
                        <input type="text" name="description" class="form-control"
                               value="{{ old('description') }}" placeholder="Objet du paiement...">
                    </div>
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Méthode de paiement <span class="text-danger">*</span></label>
                        <div class="row g-3">
                            @foreach(['especes' => ['label' => 'Espèces', 'icon' => 'bi-cash-coin', 'color' => 'success'],
                                      'orange_money' => ['label' => 'Orange Money', 'icon' => 'bi-phone', 'color' => 'warning'],
                                      'mobile_money' => ['label' => 'Mobile Money', 'icon' => 'bi-phone-fill', 'color' => 'info']] as $val => $opt)
                            <div class="col-sm-4">
                                <input type="radio" class="btn-check" name="methode_paiement"
                                       id="m_{{ $val }}" value="{{ $val }}"
                                       {{ old('methode_paiement') == $val ? 'checked' : '' }} required>
                                <label class="btn btn-outline-{{ $opt['color'] }} w-100 h-100 py-3 d-flex flex-column align-items-center gap-1"
                                       for="m_{{ $val }}">
                                    <i class="bi {{ $opt['icon'] }} fs-4"></i>
                                    <span style="font-size:12px;font-weight:600;">{{ $opt['label'] }}</span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                        @error('methode_paiement')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-lock me-2"></i>Payer maintenant
                        </button>
                        <a href="{{ route('paiements.index') }}" class="btn btn-light px-4">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="vc-card">
            <div class="card-header"><i class="bi bi-shield-check text-success me-2"></i>Paiement sécurisé</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3 p-3 rounded-3" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                    <i class="bi bi-lock-fill text-success fs-4"></i>
                    <div style="font-size:13px;">
                        <div class="fw-semibold">Transactions chiffrées</div>
                        <div class="text-muted">Vos données bancaires sont protégées</div>
                    </div>
                </div>
                <ul class="list-unstyled mb-0" style="font-size:13px;">
                    <li class="d-flex align-items-center gap-2 py-2 border-bottom">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span>Paiement instantané par Mobile Money</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 py-2 border-bottom">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span>Reçu généré automatiquement</span>
                    </li>
                    <li class="d-flex align-items-center gap-2 py-2">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span>Historique consultable à tout moment</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

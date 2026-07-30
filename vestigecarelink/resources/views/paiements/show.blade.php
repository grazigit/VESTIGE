@extends('layouts.app')
@section('title', 'Reçu de paiement')
@section('page-title', 'Reçu de paiement')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center gap-2 mb-1">
        <a href="{{ route('paiements.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h1 class="mb-0">Reçu de paiement</h1>
    </div>
</div>

<div class="row g-4 justify-content-center">
    <div class="col-lg-7">
        <div class="vc-card" id="receipt">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;background:var(--vc-primary);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-heart-pulse-fill text-white"></i>
                    </div>
                    <div>
                        <div class="fw-bold" style="font-size:15px;">Vestige Carelink</div>
                        <div class="text-muted" style="font-size:11px;">Reçu de transaction</div>
                    </div>
                </div>
                @php $sc = ['reussi'=>'success','echec'=>'danger','en_attente'=>'warning']; @endphp
                <span class="badge bg-{{ $sc[$paiement->statut] ?? 'secondary' }} px-3 py-2 rounded-pill fs-6">
                    @if($paiement->statut === 'reussi') <i class="bi bi-check-circle me-1"></i> @endif
                    {{ ucfirst(str_replace('_', ' ', $paiement->statut)) }}
                </span>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    @if($paiement->statut === 'reussi')
                    <div style="width:64px;height:64px;background:#f0fdf4;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                        <i class="bi bi-check-circle-fill text-success fs-3"></i>
                    </div>
                    <div class="fs-2 fw-bold text-success">{{ number_format($paiement->montant, 0, ',', ' ') }} XAF</div>
                    <div class="text-muted small">Paiement réussi</div>
                    @elseif($paiement->statut === 'echec')
                    <div style="width:64px;height:64px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                        <i class="bi bi-x-circle-fill text-danger fs-3"></i>
                    </div>
                    <div class="fs-2 fw-bold text-danger">{{ number_format($paiement->montant, 0, ',', ' ') }} XAF</div>
                    <div class="text-muted small">Paiement échoué</div>
                    @else
                    <div class="fs-2 fw-bold text-warning">{{ number_format($paiement->montant, 0, ',', ' ') }} XAF</div>
                    <div class="text-muted small">En attente</div>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless mb-0" style="font-size:14px;">
                        <tr>
                            <td class="text-muted py-2">Référence</td>
                            <td class="fw-semibold py-2"><code>{{ $paiement->reference_transaction }}</code></td>
                        </tr>
                        <tr>
                            <td class="text-muted py-2">Date</td>
                            <td class="fw-semibold py-2">{{ $paiement->date_paiement->format('d/m/Y à H:i') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted py-2">Méthode</td>
                            <td class="fw-semibold py-2">
                                @php $labels = ['orange_money'=>'Orange Money','mobile_money'=>'Mobile Money','especes'=>'Espèces']; @endphp
                                {{ $labels[$paiement->methode_paiement] ?? $paiement->methode_paiement }}
                            </td>
                        </tr>
                        @if($paiement->description)
                        <tr>
                            <td class="text-muted py-2">Description</td>
                            <td class="fw-semibold py-2">{{ $paiement->description }}</td>
                        </tr>
                        @endif
                        @if($paiement->rendezVous)
                        <tr>
                            <td class="text-muted py-2">Rendez-vous</td>
                            <td class="fw-semibold py-2">
                                Dr. {{ $paiement->rendezVous->medecin->name }}
                                — {{ $paiement->rendezVous->date_heure->format('d/m/Y') }}
                            </td>
                        </tr>
                        @endif
                    </table>
                </div>

                <div class="border-top pt-3 mt-2 d-flex gap-2">
                    <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-printer me-1"></i>Imprimer
                    </button>
                    <a href="{{ route('paiements.history') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-clock-history me-1"></i>Historique
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

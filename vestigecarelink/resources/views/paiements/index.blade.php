@extends('layouts.app')
@section('title', 'Paiements')
@section('page-title', 'Paiements')

@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1>Paiements</h1>
        <p>Suivi de vos transactions médicales</p>
    </div>
    <a href="{{ route('paiements.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-2"></i>Nouveau paiement
    </a>
</div>

<div class="vc-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-receipt text-primary me-2"></i>Transactions</span>
        <a href="{{ route('paiements.history') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-clock-history me-1"></i>Historique complet
        </a>
    </div>
    <div class="card-body p-0">
        @if($paiements->count() > 0)
        <div class="table-responsive">
            <table class="vc-table">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Date</th>
                        <th>Méthode</th>
                        <th>Montant</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paiements as $paiement)
                    <tr>
                        <td>
                            <code class="text-primary" style="font-size:12px;">{{ $paiement->reference_transaction }}</code>
                        </td>
                        <td>
                            <div>{{ $paiement->date_paiement->format('d/m/Y') }}</div>
                            <div class="text-muted small">{{ $paiement->date_paiement->format('H:i') }}</div>
                        </td>
                        <td>
                            @php
                                $methodeIcons = ['orange_money' => 'bi-phone', 'mobile_money' => 'bi-phone-fill', 'especes' => 'bi-cash'];
                                $methodeLabels = ['orange_money' => 'Orange Money', 'mobile_money' => 'Mobile Money', 'especes' => 'Espèces'];
                            @endphp
                            <i class="bi {{ $methodeIcons[$paiement->methode_paiement] ?? 'bi-credit-card' }} me-1"></i>
                            {{ $methodeLabels[$paiement->methode_paiement] ?? $paiement->methode_paiement }}
                        </td>
                        <td>
                            <span class="fw-semibold {{ $paiement->statut === 'reussi' ? 'text-success' : '' }}">
                                {{ number_format($paiement->montant, 0, ',', ' ') }} XAF
                            </span>
                        </td>
                        <td>
                            @php $sc = ['reussi'=>'success','echec'=>'danger','en_attente'=>'warning']; @endphp
                            <span class="badge bg-{{ $sc[$paiement->statut] ?? 'secondary' }}-subtle
                                         text-{{ $sc[$paiement->statut] ?? 'secondary' }}
                                         border border-{{ $sc[$paiement->statut] ?? 'secondary' }}-subtle px-2 py-1 rounded-pill">
                                {{ ucfirst(str_replace('_', ' ', $paiement->statut)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('paiements.show', $paiement) }}" class="btn btn-light btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $paiements->links() }}</div>
        @else
        <div class="text-center py-5">
            <div style="width:72px;height:72px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="bi bi-receipt text-muted fs-3"></i>
            </div>
            <h6 class="fw-semibold">Aucun paiement</h6>
            <p class="text-muted small">Aucune transaction enregistrée pour l'instant.</p>
        </div>
        @endif
    </div>
</div>
@endsection

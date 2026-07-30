@extends('layouts.app')
@section('title', 'Historique des paiements')
@section('page-title', 'Historique des paiements')

@section('content')
<div class="page-header">
    <h1>Historique des paiements</h1>
    <p>Toutes vos transactions depuis le début</p>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value text-success">{{ number_format($totalPaiements, 0, ',', ' ') }}</div>
                    <div class="stat-label">Total payé (XAF)</div>
                </div>
                <div class="stat-icon" style="background:#f0fdf4;color:#16a34a;">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $nombrePaiements }}</div>
                    <div class="stat-label">Paiements réussis</div>
                </div>
                <div class="stat-icon" style="background:#f0f9ff;color:var(--vc-primary);">
                    <i class="bi bi-check-circle"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $paiements->count() }}</div>
                    <div class="stat-label">Total transactions</div>
                </div>
                <div class="stat-icon" style="background:#faf5ff;color:#7c3aed;">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="vc-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history text-primary me-2"></i>Toutes les transactions</span>
        <a href="{{ route('paiements.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus me-1"></i>Nouveau paiement
        </a>
    </div>
    <div class="card-body p-0">
        @if($paiements->count() > 0)
        @php
            $grouped = $paiements->groupBy(fn($p) => $p->date_paiement->format('F Y'));
        @endphp
        @foreach($grouped as $mois => $items)
        <div class="px-4 py-2" style="background:#f8fafc;border-bottom:1px solid var(--vc-border);">
            <span class="text-muted fw-semibold" style="font-size:12px;text-transform:uppercase;letter-spacing:.5px;">
                {{ $mois }}
            </span>
        </div>
        @foreach($items as $paiement)
        <div class="d-flex align-items-center px-4 py-3 border-bottom hover-bg"
             style="transition:background .1s;"
             onmouseover="this.style.background='#f8fafc'" onmouseout="this.style.background=''">
            <div class="me-3">
                @php
                    $methodeColors = ['especes'=>'success','orange_money'=>'warning','mobile_money'=>'info'];
                    $methodeIcons = ['especes'=>'bi-cash','orange_money'=>'bi-phone','mobile_money'=>'bi-phone-fill'];
                    $mc = $methodeColors[$paiement->methode_paiement] ?? 'secondary';
                    $mi = $methodeIcons[$paiement->methode_paiement] ?? 'bi-credit-card';
                @endphp
                <div style="width:40px;height:40px;background:var(--bs-{{ $mc }}-bg-subtle, #f8f9fa);border-radius:10px;
                            display:flex;align-items:center;justify-content:center;">
                    <i class="bi {{ $mi }} text-{{ $mc }}"></i>
                </div>
            </div>
            <div class="flex-grow-1">
                <div class="fw-semibold" style="font-size:14px;">
                    @php $labels = ['orange_money'=>'Orange Money','mobile_money'=>'Mobile Money','especes'=>'Espèces']; @endphp
                    {{ $labels[$paiement->methode_paiement] ?? $paiement->methode_paiement }}
                    @if($paiement->description)
                        — <span class="text-muted fw-normal">{{ $paiement->description }}</span>
                    @endif
                </div>
                <div class="text-muted" style="font-size:12px;">
                    {{ $paiement->date_paiement->format('d/m/Y à H:i') }}
                    · <code>{{ $paiement->reference_transaction }}</code>
                </div>
            </div>
            <div class="me-3 text-end">
                @php $sc = ['reussi'=>'success','echec'=>'danger','en_attente'=>'warning']; @endphp
                <div class="fw-semibold {{ $paiement->statut === 'reussi' ? 'text-success' : ($paiement->statut === 'echec' ? 'text-danger' : 'text-warning') }}">
                    {{ number_format($paiement->montant, 0, ',', ' ') }} XAF
                </div>
                <span class="badge bg-{{ $sc[$paiement->statut] ?? 'secondary' }}-subtle
                             text-{{ $sc[$paiement->statut] ?? 'secondary' }}
                             border border-{{ $sc[$paiement->statut] ?? 'secondary' }}-subtle px-2 rounded-pill"
                      style="font-size:11px;">
                    {{ ucfirst(str_replace('_', ' ', $paiement->statut)) }}
                </span>
            </div>
            <a href="{{ route('paiements.show', $paiement) }}" class="btn btn-light btn-sm ms-2">
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        @endforeach
        @endforeach
        @else
        <div class="text-center py-5">
            <div style="width:72px;height:72px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="bi bi-receipt text-muted fs-3"></i>
            </div>
            <h6 class="fw-semibold">Aucun historique</h6>
            <p class="text-muted small">Vos transactions apparaîtront ici.</p>
        </div>
        @endif
    </div>
</div>
@endsection

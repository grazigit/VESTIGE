@extends('layouts.app')
@section('title', 'Dashboard Patient')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1>Bonjour, {{ explode(' ', $patient->user->name)[0] }} !</h1>
        <p>N° Patient : {{ $patient->numero_patient }} — Voici un aperçu de votre santé</p>
    </div>
    <a href="{{ route('rendez-vous.create') }}" class="btn btn-primary">
        <i class="bi bi-calendar-plus me-2"></i>Nouveau RDV
    </a>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $stats['prochains_rdv'] }}</div>
                    <div class="stat-label">Prochains rendez-vous</div>
                </div>
                <div class="stat-icon" style="background:#e0f2fe;color:var(--vc-primary);">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $stats['consultations_total'] }}</div>
                    <div class="stat-label">Consultations totales</div>
                </div>
                <div class="stat-icon" style="background:#f0fdf4;color:#16a34a;">
                    <i class="bi bi-clipboard-pulse"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value" style="font-size:18px;">{{ number_format($stats['paiements_total'], 0, ',', ' ') }}</div>
                    <div class="stat-label">Total payé (XAF)</div>
                </div>
                <div class="stat-icon" style="background:#faf5ff;color:#7c3aed;">
                    <i class="bi bi-receipt"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="vc-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-check text-primary me-2"></i>Prochains rendez-vous</span>
                <a href="{{ route('rendez-vous.index') }}" class="btn btn-outline-primary btn-sm">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @if($prochainsRdv->count() > 0)
                @foreach($prochainsRdv as $rdv)
                <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div style="width:44px;height:44px;background:var(--vc-primary-light);border-radius:10px;
                                display:flex;flex-direction:column;align-items:center;justify-content:center;flex-shrink:0;">
                        <div style="font-size:16px;font-weight:700;color:var(--vc-primary);line-height:1;">{{ $rdv->date_heure->format('d') }}</div>
                        <div style="font-size:10px;color:var(--vc-text-muted);text-transform:uppercase;">{{ $rdv->date_heure->format('M') }}</div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold" style="font-size:14px;">Dr. {{ $rdv->medecin->name }}</div>
                        <div class="text-muted small">{{ $rdv->date_heure->format('H:i') }} — {{ Str::limit($rdv->motif, 40) }}</div>
                    </div>
                    @php $colors = ['programme'=>'warning','confirme'=>'success','annule'=>'danger','termine'=>'secondary']; @endphp
                    <span class="badge bg-{{ $colors[$rdv->statut] ?? 'secondary' }}-subtle text-{{ $colors[$rdv->statut] ?? 'secondary' }} border border-{{ $colors[$rdv->statut] ?? 'secondary' }}-subtle px-2 rounded-pill" style="font-size:11px;">
                        {{ ucfirst($rdv->statut) }}
                    </span>
                </div>
                @endforeach
                @else
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x text-muted fs-2 d-block mb-2"></i>
                    <p class="text-muted small mb-3">Aucun rendez-vous programmé</p>
                    <a href="{{ route('rendez-vous.create') }}" class="btn btn-primary btn-sm">Prendre un RDV</a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="vc-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clipboard-pulse text-success me-2"></i>Dernières consultations</span>
                <a href="{{ route('dossiers.index') }}" class="btn btn-outline-success btn-sm">Dossier médical</a>
            </div>
            <div class="card-body p-0">
                @if($dernieresConsultations->count() > 0)
                @foreach($dernieresConsultations as $c)
                <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div style="width:36px;height:36px;background:#f0fdf4;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-clipboard text-success"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold" style="font-size:14px;">Dr. {{ $c->medecin->name }}</div>
                        <div class="text-muted small">{{ $c->date_consultation->format('d/m/Y') }} — {{ Str::limit($c->motif_consultation, 40) }}</div>
                    </div>
                    @if($c->diagnostic)
                    <i class="bi bi-check-circle-fill text-success"></i>
                    @else
                    <i class="bi bi-clock text-warning"></i>
                    @endif
                </div>
                @endforeach
                @else
                <div class="text-center py-5">
                    <i class="bi bi-clipboard-x text-muted fs-2 d-block mb-2"></i>
                    <p class="text-muted small">Aucune consultation enregistrée</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="vc-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-person-badge text-info me-2"></i>Mes informations</span>
                <a href="{{ route('profil.edit') }}" class="btn btn-light btn-sm"><i class="bi bi-pencil me-1"></i>Modifier</a>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach([
                        ['label' => 'Nom complet', 'value' => $patient->user->name],
                        ['label' => 'Email', 'value' => $patient->user->email],
                        ['label' => 'Téléphone', 'value' => $patient->user->phone ?? '—'],
                        ['label' => 'Âge', 'value' => ($patient->age ? $patient->age . ' ans' : '—')],
                        ['label' => 'Groupe sanguin', 'value' => $patient->groupe_sanguin ?? '—'],
                        ['label' => 'IMC', 'value' => $patient->imc ? $patient->imc . ' kg/m²' : '—'],
                    ] as $info)
                    <div class="col-md-4 col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">{{ $info['label'] }}</div>
                            <div class="fw-semibold">{{ $info['value'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @if($patient->antecedents_medicaux || $patient->allergies)
                <div class="row g-3 mt-1">
                    @if($patient->allergies)
                    <div class="col-md-6">
                        <div class="p-3 rounded-3" style="background:#fef2f2;border:1px solid #fecaca;">
                            <div class="text-danger small fw-semibold mb-1">Allergies connues</div>
                            <div style="font-size:13px;">{{ $patient->allergies }}</div>
                        </div>
                    </div>
                    @endif
                    @if($patient->antecedents_medicaux)
                    <div class="col-md-6">
                        <div class="p-3 rounded-3" style="background:#fffbeb;border:1px solid #fde68a;">
                            <div class="text-warning small fw-semibold mb-1">Antécédents médicaux</div>
                            <div style="font-size:13px;">{{ $patient->antecedents_medicaux }}</div>
                        </div>
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

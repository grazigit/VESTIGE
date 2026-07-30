@extends('layouts.app')
@section('title', 'Dashboard Médecin')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1>Bonjour, Dr. {{ explode(' ', auth()->user()->name)[0] }} !</h1>
        <p>Voici un aperçu de votre activité du jour</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nouvelleConsultationModal">
        <i class="bi bi-plus-circle me-2"></i>Nouvelle consultation
    </button>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $stats['rdv_aujourdhui'] }}</div>
                    <div class="stat-label">RDV aujourd'hui</div>
                </div>
                <div class="stat-icon" style="background:#e0f2fe;color:var(--vc-primary);">
                    <i class="bi bi-calendar-day"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $stats['patients_total'] }}</div>
                    <div class="stat-label">Patients suivis</div>
                </div>
                <div class="stat-icon" style="background:#f0fdf4;color:#16a34a;">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value">{{ $stats['consultations_mois'] }}</div>
                    <div class="stat-label">Consultations ce mois</div>
                </div>
                <div class="stat-icon" style="background:#f5f3ff;color:#7c3aed;">
                    <i class="bi bi-clipboard-pulse"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Rendez-vous du jour -->
    <div class="col-lg-8">
        <div class="vc-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-day text-primary me-2"></i>Rendez-vous d'aujourd'hui</span>
                <a href="{{ route('rendez-vous.index') }}" class="btn btn-outline-primary btn-sm">Voir tout</a>
            </div>
            <div class="card-body p-0">
                @if($rdvAujourdhui->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="font-size:14px;">
                        <thead style="background:#f8fafc;">
                            <tr>
                                <th class="px-4 py-3 fw-semibold text-muted border-0" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Heure</th>
                                <th class="py-3 fw-semibold text-muted border-0" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Patient</th>
                                <th class="py-3 fw-semibold text-muted border-0" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Motif</th>
                                <th class="py-3 fw-semibold text-muted border-0" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Statut</th>
                                <th class="py-3 border-0"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rdvAujourdhui as $rdv)
                            <tr>
                                <td class="px-4 py-3">
                                    <div style="width:44px;height:44px;background:var(--vc-primary-light);border-radius:10px;
                                                display:flex;flex-direction:column;align-items:center;justify-content:center;">
                                        <div style="font-size:15px;font-weight:700;color:var(--vc-primary);line-height:1;">{{ $rdv->date_heure->format('H') }}</div>
                                        <div style="font-size:10px;color:var(--vc-text-muted);">{{ $rdv->date_heure->format('i') }}</div>
                                    </div>
                                </td>
                                <td class="py-3">
                                    <div class="fw-semibold">{{ $rdv->patient->user->name }}</div>
                                    <div class="text-muted small">{{ $rdv->patient->numero_patient }}</div>
                                </td>
                                <td class="py-3">
                                    <span class="text-muted">{{ Str::limit($rdv->motif, 35) }}</span>
                                </td>
                                <td class="py-3">
                                    @php $colors = ['programme'=>'warning','confirme'=>'success','annule'=>'danger','termine'=>'secondary']; @endphp
                                    <span class="badge bg-{{ $colors[$rdv->statut] ?? 'secondary' }}-subtle text-{{ $colors[$rdv->statut] ?? 'secondary' }} border border-{{ $colors[$rdv->statut] ?? 'secondary' }}-subtle rounded-pill px-2" style="font-size:11px;">
                                        {{ ucfirst($rdv->statut) }}
                                    </span>
                                </td>
                                <td class="py-3 pe-4">
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('rendez-vous.show', $rdv) }}" class="btn btn-outline-primary btn-sm px-2">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($rdv->statut == 'programme')
                                        <a href="{{ route('rendez-vous.edit', $rdv) }}" class="btn btn-outline-success btn-sm px-2">
                                            <i class="bi bi-check-lg"></i>
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="bi bi-calendar-x text-muted fs-1 d-block mb-3"></i>
                    <p class="text-muted mb-3">Aucun rendez-vous aujourd'hui</p>
                    <a href="{{ route('rendez-vous.index') }}" class="btn btn-outline-primary btn-sm">Voir le planning</a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Patients récents -->
    <div class="col-lg-4">
        <div class="vc-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-people text-success me-2"></i>Patients récents</span>
            </div>
            <div class="card-body p-0">
                @if($patientsRecents->count() > 0)
                @foreach($patientsRecents as $patient)
                <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div style="width:38px;height:38px;background:#f0fdf4;border-radius:50%;
                                display:flex;align-items:center;justify-content:center;
                                font-size:15px;font-weight:700;color:#16a34a;flex-shrink:0;">
                        {{ strtoupper(substr($patient->user->name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold" style="font-size:14px;">{{ $patient->user->name }}</div>
                        <div class="text-muted small">
                            {{ $patient->numero_patient }}
                            @if($patient->user->date_naissance)
                             · {{ $patient->age ?? '?' }} ans
                            @endif
                        </div>
                    </div>
                    <a href="#" class="btn btn-outline-success btn-sm px-2 flex-shrink-0">
                        <i class="bi bi-folder-heart"></i>
                    </a>
                </div>
                @endforeach
                @else
                <div class="text-center py-5">
                    <i class="bi bi-people text-muted fs-2 d-block mb-2"></i>
                    <p class="text-muted small">Aucun patient récent</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="col-12">
        <div class="vc-card">
            <div class="card-header">
                <i class="bi bi-lightning text-warning me-2"></i>Actions rapides
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @php
                    $actions = [
                        ['icon'=>'bi-plus-circle','color'=>'#0284c7','bg'=>'#e0f2fe','label'=>'Nouvelle consultation','type'=>'modal','target'=>'nouvelleConsultationModal'],
                        ['icon'=>'bi-calendar-check','color'=>'#16a34a','bg'=>'#f0fdf4','label'=>'Voir tous les RDV','type'=>'route','target'=>'rendez-vous.index'],
                        ['icon'=>'bi-stethoscope','color'=>'#7c3aed','bg'=>'#f5f3ff','label'=>'Analyse symptômes IA','type'=>'route','target'=>'ai.symptoms'],
                        ['icon'=>'bi-file-medical','color'=>'#d97706','bg'=>'#fffbeb','label'=>"Résumé d'ordonnance IA",'type'=>'route','target'=>'ai.ordonnance'],
                    ];
                    @endphp
                    @foreach($actions as $a)
                    <div class="col-md-3 col-sm-6">
                        @if($a['type'] === 'route')
                        <a href="{{ route($a['target']) }}"
                           class="d-flex align-items-center gap-3 p-3 rounded-3 text-decoration-none"
                           style="background:{{ $a['bg'] }};">
                        @else
                        <button type="button" data-bs-toggle="modal" data-bs-target="#{{ $a['target'] }}"
                                class="d-flex align-items-center gap-3 p-3 rounded-3 border-0 w-100 text-start"
                                style="background:{{ $a['bg'] }};cursor:pointer;">
                        @endif
                            <div style="width:38px;height:38px;background:#fff;border-radius:10px;
                                        display:flex;align-items:center;justify-content:center;
                                        color:{{ $a['color'] }};font-size:18px;flex-shrink:0;">
                                <i class="bi {{ $a['icon'] }}"></i>
                            </div>
                            <span class="fw-semibold" style="color:{{ $a['color'] }};font-size:14px;">{{ $a['label'] }}</span>
                        @if($a['type'] === 'route')
                        </a>
                        @else
                        </button>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nouvelle Consultation -->
<div class="modal fade" id="nouvelleConsultationModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
            <div class="modal-header" style="border-bottom:1px solid var(--vc-border);padding:20px 24px;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;background:var(--vc-primary-light);border-radius:10px;
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-clipboard-plus" style="color:var(--vc-primary);font-size:18px;"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">Nouvelle consultation</h5>
                        <div class="text-muted small">Fonctionnalité en cours de développement</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="p-4 rounded-3 text-center" style="background:#f8fafc;border:1px dashed var(--vc-border);">
                    <i class="bi bi-tools fs-2 text-muted d-block mb-3"></i>
                    <p class="text-muted mb-3">Cette fonctionnalité permettra de :</p>
                    <ul class="list-unstyled text-start d-inline-block">
                        @foreach(['Sélectionner un patient','Enregistrer les symptômes et examens','Établir un diagnostic','Prescrire des médicaments'] as $item)
                        <li class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-check-circle text-success"></i>
                            <span style="font-size:14px;">{{ $item }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--vc-border);padding:16px 24px;">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
@endsection

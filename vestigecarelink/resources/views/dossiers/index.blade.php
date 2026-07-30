@extends('layouts.app')
@section('title', 'Dossier médical')
@section('page-title', 'Dossier médical')

@section('content')
<div class="page-header">
    <h1>Mon dossier médical</h1>
    <p>Consultez l'historique de vos consultations et traitements</p>
</div>

@if(isset($aiSummary) && $aiSummary)
<div class="vc-card mb-4" style="border-left:4px solid var(--vc-primary);">
    <div class="card-body">
        <div class="d-flex align-items-center gap-2 mb-2">
            <div style="width:32px;height:32px;background:var(--vc-primary-light);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-robot text-primary"></i>
            </div>
            <span class="fw-semibold">Résumé IA de votre dossier</span>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1" style="font-size:10px;">Powered by Groq</span>
        </div>
        <p class="text-muted mb-0" style="font-size:14px;line-height:1.7;">{{ $aiSummary }}</p>
    </div>
</div>
@endif

@if($consultations->count() > 0)
<div class="mb-3 d-flex justify-content-between align-items-center">
    <span class="text-muted small">{{ $consultations->count() }} consultation(s) au total</span>
    @if(!isset($aiSummary) && $consultations->count() > 0)
    <form method="POST" action="{{ route('dossiers.index') }}">
        @csrf
        <button type="submit" name="generate_summary" value="1" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-robot me-1"></i>Générer un résumé IA
        </button>
    </form>
    @endif
</div>

<div class="d-flex flex-column gap-3">
    @foreach($consultations as $consultation)
    <div class="vc-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <div style="width:40px;height:40px;background:var(--vc-primary-light);border-radius:10px;
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-clipboard-pulse text-primary"></i>
                </div>
                <div>
                    <div class="fw-semibold">Dr. {{ $consultation->medecin->name }}</div>
                    <div class="text-muted small">{{ $consultation->date_consultation->format('d/m/Y à H:i') }}</div>
                </div>
            </div>
            @if($consultation->diagnostic)
            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill">
                <i class="bi bi-check-circle me-1"></i>Diagnostic établi
            </span>
            @else
            <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1 rounded-pill">
                En cours
            </span>
            @endif
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <div class="text-muted small fw-semibold mb-1">MOTIF</div>
                        <div>{{ $consultation->motif_consultation }}</div>
                    </div>
                    @if($consultation->symptomes)
                    <div class="mb-3">
                        <div class="text-muted small fw-semibold mb-1">SYMPTÔMES</div>
                        <div>{{ $consultation->symptomes }}</div>
                    </div>
                    @endif
                    @if($consultation->diagnostic)
                    <div class="mb-3">
                        <div class="text-muted small fw-semibold mb-1">DIAGNOSTIC</div>
                        <div class="fw-semibold">{{ $consultation->diagnostic }}</div>
                    </div>
                    @endif
                </div>
                <div class="col-md-6">
                    @if($consultation->tension || $consultation->temperature || $consultation->frequence_cardiaque || $consultation->poids)
                    <div class="mb-3">
                        <div class="text-muted small fw-semibold mb-2">PARAMÈTRES VITAUX</div>
                        <div class="row g-2">
                            @if($consultation->tension_systolique && $consultation->tension_diastolique)
                            <div class="col-6">
                                <div class="p-2 rounded-2 text-center" style="background:#f8fafc;border:1px solid var(--vc-border);">
                                    <div class="fw-bold" style="font-size:15px;">{{ $consultation->tension_systolique }}/{{ $consultation->tension_diastolique }}</div>
                                    <div class="text-muted" style="font-size:10px;">mmHg</div>
                                </div>
                            </div>
                            @endif
                            @if($consultation->temperature)
                            <div class="col-6">
                                <div class="p-2 rounded-2 text-center" style="background:#f8fafc;border:1px solid var(--vc-border);">
                                    <div class="fw-bold" style="font-size:15px;">{{ $consultation->temperature }}°C</div>
                                    <div class="text-muted" style="font-size:10px;">Température</div>
                                </div>
                            </div>
                            @endif
                            @if($consultation->frequence_cardiaque)
                            <div class="col-6">
                                <div class="p-2 rounded-2 text-center" style="background:#f8fafc;border:1px solid var(--vc-border);">
                                    <div class="fw-bold" style="font-size:15px;">{{ $consultation->frequence_cardiaque }}</div>
                                    <div class="text-muted" style="font-size:10px;">bpm</div>
                                </div>
                            </div>
                            @endif
                            @if($consultation->poids)
                            <div class="col-6">
                                <div class="p-2 rounded-2 text-center" style="background:#f8fafc;border:1px solid var(--vc-border);">
                                    <div class="fw-bold" style="font-size:15px;">{{ $consultation->poids }} kg</div>
                                    <div class="text-muted" style="font-size:10px;">Poids</div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @endif
                    @if($consultation->recommandations)
                    <div>
                        <div class="text-muted small fw-semibold mb-1">RECOMMANDATIONS</div>
                        <div class="p-2 rounded-2" style="background:#f0fdf4;border:1px solid #bbf7d0;font-size:13px;">
                            {{ $consultation->recommandations }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            @if($consultation->ordonnances && $consultation->ordonnances->count() > 0)
            <div class="border-top mt-3 pt-3">
                <div class="text-muted small fw-semibold mb-2">ORDONNANCES</div>
                @foreach($consultation->ordonnances as $ordonnance)
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-prescription2 text-primary"></i>
                    <span style="font-size:13px;">{{ $ordonnance->numero_ordonnance }}</span>
                    <span class="text-muted small">— {{ $ordonnance->date_ordonnance->format('d/m/Y') }}</span>
                    @if($ordonnance->isExpired())
                    <span class="badge bg-danger-subtle text-danger" style="font-size:10px;">Expirée</span>
                    @endif
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
    @endforeach
</div>
@else
<div class="vc-card">
    <div class="card-body text-center py-5">
        <div style="width:72px;height:72px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <i class="bi bi-clipboard-x text-muted fs-3"></i>
        </div>
        <h6 class="fw-semibold">Dossier vide</h6>
        <p class="text-muted small">Aucune consultation enregistrée pour l'instant.<br>Vos consultations apparaîtront ici après votre premier rendez-vous.</p>
        <a href="{{ route('rendez-vous.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-calendar-plus me-1"></i>Prendre un rendez-vous
        </a>
    </div>
</div>
@endif
@endsection

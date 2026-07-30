@extends('layouts.app')
@section('title', 'Détail du rendez-vous')
@section('page-title', 'Rendez-vous')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center gap-2 mb-1">
        <a href="{{ route('rendez-vous.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h1 class="mb-0">Détail du rendez-vous</h1>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="vc-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event text-primary me-2"></i>Informations</span>
                @php $colors = ['programme'=>'warning','confirme'=>'success','annule'=>'danger','termine'=>'secondary']; @endphp
                <span class="badge bg-{{ $colors[$rendezVous->statut] ?? 'secondary' }} px-3 py-2 rounded-pill fs-6">
                    {{ ucfirst($rendezVous->statut) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Date</div>
                            <div class="fw-semibold">{{ $rendezVous->date_heure->format('d/m/Y') }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Heure</div>
                            <div class="fw-semibold">{{ $rendezVous->date_heure->format('H:i') }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Médecin</div>
                            <div class="fw-semibold">Dr. {{ $rendezVous->medecin->name }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Patient</div>
                            <div class="fw-semibold">{{ $rendezVous->patient->user->name }}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Motif</div>
                            <div>{{ $rendezVous->motif }}</div>
                        </div>
                    </div>
                    @if($rendezVous->notes)
                    <div class="col-12">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Notes</div>
                            <div>{{ $rendezVous->notes }}</div>
                        </div>
                    </div>
                    @endif
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Tarif</div>
                            <div class="fw-semibold text-success">{{ number_format($rendezVous->tarif, 0, ',', ' ') }} XAF</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="vc-card">
            <div class="card-header"><i class="bi bi-gear text-secondary me-2"></i>Actions</div>
            <div class="card-body d-flex flex-column gap-2">
                @if($rendezVous->statut === 'programme' || $rendezVous->statut === 'confirme')
                <a href="{{ route('rendez-vous.edit', $rendezVous) }}" class="btn btn-outline-primary w-100">
                    <i class="bi bi-pencil me-2"></i>Modifier le statut
                </a>
                @endif
                @if($rendezVous->statut === 'confirme' && auth()->user()->isPatient())
                <a href="{{ route('paiements.create', ['rendez_vous_id' => $rendezVous->id]) }}"
                   class="btn btn-success w-100">
                    <i class="bi bi-credit-card me-2"></i>Payer ({{ number_format($rendezVous->tarif, 0, ',', ' ') }} XAF)
                </a>
                @endif
                @if($rendezVous->statut !== 'annule' && $rendezVous->statut !== 'termine')
                <form method="POST" action="{{ route('rendez-vous.destroy', $rendezVous) }}"
                      onsubmit="return confirm('Annuler ce rendez-vous ?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger w-100">
                        <i class="bi bi-x-circle me-2"></i>Annuler le rendez-vous
                    </button>
                </form>
                @endif
                <a href="{{ route('rendez-vous.index') }}" class="btn btn-light w-100">
                    <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

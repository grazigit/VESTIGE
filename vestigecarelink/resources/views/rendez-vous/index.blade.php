@extends('layouts.app')
@section('title', 'Rendez-vous')
@section('page-title', 'Rendez-vous')

@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1>Rendez-vous</h1>
        <p>Gérez vos rendez-vous médicaux</p>
    </div>
    @if(auth()->user()->isPatient())
    <a href="{{ route('rendez-vous.create') }}" class="btn btn-primary">
        <i class="bi bi-calendar-plus me-2"></i>Nouveau RDV
    </a>
    @endif
</div>

<div class="vc-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-calendar-check text-primary me-2"></i>Liste des rendez-vous</span>
        <span class="badge bg-primary rounded-pill">{{ $rendezVous->total() }}</span>
    </div>
    <div class="card-body p-0">
        @if($rendezVous->count() > 0)
        <div class="table-responsive">
            <table class="vc-table">
                <thead>
                    <tr>
                        <th>Date & Heure</th>
                        @if(!auth()->user()->isPatient())<th>Patient</th>@endif
                        @if(!auth()->user()->isMedecin())<th>Médecin</th>@endif
                        <th>Motif</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rendezVous as $rdv)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $rdv->date_heure->format('d/m/Y') }}</div>
                            <div class="text-muted small">{{ $rdv->date_heure->format('H:i') }}</div>
                        </td>
                        @if(!auth()->user()->isPatient())
                        <td>{{ $rdv->patient->user->name ?? '—' }}</td>
                        @endif
                        @if(!auth()->user()->isMedecin())
                        <td>Dr. {{ $rdv->medecin->name ?? '—' }}</td>
                        @endif
                        <td>
                            <span class="text-truncate d-block" style="max-width:180px;" title="{{ $rdv->motif }}">
                                {{ $rdv->motif }}
                            </span>
                        </td>
                        <td>
                            @php
                                $colors = ['programme'=>'warning','confirme'=>'success','annule'=>'danger','termine'=>'secondary'];
                                $color = $colors[$rdv->statut] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $color }}-subtle text-{{ $color }} border border-{{ $color }}-subtle px-2 py-1 rounded-pill">
                                {{ ucfirst($rdv->statut) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('rendez-vous.show', $rdv) }}" class="btn btn-light btn-sm" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                @if($rdv->statut === 'programme' || $rdv->statut === 'confirme')
                                <a href="{{ route('rendez-vous.edit', $rdv) }}" class="btn btn-light btn-sm" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endif
                                @if($rdv->statut !== 'annule' && $rdv->statut !== 'termine')
                                <form method="POST" action="{{ route('rendez-vous.destroy', $rdv) }}" class="d-inline"
                                      onsubmit="return confirm('Annuler ce rendez-vous ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-light btn-sm text-danger" title="Annuler">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4">{{ $rendezVous->links() }}</div>
        @else
        <div class="text-center py-5">
            <div style="width:72px;height:72px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <i class="bi bi-calendar-x text-muted fs-3"></i>
            </div>
            <h6 class="fw-semibold">Aucun rendez-vous</h6>
            <p class="text-muted small">Vous n'avez pas encore de rendez-vous enregistré.</p>
            @if(auth()->user()->isPatient())
            <a href="{{ route('rendez-vous.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-calendar-plus me-1"></i>Prendre un RDV
            </a>
            @endif
        </div>
        @endif
    </div>
</div>
@endsection

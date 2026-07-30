@extends('layouts.app')
@section('title', 'Modifier le rendez-vous')
@section('page-title', 'Modifier le rendez-vous')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center gap-2 mb-1">
        <a href="{{ route('rendez-vous.show', $rendezVous) }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h1 class="mb-0">Modifier le rendez-vous</h1>
    </div>
    <p>Mettre à jour le statut ou les notes du rendez-vous</p>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="vc-card">
            <div class="card-header"><i class="bi bi-pencil-square text-primary me-2"></i>Modification</div>
            <div class="card-body">
                <form method="POST" action="{{ route('rendez-vous.update', $rendezVous) }}">
                    @csrf @method('PUT')

                    <div class="p-3 rounded-3 mb-4" style="background:#f8fafc;border:1px solid var(--vc-border);">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="text-muted small">Patient</div>
                                <div class="fw-semibold">{{ $rendezVous->patient->user->name }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-muted small">Médecin</div>
                                <div class="fw-semibold">Dr. {{ $rendezVous->medecin->name }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-muted small">Date & Heure</div>
                                <div class="fw-semibold">{{ $rendezVous->date_heure->format('d/m/Y à H:i') }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="text-muted small">Motif</div>
                                <div class="fw-semibold">{{ Str::limit($rendezVous->motif, 50) }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                        <select name="statut" class="form-select @error('statut') is-invalid @enderror" required>
                            @foreach(['programme' => 'Programmé', 'confirme' => 'Confirmé', 'annule' => 'Annulé', 'termine' => 'Terminé'] as $val => $label)
                                <option value="{{ $val }}" {{ old('statut', $rendezVous->statut) == $val ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('statut')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Notes</label>
                        <textarea name="notes" rows="4"
                                  class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="Notes internes sur ce rendez-vous...">{{ old('notes', $rendezVous->notes) }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-2"></i>Enregistrer
                        </button>
                        <a href="{{ route('rendez-vous.show', $rendezVous) }}" class="btn btn-light px-4">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

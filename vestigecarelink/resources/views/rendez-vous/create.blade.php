@extends('layouts.app')
@section('title', 'Prendre un rendez-vous')
@section('page-title', 'Nouveau rendez-vous')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center gap-2 mb-1">
        <a href="{{ route('rendez-vous.index') }}" class="btn btn-light btn-sm">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h1 class="mb-0">Prendre un rendez-vous</h1>
    </div>
    <p>Choisissez un médecin, un créneau et décrivez votre motif</p>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="vc-card">
            <div class="card-header"><i class="bi bi-calendar-plus text-primary me-2"></i>Informations du rendez-vous</div>
            <div class="card-body">
                <form method="POST" action="{{ route('rendez-vous.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Médecin <span class="text-danger">*</span></label>
                        <select name="medecin_id" class="form-select @error('medecin_id') is-invalid @enderror" required>
                            <option value="">— Sélectionner un médecin —</option>
                            @foreach($medecins as $medecin)
                                <option value="{{ $medecin->id }}" {{ old('medecin_id') == $medecin->id ? 'selected' : '' }}>
                                    Dr. {{ $medecin->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('medecin_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Date et heure <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="date_heure"
                               class="form-control @error('date_heure') is-invalid @enderror"
                               value="{{ old('date_heure') }}"
                               min="{{ now()->addHour()->format('Y-m-d\TH:i') }}"
                               required>
                        @error('date_heure')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Consultations disponibles du lundi au vendredi, 8h–17h.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Motif de la consultation <span class="text-danger">*</span></label>
                        <textarea name="motif" rows="4"
                                  class="form-control @error('motif') is-invalid @enderror"
                                  placeholder="Décrivez brièvement la raison de votre consultation..."
                                  required>{{ old('motif') }}</textarea>
                        @error('motif')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-2"></i>Confirmer le rendez-vous
                        </button>
                        <a href="{{ route('rendez-vous.index') }}" class="btn btn-light px-4">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="vc-card mb-4">
            <div class="card-header"><i class="bi bi-info-circle text-info me-2"></i>Informations utiles</div>
            <div class="card-body">
                <ul class="list-unstyled mb-0" style="font-size:13px;">
                    <li class="d-flex gap-2 mb-3">
                        <i class="bi bi-clock text-primary mt-1" style="flex-shrink:0;"></i>
                        <div><strong>Durée</strong><br><span class="text-muted">Chaque consultation dure environ 30 minutes.</span></div>
                    </li>
                    <li class="d-flex gap-2 mb-3">
                        <i class="bi bi-cash text-success mt-1" style="flex-shrink:0;"></i>
                        <div><strong>Tarif</strong><br><span class="text-muted">15 000 XAF par consultation standard.</span></div>
                    </li>
                    <li class="d-flex gap-2 mb-3">
                        <i class="bi bi-bell text-warning mt-1" style="flex-shrink:0;"></i>
                        <div><strong>Rappels</strong><br><span class="text-muted">Vous serez notifié 24h avant votre rendez-vous.</span></div>
                    </li>
                    <li class="d-flex gap-2">
                        <i class="bi bi-x-circle text-danger mt-1" style="flex-shrink:0;"></i>
                        <div><strong>Annulation</strong><br><span class="text-muted">Annulez au moins 2h avant l'heure prévue.</span></div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="vc-card">
            <div class="card-header"><i class="bi bi-calendar3 text-secondary me-2"></i>Créneaux disponibles</div>
            <div class="card-body">
                <p class="text-muted small mb-3">Prochains créneaux libres :</p>
                <div class="d-flex flex-wrap gap-2">
                    @foreach(array_slice($creneaux, 0, 8) as $creneau)
                    <button type="button" class="btn btn-outline-primary btn-sm creneau-btn"
                            data-datetime="{{ $creneau->format('Y-m-d\TH:i') }}">
                        {{ $creneau->format('d/m H:i') }}
                    </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.querySelectorAll('.creneau-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelector('input[name="date_heure"]').value = btn.dataset.datetime;
        document.querySelectorAll('.creneau-btn').forEach(b => b.classList.remove('active', 'btn-primary'));
        document.querySelectorAll('.creneau-btn').forEach(b => b.classList.add('btn-outline-primary'));
        btn.classList.remove('btn-outline-primary');
        btn.classList.add('btn-primary', 'active');
    });
});
</script>
@endsection

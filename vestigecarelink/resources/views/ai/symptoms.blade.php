@extends('layouts.app')
@section('title', 'Analyse de symptômes IA')
@section('page-title', 'Outils IA')

@section('styles')
<style>
    .ai-result { white-space: pre-wrap; line-height: 1.8; font-size: 14px; }
    .typing-dots span { display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: var(--vc-primary); margin: 0 2px; animation: bounce .9s infinite; }
    .typing-dots span:nth-child(2) { animation-delay: .15s; }
    .typing-dots span:nth-child(3) { animation-delay: .3s; }
    @keyframes bounce { 0%,60%,100% { transform: translateY(0); } 30% { transform: translateY(-6px); } }
</style>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1>Analyse de symptômes</h1>
        <p>Assistant IA de diagnostic différentiel — réservé aux médecins</p>
    </div>
    <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background:#f0fdf4;border:1px solid #bbf7d0;">
        <div style="width:8px;height:8px;border-radius:50%;background:{{ app(\App\Services\GroqService::class)->isAvailable() ? '#16a34a' : '#d97706' }};"></div>
        <span class="small fw-semibold" style="color:{{ app(\App\Services\GroqService::class)->isAvailable() ? '#16a34a' : '#d97706' }};">
            IA {{ app(\App\Services\GroqService::class)->isAvailable() ? 'active' : 'hors ligne (mode fallback)' }}
        </span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="vc-card">
            <div class="card-header">
                <i class="bi bi-stethoscope text-primary me-2"></i>Saisie des symptômes
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('ai.symptoms.analyze') }}" id="symptomsForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Symptômes du patient <span class="text-danger">*</span></label>
                        <textarea name="symptoms" rows="6" required
                                  class="form-control @error('symptoms') is-invalid @enderror"
                                  placeholder="Ex : Fièvre à 38,8°C depuis 3 jours, céphalées frontales, myalgies, légère toux sèche, pas de rhinorrhée..."
                                  >{{ old('symptoms', $symptoms ?? '') }}</textarea>
                        @error('symptoms')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Décrivez les symptômes avec précision : durée, intensité, localisation, facteurs aggravants.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Contexte patient (optionnel)</label>
                        <textarea name="patient_context" rows="3"
                                  class="form-control"
                                  placeholder="Ex : Homme, 45 ans, diabétique, terrain tropical, pas de vaccination récente..."
                                  >{{ old('patient_context', $patientContext ?? '') }}</textarea>
                        <div class="form-text">Antécédents, terrain, contexte épidémiologique.</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2" id="submitBtn">
                        <i class="bi bi-robot me-2"></i>Analyser avec l'IA
                    </button>
                </form>
            </div>
        </div>

        <!-- Info -->
        <div class="vc-card mt-4">
            <div class="card-body">
                <div class="d-flex gap-3">
                    <div style="width:36px;height:36px;background:#fef9c3;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-exclamation-triangle text-warning"></i>
                    </div>
                    <div>
                        <div class="fw-semibold small mb-1">Usage professionnel uniquement</div>
                        <p class="text-muted small mb-0">Cet outil est un aide à la décision clinique. Le diagnostic final reste de la responsabilité exclusive du médecin. Les suggestions IA ne remplacent pas l'examen clinique.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        @if(isset($result))
        <div class="vc-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clipboard2-pulse text-success me-2"></i>Diagnostics différentiels suggérés</span>
                <span class="badge" style="background:var(--vc-primary-light);color:var(--vc-primary);font-size:11px;">Groq LLaMA 3</span>
            </div>
            <div class="card-body">
                <div class="p-3 rounded-3 ai-result" style="background:#f8fafc;border:1px solid var(--vc-border);">{{ $result }}</div>

                <div class="mt-3 pt-3 border-top d-flex gap-2">
                    <a href="{{ route('ai.symptoms') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Nouvelle analyse
                    </a>
                    <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-printer me-1"></i>Imprimer
                    </button>
                    <a href="{{ route('rendez-vous.create') }}" class="btn btn-primary btn-sm ms-auto">
                        <i class="bi bi-calendar-plus me-1"></i>Créer un RDV
                    </a>
                </div>
            </div>
        </div>
        @else
        <div class="vc-card h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-5" style="min-height:300px;">
                <div style="width:72px;height:72px;background:var(--vc-primary-light);border-radius:20px;
                            display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                    <i class="bi bi-robot" style="color:var(--vc-primary);font-size:32px;"></i>
                </div>
                <h5 class="fw-bold mb-2">Prêt à analyser</h5>
                <p class="text-muted" style="max-width:320px;font-size:14px;">
                    Saisissez les symptômes du patient dans le formulaire. L'IA proposera des diagnostics différentiels avec les arguments cliniques et les examens complémentaires recommandés.
                </p>
                <div class="d-flex gap-4 mt-3">
                    @foreach(['Diagnostics différentiels','Arguments cliniques','Examens complémentaires'] as $feat)
                    <div class="text-center">
                        <i class="bi bi-check-circle-fill text-success d-block mb-1"></i>
                        <span class="text-muted" style="font-size:11px;">{{ $feat }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<script>
document.getElementById('symptomsForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="typing-dots"><span></span><span></span><span></span></span> Analyse en cours...';
});
</script>
@endsection

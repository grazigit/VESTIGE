@extends('layouts.app')
@section('title', "Résumé d'ordonnance IA")
@section('page-title', 'Outils IA')

@section('styles')
<style>
    .ai-result { white-space: pre-wrap; line-height: 1.8; font-size: 14px; }
</style>
@endsection

@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1>Résumé d'ordonnance</h1>
        <p>L'IA explique l'ordonnance en langage clair pour le patient</p>
    </div>
    <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background:#f0fdf4;border:1px solid #bbf7d0;">
        <div style="width:8px;height:8px;border-radius:50%;background:{{ app(\App\Services\GroqService::class)->isAvailable() ? '#16a34a' : '#d97706' }};"></div>
        <span class="small fw-semibold" style="color:{{ app(\App\Services\GroqService::class)->isAvailable() ? '#16a34a' : '#d97706' }};">
            IA {{ app(\App\Services\GroqService::class)->isAvailable() ? 'active' : 'hors ligne' }}
        </span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="vc-card">
            <div class="card-header">
                <i class="bi bi-file-medical text-primary me-2"></i>Contenu de l'ordonnance
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('ai.ordonnance.summarize') }}" id="ordForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nom du patient (optionnel)</label>
                        <input type="text" name="patient_name" class="form-control"
                               value="{{ old('patient_name', $patientName ?? '') }}"
                               placeholder="Ex : Jean Dupont">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Texte de l'ordonnance <span class="text-danger">*</span></label>
                        <textarea name="ordonnance" rows="8" required
                                  class="form-control @error('ordonnance') is-invalid @enderror"
                                  placeholder="Ex :&#10;- Amoxicilline 500mg — 1 gélule 3x/jour pendant 7 jours&#10;- Paracétamol 1g — 1 comprimé toutes les 8h si douleur&#10;- Ibuprofène 400mg — 1 comprimé 2x/jour après les repas"
                                  >{{ old('ordonnance', $ordonnance ?? '') }}</textarea>
                        @error('ordonnance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2" id="submitBtn">
                        <i class="bi bi-robot me-2"></i>Expliquer l'ordonnance
                    </button>
                </form>
            </div>
        </div>

        <div class="vc-card mt-4">
            <div class="card-body">
                <div class="d-flex gap-3">
                    <div style="width:36px;height:36px;background:#e0f2fe;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-info-circle" style="color:var(--vc-primary);"></i>
                    </div>
                    <div>
                        <div class="fw-semibold small mb-1">Comment ça marche</div>
                        <p class="text-muted small mb-0">L'IA analyse chaque médicament et rédige une explication accessible que le patient peut comprendre, avec les instructions de prise et les mises en garde importantes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        @if(isset($result))
        <div class="vc-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-translate text-success me-2"></i>
                    Explication pour {{ $patientName ?: 'le patient' }}
                </span>
                <span class="badge" style="background:var(--vc-primary-light);color:var(--vc-primary);font-size:11px;">Groq LLaMA 3</span>
            </div>
            <div class="card-body">
                <div class="p-3 rounded-3 ai-result" style="background:#f0fdf4;border:1px solid #bbf7d0;">{{ $result }}</div>

                <div class="mt-3 pt-3 border-top d-flex gap-2">
                    <a href="{{ route('ai.ordonnance') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Nouvelle explication
                    </a>
                    <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-printer me-1"></i>Imprimer
                    </button>
                </div>
            </div>
        </div>
        @else
        <div class="vc-card h-100">
            <div class="card-body d-flex flex-column align-items-center justify-content-center text-center py-5" style="min-height:300px;">
                <div style="width:72px;height:72px;background:#f0fdf4;border-radius:20px;
                            display:flex;align-items:center;justify-content:center;margin-bottom:20px;">
                    <i class="bi bi-file-medical" style="color:#16a34a;font-size:32px;"></i>
                </div>
                <h5 class="fw-bold mb-2">Explication en langage clair</h5>
                <p class="text-muted" style="max-width:320px;font-size:14px;">
                    Collez le texte d'une ordonnance et l'IA la reformulera en explications simples pour que le patient comprenne bien son traitement.
                </p>
                <div class="d-flex gap-4 mt-3">
                    @foreach(['Utilité du médicament','Instructions de prise','Effets secondaires','Précautions'] as $feat)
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
document.getElementById('ordForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Traitement en cours...';
});
</script>
@endsection

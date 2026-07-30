@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1>Vue d'ensemble</h1>
        <p>Supervision globale de Vestige Carelink</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#rapportModal">
        <i class="bi bi-file-earmark-bar-graph me-2"></i>Générer rapport
    </button>
</div>

<!-- Stats principales -->
<div class="row g-4 mb-4">
    @foreach([
        ['val' => $stats['total_patients'],  'label' => 'Patients',       'icon' => 'bi-people',           'color' => 'var(--vc-primary)', 'bg' => '#e0f2fe'],
        ['val' => $stats['total_medecins'],  'label' => 'Médecins',       'icon' => 'bi-person-badge',     'color' => '#16a34a',           'bg' => '#f0fdf4'],
        ['val' => $stats['rdv_aujourdhui'],  'label' => "RDV aujourd'hui",'icon' => 'bi-calendar-day',     'color' => '#d97706',           'bg' => '#fffbeb'],
        ['val' => number_format($stats['revenus_mois'], 0, ',', ' ') . ' XAF', 'label' => 'Revenus ce mois', 'icon' => 'bi-currency-exchange', 'color' => '#7c3aed', 'bg' => '#f5f3ff'],
    ] as $s)
    <div class="col-lg-3 col-sm-6">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="stat-value" style="font-size:{{ strlen((string)$s['val']) > 8 ? '18px' : '28px' }};">{{ $s['val'] }}</div>
                    <div class="stat-label">{{ $s['label'] }}</div>
                </div>
                <div class="stat-icon" style="background:{{ $s['bg'] }};color:{{ $s['color'] }};">
                    <i class="bi {{ $s['icon'] }}"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4">
    <!-- Activité récente -->
    <div class="col-lg-8">
        <div class="vc-card h-100">
            <div class="card-header">
                <i class="bi bi-activity text-primary me-2"></i>Activité des 7 derniers jours
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    @foreach([
                        ['val' => $activiteRecente['nouveaux_patients'],  'label' => 'Nouveaux patients',  'color' => '#16a34a', 'bg' => '#f0fdf4', 'icon' => 'bi-person-plus'],
                        ['val' => $activiteRecente['consultations_semaine'], 'label' => 'Consultations',  'color' => 'var(--vc-primary)', 'bg' => '#e0f2fe', 'icon' => 'bi-clipboard-pulse'],
                        ['val' => number_format($activiteRecente['paiements_semaine'], 0, ',', ' '), 'label' => 'Paiements (XAF)', 'color' => '#7c3aed', 'bg' => '#f5f3ff', 'icon' => 'bi-receipt'],
                    ] as $a)
                    <div class="col-md-4">
                        <div class="p-4 rounded-3 text-center" style="background:{{ $a['bg'] }};">
                            <div style="width:44px;height:44px;background:#fff;border-radius:12px;
                                        display:flex;align-items:center;justify-content:center;
                                        margin:0 auto 12px;color:{{ $a['color'] }};font-size:20px;">
                                <i class="bi {{ $a['icon'] }}"></i>
                            </div>
                            <div style="font-size:24px;font-weight:800;color:{{ $a['color'] }};">{{ $a['val'] }}</div>
                            <div class="text-muted small mt-1">{{ $a['label'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="p-4 rounded-3 text-center" style="background:#f8fafc;border:1px dashed var(--vc-border);">
                    <i class="bi bi-bar-chart-line text-muted fs-2 d-block mb-2"></i>
                    <p class="text-muted small mb-0">Graphique d'activité — intégration Chart.js à venir</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertes stock -->
    <div class="col-lg-4">
        <div class="vc-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-exclamation-triangle text-warning me-2"></i>Alertes stock</span>
                @if($stats['medicaments_stock_faible'] > 0)
                <span class="badge bg-danger rounded-pill">{{ $stats['medicaments_stock_faible'] }}</span>
                @endif
            </div>
            <div class="card-body p-0">
                @if($medicamentsStockFaible->count() > 0)
                @foreach($medicamentsStockFaible as $med)
                <div class="d-flex align-items-center gap-3 px-4 py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div style="width:36px;height:36px;background:#fef2f2;border-radius:8px;
                                display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-capsule text-danger"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold" style="font-size:14px;">{{ $med->nom }}</div>
                        <div class="text-muted small">{{ $med->forme }} {{ $med->dosage }}</div>
                    </div>
                    <span class="badge rounded-pill {{ $med->stock_actuel == 0 ? 'bg-danger' : 'bg-warning text-dark' }}" style="font-size:11px;">
                        {{ $med->stock_actuel }} restant(s)
                    </span>
                </div>
                @endforeach
                @else
                <div class="text-center py-5">
                    <i class="bi bi-check-circle text-success fs-2 d-block mb-2"></i>
                    <p class="text-muted small">Tous les stocks sont suffisants</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Derniers utilisateurs inscrits -->
    <div class="col-lg-8">
        <div class="vc-card">
            <div class="card-header">
                <i class="bi bi-person-plus text-success me-2"></i>Derniers utilisateurs inscrits
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="font-size:14px;">
                        <thead style="background:#f8fafc;">
                            <tr>
                                <th class="px-4 py-3 fw-semibold text-muted border-0" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Utilisateur</th>
                                <th class="py-3 fw-semibold text-muted border-0" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Rôle</th>
                                <th class="py-3 fw-semibold text-muted border-0" style="font-size:11px;text-transform:uppercase;letter-spacing:.5px;">Inscription</th>
                                <th class="py-3 border-0"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    <span class="small">Liste des utilisateurs à implémenter</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions admin -->
    <div class="col-lg-4">
        <div class="vc-card">
            <div class="card-header">
                <i class="bi bi-gear text-secondary me-2"></i>Administration
            </div>
            <div class="card-body p-0">
                @foreach([
                    ['icon'=>'bi-people','color'=>'var(--vc-primary)','bg'=>'#e0f2fe','label'=>'Gérer les utilisateurs'],
                    ['icon'=>'bi-capsule','color'=>'#16a34a','bg'=>'#f0fdf4','label'=>'Gérer les médicaments'],
                    ['icon'=>'bi-graph-up','color'=>'#7c3aed','bg'=>'#f5f3ff','label'=>'Rapports détaillés'],
                    ['icon'=>'bi-sliders','color'=>'#d97706','bg'=>'#fffbeb','label'=>'Paramètres système'],
                ] as $action)
                <button type="button" onclick="alert('Fonctionnalité en cours de développement')"
                        class="d-flex align-items-center gap-3 px-4 py-3 border-0 w-100 text-start border-bottom"
                        style="background:#fff;cursor:pointer;transition:background .15s;"
                        onmouseover="this.style.background='{{ $action['bg'] }}'"
                        onmouseout="this.style.background='#fff'">
                    <div style="width:36px;height:36px;background:{{ $action['bg'] }};border-radius:8px;
                                display:flex;align-items:center;justify-content:center;
                                color:{{ $action['color'] }};font-size:16px;flex-shrink:0;">
                        <i class="bi {{ $action['icon'] }}"></i>
                    </div>
                    <span class="fw-semibold" style="font-size:14px;">{{ $action['label'] }}</span>
                    <i class="bi bi-chevron-right text-muted ms-auto small"></i>
                </button>
                @endforeach
            </div>
        </div>
    </div>
</div>

<!-- Modal Rapport IA -->
<div class="modal fade" id="rapportModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:16px;border:none;box-shadow:0 20px 60px rgba(0,0,0,.15);">
            <div class="modal-header" style="border-bottom:1px solid var(--vc-border);padding:20px 24px;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:40px;height:40px;background:var(--vc-primary-light);border-radius:10px;
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-robot" style="color:var(--vc-primary);font-size:18px;"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">Rapport IA</h5>
                        <div class="text-muted small">Généré par Groq LLaMA 3</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Formulaire -->
                <div id="rapportForm">
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Période du rapport</label>
                        <input type="text" id="rapportPeriode" class="form-control"
                               value="{{ now()->translatedFormat('F Y') }}"
                               placeholder="Ex : juin 2025, premier trimestre 2025">
                        <div class="form-text">L'IA rédigera un rapport narratif basé sur les statistiques actuelles de la plateforme.</div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary" onclick="genererRapportIA()">
                            <i class="bi bi-robot me-2"></i>Générer avec l'IA
                        </button>
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    </div>
                </div>

                <!-- Résultat IA -->
                <div id="rapportResult" style="display:none;">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span class="fw-semibold small">Rapport généré avec succès</span>
                        <button class="btn btn-outline-secondary btn-sm ms-auto" onclick="resetRapport()">
                            <i class="bi bi-arrow-left me-1"></i>Nouveau rapport
                        </button>
                    </div>
                    <div id="rapportText" class="p-4 rounded-3"
                         style="background:#f8fafc;border:1px solid var(--vc-border);white-space:pre-wrap;font-size:14px;line-height:1.8;max-height:400px;overflow-y:auto;">
                    </div>
                    <div class="mt-3 d-flex gap-2">
                        <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-printer me-1"></i>Imprimer
                        </button>
                        <button onclick="copyReport()" class="btn btn-outline-secondary btn-sm" id="copyBtn">
                            <i class="bi bi-clipboard me-1"></i>Copier
                        </button>
                    </div>
                </div>

                <!-- Loading -->
                <div id="rapportLoading" style="display:none;" class="text-center py-4">
                    <div class="spinner-border text-primary mb-3" role="status"></div>
                    <div class="fw-semibold">Génération du rapport en cours...</div>
                    <div class="text-muted small mt-1">L'IA analyse les données de la plateforme</div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
function genererRapportIA() {
    const periode = document.getElementById('rapportPeriode').value;
    document.getElementById('rapportForm').style.display = 'none';
    document.getElementById('rapportLoading').style.display = 'block';
    document.getElementById('rapportResult').style.display = 'none';

    fetch('{{ route('ai.admin-report') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
        },
        body: JSON.stringify({ periode }),
    })
    .then(r => r.json())
    .then(data => {
        document.getElementById('rapportLoading').style.display = 'none';
        document.getElementById('rapportText').textContent = data.report;
        document.getElementById('rapportResult').style.display = 'block';
    })
    .catch(() => {
        document.getElementById('rapportLoading').style.display = 'none';
        document.getElementById('rapportForm').style.display = 'block';
        alert('Erreur lors de la génération du rapport. Vérifiez votre connexion et la clé API Groq.');
    });
}

function resetRapport() {
    document.getElementById('rapportResult').style.display = 'none';
    document.getElementById('rapportForm').style.display = 'block';
}

function copyReport() {
    const text = document.getElementById('rapportText').textContent;
    navigator.clipboard.writeText(text).then(() => {
        const btn = document.getElementById('copyBtn');
        btn.innerHTML = '<i class="bi bi-check me-1"></i>Copié !';
        setTimeout(() => { btn.innerHTML = '<i class="bi bi-clipboard me-1"></i>Copier'; }, 2000);
    });
}
</script>
@endsection
@endsection

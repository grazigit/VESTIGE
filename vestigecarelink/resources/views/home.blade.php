@extends('layouts.app')
@section('title', 'Accueil')

@section('styles')
<style>
    .hero { background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); min-height: 70vh; display: flex; align-items: center; }
    .hero-badge { display: inline-flex; align-items: center; gap: 6px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2); border-radius: 20px; padding: 5px 14px; font-size: 12px; color: rgba(255,255,255,.8); margin-bottom: 20px; }
    .service-card { background: #fff; border: 1px solid var(--vc-border); border-radius: 16px; padding: 28px 24px; transition: all .2s; }
    .service-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
    .service-icon { width: 52px; height: 52px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 16px; }
    .stat-item { text-align: center; padding: 24px 16px; }
    .stat-item .val { font-size: 36px; font-weight: 800; line-height: 1; }
    .feature-row { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 20px; }
    .feature-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 18px; }
</style>
@endsection

@section('content')
<!-- Hero -->
<section class="hero">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 text-white">
                <div class="hero-badge">
                    <div style="width:8px;height:8px;background:#22c55e;border-radius:50%;"></div>
                    Plateforme médicale en ligne
                </div>
                <h1 class="fw-bold mb-4" style="font-size:clamp(28px,5vw,50px);line-height:1.2;">
                    Votre santé,<br>
                    <span style="color:#38bdf8;">gérée simplement</span>
                </h1>
                <p class="mb-5" style="font-size:16px;line-height:1.7;color:rgba(255,255,255,.7);">
                    Vestige Carelink numérise l'accompagnement médical au Cameroun. Prenez rendez-vous, consultez votre dossier médical et profitez d'un assistant IA disponible 24h/24.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    @guest
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 fw-semibold">
                        <i class="bi bi-person-plus me-2"></i>Commencer gratuitement
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                        Se connecter
                    </a>
                    @else
                    <a href="{{ auth()->user()->isAdmin() ? route('dashboard.admin') : (auth()->user()->isMedecin() ? route('dashboard.medecin') : route('dashboard.patient')) }}"
                       class="btn btn-primary btn-lg px-4 fw-semibold">
                        <i class="bi bi-grid me-2"></i>Mon dashboard
                    </a>
                    @if(auth()->user()->isPatient())
                    <a href="{{ route('rendez-vous.create') }}" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-calendar-plus me-2"></i>Prendre RDV
                    </a>
                    @endif
                    @endguest
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="row g-3">
                    @foreach([
                        ['icon' => 'bi-calendar-check', 'color' => '#0284c7', 'bg' => '#e0f2fe', 'title' => 'Rendez-vous', 'text' => 'Agenda médical en ligne'],
                        ['icon' => 'bi-robot', 'color' => '#7c3aed', 'bg' => '#f5f3ff', 'title' => 'Assistant IA', 'text' => 'Powered by Groq'],
                        ['icon' => 'bi-folder-heart', 'color' => '#16a34a', 'bg' => '#f0fdf4', 'title' => 'Dossier médical', 'text' => 'Historique complet'],
                        ['icon' => 'bi-phone', 'color' => '#d97706', 'bg' => '#fffbeb', 'title' => 'Mobile Money', 'text' => 'Paiement sécurisé'],
                    ] as $item)
                    <div class="col-6">
                        <div style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:20px;">
                            <div style="width:44px;height:44px;background:{{ $item['bg'] }};border-radius:10px;
                                        display:flex;align-items:center;justify-content:center;margin-bottom:12px;">
                                <i class="bi {{ $item['icon'] }}" style="color:{{ $item['color'] }};font-size:20px;"></i>
                            </div>
                            <div class="fw-semibold text-white">{{ $item['title'] }}</div>
                            <div style="font-size:12px;color:rgba(255,255,255,.5);">{{ $item['text'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section style="background:#fff;border-bottom:1px solid var(--vc-border);">
    <div class="container">
        <div class="row">
            @foreach([
                ['val' => $stats['total_patients'] ?? 0, 'label' => 'Patients enregistrés', 'color' => 'var(--vc-primary)'],
                ['val' => $stats['total_medecins'] ?? 0, 'label' => 'Médecins disponibles', 'color' => '#16a34a'],
                ['val' => $stats['medicaments_disponibles'] ?? 0, 'label' => 'Médicaments au catalogue', 'color' => '#7c3aed'],
            ] as $stat)
            <div class="col-4 border-end last-border-0">
                <div class="stat-item">
                    <div class="val" style="color:{{ $stat['color'] }};">{{ $stat['val'] }}</div>
                    <div class="text-muted mt-1" style="font-size:13px;">{{ $stat['label'] }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Services -->
<section class="py-5" style="background:#f8fafc;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-2">Nos services</h2>
            <p class="text-muted">Tout ce dont vous avez besoin pour gérer votre santé</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['icon'=>'bi-calendar-check','color'=>'var(--vc-primary)','bg'=>'var(--vc-primary-light)','title'=>'Rendez-vous en ligne','text'=>'Planifiez vos consultations avec nos médecins en quelques clics, choisissez votre créneau et recevez une confirmation immédiate.','route'=>'rendez-vous.create','cta'=>'Prendre RDV','auth'=>true],
                ['icon'=>'bi-robot','color'=>'#7c3aed','bg'=>'#f5f3ff','title'=>'Assistant IA médical','text'=>'Notre chatbot alimenté par Groq AI répond à vos questions médicales 24h/24, vous oriente et vous conseille en français.','route'=>'chatbot.index','cta'=>'Consulter l\'IA','auth'=>false],
                ['icon'=>'bi-folder-heart','color'=>'#16a34a','bg'=>'#f0fdf4','title'=>'Dossier médical','text'=>'Accédez à l\'historique complet de vos consultations, diagnostics, ordonnances et paramètres vitaux à tout moment.','route'=>'dossiers.index','cta'=>'Mon dossier','auth'=>true],
                ['icon'=>'bi-capsule','color'=>'#d97706','bg'=>'#fffbeb','title'=>'Catalogue de produits','text'=>'Parcourez notre catalogue de médicaments et produits de santé Vestige avec toutes leurs informations détaillées.','route'=>'catalogue.index','cta'=>'Voir le catalogue','auth'=>false],
            ] as $s)
            <div class="col-md-6 col-lg-3">
                <div class="service-card h-100">
                    <div class="service-icon" style="background:{{ $s['bg'] }};color:{{ $s['color'] }};">
                        <i class="bi {{ $s['icon'] }}"></i>
                    </div>
                    <h5 class="fw-bold mb-2">{{ $s['title'] }}</h5>
                    <p class="text-muted mb-4" style="font-size:13px;line-height:1.6;">{{ $s['text'] }}</p>
                    @if($s['auth'])
                        @auth
                        <a href="{{ route($s['route']) }}" class="btn btn-sm" style="background:{{ $s['bg'] }};color:{{ $s['color'] }};border:1px solid {{ $s['color'] }}20;font-weight:600;">
                            {{ $s['cta'] }} <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        @else
                        <a href="{{ route('login') }}" class="btn btn-sm" style="background:{{ $s['bg'] }};color:{{ $s['color'] }};border:1px solid {{ $s['color'] }}20;font-weight:600;">
                            Se connecter <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        @endauth
                    @else
                    <a href="{{ route($s['route']) }}" class="btn btn-sm" style="background:{{ $s['bg'] }};color:{{ $s['color'] }};border:1px solid {{ $s['color'] }}20;font-weight:600;">
                        {{ $s['cta'] }} <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Pourquoi nous -->
<section class="py-5" style="background:#fff;">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Pourquoi choisir Vestige Carelink ?</h2>
                <div class="feature-row">
                    <div class="feature-icon" style="background:#e0f2fe;color:var(--vc-primary);"><i class="bi bi-shield-check"></i></div>
                    <div>
                        <div class="fw-semibold mb-1">Données sécurisées</div>
                        <div class="text-muted small">Vos informations médicales sont chiffrées et protégées. Seuls vous et vos médecins y ont accès.</div>
                    </div>
                </div>
                <div class="feature-row">
                    <div class="feature-icon" style="background:#f0fdf4;color:#16a34a;"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <div class="fw-semibold mb-1">Disponible 24h/24</div>
                        <div class="text-muted small">L'assistant IA répond à vos questions à toute heure. Vos dossiers sont accessibles en permanence.</div>
                    </div>
                </div>
                <div class="feature-row">
                    <div class="feature-icon" style="background:#fffbeb;color:#d97706;"><i class="bi bi-phone"></i></div>
                    <div>
                        <div class="fw-semibold mb-1">Paiement local</div>
                        <div class="text-muted small">Réglez vos consultations par Orange Money, Mobile Money ou espèces, comme vous le faites déjà.</div>
                    </div>
                </div>
                <div class="feature-row">
                    <div class="feature-icon" style="background:#f5f3ff;color:#7c3aed;"><i class="bi bi-stars"></i></div>
                    <div>
                        <div class="fw-semibold mb-1">IA de dernière génération</div>
                        <div class="text-muted small">Notre chatbot utilise Groq LLaMA 3, un modèle IA performant, pour vous répondre en français naturellement.</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="p-4 rounded-3" style="background:linear-gradient(135deg,#0f172a,#1e3a5f);">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <div style="width:32px;height:32px;background:var(--vc-primary);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-robot text-white"></i>
                        </div>
                        <span class="text-white fw-semibold small">Dr. IA Vestige</span>
                        <span class="badge bg-primary ms-auto" style="font-size:10px;">En ligne</span>
                    </div>
                    <div class="p-3 rounded-3 mb-2" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);">
                        <p class="text-white mb-0" style="font-size:13px;line-height:1.6;">Bonjour ! Je suis l'assistant médical de Vestige Carelink. Comment puis-je vous aider aujourd'hui ?</p>
                    </div>
                    <div class="text-end mb-3">
                        <div class="d-inline-block p-3 rounded-3" style="background:var(--vc-primary);max-width:80%;">
                            <p class="text-white mb-0" style="font-size:13px;">J'ai de la fièvre depuis hier soir, que faire ?</p>
                        </div>
                    </div>
                    <div class="p-3 rounded-3 mb-3" style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);">
                        <p class="mb-0" style="font-size:13px;line-height:1.6;color:rgba(255,255,255,.85);">
                            La fièvre est souvent le signe d'une infection. Je vous recommande de vous hydrater abondamment et de surveiller votre température. Si elle dépasse 38,5°C ou persiste plus de 48h, consultez un médecin...
                        </p>
                    </div>
                    <a href="{{ route('chatbot.index') }}" class="btn btn-primary w-100" style="border-radius:10px;">
                        <i class="bi bi-chat-dots me-2"></i>Essayer l'assistant IA
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
@guest
<section class="py-5" style="background:linear-gradient(135deg,var(--vc-primary),#7c3aed);">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3">Prêt à gérer votre santé autrement ?</h2>
        <p class="mb-4" style="opacity:.85;font-size:16px;">Rejoignez des milliers de patients qui font confiance à Vestige Carelink</p>
        <div class="d-flex gap-3 justify-content-center">
            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 fw-bold" style="border-radius:12px;">
                Créer mon compte
            </a>
            <a href="{{ route('chatbot.index') }}" class="btn btn-outline-light btn-lg px-4" style="border-radius:12px;">
                <i class="bi bi-robot me-2"></i>Essayer l'IA
            </a>
        </div>
    </div>
</section>
@endguest
@endsection

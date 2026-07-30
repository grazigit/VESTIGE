<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Vestige Carelink') — Vestige Carelink</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --vc-primary: #0284c7;
            --vc-primary-dark: #0369a1;
            --vc-primary-light: #e0f2fe;
            --vc-sidebar-bg: #0f172a;
            --vc-sidebar-width: 260px;
            --vc-header-height: 64px;
            --vc-text-muted: #64748b;
            --vc-border: #e2e8f0;
            --vc-card-shadow: 0 1px 3px rgba(0,0,0,.08), 0 1px 2px rgba(0,0,0,.05);
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
            color: #1e293b;
            font-size: 14px;
        }

        /* Sidebar */
        .vc-sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--vc-sidebar-width);
            height: 100vh;
            background: var(--vc-sidebar-bg);
            display: flex; flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            transition: transform .25s ease;
        }
        .vc-sidebar-logo {
            display: flex; align-items: center; gap: 10px;
            padding: 20px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.08);
            text-decoration: none;
        }
        .vc-sidebar-logo .logo-icon {
            width: 38px; height: 38px;
            background: var(--vc-primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff; flex-shrink: 0;
        }
        .vc-sidebar-logo .logo-text { font-size: 15px; font-weight: 700; color: #fff; line-height: 1.2; }
        .vc-sidebar-logo .logo-sub { font-size: 10px; color: rgba(255,255,255,.45); font-weight: 400; }
        .vc-sidebar-section { padding: 20px 12px 8px; }
        .vc-sidebar-section-label {
            font-size: 10px; font-weight: 600; letter-spacing: .8px;
            color: rgba(255,255,255,.3); text-transform: uppercase;
            padding: 0 8px; margin-bottom: 4px;
        }
        .vc-nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 12px; border-radius: 8px;
            color: rgba(255,255,255,.6);
            text-decoration: none;
            font-size: 13.5px; font-weight: 500;
            transition: all .15s;
            margin-bottom: 2px;
        }
        .vc-nav-link i { font-size: 16px; flex-shrink: 0; }
        .vc-nav-link:hover { background: rgba(255,255,255,.07); color: #fff; }
        .vc-nav-link.active { background: var(--vc-primary); color: #fff; }
        .vc-sidebar-bottom {
            margin-top: auto; padding: 12px;
            border-top: 1px solid rgba(255,255,255,.08);
        }
        .vc-user-pill {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-radius: 8px;
            background: rgba(255,255,255,.06);
        }
        .vc-user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--vc-primary);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: #fff; flex-shrink: 0;
        }
        .vc-user-name { font-size: 13px; font-weight: 600; color: #fff; }
        .vc-user-role { font-size: 11px; color: rgba(255,255,255,.4); }

        /* Main layout */
        .vc-main { margin-left: var(--vc-sidebar-width); min-height: 100vh; display: flex; flex-direction: column; }
        .vc-topbar {
            height: var(--vc-header-height);
            background: #fff;
            border-bottom: 1px solid var(--vc-border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 28px;
            position: sticky; top: 0; z-index: 100;
        }
        .vc-topbar-title { font-size: 16px; font-weight: 600; color: #1e293b; }

        /* Public navbar */
        .vc-navbar { background: #fff; border-bottom: 1px solid var(--vc-border); padding: 0 24px; height: var(--vc-header-height); }
        .vc-navbar .navbar-brand {
            display: flex; align-items: center; gap: 8px;
            font-size: 16px; font-weight: 700; color: var(--vc-primary) !important;
            text-decoration: none;
        }
        .vc-navbar .navbar-brand .brand-icon {
            width: 34px; height: 34px; background: var(--vc-primary);
            border-radius: 8px; display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 16px;
        }
        .vc-navbar .nav-link { color: #475569; font-weight: 500; font-size: 14px; padding: 8px 14px; border-radius: 6px; transition: all .15s; }
        .vc-navbar .nav-link:hover { color: var(--vc-primary); background: var(--vc-primary-light); }

        /* Content */
        .vc-content { flex: 1; padding: 28px; }

        /* Cards */
        .vc-card { background: #fff; border: 1px solid var(--vc-border); border-radius: 12px; box-shadow: var(--vc-card-shadow); }
        .vc-card .card-header {
            background: transparent; border-bottom: 1px solid var(--vc-border);
            padding: 16px 20px; font-size: 15px; font-weight: 600; border-radius: 12px 12px 0 0;
        }
        .vc-card .card-body { padding: 20px; }

        /* Stat cards */
        .stat-card { background: #fff; border: 1px solid var(--vc-border); border-radius: 12px; padding: 20px; box-shadow: var(--vc-card-shadow); }
        .stat-card .stat-icon { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .stat-card .stat-value { font-size: 24px; font-weight: 700; line-height: 1; }
        .stat-card .stat-label { font-size: 13px; color: var(--vc-text-muted); margin-top: 4px; }

        /* Buttons */
        .btn-primary { background: var(--vc-primary); border-color: var(--vc-primary); font-weight: 500; }
        .btn-primary:hover { background: var(--vc-primary-dark); border-color: var(--vc-primary-dark); }
        .btn-outline-primary { color: var(--vc-primary); border-color: var(--vc-primary); font-weight: 500; }
        .btn-outline-primary:hover { background: var(--vc-primary); border-color: var(--vc-primary); }

        /* Tables */
        .vc-table { width: 100%; }
        .vc-table thead th {
            background: #f8fafc; border-bottom: 1px solid var(--vc-border);
            padding: 12px 16px; font-size: 12px; font-weight: 600; text-transform: uppercase;
            letter-spacing: .5px; color: var(--vc-text-muted);
        }
        .vc-table tbody td { padding: 14px 16px; border-bottom: 1px solid var(--vc-border); vertical-align: middle; }
        .vc-table tbody tr:last-child td { border-bottom: none; }
        .vc-table tbody tr:hover td { background: #f8fafc; }

        /* Page header */
        .page-header { margin-bottom: 24px; }
        .page-header h1 { font-size: 22px; font-weight: 700; margin-bottom: 4px; }
        .page-header p { color: var(--vc-text-muted); margin: 0; font-size: 14px; }

        /* Alerts */
        .vc-alert { border-radius: 10px; border: none; padding: 12px 16px; font-size: 14px; }

        /* Chat UI */
        .chat-messages { flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 12px; }
        .chat-bubble { max-width: 72%; padding: 12px 16px; border-radius: 16px; font-size: 14px; line-height: 1.5; }
        .chat-bubble.user { background: var(--vc-primary); color: #fff; border-bottom-right-radius: 4px; align-self: flex-end; }
        .chat-bubble.bot { background: #f1f5f9; color: #1e293b; border-bottom-left-radius: 4px; align-self: flex-start; }
        .chat-bubble.bot .bot-name { font-size: 11px; font-weight: 600; color: var(--vc-primary); margin-bottom: 4px; display: block; }
        .chat-input-bar { padding: 16px 20px; border-top: 1px solid var(--vc-border); background: #fff; }

        /* Responsive */
        .vc-sidebar-toggle { display: none; }
        .vc-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,.4); z-index: 999; }
        .vc-overlay.show { display: block; }
        @media (max-width: 991px) {
            .vc-sidebar { transform: translateX(-100%); }
            .vc-sidebar.open { transform: translateX(0); }
            .vc-main { margin-left: 0; }
            .vc-sidebar-toggle { display: flex; }
            .vc-content { padding: 20px 16px; }
        }
    </style>

    @yield('styles')
</head>
<body>

@auth
<div class="vc-overlay" id="vcOverlay" onclick="closeSidebar()"></div>

<aside class="vc-sidebar" id="vcSidebar">
    <a href="{{ route('home') }}" class="vc-sidebar-logo">
        <div class="logo-icon"><i class="bi bi-heart-pulse-fill"></i></div>
        <div>
            <div class="logo-text">Vestige</div>
            <div class="logo-sub">Carelink Platform</div>
        </div>
    </a>

    <div class="vc-sidebar-section">
        <div class="vc-sidebar-section-label">Navigation</div>
        <a href="{{ auth()->user()->isAdmin() ? route('dashboard.admin') : (auth()->user()->isMedecin() ? route('dashboard.medecin') : route('dashboard.patient')) }}"
           class="vc-nav-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Tableau de bord
        </a>
        <a href="{{ route('catalogue.index') }}" class="vc-nav-link {{ request()->routeIs('catalogue.*') ? 'active' : '' }}">
            <i class="bi bi-capsule"></i> Catalogue
        </a>
        <a href="{{ route('chatbot.index') }}" class="vc-nav-link {{ request()->routeIs('chatbot.*') ? 'active' : '' }}">
            <i class="bi bi-robot"></i> Assistant IA
        </a>
    </div>

    @if(auth()->user()->isPatient())
    <div class="vc-sidebar-section">
        <div class="vc-sidebar-section-label">Mes soins</div>
        <a href="{{ route('rendez-vous.index') }}" class="vc-nav-link {{ request()->routeIs('rendez-vous.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Rendez-vous
        </a>
        <a href="{{ route('dossiers.index') }}" class="vc-nav-link {{ request()->routeIs('dossiers.*') ? 'active' : '' }}">
            <i class="bi bi-folder-heart"></i> Dossier médical
        </a>
        <a href="{{ route('paiements.history') }}" class="vc-nav-link {{ request()->routeIs('paiements.*') ? 'active' : '' }}">
            <i class="bi bi-receipt"></i> Paiements
        </a>
    </div>
    @endif

    @if(auth()->user()->isMedecin())
    <div class="vc-sidebar-section">
        <div class="vc-sidebar-section-label">Médecin</div>
        <a href="{{ route('rendez-vous.index') }}" class="vc-nav-link {{ request()->routeIs('rendez-vous.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Agenda
        </a>
        <a href="{{ route('ai.symptoms') }}" class="vc-nav-link {{ request()->routeIs('ai.symptoms*') ? 'active' : '' }}">
            <i class="bi bi-stethoscope"></i> Analyse symptômes IA
        </a>
        <a href="{{ route('ai.ordonnance') }}" class="vc-nav-link {{ request()->routeIs('ai.ordonnance*') ? 'active' : '' }}">
            <i class="bi bi-file-medical"></i> Résumé ordonnance IA
        </a>
    </div>
    @endif

    @if(auth()->user()->isAdmin())
    <div class="vc-sidebar-section">
        <div class="vc-sidebar-section-label">Administration</div>
        <a href="{{ route('rendez-vous.index') }}" class="vc-nav-link {{ request()->routeIs('rendez-vous.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Rendez-vous
        </a>
        <a href="{{ route('paiements.index') }}" class="vc-nav-link {{ request()->routeIs('paiements.*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i> Paiements
        </a>
    </div>
    @endif

    <div class="vc-sidebar-section">
        <div class="vc-sidebar-section-label">Compte</div>
        <a href="{{ route('profil.edit') }}" class="vc-nav-link {{ request()->routeIs('profil.*') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Mon profil
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="vc-nav-link w-100 border-0 text-start" style="background:none;cursor:pointer;">
                <i class="bi bi-box-arrow-left"></i> Déconnexion
            </button>
        </form>
    </div>

    <div class="vc-sidebar-bottom">
        <div class="vc-user-pill">
            <div class="vc-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div>
                <div class="vc-user-name">{{ Str::limit(auth()->user()->name, 20) }}</div>
                <div class="vc-user-role">{{ ucfirst(auth()->user()->role) }}</div>
            </div>
        </div>
    </div>
</aside>

<div class="vc-main">
    <header class="vc-topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light btn-sm vc-sidebar-toggle" onclick="toggleSidebar()">
                <i class="bi bi-list fs-5"></i>
            </button>
            <span class="vc-topbar-title">@yield('page-title', 'Vestige Carelink')</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted d-none d-md-inline" style="font-size:13px;">
                {{ now()->format('d/m/Y') }}
            </span>
        </div>
    </header>

    <main class="vc-content">
        @foreach(['success' => 'success', 'error' => 'danger', 'info' => 'info', 'warning' => 'warning'] as $type => $class)
            @if(session($type))
                <div class="alert alert-{{ $class }} vc-alert alert-dismissible fade show mb-4" role="alert">
                    {{ session($type) }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        @endforeach
        @if($errors->any())
            <div class="alert alert-danger vc-alert alert-dismissible fade show mb-4" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </main>
</div>

@else
<nav class="navbar navbar-expand-lg vc-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <div class="brand-icon"><i class="bi bi-heart-pulse-fill"></i></div>
            Vestige Carelink
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pubNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="pubNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('catalogue.index') }}">Catalogue</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('chatbot.index') }}">Assistant IA</a></li>
            </ul>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">Connexion</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Créer un compte</a>
            </div>
        </div>
    </div>
</nav>
<main>
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-success vc-alert alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @if($errors->any())
        <div class="container mt-3">
            <div class="alert alert-danger vc-alert alert-dismissible fade show">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif
    @yield('content')
</main>
<footer class="bg-dark text-white mt-5 py-4">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <div style="width:28px;height:28px;background:var(--vc-primary);border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:14px;">
                        <i class="bi bi-heart-pulse-fill text-white"></i>
                    </div>
                    <span class="fw-bold">Vestige Carelink</span>
                </div>
                <p class="text-white-50 small mb-0">Votre partenaire santé au Cameroun</p>
            </div>
            <div class="col-md-6 text-md-end mt-3 mt-md-0">
                <p class="text-white-50 small mb-0">&copy; {{ date('Y') }} Vestige Cameroun. Tous droits réservés.</p>
            </div>
        </div>
    </div>
</footer>
@endauth

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('vcSidebar').classList.toggle('open');
        document.getElementById('vcOverlay').classList.toggle('show');
    }
    function closeSidebar() {
        document.getElementById('vcSidebar').classList.remove('open');
        document.getElementById('vcOverlay').classList.remove('show');
    }
</script>
@yield('scripts')
</body>
</html>

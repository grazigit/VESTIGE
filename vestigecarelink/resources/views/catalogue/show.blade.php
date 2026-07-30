@extends('layouts.app')
@section('title', $medicament->nom)
@section('page-title', 'Catalogue')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center gap-2 mb-1">
        <a href="{{ route('catalogue.index') }}" class="btn btn-light btn-sm"><i class="bi bi-arrow-left"></i></a>
        <h1 class="mb-0">{{ $medicament->nom }}</h1>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="vc-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-capsule text-primary me-2"></i>Informations du produit</span>
                @if($medicament->stock_actuel <= ($medicament->stock_minimum ?? 0))
                <span class="badge bg-danger px-3 py-2 rounded-pill">Stock faible</span>
                @else
                <span class="badge bg-success px-3 py-2 rounded-pill">Disponible</span>
                @endif
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Nom commercial</div>
                            <div class="fw-semibold">{{ $medicament->nom }}</div>
                        </div>
                    </div>
                    @if($medicament->forme)
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Forme pharmaceutique</div>
                            <div class="fw-semibold">{{ ucfirst($medicament->forme) }}</div>
                        </div>
                    </div>
                    @endif
                    @if($medicament->dosage)
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Dosage</div>
                            <div class="fw-semibold">{{ $medicament->dosage }}</div>
                        </div>
                    </div>
                    @endif
                    @if($medicament->fabricant)
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Fabricant</div>
                            <div class="fw-semibold">{{ $medicament->fabricant }}</div>
                        </div>
                    </div>
                    @endif
                    @if($medicament->prix)
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f0f9ff;">
                            <div class="text-muted small mb-1">Prix unitaire</div>
                            <div class="fw-bold text-primary fs-5">{{ number_format($medicament->prix, 0, ',', ' ') }} XAF</div>
                        </div>
                    </div>
                    @endif
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3" style="background:#f8fafc;">
                            <div class="text-muted small mb-1">Stock disponible</div>
                            <div class="fw-semibold {{ $medicament->stock_actuel <= ($medicament->stock_minimum ?? 0) ? 'text-danger' : 'text-success' }}">
                                {{ $medicament->stock_actuel ?? 'N/A' }} unités
                            </div>
                        </div>
                    </div>
                </div>

                @if($medicament->description)
                <div class="mb-4">
                    <h6 class="fw-semibold mb-2">Description</h6>
                    <p class="text-muted" style="line-height:1.7;">{{ $medicament->description }}</p>
                </div>
                @endif

                @if($medicament->indications)
                <div class="mb-4">
                    <h6 class="fw-semibold mb-2">Indications thérapeutiques</h6>
                    <p class="text-muted" style="line-height:1.7;">{{ $medicament->indications }}</p>
                </div>
                @endif

                @if($medicament->contre_indications)
                <div class="p-3 rounded-3 mb-4" style="background:#fef2f2;border:1px solid #fecaca;">
                    <h6 class="fw-semibold text-danger mb-2"><i class="bi bi-exclamation-triangle me-2"></i>Contre-indications</h6>
                    <p class="mb-0" style="font-size:13px;line-height:1.7;">{{ $medicament->contre_indications }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="vc-card mb-4">
            <div class="card-header"><i class="bi bi-shield-plus text-success me-2"></i>Actions</div>
            <div class="card-body d-flex flex-column gap-2">
                @auth
                <a href="{{ route('rendez-vous.create') }}" class="btn btn-primary w-100">
                    <i class="bi bi-calendar-plus me-2"></i>Consulter un médecin
                </a>
                @else
                <a href="{{ route('login') }}" class="btn btn-primary w-100">
                    <i class="bi bi-person me-2"></i>Se connecter pour consulter
                </a>
                @endauth
                <a href="{{ route('catalogue.index') }}" class="btn btn-light w-100">
                    <i class="bi bi-arrow-left me-2"></i>Retour au catalogue
                </a>
            </div>
        </div>

        <div class="vc-card">
            <div class="card-header"><i class="bi bi-info-circle text-info me-2"></i>Important</div>
            <div class="card-body" style="font-size:13px;">
                <p class="text-muted mb-0">
                    <i class="bi bi-exclamation-circle text-warning me-1"></i>
                    Ce médicament doit être utilisé sous prescription médicale. Consultez un professionnel de santé avant tout usage.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Catalogue des médicaments')
@section('page-title', 'Catalogue')

@section('content')
<div class="page-header">
    <h1>Catalogue des médicaments</h1>
    <p>Consultez nos produits de santé et leurs informations</p>
</div>

<div class="vc-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('catalogue.index') }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold small">Recherche</label>
                <div class="input-group">
                    <span class="input-group-text border-end-0 bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="Nom, description..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Forme</label>
                <select name="forme" class="form-select">
                    <option value="">Toutes les formes</option>
                    @foreach($formes as $forme)
                        <option value="{{ $forme }}" {{ request('forme') == $forme ? 'selected' : '' }}>
                            {{ ucfirst($forme) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>Filtrer
                </button>
                @if(request('search') || request('forme'))
                <a href="{{ route('catalogue.index') }}" class="btn btn-light">
                    <i class="bi bi-x-lg me-1"></i>Effacer
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

@if($medicaments->count() > 0)
<div class="row g-4 mb-4">
    @foreach($medicaments as $medicament)
    <div class="col-sm-6 col-lg-4 col-xl-3">
        <div class="vc-card h-100 d-flex flex-column" style="transition:transform .15s,box-shadow .15s;"
             onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 4px 12px rgba(0,0,0,.1)'"
             onmouseout="this.style.transform='';this.style.boxShadow=''">
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div style="width:48px;height:48px;background:var(--vc-primary-light);border-radius:12px;
                                display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-capsule text-primary fs-5"></i>
                    </div>
                    @if($medicament->stock_actuel <= ($medicament->stock_minimum ?? 0))
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:10px;">
                        Stock faible
                    </span>
                    @else
                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size:10px;">
                        Disponible
                    </span>
                    @endif
                </div>

                <h6 class="fw-bold mb-1">{{ $medicament->nom }}</h6>
                @if($medicament->forme)
                <span class="badge bg-light text-muted border mb-2" style="font-size:11px;width:fit-content;">
                    {{ ucfirst($medicament->forme) }}
                </span>
                @endif

                @if($medicament->description)
                <p class="text-muted small flex-grow-1 mb-3">
                    {{ Str::limit($medicament->description, 80) }}
                </p>
                @endif

                @if($medicament->prix)
                <div class="fw-semibold text-primary mb-3">{{ number_format($medicament->prix, 0, ',', ' ') }} XAF</div>
                @endif

                <a href="{{ route('catalogue.show', $medicament) }}"
                   class="btn btn-outline-primary btn-sm mt-auto">
                    Voir les détails <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>
<div class="d-flex justify-content-center">{{ $medicaments->appends(request()->query())->links() }}</div>
@else
<div class="vc-card">
    <div class="card-body text-center py-5">
        <div style="width:72px;height:72px;background:#f1f5f9;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <i class="bi bi-capsule text-muted fs-3"></i>
        </div>
        <h6 class="fw-semibold">Aucun médicament trouvé</h6>
        <p class="text-muted small">Essayez de modifier vos critères de recherche.</p>
        <a href="{{ route('catalogue.index') }}" class="btn btn-primary btn-sm">Voir tout le catalogue</a>
    </div>
</div>
@endif
@endsection

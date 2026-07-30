@extends('layouts.app')
@section('title', 'Mon profil')
@section('page-title', 'Mon profil')

@section('styles')
<style>
    .section-title { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--vc-primary); margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
    .section-title::after { content: ''; flex: 1; height: 1px; background: var(--vc-primary-light); }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>Mon profil</h1>
    <p>Gérez vos informations personnelles et la sécurité de votre compte</p>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="vc-card mb-4">
            <div class="card-header d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:50%;background:var(--vc-primary);
                            display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;color:#fff;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="fw-bold">{{ $user->name }}</div>
                    <div class="text-muted small">{{ ucfirst($user->role) }}</div>
                </div>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profil.update') }}">
                    @csrf @method('PUT')

                    <div class="section-title"><i class="bi bi-person"></i> Informations personnelles</div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Nom complet <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Adresse email <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Téléphone <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $user->phone) }}" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Date de naissance <span class="text-danger">*</span></label>
                            <input type="date" name="date_naissance" class="form-control @error('date_naissance') is-invalid @enderror"
                                   value="{{ old('date_naissance', optional($user->date_naissance)->format('Y-m-d')) }}" required>
                            @error('date_naissance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Sexe <span class="text-danger">*</span></label>
                            <select name="sexe" class="form-select @error('sexe') is-invalid @enderror" required>
                                <option value="">— Sélectionner —</option>
                                <option value="M" {{ old('sexe', $user->sexe) == 'M' ? 'selected' : '' }}>Masculin</option>
                                <option value="F" {{ old('sexe', $user->sexe) == 'F' ? 'selected' : '' }}>Féminin</option>
                            </select>
                            @error('sexe')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Adresse <span class="text-danger">*</span></label>
                            <input type="text" name="adresse" class="form-control @error('adresse') is-invalid @enderror"
                                   value="{{ old('adresse', $user->adresse) }}" required>
                            @error('adresse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    @if($user->isPatient() && $user->patient)
                    <div class="section-title"><i class="bi bi-heart-pulse"></i> Informations médicales</div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Groupe sanguin</label>
                            <select name="groupe_sanguin" class="form-select">
                                @php($gs = old('groupe_sanguin', $user->patient->groupe_sanguin))
                                <option value="">Non renseigné</option>
                                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $opt)
                                    <option value="{{ $opt }}" {{ $gs === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Poids (kg)</label>
                            <input type="number" step="0.1" name="poids" class="form-control"
                                   value="{{ old('poids', $user->patient->poids) }}" min="0" max="500" placeholder="70">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Taille (cm)</label>
                            <input type="number" name="taille" class="form-control"
                                   value="{{ old('taille', $user->patient->taille) }}" min="0" max="300" placeholder="175">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Contact d'urgence (nom) <span class="text-danger">*</span></label>
                            <input type="text" name="contact_urgence_nom"
                                   class="form-control @error('contact_urgence_nom') is-invalid @enderror"
                                   value="{{ old('contact_urgence_nom', $user->patient->contact_urgence_nom) }}" required>
                            @error('contact_urgence_nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Téléphone d'urgence <span class="text-danger">*</span></label>
                            <input type="text" name="contact_urgence_phone"
                                   class="form-control @error('contact_urgence_phone') is-invalid @enderror"
                                   value="{{ old('contact_urgence_phone', $user->patient->contact_urgence_phone) }}" required>
                            @error('contact_urgence_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Allergies</label>
                            <input type="text" name="allergies" class="form-control"
                                   value="{{ old('allergies', $user->patient->allergies) }}"
                                   placeholder="Ex : Pénicilline, arachides...">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold small">Antécédents médicaux</label>
                            <textarea name="antecedents_medicaux" rows="3" class="form-control"
                                      placeholder="Maladies chroniques, opérations passées...">{{ old('antecedents_medicaux', $user->patient->antecedents_medicaux) }}</textarea>
                        </div>
                    </div>
                    @endif

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="bi bi-save me-2"></i>Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="vc-card">
            <div class="card-header"><i class="bi bi-shield-lock text-danger me-2"></i>Sécurité du compte</div>
            <div class="card-body">
                <form method="POST" action="{{ route('profil.password') }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Mot de passe actuel</label>
                        <input type="password" name="current_password"
                               class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nouveau mot de passe</label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimum 8 caractères" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-key me-2"></i>Mettre à jour le mot de passe
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Créer un compte')

@section('styles')
<style>
    body { background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); min-height: 100vh; }
    .auth-card { background: #fff; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,.3); overflow: hidden; }
    .section-title { font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: .6px; color: var(--vc-primary); margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
    .section-title::after { content: ''; flex: 1; height: 1px; background: var(--vc-primary-light); }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">
            <div class="auth-card">
                <div class="text-white text-center p-4" style="background:linear-gradient(135deg,var(--vc-primary),#7c3aed);">
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                        <i class="bi bi-heart-pulse-fill fs-4"></i>
                        <span class="fw-bold fs-5">Vestige Carelink</span>
                    </div>
                    <p class="mb-0" style="opacity:.8;font-size:13px;">Créez votre compte patient en quelques minutes</p>
                </div>

                <div class="p-4 p-md-5">
                    <h3 class="fw-bold mb-1" style="font-size:20px;">Créer un compte</h3>
                    <p class="text-muted mb-4" style="font-size:13px;">Renseignez vos informations pour commencer à utiliser la plateforme</p>

                    @if($errors->any())
                    <div class="alert alert-danger mb-4" style="border-radius:10px;font-size:13px;">
                        @foreach($errors->all() as $error)<div>• {{ $error }}</div>@endforeach
                    </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="section-title"><i class="bi bi-person"></i> Informations personnelles</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nom complet <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name') }}" placeholder="Jean Dupont" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Adresse email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="vous@exemple.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Téléphone <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone') }}" placeholder="+237 6XX XXX XXX" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Date de naissance <span class="text-danger">*</span></label>
                                <input type="date" name="date_naissance" class="form-control @error('date_naissance') is-invalid @enderror"
                                       value="{{ old('date_naissance') }}" required>
                                @error('date_naissance')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Sexe <span class="text-danger">*</span></label>
                                <select name="sexe" class="form-select @error('sexe') is-invalid @enderror" required>
                                    <option value="">— Sélectionner —</option>
                                    <option value="M" {{ old('sexe') == 'M' ? 'selected' : '' }}>Masculin</option>
                                    <option value="F" {{ old('sexe') == 'F' ? 'selected' : '' }}>Féminin</option>
                                </select>
                                @error('sexe')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Groupe sanguin</label>
                                <select name="groupe_sanguin" class="form-select">
                                    <option value="">Non renseigné</option>
                                    @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $gs)
                                        <option value="{{ $gs }}" {{ old('groupe_sanguin') == $gs ? 'selected' : '' }}>{{ $gs }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small">Adresse <span class="text-danger">*</span></label>
                                <textarea name="adresse" class="form-control @error('adresse') is-invalid @enderror"
                                          rows="2" placeholder="Quartier, ville..." required>{{ old('adresse') }}</textarea>
                                @error('adresse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="section-title"><i class="bi bi-heart-pulse"></i> Informations médicales</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Poids (kg)</label>
                                <input type="number" name="poids" class="form-control" value="{{ old('poids') }}" step="0.1" min="0" max="500" placeholder="70">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Taille (cm)</label>
                                <input type="number" name="taille" class="form-control" value="{{ old('taille') }}" min="0" max="300" placeholder="175">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Antécédents médicaux</label>
                                <textarea name="antecedents_medicaux" class="form-control" rows="2"
                                          placeholder="Maladies chroniques, opérations...">{{ old('antecedents_medicaux') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Allergies</label>
                                <textarea name="allergies" class="form-control" rows="2"
                                          placeholder="Allergies alimentaires, médicamenteuses...">{{ old('allergies') }}</textarea>
                            </div>
                        </div>

                        <div class="section-title"><i class="bi bi-telephone"></i> Contact d'urgence</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Nom du contact <span class="text-danger">*</span></label>
                                <input type="text" name="contact_urgence_nom"
                                       class="form-control @error('contact_urgence_nom') is-invalid @enderror"
                                       value="{{ old('contact_urgence_nom') }}" placeholder="Nom du proche" required>
                                @error('contact_urgence_nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Téléphone du contact <span class="text-danger">*</span></label>
                                <input type="tel" name="contact_urgence_phone"
                                       class="form-control @error('contact_urgence_phone') is-invalid @enderror"
                                       value="{{ old('contact_urgence_phone') }}" placeholder="+237 6XX XXX XXX" required>
                                @error('contact_urgence_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="section-title"><i class="bi bi-lock"></i> Sécurité</div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Mot de passe <span class="text-danger">*</span></label>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Minimum 8 caractères" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Confirmer le mot de passe <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation"
                                       class="form-control" placeholder="Répétez le mot de passe" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" style="border-radius:10px;font-size:15px;">
                            <i class="bi bi-person-plus me-2"></i>Créer mon compte
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <span class="text-muted small">Déjà un compte ?</span>
                        <a href="{{ route('login') }}" class="ms-1 fw-semibold small">Se connecter</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

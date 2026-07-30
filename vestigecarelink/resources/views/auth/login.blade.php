@extends('layouts.app')
@section('title', 'Connexion')

@section('styles')
<style>
    body { background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%); min-height: 100vh; }
    .auth-card { background: #fff; border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,.3); overflow: hidden; }
</style>
@endsection

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;padding:24px;">
    <div class="w-100" style="max-width:420px;">
        <div class="auth-card">
            <div class="text-white text-center p-5" style="background:linear-gradient(135deg,var(--vc-primary),#7c3aed);">
                <div style="width:56px;height:56px;background:rgba(255,255,255,.2);border-radius:14px;
                            display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:26px;">
                    <i class="bi bi-heart-pulse-fill"></i>
                </div>
                <h2 class="fw-bold mb-1" style="font-size:22px;">Vestige Carelink</h2>
                <p class="mb-0" style="opacity:.8;font-size:13px;">Votre espace santé sécurisé</p>
            </div>

            <div class="p-5">
                <h3 class="fw-bold mb-1" style="font-size:20px;">Connexion</h3>
                <p class="text-muted mb-4" style="font-size:13px;">Entrez vos identifiants pour accéder à votre compte</p>

                @if($errors->any())
                <div class="alert alert-danger" style="border-radius:10px;font-size:13px;">
                    @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Adresse email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               style="padding:11px 14px;border-radius:10px;"
                               value="{{ old('email') }}" placeholder="vous@exemple.com" required autofocus>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small">Mot de passe</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                               style="padding:11px 14px;border-radius:10px;"
                               placeholder="••••••••" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-check mb-4">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label small" for="remember">Se souvenir de moi</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold" style="border-radius:10px;">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                    </button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-muted small">Pas encore de compte ?</span>
                    <a href="{{ route('register') }}" class="ms-1 fw-semibold small">Créer un compte</a>
                </div>

                <div class="mt-4 p-3 rounded-3" style="background:#f8fafc;border:1px solid var(--vc-border);">
                    <div class="fw-semibold small mb-2 text-muted">Comptes de démonstration :</div>
                    <div style="font-size:12px;color:#64748b;line-height:1.9;">
                        <strong>Admin :</strong> admin@vestigecarelink.com / password<br>
                        <strong>Médecin :</strong> marie.ngono@vestigecarelink.com / password<br>
                        <strong>Patient :</strong> jean.dupont@email.com / password
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'required|string|max:20',
            'date_naissance' => 'required|date|before:today',
            'sexe' => 'required|in:M,F',
            'adresse' => 'required|string|max:500',
            'antecedents_medicaux' => 'nullable|string|max:1000',
            'allergies' => 'nullable|string|max:500',
            'groupe_sanguin' => 'nullable|string|max:5',
            'contact_urgence_nom' => 'required|string|max:255',
            'contact_urgence_phone' => 'required|string|max:20',
            'poids' => 'nullable|numeric|min:0|max:500',
            'taille' => 'nullable|numeric|min:0|max:300',
        ]);

        // Créer l'utilisateur
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'patient', // Par défaut, les nouveaux utilisateurs sont des patients
            'phone' => $request->phone,
            'date_naissance' => $request->date_naissance,
            'sexe' => $request->sexe,
            'adresse' => $request->adresse,
        ]);

        // Créer le profil patient
        $lastPatient = Patient::latest('id')->first();
        $nextNumber = $lastPatient ? $lastPatient->id + 1 : 1;

        Patient::create([
            'user_id' => $user->id,
            'numero_patient' => 'PAT-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT),
            'antecedents_medicaux' => $request->antecedents_medicaux,
            'allergies' => $request->allergies,
            'groupe_sanguin' => $request->groupe_sanguin,
            'contact_urgence_nom' => $request->contact_urgence_nom,
            'contact_urgence_phone' => $request->contact_urgence_phone,
            'poids' => $request->poids,
            'taille' => $request->taille,
        ]);

        // Connecter automatiquement l'utilisateur
        Auth::login($user);

        return redirect('/dashboard/patient')->with('success', 'Compte créé avec succès !');
    }
}

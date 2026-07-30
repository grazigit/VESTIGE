<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        return view('profil.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone' => 'required|string|max:20',
            'date_naissance' => 'required|date|before:today',
            'sexe' => 'required|in:M,F',
            'adresse' => 'required|string|max:500',
        ];

        // Règles spécifiques pour les patients
        if ($user->isPatient()) {
            $rules = array_merge($rules, [
                'antecedents_medicaux' => 'nullable|string|max:1000',
                'allergies' => 'nullable|string|max:500',
                'groupe_sanguin' => 'nullable|string|max:5',
                'contact_urgence_nom' => 'required|string|max:255',
                'contact_urgence_phone' => 'required|string|max:20',
                'poids' => 'nullable|numeric|min:0|max:500',
                'taille' => 'nullable|numeric|min:0|max:300',
            ]);
        }

        $request->validate($rules);

        // Mettre à jour les informations utilisateur
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'date_naissance' => $request->date_naissance,
            'sexe' => $request->sexe,
            'adresse' => $request->adresse,
        ]);

        // Mettre à jour les informations patient si applicable
        if ($user->isPatient() && $user->patient) {
            $user->patient->update([
                'antecedents_medicaux' => $request->antecedents_medicaux,
                'allergies' => $request->allergies,
                'groupe_sanguin' => $request->groupe_sanguin,
                'contact_urgence_nom' => $request->contact_urgence_nom,
                'contact_urgence_phone' => $request->contact_urgence_phone,
                'poids' => $request->poids,
                'taille' => $request->taille,
            ]);
        }

        return redirect()->route('profil.edit')->with('success', 'Profil mis à jour avec succès !');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profil.edit')->with('success', 'Mot de passe mis à jour avec succès !');
    }
}

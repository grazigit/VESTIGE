<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RendezVous;
use App\Models\User;
use App\Models\Patient;
use Carbon\Carbon;

class RendezVousController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isPatient()) {
            $rendezVous = RendezVous::where('patient_id', $user->patient->id)
                                   ->with(['medecin', 'patient.user'])
                                   ->orderBy('date_heure', 'desc')
                                   ->paginate(10);
        } elseif ($user->isMedecin()) {
            $rendezVous = RendezVous::where('medecin_id', $user->id)
                                   ->with(['medecin', 'patient.user'])
                                   ->orderBy('date_heure', 'desc')
                                   ->paginate(10);
        } else {
            $rendezVous = RendezVous::with(['medecin', 'patient.user'])
                                   ->orderBy('date_heure', 'desc')
                                   ->paginate(10);
        }

        return view('rendez-vous.index', compact('rendezVous'));
    }

    public function create()
    {
        $medecins = User::where('role', 'medecin')->get();
        $creneaux = $this->getCreneauxDisponibles();
        
        return view('rendez-vous.create', compact('medecins', 'creneaux'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'medecin_id' => 'required|exists:users,id',
            'date_heure' => 'required|date|after:now',
            'motif' => 'required|string|max:500',
        ]);

        $user = auth()->user();
        
        // Vérifier que l'utilisateur a un profil patient
        if (!$user->patient) {
            return back()->withErrors(['error' => 'Vous devez avoir un profil patient pour prendre rendez-vous.']);
        }

        // Vérifier la disponibilité du créneau
        $existingRdv = RendezVous::where('medecin_id', $request->medecin_id)
                                ->where('date_heure', $request->date_heure)
                                ->where('statut', '!=', 'annule')
                                ->exists();

        if ($existingRdv) {
            return back()->withErrors(['date_heure' => 'Ce créneau n\'est pas disponible.']);
        }

        RendezVous::create([
            'patient_id' => $user->patient->id,
            'medecin_id' => $request->medecin_id,
            'date_heure' => $request->date_heure,
            'motif' => $request->motif,
            'statut' => 'programme',
            'tarif' => 15000, // Tarif fixe pour l'exemple
        ]);

        return redirect()->route('rendez-vous.index')
                        ->with('success', 'Rendez-vous pris avec succès !');
    }

    public function show(RendezVous $rendezVous)
    {
        $this->authorize('view', $rendezVous);
        return view('rendez-vous.show', compact('rendezVous'));
    }

    public function edit(RendezVous $rendezVous)
    {
        $this->authorize('update', $rendezVous);
        $medecins = User::where('role', 'medecin')->get();
        return view('rendez-vous.edit', compact('rendezVous', 'medecins'));
    }

    public function update(Request $request, RendezVous $rendezVous)
    {
        $this->authorize('update', $rendezVous);

        $request->validate([
            'statut' => 'required|in:programme,confirme,annule,termine',
            'notes' => 'nullable|string|max:1000',
        ]);

        $rendezVous->update($request->only(['statut', 'notes']));

        return redirect()->route('rendez-vous.index')
                        ->with('success', 'Rendez-vous mis à jour avec succès !');
    }

    public function destroy(RendezVous $rendezVous)
    {
        $this->authorize('delete', $rendezVous);
        
        $rendezVous->update(['statut' => 'annule']);

        return redirect()->route('rendez-vous.index')
                        ->with('success', 'Rendez-vous annulé avec succès !');
    }

    private function getCreneauxDisponibles()
    {
        $creneaux = [];
        $today = Carbon::today();
        
        // Générer les créneaux pour les 30 prochains jours
        for ($i = 1; $i <= 30; $i++) {
            $date = $today->copy()->addDays($i);
            
            // Ignorer les weekends
            if ($date->isWeekend()) {
                continue;
            }
            
            // Créneaux de 8h à 17h
            for ($hour = 8; $hour < 17; $hour++) {
                $creneaux[] = $date->copy()->setTime($hour, 0);
            }
        }
        
        return $creneaux;
    }
}

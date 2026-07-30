<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Patient;
use App\Models\RendezVous;
use App\Models\Consultation;
use App\Models\Paiement;
use App\Models\Medicament;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function patient()
    {
        $user = auth()->user();
        
        if (!$user->isPatient()) {
            abort(403, 'Accès refusé');
        }

        $patient = $user->patient;
        
        // Statistiques du patient
        $stats = [
            'prochains_rdv' => RendezVous::where('patient_id', $patient->id)
                                       ->where('date_heure', '>', now())
                                       ->where('statut', '!=', 'annule')
                                       ->count(),
            'consultations_total' => Consultation::where('patient_id', $patient->id)->count(),
            'paiements_total' => Paiement::where('user_id', $user->id)
                                        ->where('statut', 'reussi')
                                        ->sum('montant'),
        ];

        // Prochains rendez-vous
        $prochainsRdv = RendezVous::where('patient_id', $patient->id)
                                 ->where('date_heure', '>', now())
                                 ->where('statut', '!=', 'annule')
                                 ->with('medecin')
                                 ->orderBy('date_heure')
                                 ->take(3)
                                 ->get();

        // Dernières consultations
        $dernieresConsultations = Consultation::where('patient_id', $patient->id)
                                            ->with('medecin')
                                            ->orderBy('date_consultation', 'desc')
                                            ->take(3)
                                            ->get();

        return view('dashboards.patient', compact('stats', 'prochainsRdv', 'dernieresConsultations', 'patient'));
    }

    public function medecin()
    {
        $user = auth()->user();
        
        if (!$user->isMedecin()) {
            abort(403, 'Accès refusé');
        }

        // Statistiques du médecin
        $stats = [
            'rdv_aujourdhui' => RendezVous::where('medecin_id', $user->id)
                                        ->whereDate('date_heure', today())
                                        ->where('statut', '!=', 'annule')
                                        ->count(),
            'patients_total' => Patient::whereHas('consultations', function($query) use ($user) {
                                    $query->where('medecin_id', $user->id);
                                })->count(),
            'consultations_mois' => Consultation::where('medecin_id', $user->id)
                                               ->whereMonth('date_consultation', now()->month)
                                               ->count(),
        ];

        // Rendez-vous d'aujourd'hui
        $rdvAujourdhui = RendezVous::where('medecin_id', $user->id)
                                  ->whereDate('date_heure', today())
                                  ->where('statut', '!=', 'annule')
                                  ->with('patient.user')
                                  ->orderBy('date_heure')
                                  ->get();

        // Patients récents
        $patientsRecents = Patient::whereHas('consultations', function($query) use ($user) {
                                     $query->where('medecin_id', $user->id);
                                   })
                                  ->with('user')
                                  ->latest()
                                  ->take(5)
                                  ->get();

        return view('dashboards.medecin', compact('stats', 'rdvAujourdhui', 'patientsRecents'));
    }

    public function admin()
    {
        $user = auth()->user();
        
        if (!$user->isAdmin()) {
            abort(403, 'Accès refusé');
        }

        // Statistiques générales
        $stats = [
            'total_patients' => User::where('role', 'patient')->count(),
            'total_medecins' => User::where('role', 'medecin')->count(),
            'rdv_aujourdhui' => RendezVous::whereDate('date_heure', today())
                                        ->where('statut', '!=', 'annule')
                                        ->count(),
            'revenus_mois' => Paiement::where('statut', 'reussi')
                                     ->whereMonth('date_paiement', now()->month)
                                     ->sum('montant'),
            'medicaments_stock_faible' => Medicament::stockFaible()->count(),
        ];

        // Activité récente
        $activiteRecente = [
            'nouveaux_patients' => User::where('role', 'patient')
                                      ->whereDate('created_at', '>=', now()->subDays(7))
                                      ->count(),
            'consultations_semaine' => Consultation::whereDate('date_consultation', '>=', now()->subDays(7))
                                                  ->count(),
            'paiements_semaine' => Paiement::where('statut', 'reussi')
                                          ->whereDate('date_paiement', '>=', now()->subDays(7))
                                          ->sum('montant'),
        ];

        // Médicaments en stock faible
        $medicamentsStockFaible = Medicament::stockFaible()
                                           ->orderBy('stock_actuel')
                                           ->take(5)
                                           ->get();

        return view('dashboards.admin', compact('stats', 'activiteRecente', 'medicamentsStockFaible'));
    }
}

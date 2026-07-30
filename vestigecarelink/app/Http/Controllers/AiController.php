<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GroqService;

class AiController extends Controller
{
    public function __construct(private GroqService $groq) {}

    // ─── Analyse de symptômes (médecin) ───────────────────────────────────

    public function symptomsForm()
    {
        return view('ai.symptoms');
    }

    public function analyzeSymptoms(Request $request)
    {
        $request->validate([
            'symptoms'        => 'required|string|max:2000',
            'patient_context' => 'nullable|string|max:1000',
        ]);

        $result = $this->groq->analyzeSymptoms(
            $request->symptoms,
            $request->patient_context ?? ''
        );

        return view('ai.symptoms', [
            'symptoms'       => $request->symptoms,
            'patientContext' => $request->patient_context,
            'result'         => $result,
            'available'      => $this->groq->isAvailable(),
        ]);
    }

    // ─── Résumé d'ordonnance (médecin / patient) ─────────────────────────

    public function ordonnanceForm()
    {
        return view('ai.ordonnance');
    }

    public function summarizeOrdonnance(Request $request)
    {
        $request->validate([
            'ordonnance'   => 'required|string|max:3000',
            'patient_name' => 'nullable|string|max:100',
        ]);

        $result = $this->groq->summarizeOrdonnance(
            $request->ordonnance,
            $request->patient_name ?? ''
        );

        return view('ai.ordonnance', [
            'ordonnance'  => $request->ordonnance,
            'patientName' => $request->patient_name,
            'result'      => $result,
            'available'   => $this->groq->isAvailable(),
        ]);
    }

    // ─── Rapport IA admin ─────────────────────────────────────────────────

    public function generateReport(Request $request)
    {
        $request->validate([
            'periode' => 'nullable|string|max:50',
        ]);

        $user = auth()->user();
        if (!$user->isAdmin()) {
            abort(403);
        }

        // Collecte les stats disponibles depuis le DashboardController
        $stats = [
            'Patients inscrits'    => \App\Models\User::where('role', 'patient')->count(),
            'Médecins actifs'      => \App\Models\User::where('role', 'medecin')->count(),
            'RDV ce mois'          => \App\Models\RendezVous::whereMonth('date_heure', now()->month)->count(),
            'RDV confirmés'        => \App\Models\RendezVous::where('statut', 'confirme')->whereMonth('date_heure', now()->month)->count(),
            'Paiements ce mois'    => \App\Models\Paiement::whereMonth('created_at', now()->month)->sum('montant') . ' XAF',
            'Médicaments catalogue'=> \App\Models\Medicament::count(),
            'Stock faible (<5)'    => \App\Models\Medicament::where('stock_actuel', '<', 5)->count(),
        ];

        $periode = $request->periode ?: now()->translatedFormat('F Y');
        $report  = $this->groq->generateAdminReport($stats, $periode);

        return response()->json([
            'report'    => $report,
            'stats'     => $stats,
            'available' => $this->groq->isAvailable(),
        ]);
    }
}

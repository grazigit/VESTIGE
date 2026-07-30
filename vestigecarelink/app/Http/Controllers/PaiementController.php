<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\RendezVous;

class PaiementController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $paiements = Paiement::where('user_id', $user->id)
                            ->with('rendezVous')
                            ->orderBy('date_paiement', 'desc')
                            ->paginate(10);

        return view('paiements.index', compact('paiements'));
    }

    public function create(Request $request)
    {
        $rendezVous = null;
        
        if ($request->has('rendez_vous_id')) {
            $rendezVous = RendezVous::findOrFail($request->rendez_vous_id);
            
            // Vérifier que l'utilisateur peut payer pour ce RDV
            if ($rendezVous->patient->user_id !== auth()->id()) {
                abort(403, 'Vous ne pouvez pas payer pour ce rendez-vous.');
            }
        }

        return view('paiements.create', compact('rendezVous'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'montant' => 'required|numeric|min:0',
            'methode_paiement' => 'required|in:especes,orange_money,mobile_money',
            'rendez_vous_id' => 'nullable|exists:rendez_vous,id',
            'description' => 'nullable|string|max:500',
        ]);

        $paiement = Paiement::create([
            'user_id' => auth()->id(),
            'rendez_vous_id' => $request->rendez_vous_id,
            'montant' => $request->montant,
            'methode_paiement' => $request->methode_paiement,
            'description' => $request->description,
            'date_paiement' => now(),
            'statut' => 'en_attente',
            'reference_transaction' => $this->generateReference(),
        ]);

        // Simuler le traitement du paiement
        $success = $this->processPayment($paiement);

        if ($success) {
            $paiement->update(['statut' => 'reussi']);
            return redirect()->route('paiements.index')
                           ->with('success', 'Paiement effectué avec succès !');
        } else {
            $paiement->update(['statut' => 'echec']);
            return back()->withErrors(['error' => 'Échec du paiement. Veuillez réessayer.']);
        }
    }

    public function show(Paiement $paiement)
    {
        // Vérifier que l'utilisateur peut voir ce paiement
        if ($paiement->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        return view('paiements.show', compact('paiement'));
    }

    public function history()
    {
        $user = auth()->user();
        
        $paiements = Paiement::where('user_id', $user->id)
                            ->with('rendezVous')
                            ->orderBy('date_paiement', 'desc')
                            ->get();

        $totalPaiements = $paiements->where('statut', 'reussi')->sum('montant');
        $nombrePaiements = $paiements->where('statut', 'reussi')->count();

        return view('paiements.history', compact('paiements', 'totalPaiements', 'nombrePaiements'));
    }

    private function generateReference(): string
    {
        return 'PAY-' . date('Ymd') . '-' . strtoupper(substr(md5(uniqid()), 0, 8));
    }

    private function processPayment(Paiement $paiement): bool
    {
        // Simulation du traitement de paiement
        // En réalité, ici on intégrerait les APIs Orange Money, Mobile Money, etc.
        
        switch ($paiement->methode_paiement) {
            case 'orange_money':
                return $this->processOrangeMoney($paiement);
            case 'mobile_money':
                return $this->processMobileMoney($paiement);
            case 'especes':
                return true; // Les espèces sont toujours acceptées
            default:
                return false;
        }
    }

    private function processOrangeMoney(Paiement $paiement): bool
    {
        // Simulation - en réalité, appel API Orange Money
        // Pour l'exemple, on simule un succès dans 90% des cas
        return rand(1, 10) <= 9;
    }

    private function processMobileMoney(Paiement $paiement): bool
    {
        // Simulation - en réalité, appel API Mobile Money
        // Pour l'exemple, on simule un succès dans 85% des cas
        return rand(1, 10) <= 8;
    }
}

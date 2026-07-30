<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicament;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        // Statistiques pour la page d'accueil
        $stats = [
            'total_patients' => User::where('role', 'patient')->count(),
            'total_medecins' => User::where('role', 'medecin')->count(),
            'medicaments_disponibles' => Medicament::disponible()->count(),
        ];

        return view('home', compact('stats'));
    }
}

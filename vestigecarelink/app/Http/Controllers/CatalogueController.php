<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicament;

class CatalogueController extends Controller
{
    public function index(Request $request)
    {
        $query = Medicament::disponible();

        // Recherche
        if ($request->filled('search')) {
            $query->where('nom', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Filtrage par forme
        if ($request->filled('forme')) {
            $query->where('forme', $request->forme);
        }

        $medicaments = $query->paginate(12);
        $formes = Medicament::distinct()->pluck('forme')->filter();

        return view('catalogue.index', compact('medicaments', 'formes'));
    }

    public function show(Medicament $medicament)
    {
        return view('catalogue.show', compact('medicament'));
    }
}

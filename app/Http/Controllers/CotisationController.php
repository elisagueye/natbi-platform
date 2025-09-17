<?php

namespace App\Http\Controllers;

use App\Models\Cotisation;
use Illuminate\Http\Request;
use App\Notifications\NouvelleCotisationNotification;

class CotisationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:membre']);
    }

    // ✅ Liste des cotisations du membre connecté
    public function index()
    {
        $cotisations = auth()->user()->cotisations()->latest()->get();
        return view('cotisations.index', compact('cotisations'));
    }

    // ✅ Formulaire de création
    public function create()
    {
        return view('cotisations.create');
    }

    // ✅ Enregistrement de la cotisation
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'montant' => 'required|numeric|min:0',
            'date'    => 'required|date',
        ]);

        // Création de la cotisation associée à l'utilisateur connecté
        $cotisation = Cotisation::create([
            'membre_id' => auth()->id(),
            'montant'   => $validated['montant'],
            'date'      => $validated['date'],
            'type'      => 'mensuelle', // ou à adapter plus tard
        ]);

        // Notification à soi-même (optionnel mais gardé ici)
        auth()->user()->notify(new NouvelleCotisationNotification($cotisation));

        return redirect()->route('cotisations.index')->with('success', 'Cotisation enregistrée.');
    }
}

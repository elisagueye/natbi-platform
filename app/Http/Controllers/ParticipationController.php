<?php

namespace App\Http\Controllers;

use App\Models\Participation;
use App\Models\Activite;
use Illuminate\Http\Request;

class ParticipationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:membre']);
    }

    // Affiche la liste des activités proposées et les participations de l'utilisateur
    public function index()
    {
        $activites = Activite::all();
        return view('participations.index', compact('activites'));
    }

    // Enregistre une participation à une activité existante
    public function store(Request $request)
    {
        $request->validate([
            'activite_id' => 'required|exists:activites,id',
        ]);

        // Vérifie si l'utilisateur a déjà participé
        $exists = Participation::where('membre_id', auth()->id())
                    ->where('activite_id', $request->activite_id)
                    ->exists();

        if ($exists) {
            return back()->with('error', 'Vous participez déjà à cette activité.');
        }

        Participation::create([
            'membre_id' => auth()->id(),
            'activite_id' => $request->activite_id,
        ]);

        return redirect()->route('participations.index')->with('success', 'Participation enregistrée.');
    }
}

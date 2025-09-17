<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projet;
use Illuminate\Support\Facades\Auth;

class ProjetController extends Controller

{

    public function index()
{
    $projets = Projet::where('membre_id', Auth::id())->get();

    return view('projets.index', compact('projets'));
}

    public function create()
    {
        // Tu pointes bien sur resources/views/projets/create.blade.php
        return view('projets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'montant_total' => 'required|numeric',
        ]);

        Projet::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'montant_total' => $request->montant_total,
            'statut' => 'en_attente',
            'membre_id' => Auth::id(), // très important pour lier au membre
        ]);

        // Assure-toi que cette route existe dans web.php
        return redirect()->route('membre.projets.index')->with('success', 'Projet soumis avec succès.');
    }
    public function desactiver($id)
{
    $projet = Projet::where('membre_id', auth()->id())->findOrFail($id);
    $projet->desactive = true;
    $projet->save();

    return redirect()->back()->with('success', 'Le projet a été désactivé avec succès.');
}

}

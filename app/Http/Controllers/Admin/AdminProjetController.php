<?php

namespace App\Http\Controllers\Admin;

use App\Models\Projet;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Notifications\ProjetValideNotification;
use App\Notifications\ProjetRejeteNotification;

class AdminProjetController extends Controller
{
    public function index()
    {
        // Récupère les projets en attente de validation
        $projets = Projet::where('statut', 'en_attente')->get();
        return view('admin.projets.index', compact('projets'));
    }

    public function valider(Projet $projet)
{
    $projet->update([
        'statut' => 'valide',
        'valide' => true, // ← seulement si le champ existe encore dans ta table
    ]);

    $projet->membre->notify(new ProjetValideNotification($projet));

    return back()->with('success', 'Projet validé avec succès.');
}

    public function rejeter(Projet $projet)
{
    $projet->update([
        'statut' => 'rejete',
        'valide' => false, // ← seulement si ce champ existe encore
    ]);

    $projet->membre->notify(new ProjetRejeteNotification($projet));

    return back()->with('success', 'Projet rejeté.');
}

public function projetsValides()
{
    $projets = Projet::where('valide', true)->get();
    return view('admin.projets.suivi', compact('projets'));
}
public function desactiver(Projet $projet)
{
    $projet->valide = false;
    $projet->save();

    return back()->with('success', 'Projet désactivé avec succès.');
}


}

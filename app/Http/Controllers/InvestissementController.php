<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvestissementController extends Controller
{
     public function __construct()
    {
        $this->middleware(['auth', 'role:investisseur']);
    }
 
    /**
     * Liste des projets déjà financés par l'utilisateur
     */
    public function index()
    {
        $investissements = Auth::user()->projetsInvestis()->withPivot('montant_investi')->get();

        return view('investisseur.investissements.index', compact('investissements'));
    }

    /**
     * Affiche le formulaire d'investissement dans un projet
     */
    public function investirForm(Projet $projet)
    {
        // Bloquer si projet invalide ou terminé
        if (
            !$projet->valide ||
            $projet->statut !== 'valide' ||
            $projet->montantCollecte() >= $projet->montant_total
        ) {
            abort(403, 'Ce projet n’est pas disponible pour le financement.');
        }

        // Vérifie si l'utilisateur a déjà investi
        $dejaInvesti = Auth::user()
            ->projetsInvestis()
            ->where('projet_id', $projet->id)
            ->exists();

        return view('investisseur.projets.form', compact('projet', 'dejaInvesti'));
    }

    /**
     * Soumet un investissement pour un projet
     */
    public function investir(Request $request, Projet $projet)
    {
        $validated = $request->validate([
            'montant' => ['required', 'numeric', 'min:1000'],
        ]);

        $user = Auth::user();

        // Bloque si le projet est déjà totalement financé
        if ($projet->montantCollecte() >= $projet->montant_total) {
            return redirect()->route('projets.index')
                ->with('error', 'Le financement de ce projet est déjà terminé.');
        }

        $dejaInvesti = $user->projetsInvestis()->where('projet_id', $projet->id)->exists();

        if ($dejaInvesti) {
            $user->projetsInvestis()->updateExistingPivot($projet->id, [
                'montant_investi' => $validated['montant'],
            ]);

            return redirect()->route('investissements.index')
                ->with('success', 'Votre investissement a été mis à jour pour ce projet.');
        }

        // Premier investissement
        $user->projetsInvestis()->attach($projet->id, [
            'montant_investi' => $validated['montant'],
        ]);

        return redirect()->route('investissements.index')
            ->with('success', 'Investissement réalisé avec succès.');
    }

    /**
     * Liste des projets disponibles à financer
     */
    public function projetsDisponibles()
    {
        $projets = Projet::where('valide', true)
            ->where('statut', 'valide')
            ->with('membre')
            ->get();

        return view('investisseur.projets.index', compact('projets'));
    }
}

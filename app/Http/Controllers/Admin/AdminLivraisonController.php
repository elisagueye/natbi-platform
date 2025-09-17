<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livraison;
use App\Models\Commande;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class AdminLivraisonController extends Controller
{
    public function index()
    {
        $livraisons = Livraison::with('commande')->latest()->paginate(10);
        return view('admin.livraisons.index', compact('livraisons'));
    }

    public function create(Commande $commande)
    {
        return view('admin.livraisons.create', compact('commande'));
    }

    public function store(Request $request, Commande $commande)
    {
        $validated = $request->validate([
            'transporteur' => 'required|string|max:255',
            'date_livraison' => 'required|date'
        ]);

        $livraison = $commande->livraison()->create([
            'transporteur' => $validated['transporteur'],
            'date_livraison' => $validated['date_livraison'] ?? now()->addDays(3),
            'statut' => 'en_preparation',
            'numero_suivi' => 'LIV-'.now()->format('YmdHis')
        ]);

        return redirect()->route('livraisons.index')
               ->with('success', 'Livraison créée avec succès');
    }

    public function edit(Livraison $livraison)
    {
        return view('admin.livraisons.edit', compact('livraison'));
    }

    public function changerStatut(Request $request, Livraison $livraison)
    {
        $request->validate(['statut' => 'required|in:en_preparation,expediee,livree']);
        
        $livraison->update(['statut' => $request->statut]);
        
        return back()->with('success', 'Statut mis à jour');
    }

    public function update(Request $request, Livraison $livraison)
{
    $validated = $request->validate([
        'transporteur' => 'required|string|max:255',
        'date_livraison' => 'required|date',
        'numero_suivi' => 'nullable|string|max:255',
        'notes' => 'nullable|string'
    ]);

    $livraison->update($validated);

    return redirect()->route('admin.livraisons.index')
           ->with('success', 'Livraison mise à jour avec succès');
}

public function destroy(Livraison $livraison)
{
    // Vérification supplémentaire de sécurité
    if ($livraison->statut === 'livree') {
        return back()->with('error', 'Impossible de supprimer une livraison déjà livrée');
    }

    // Suppression avec journalisation
    Log::channel('livraisons')->info("Suppression livraison", [
        'admin_id' => auth()->id(),
        'livraison_id' => $livraison->id,
        'details' => $livraison->toArray()
    ]);

    $livraison->delete();

    return redirect()->route('admin.livraisons.index')
           ->with('success', 'Livraison supprimée avec succès');
}
}
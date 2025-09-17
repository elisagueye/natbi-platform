<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Produit;
use App\Notifications\CommandeNotification;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth'])->except(['panier']);
    }

   public function index()
{
    $commandes = auth()->user()->commandes()
                    ->where('is_hidden', false)
                    ->whereNull('deleted_at') // Ajout important pour SoftDeletes
                    ->with('produits')
                    ->latest()
                    ->paginate(10);
    
    return view('commandes.mes_commandes', compact('commandes'));
}

    public function create()
    {
        $produits = Produit::where('quantite', '>', 0)->get();
        return view('commandes.create', compact('produits'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produit_id' => 'required|exists:produits,id',
            'quantite' => 'required|integer|min:1',
        ]);

        $produit = Produit::findOrFail($request->produit_id);

        if ($request->quantite > $produit->stock) {
            return back()->with('error', 'Quantité demandée supérieure au stock disponible.');
        }

        $commande = Commande::create([
            'client_id' => auth()->id(),
            'total' => $produit->prix * $request->quantite,
        ]);

        $commande->produits()->attach($produit->id, [
            'quantite' => $request->quantite,
            'prix_unitaire' => $produit->prix,
        ]);

        $produit->decrement('stock', $request->quantite);

        // Envoi de la notification
        auth()->user()->notify(new CommandeNotification(
            'Commande passée', 
            "Votre commande pour « {$produit->nom} » a été enregistrée."
        ));

        return redirect()->route('commandes.index')->with('success', 'Commande passée avec succès.');
    }

    public function panier()
    {
        return view('commandes.panier');
    }

    public function supprimerDuPanier($produitId)
    {
        $panier = session()->get('panier', []);
        
        if (isset($panier[$produitId])) {
            unset($panier[$produitId]);
            session()->put('panier', $panier);
            
            return back()->with('success', 'Produit retiré du panier');
        }

        return back()->with('error', 'Produit non trouvé dans le panier');
    }

    public function viderPanier()
    {
        session()->forget('panier');
        
        // Envoi de la notification
        auth()->user()->notify(new CommandeNotification(
            'Panier vidé',
            'Votre panier a été vidé avec succès.'
        ));

        return redirect()->route('panier.afficher')->with('success', 'Panier vidé avec succès');
    }

    public function majQuantite(Request $request, $produitId)
    {
        $request->validate([
            'quantite' => 'required|integer|min:1'
        ]);

        $panier = session()->get('panier', []);
        $produit = Produit::find($produitId);

        if (!$produit) {
            return back()->with('error', 'Produit introuvable');
        }

        if (isset($panier[$produitId])) {
            if ($request->quantite > $produit->quantite) {
                return back()->with('error', 'Quantité demandée supérieure au stock disponible');
            }

            $panier[$produitId]['quantite'] = $request->quantite;
            session()->put('panier', $panier);

            return back()->with('success', 'Quantité mise à jour');
        }

        return back()->with('error', 'Produit non trouvé dans le panier');
    }

    public function validerPanier(Request $request)
    {
        $panier = session('panier', []);

        if (empty($panier)) {
            return redirect()->route('panier.afficher')->with('error', 'Votre panier est vide.');
        }

        $commande = Commande::create([
            'client_id' => auth()->id(),
            'total' => collect($panier)->sum(fn ($item) => $item['prix'] * $item['quantite']),
        ]);

        foreach ($panier as $produitId => $item) {
            $produit = Produit::find($produitId);
            if ($produit) {
                $commande->produits()->attach($produitId, [
                    'quantite' => $item['quantite'],
                    'prix_unitaire' => $item['prix'],
                ]);
                $produit->decrement('stock', $item['quantite']);
            }
        }

        session()->forget('panier');

        // Envoi de la notification
        auth()->user()->notify(new CommandeNotification(
            'Commande validée',
            "Votre commande #{$commande->id} a été validée."
        ));

        return redirect()->route('paiement.form', $commande)->with('success', 'Commande enregistrée avec succès.');
    }

    public function mesCommandes()
{
    $commandes = auth()->user()->commandes()
                    ->where('is_hidden', false)
                    ->with('produits')
                    ->latest()
                    ->paginate(10);
        
    return view('commandes.mes_commandes', compact('commandes')); // Assurez-vous que cette vue existe
}

    public function destroy(Request $request, Commande $commande)
{
    if ($commande->client_id !== auth()->id()) {
        abort(403);
    }

    $action = $request->input('action', 'hide');

    if ($action === 'delete' && $commande->statut === 'annulée') {
        $commande->forceDelete(); // Utilisez forceDelete() au lieu de delete()
        $message = 'Commande supprimée définitivement';
    } else {
        $commande->is_hidden = true;
        $commande->save(); // Alternative plus fiable que update()
        $message = 'Commande masquée de votre liste';
    }

    // Correction de la notification
    $notificationType = ($action === 'delete') ? 'supprimée' : 'masquée';
    auth()->user()->notify(new CommandeNotification(
        'Commande '.$notificationType,
        "Votre commande #{$commande->id} a été $notificationType"
    ));

    return redirect()->route('commandes.index')
                   ->with('success', $message);
}

// Nouvelle méthode pour annuler une commande
public function cancel(Commande $commande)
{
    if ($commande->client_id !== auth()->id()) {
        abort(403);
    }

    if ($commande->statut === 'payée') {
        return back()->with('error', 'Les commandes payées ne peuvent pas être annulées');
    }

    // Remettre les produits en stock
    foreach ($commande->produits as $produit) {
        $produit->increment('stock', $produit->pivot->quantite);
    }

    $commande->update(['statut' => 'annulée']);

    // Notification
    auth()->user()->notify(new CommandeNotification(
        'Commande annulée',
        "Votre commande #{$commande->id} a été annulée"
    ));

    return back()->with('success', 'Commande annulée avec succès');
}

public function show($id)
{
    $commande = Commande::with(['paiement', 'livraison', 'produits'])
                ->where('client_id', auth()->id())
                ->findOrFail($id);

    return view('commandes.show', [
        'commande' => $commande,
        'items' => $commande->produits // Utilisez directement la relation
    ]);
}
}
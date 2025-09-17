@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="alert alert-success">
        <i class="fas fa-check-circle fa-2x"></i>
        <h2 class="alert-heading">Paiement Confirmé!</h2>
        <hr>
        
        <div class="row">
            <div class="col-md-6">
                <h4>Détails Commande</h4>
                <p><strong>Référence:</strong> #{{ $commande->id }}</p>
                <p><strong>Total:</strong> {{ number_format($commande->total, 2, ',', ' ') }} FCFA</p>
                <p><strong>Date:</strong> {{ $commande->created_at->format('d/m/Y H:i') }}</p>
            </div>
            
            <div class="col-md-6">
                <h4>Détails Paiement</h4>
                <p><strong>Méthode:</strong> {{ $commande->paiement->methode }}</p>
                <p><strong>Référence:</strong> {{ $commande->paiement->reference }}</p>
                <p><strong>Date:</strong> {{ $commande->paiement->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">Produits commandés</div>
        <div class="card-body">
            <ul class="list-group">
                @foreach($items as $produit)
                <li class="list-group-item">
                    {{ $produit->nom }} - 
                    {{ $produit->pivot->quantite }} x 
                    {{ number_format($produit->pivot->prix_unitaire, 2, ',', ' ') }} FCFA
                </li>
                @endforeach
            </ul>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('commandes.show', $commande->id) }}" class="btn btn-primary">
            <i class="fas fa-file-invoice"></i> Voir ma commande
        </a>
        <a href="{{ route('commandes.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-list"></i> Mes commandes
        </a>
    </div>
</div>
@endsection
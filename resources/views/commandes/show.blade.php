@extends('layouts.app')

@section('styles')
<style>
    /* Styles spécifiques pour les détails de commande */
    .commande-card {
        border-radius: 10px;
        border: 1px solid rgba(42, 127, 58, 0.1);
        transition: all 0.3s;
    }
    
    .commande-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(42, 127, 58, 0.1);
    }
    
    .commande-header {
        background-color: #2a7f3a;
        color: white;
        border-radius: 10px 10px 0 0;
    }
    
    .info-label {
        font-weight: 500;
        color: #2a7f3a;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="card shadow-sm commande-card">
        <div class="card-header commande-header">
            <h1 class="h4 mb-0">
                <i class="bi bi-receipt me-2"></i>Détails de la Commande #{{ $commande->id }}
            </h1>
        </div>
        
        <div class="card-body">
            <div class="mb-4">
                <h5 class="card-title text-success mb-3">
                    <i class="bi bi-info-circle me-2"></i>Informations
                </h5>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <p class="mb-1"><span class="info-label">Statut :</span></p>
                        <span class="badge bg-{{ $commande->statut === 'payée' ? 'success' : 'warning' }}">
                            {{ $commande->statut_libelle }}
                        </span>
                    </div>
                    <div class="col-md-4 mb-3">
                        <p class="mb-1"><span class="info-label">Total :</span></p>
                        <p>{{ $commande->total_formate }}</p>
                    </div>
                    <div class="col-md-4 mb-3">
                        <p class="mb-1"><span class="info-label">Date :</span></p>
                        <p>{{ $commande->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            @if($commande->paiement)
                <div class="mb-4">
                    <h5 class="text-success mb-3">
                        <i class="bi bi-credit-card me-2"></i>Paiement
                    </h5>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <p class="mb-1"><span class="info-label">Méthode :</span></p>
                            <p>{{ $commande->paiement->methode }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <p class="mb-1"><span class="info-label">Référence :</span></p>
                            <p>{{ $commande->paiement->reference }}</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <p class="mb-1"><span class="info-label">Statut :</span></p>
                            <p>{{ $commande->paiement->statut }}</p>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Section Livraison --}}
            @if($commande->statut === 'payée' && $commande->livraison)
                <div class="mb-4">
                    <h5 class="text-success mb-3">
                        <i class="bi bi-truck me-2"></i>Livraison
                    </h5>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <p class="mb-1"><span class="info-label">Statut :</span></p>
                            <span class="badge bg-{{ $commande->livraison->statut === 'livrée' ? 'success' : 'primary' }}">
                                {{ $commande->livraison->statut }}
                            </span>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <p class="mb-1"><span class="info-label">Date prévue :</span></p>
                            @if($commande->livraison->date_livraison)
                                <p>{{ $commande->livraison->date_livraison->format('d/m/Y') }}</p>
                            @else
                                <p class="text-muted">Non définie</p>
                            @endif
                        </div>
                        
                        @if($commande->livraison->commentaire)
                        <div class="col-md-12 mb-3">
                            <p class="mb-1"><span class="info-label">Informations :</span></p>
                            <div class="alert alert-light border">
                                {{ $commande->livraison->commentaire }}
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            @elseif($commande->statut === 'payée')
                <div class="alert alert-info d-flex align-items-center mt-4">
                    <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                    <div>
                        Votre livraison est en cours de préparation.
                    </div>
                </div>
            @endif

            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('commandes.index') }}" class="btn btn-outline-success">
                    <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                </a>
                
                @if($commande->statut === 'payée' && $commande->livraison && $commande->livraison->lien_suivi)
                <a href="{{ $commande->livraison->lien_suivi }}" 
                   target="_blank" 
                   class="btn btn-success">
                    <i class="bi bi-truck me-2"></i>Suivre ma livraison
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
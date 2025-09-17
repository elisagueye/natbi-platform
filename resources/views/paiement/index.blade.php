@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold text-success mb-3">Mes paiements</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/" class="text-success text-decoration-none">Accueil</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mes paiements</li>
                </ol>
            </nav>
        </div>
    </div>

    @forelse($paiements as $paiement)
    <div class="natbi-card card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h3 class="h5 fw-bold text-success mb-1">Paiement #{{ $paiement->id }}</h3>
                    <p class="text-muted mb-2">
                        <i class="bi bi-calendar me-1"></i> 
                        {{ $paiement->created_at->format('d/m/Y à H:i') }}
                    </p>
                    <p class="mb-0">
                        <span class="badge bg-success text-white">
                            {{ $paiement->statut ?? 'Complété' }}
                        </span>
                    </p>
                </div>
                <div>
                    <span class="fw-bold text-success">
                        {{ number_format($paiement->montant, 2, ',', ' ') }} FCFA
                    </span>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <p><strong>Commande associée :</strong> #{{ $paiement->commande->id ?? 'N/A' }}</p>
                    <p><strong>Méthode :</strong> {{ $paiement->methode ?? 'Mobile Money' }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Référence :</strong> {{ $paiement->reference ?? 'N/A' }}</p>
                    <p><strong>Date traitement :</strong> 
                        {{ $paiement->processed_at ? $paiement->processed_at->format('d/m/Y H:i') : 'En attente' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5">
        <div class="natbi-icon-container bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4">
            <i class="bi bi-credit-card fs-3 text-muted"></i>
        </div>
        <h3 class="h4 text-muted mb-3">Aucun paiement effectué</h3>
        <a href="{{ route('catalogue.index') }}" class="btn btn-outline-success">
            <i class="bi bi-basket me-2"></i> Voir le catalogue
        </a>
    </div>
    @endforelse

    @if($paiements->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $paiements->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
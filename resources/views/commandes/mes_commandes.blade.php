@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold text-success mb-3">Mes commandes</h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard" class="text-success text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Mes commandes</li>
                </ol>
            </nav>
        </div>
    </div>

    @forelse($commandes as $commande)
    <div class="natbi-card card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h3 class="h5 fw-bold text-success mb-1">Commande #{{ $commande->id }}</h3>
                    <p class="text-muted mb-2">
                        <i class="bi bi-calendar me-1"></i> 
                        {{ $commande->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>
                <div>
                    <span class="badge rounded-pill 
                        @if($commande->statut === 'payée')
                            bg-success
                        @elseif($commande->statut === 'annulée')
                            bg-secondary
                        @else
                            bg-warning text-dark
                        @endif">
                        {{ ucfirst($commande->statut) }}
                    </span>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-borderless mb-0">
                    <thead class="natbi-bg-primary text-white">
                        <tr>
                            <th>Produit</th>
                            <th class="text-end">Quantité</th>
                            <th class="text-end">Prix unitaire</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($commande->produits as $produit)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($produit->image)
                                    <img src="{{ asset('storage/' . $produit->image) }}" 
                                         alt="{{ $produit->nom }}" 
                                         class="img-thumbnail me-3" 
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                    <div class="natbi-icon-container bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 60px;">
                                        <i class="bi bi-box-seam fs-4 text-success"></i>
                                    </div>
                                    @endif
                                    <div>
                                        <strong>{{ $produit->nom }}</strong>
                                        @if($produit->pivot->variante)
                                        <div class="text-muted small">Variante: {{ $produit->pivot->variante }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="text-end align-middle">{{ $produit->pivot->quantite }}</td>
                            <td class="text-end align-middle">{{ number_format($produit->pivot->prix_unitaire, 2, ',', ' ') }} FCFA</td>
                            <td class="text-end align-middle fw-bold">{{ number_format($produit->pivot->prix_unitaire * $produit->pivot->quantite, 2, ',', ' ') }} FCFA</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total commande</td>
                            <td class="text-end fw-bold text-success">{{ number_format($commande->total, 2, ',', ' ') }} FCFA</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-3">
                @if($commande->statut !== 'payée' && $commande->statut !== 'annulée')
                <form action="{{ route('commandes.cancel', $commande) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-x-circle me-1"></i> Annuler la commande
                    </button>
                </form>
                @else
                <div></div> <!-- Espace vide pour garder l'alignement -->
                @endif

                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" 
                            type="button" 
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                        <i class="bi bi-gear me-1"></i> Actions
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        @if($commande->statut !== 'payée')
                        <li>
                            <a href="{{ route('paiement.form', $commande) }}" class="dropdown-item text-success">
                                <i class="bi bi-credit-card me-2"></i> Payer la commande
                            </a>
                        </li>
                        @endif
                        <li>
                            <form action="{{ route('commandes.destroy', $commande) }}" method="POST">
                                @csrf @method('DELETE')
                                <input type="hidden" name="action" value="hide">
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-eye-slash me-2"></i> Masquer cette commande
                                </button>
                            </form>
                        </li>
                        @if($commande->statut === 'annulée')
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('commandes.destroy', $commande) }}" method="POST">
                                @csrf @method('DELETE')
                                <input type="hidden" name="action" value="delete">
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-trash me-2"></i> Supprimer définitivement
                                </button>
                            </form>
                        </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-5">
        <div class="natbi-icon-container bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4">
            <i class="bi bi-cart-x fs-3 text-muted"></i>
        </div>
        <h3 class="h4 text-muted mb-3">Aucune commande passée</h3>
        <a href="{{ route('catalogue.index') }}" class="btn btn-outline-success">
            <i class="bi bi-basket me-2"></i> Voir le catalogue
        </a>
    </div>
    @endforelse

    @if($commandes->hasPages())
    <div class="d-flex justify-content-center mt-4">
        {{ $commandes->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<style>
    .natbi-card {
        transition: transform 0.3s;
        border-radius: 10px;
    }
    .natbi-card:hover {
        transform: translateY(-5px);
    }
    .natbi-bg-primary {
        background-color: #2a7f3a;
    }
    .natbi-icon-container {
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
    }
    .breadcrumb {
        background-color: transparent;
        padding: 0;
    }
    .breadcrumb-item.active {
        color: #6c757d;
    }
    .img-thumbnail {
        border-radius: 8px;
        border: 1px solid #dee2e6;
    }
    .dropdown-item:active {
        background-color: #2a7f3a;
        color: white;
    }
</style>
@endsection
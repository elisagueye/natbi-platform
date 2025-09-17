@extends('layouts.app')

@section('title', 'Suivi des ventes et stock')

@section('content')
<div class="container py-4">
    <!-- Carte principale -->
    <div class="card border-0 shadow-sm natbi-card">
        <!-- En-tête avec icône bien visible -->
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex align-items-center">
                <div class="natbi-icon-container-lg me-3" style="background-color: rgba(74, 159, 90, 0.15);">
                    <i class="bi bi-graph-up fs-3" style="color: #4a9f5a;"></i>
                </div>
                <div>
                    <h2 class="h4 fw-bold mb-1 text-dark">Suivi des ventes et stock</h2>
                    <p class="small text-muted mb-0">Analyse de vos performances commerciales</p>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            @if($produits->isEmpty())
                <!-- État vide -->
                <div class="text-center py-5 bg-light rounded-3 m-4">
                    <div class="natbi-icon-container-lg mx-auto mb-3" style="background-color: rgba(74, 159, 90, 0.15);">
                        <i class="bi bi-box-seam fs-1" style="color: #4a9f5a;"></i>
                    </div>
                    <h3 class="h5 mb-2">Aucun produit enregistré</h3>
                    <p class="text-muted mb-4">Commencez par ajouter vos produits pour suivre vos ventes</p>
                    <a href="{{ route('produits.create') }}" class="btn btn-success px-4">
                        <i class="bi bi-plus-circle me-2"></i>Ajouter un produit
                    </a>
                </div>
            @else
                <!-- Tableau des ventes -->
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-success text-white">
                            <tr>
                                <th class="ps-4"><i class="bi bi-box-seam me-2"></i>Produit</th>
                                <th><i class="bi bi-tag me-2"></i>Prix unitaire</th>
                                <th><i class="bi bi-box-fill me-2"></i>Stock</th>
                                <th><i class="bi bi-cart-check me-2"></i>Vendus</th>
                                <th class="pe-4"><i class="bi bi-cash-coin me-2"></i>Total généré</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produits as $produit)
                                @php
                                    $quantiteVendue = $produit->commandes->sum('pivot.quantite');
                                    $revenuTotal = $quantiteVendue * $produit->prix;
                                @endphp
                                <tr>
                                    <td class="ps-4 fw-semibold">{{ $produit->nom }}</td>
                                    <td>{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        <span class="badge {{ $produit->stock > 10 ? 'bg-success' : ($produit->stock > 0 ? 'bg-warning' : 'bg-danger') }} bg-opacity-15 text-dark">
                                            {{ $produit->stock }}
                                        </span>
                                    </td>
                                    <td>{{ $quantiteVendue }}</td>
                                    <td class="pe-4 fw-bold">{{ number_format($revenuTotal, 0, ',', ' ') }} FCFA</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <!-- Total général -->
                        <tfoot class="bg-light">
                            @php
                                $totalVentes = $produits->sum(function($produit) {
                                    return $produit->commandes->sum('pivot.quantite');
                                });
                                $totalRevenu = $produits->sum(function($produit) {
                                    return $produit->commandes->sum('pivot.quantite') * $produit->prix;
                                });
                            @endphp
                            <tr>
                                <td class="ps-4 fw-bold">Total</td>
                                <td></td>
                                <td></td>
                                <td class="fw-bold">{{ $totalVentes }}</td>
                                <td class="pe-4 fw-bold text-success">{{ number_format($totalRevenu, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    :root {
        --natbi-primary: #2a7f3a;
        --natbi-secondary: #1e6b2d;
        --natbi-icon-color: #4a9f5a; /* Vert plus clair pour les icônes */
    }
    
    /* Conteneur d'icône bien visible */
    .natbi-icon-container-lg {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Styles Nat-Bi */
    .natbi-card {
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .natbi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1) !important;
    }
    
    /* Bouton */
    .btn-success {
        background-color: var(--natbi-primary);
        border-color: var(--natbi-primary);
        transition: all 0.2s ease;
    }
    
    .btn-success:hover {
        background-color: var(--natbi-secondary);
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(42, 127, 58, 0.3);
    }
    
    /* Tableau */
    .table-hover tbody tr {
        transition: background-color 0.2s ease;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(42, 127, 58, 0.05) !important;
    }
    
    /* Badges de stock */
    .badge {
        padding: 0.35em 0.65em;
        font-weight: 500;
        border: 1px solid transparent;
    }
    
    .bg-success {
        background-color: var(--natbi-primary) !important;
    }
    
    /* Total */
    tfoot tr {
        border-top: 2px solid var(--natbi-primary);
    }
    
    /* Icônes dans le tableau */
    .table th i {
        margin-right: 0.5rem;
        color: rgba(255,255,255,0.8);
    }
</style>
@endsection
@extends('layouts.app')

@section('title', 'Mes Produits')

@section('content')
<div class="container py-4">
    <!-- Carte principale -->
    <div class="card border-0 shadow-sm natbi-card">
        <!-- En-tête avec icône bien visible -->
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <div class="natbi-icon-container-lg me-3" style="background-color: rgba(74, 159, 90, 0.15);">
                        <i class="bi bi-basket fs-3" style="color: #4a9f5a;"></i>
                    </div>
                    <div>
                        <h2 class="h4 fw-bold mb-1 text-dark">Mes Produits</h2>
                        <p class="small text-muted mb-0">Liste de tous vos produits enregistrés</p>
                    </div>
                </div>
                <a href="{{ route('produits.create') }}" class="btn btn-success px-4">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter un produit
                </a>
            </div>
        </div>

        <div class="card-body p-0">
            @if($produits->isEmpty())
                <!-- État vide -->
                <div class="text-center py-5 bg-light rounded-3 m-4">
                    <div class="natbi-icon-container-lg mx-auto mb-3" style="background-color: rgba(74, 159, 90, 0.15);">
                        <i class="bi bi-basket fs-1" style="color: #4a9f5a;"></i>
                    </div>
                    <h3 class="h5 mb-2">Aucun produit enregistré</h3>
                    <p class="text-muted mb-4">Commencez par ajouter votre premier produit</p>
                    <a href="{{ route('produits.create') }}" class="btn btn-success px-4">
                        <i class="bi bi-plus-circle me-2"></i>Ajouter un produit
                    </a>
                </div>
            @else
                <!-- Tableau des produits -->
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-success text-white">
                            <tr>
                                <th class="ps-4"><i class="bi bi-image me-2"></i>Image</th>
                                <th><i class="bi bi-card-heading me-2"></i>Nom</th>
                                <th><i class="bi bi-cash-stack me-2"></i>Prix</th>
                                <th><i class="bi bi-box-seam me-2"></i>Quantité</th>
                                <th><i class="bi bi-boxes me-2"></i>Stock</th>
                                <th><i class="bi bi-tags me-2"></i>Catégorie</th>
                                <th><i class="bi bi-telephone me-2"></i>Téléphone</th>
                                <th class="pe-4"><i class="bi bi-gear me-2"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produits as $produit)
                                <tr>
                                    <td class="ps-4 text-center">
                                        @if($produit->image)
                                            <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->nom }}" 
                                                 class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <span class="text-muted small">Aucune image</span>
                                        @endif
                                    </td>
                                    <td class="fw-semibold">{{ $produit->nom }}</td>
                                    <td>{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ $produit->quantite }}</td>
                                    <td>{{ $produit->stock }}</td>
                                    <td>{{ $produit->categorie }}</td>
                                    <td>{{ $produit->telephone }}</td>
                                    <td class="pe-4">
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('produits.edit', $produit) }}" 
                                               class="btn btn-sm btn-outline-primary"
                                               title="Modifier">
                                               <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('produits.destroy', $produit) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Supprimer"
                                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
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
        --natbi-icon-color: #4a9f5a;
    }
    
    /* Conteneur d'icône */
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
    
    /* Boutons d'action */
    .btn-outline-primary, .btn-outline-danger {
        border-width: 1px;
        padding: 0.25rem 0.5rem;
    }
    
    .btn-outline-primary {
        color: #0d6efd;
        border-color: #0d6efd;
    }
    
    .btn-outline-danger {
        color: #dc3545;
        border-color: #dc3545;
    }
    
    .bg-success {
        background-color: var(--natbi-primary) !important;
    }
    
    /* Image produit */
    .img-thumbnail {
        padding: 0.25rem;
        background-color: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        transition: transform 0.2s ease;
    }
    
    .img-thumbnail:hover {
        transform: scale(1.05);
    }
</style>
@endsection
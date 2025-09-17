@extends('layouts.app')

@section('title', 'Catalogue des produits')

@section('content')
<!-- Liens Bootstrap complets -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<div class="container py-5"style="background-color: rgba(210, 218, 211, 0.69); border-radius: 12px 12px 12px 12px;">
    <!-- En-tête du catalogue -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5">
        <div class="mb-3 mb-md-0">
            <h1 class="h3 fw-bold mb-1" style="color: #2c3e50;">Catalogue des produits</h1>
            <p class="text-muted mb-0">Nos produits biologiques certifiés</p>
        </div>
        <div class="d-flex align-items-center">
            <span class="badge me-3" style="background-color: rgba(42, 127, 58, 0.1); color: #2a7f3a;">
                {{ $produits->count() }} produits disponibles
            </span>
            <a href="{{ route('panier.afficher') }}" class="btn position-relative" style="background-color: #2a7f3a; color: white;">
                <i class="bi bi-cart3 me-2"></i>Panier
                @if(isset($panierCount) && $panierCount > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: #dc3545;">
                        {{ $panierCount }}
                    </span>
                @endif
            </a>
        </div>
    </div>

    <!-- Grille des produits -->
    <div class="row g-4">
        @foreach($produits as $produit)
            <div class="col-md-4 col-lg-3">
                <div class="card h-100 border-0 shadow-sm" style="border-radius: 12px; transition: all 0.3s;">
                    <!-- Image du produit -->
                    <div style="position: relative; overflow: hidden;">
                        @if($produit->image)
                            <img src="{{ asset('storage/' . $produit->image) }}" 
                                 class="card-img-top" 
                                 alt="{{ $produit->nom }}"
                                 style="height: 180px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center" 
                                 style="height: 180px; background-color: #f8f9fa;">
                                <i class="bi bi-image text-muted fs-1"></i>
                            </div>
                        @endif
                        <!-- Badge de stock -->
                        <span class="badge position-absolute" 
                              style="top: 10px; right: 10px; {{ $produit->stock > 10 ? 'background-color: #2a7f3a' : ($produit->stock > 0 ? 'background-color: #fd7e14' : 'background-color: #dc3545') }}">
                            {{ $produit->stock }} en stock
                        </span>
                    </div>

                    <!-- Corps de la carte -->
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-1" style="color: #2c3e50;">{{ $produit->nom }}</h5>
                        <p class="card-text text-muted small mb-2">{{ Str::limit($produit->description, 60) }}</p>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="h5 fw-bold mb-0" style="color: #2a7f3a;">
                                    {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
                                </span>
                                <span class="text-muted small ms-1">/Kg</span>
                            </div>
                            @if($produit->categorie)
                                <span class="badge" style="background-color: rgba(13, 202, 240, 0.1); color: #0dcaf0;">{{ $produit->categorie }}</span>
                            @endif
                        </div>

                        <!-- Formulaire d'ajout au panier -->
                        <form method="POST" action="{{ route('panier.ajouter', $produit) }}">
                            @csrf
                            <div class="input-group mb-2">
                                <input type="number" 
                                       name="quantite" 
                                       min="1" 
                                       max="{{ $produit->stock }}" 
                                       value="1" 
                                       class="form-control form-control-sm"
                                       style="max-width: 70px; text-align: center;"
                                       aria-label="Quantité">
                                <button type="submit" class="btn btn-sm" style="background-color: #2a7f3a; color: white;">
                                    <i class="bi bi-cart-plus me-1"></i>Ajouter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Scripts Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }

    /* Style pour mobile */
    @media (max-width: 768px) {
        .card {
            margin-bottom: 20px;
        }
    }
</style>
@endsection
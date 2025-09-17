@extends('layouts.app')

@section('title', 'Mon panier')

@section('content')
<!-- Liens Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0" style="color: #2c3e50;">
                    <i class="bi bi-cart3 me-2"></i>Mon panier
                </h2>
                <span class="badge" style="background-color: rgba(42, 127, 58, 0.1); color: #2a7f3a;">
                    {{ count(session('panier', [])) }} article(s)
                </span>
            </div>

            @if(session('panier'))
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="border-0">Produit</th>
                                    <th class="border-0 text-center">Quantité</th>
                                    <th class="border-0 text-end">Prix unitaire</th>
                                    <th class="border-0 text-end">Total</th>
                                    <th class="border-0"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach(session('panier') as $id => $item)
                                    @php 
                                        $itemTotal = $item['prix'] * $item['quantite'];
                                        $total += $itemTotal;
                                    @endphp
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                @if(isset($item['image']))
                                                <img src="{{ asset('storage/'.$item['image']) }}" 
                                                     class="rounded me-3" 
                                                     style="width: 60px; height: 60px; object-fit: cover;">
                                                @endif
                                                <div>
                                                    <h6 class="mb-0">{{ $item['nom'] }}</h6>
                                                    @if(isset($item['categorie']))
                                                    <span class="badge bg-info bg-opacity-10 text-info small">
                                                        {{ $item['categorie'] }}
                                                    </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle text-center">
                                            <form method="POST" action="{{ route('panier.maj', $id) }}" class="d-inline">
                                                @csrf
                                                <div class="input-group input-group-sm" style="width: 100px;">
                                                    <input type="number" 
                                                           name="quantite" 
                                                           value="{{ $item['quantite'] }}" 
                                                           min="1" 
                                                           class="form-control text-center">
                                                    <button type="submit" class="btn btn-outline-secondary">
                                                        <i class="bi bi-arrow-clockwise"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="align-middle text-end">
                                            {{ number_format($item['prix'], 0, ',', ' ') }} FCFA
                                        </td>
                                        <td class="align-middle text-end fw-bold">
                                            {{ number_format($itemTotal, 0, ',', ' ') }} FCFA
                                        </td>
                                        <td class="align-middle text-end">
                                            <a href="{{ route('panier.supprimer', $id) }}" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <form method="POST" action="{{ route('panier.vider') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-cart-x me-1"></i> Vider le panier
                                </button>
                            </form>
                        </div>
                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <h4 class="mb-3">
                                <span class="text-muted me-2">Total :</span>
                                <span style="color: #2a7f3a;">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                            </h4>
                            <form method="POST" action="{{ route('panier.valider') }}">
                                @csrf
                                <button type="submit" class="btn btn-success py-2 px-4">
                                    <i class="bi bi-check-circle me-2"></i> Valider la commande
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="bi bi-cart-x text-muted" style="font-size: 3rem;"></i>
                    <h4 class="mt-3" style="color: #2c3e50;">Votre panier est vide</h4>
                    <p class="text-muted">Commencez vos achats pour découvrir nos produits</p>
                    <a href="{{ route('catalogue.index') }}" class="btn btn-success mt-2">
                        <i class="bi bi-basket me-2"></i> Voir le catalogue
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Scripts Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .card {
        border-radius: 10px;
    }
    
    .btn-success {
        background-color: #2a7f3a;
        border-color: #2a7f3a;
    }
    
    .btn-success:hover {
        background-color: #1e6b2d;
        border-color: #1e6b2d;
    }
    
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }
    
    .bg-opacity-10 {
        background-color: rgba(var(--bs-primary-rgb), 0.1) !important;
    }
</style>
@endsection
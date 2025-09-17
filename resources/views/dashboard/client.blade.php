@extends('layouts.app')

@section('title', 'Tableau de bord - Client')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center bg-white p-4 rounded-3 shadow-sm">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <div class="natbi-icon-container bg-success bg-opacity-10 rounded-circle me-3">
                        <i class="bi bi-person-badge fs-3 text-success"></i>
                    </div>
                    <div>
                        <h1 class="h4 mb-0 fw-bold">Tableau de bord client</h1>
                        <p class="text-muted mb-0">Bienvenue, {{ auth()->user()->name }}</p>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <span class="badge natbi-bg-primary text-white px-3 py-2">
                        <i class="bi bi-calendar-check me-2"></i> {{ now()->format('d/m/Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <!-- Commandes -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-success bg-opacity-10 rounded-circle mb-3">
                        <i class="bi bi-basket-fill fs-3 text-success"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Commandes</h3>
                    <p class="display-6 fw-bold text-success mb-2">{{ auth()->user()->commandes()->count() }}</p>
                    <a href="{{ route('commandes.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                        Voir <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Paiements -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-primary bg-opacity-10 rounded-circle mb-3">
                        <i class="bi bi-cash-stack fs-3 text-primary"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Total payé</h3>
                    <p class="display-6 fw-bold text-primary mb-2">{{ number_format(auth()->user()->commandes()->where('statut', 'payée')->sum('total'), 0, ',', ' ') }} FCFA</p>
                    <a href="{{ route('commandes.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        Historique <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Nouveau statut optionnel -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-warning bg-opacity-10 rounded-circle mb-3">
                        <i class="bi bi-star-fill fs-3 text-warning"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Statut client</h3>
                    <p class="display-6 fw-bold text-warning mb-2">Premium</p>
                    <a href="#" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                        Avantages <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Points fidélité -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-info bg-opacity-10 rounded-circle mb-3">
                        <i class="bi bi-gift-fill fs-3 text-info"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Points fidélité</h3>
                    <p class="display-6 fw-bold text-info mb-2">1 250 pts</p>
                    <a href="#" class="btn btn-sm btn-outline-info rounded-pill px-3">
                        Échanger <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="natbi-card card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h3 class="h5 mb-0 fw-bold">Actions rapides</h3>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <!-- Nouvelle commande -->
                        <div class="col-xl-3 col-md-6">
                            <a href="{{ route('produits.index') }}" class="d-block p-4 text-center rounded border action-card">
                                <div class="natbi-icon-container bg-success bg-opacity-10 rounded-circle mb-3 mx-auto">
                                    <i class="bi bi-plus-circle-fill fs-3 text-success"></i>
                                </div>
                                <h4 class="h6 fw-bold mb-2">Nouvelle commande</h4>
                                <p class="small text-muted mb-0">Parcourir le catalogue</p>
                            </a>
                        </div>
                        
                        <!-- Profil -->
                        <div class="col-xl-3 col-md-6">
                            <a href="{{ route('profile.edit') }}" class="d-block p-4 text-center rounded border action-card">
                                <div class="natbi-icon-container bg-primary bg-opacity-10 rounded-circle mb-3 mx-auto">
                                    <i class="bi bi-person-gear fs-3 text-primary"></i>
                                </div>
                                <h4 class="h6 fw-bold mb-2">Mon profil</h4>
                                <p class="small text-muted mb-0">Modifier mes informations</p>
                            </a>
                        </div>
                        
                        <!-- Support -->
                        <div class="col-xl-3 col-md-6">
                            <a href="{{ route('support.create') }}" class="d-block p-4 text-center rounded border action-card">
                                <div class="natbi-icon-container bg-warning bg-opacity-10 rounded-circle mb-3 mx-auto">
                                    <i class="bi bi-question-circle-fill fs-3 text-warning"></i>
                                </div>
                                <h4 class="h6 fw-bold mb-2">Support</h4>
                                <p class="small text-muted mb-0">Contacter l'assistance</p>
                            </a>
                        </div>
                        
                        <!-- Documents -->
                        <div class="col-xl-3 col-md-6">
                            <a href="#" class="d-block p-4 text-center rounded border action-card">
                                <div class="natbi-icon-container bg-info bg-opacity-10 rounded-circle mb-3 mx-auto">
                                    <i class="bi bi-file-earmark-text-fill fs-3 text-info"></i>
                                </div>
                                <h4 class="h6 fw-bold mb-2">Mes documents</h4>
                                <p class="small text-muted mb-0">Factures et reçus</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="natbi-card card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="h5 mb-0 fw-bold">Dernières commandes</h3>
                        <a href="{{ route('commandes.index') }}" class="btn btn-sm btn-success">Voir tout</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>N° Commande</th>
                                    <th>Date</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(auth()->user()->commandes()->latest()->take(5)->get() as $commande)
                                <tr>
                                    <td>#{{ $commande->id }}</td>
                                    <td>{{ $commande->created_at->format('d/m/Y') }}</td>
                                    <td>{{ number_format($commande->total, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        <span class="badge bg-{{ $commande->statut === 'payée' ? 'success' : 'warning' }}">
                                            {{ ucfirst($commande->statut) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('commandes.show', $commande) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye-fill"></i> Détails
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="bi bi-cart-x fs-1 text-muted"></i>
                                        <p class="mt-2">Aucune commande récente</p>
                                        <a href="{{ route('produits.index') }}" class="btn btn-success mt-2">
                                            <i class="bi bi-cart-plus"></i> Passer une commande
                                        </a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.natbi-card {
    transition: transform 0.3s;
    border-radius: 10px;
    border: none;
}

.natbi-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.natbi-icon-container {
    width: 70px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.natbi-bg-primary {
    background-color: #2a7f3a;
}

.action-card {
    transition: all 0.3s;
    text-decoration: none;
    color: inherit;
    border: 1px solid rgba(0,0,0,0.1) !important;
}

.action-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border-color: #2a7f3a !important;
}

.btn-success {
    background-color: #2a7f3a;
    border-color: #2a7f3a;
}

.btn-success:hover {
    background-color: #1e6b2d;
    border-color: #1e6b2d;
}

.bg-opacity-10 {
    background-color: rgba(0,0,0,0.05);
}

.bg-success.bg-opacity-10 {
    background-color: rgba(42, 127, 58, 0.1);
}

.bg-primary.bg-opacity-10 {
    background-color: rgba(13, 110, 253, 0.1);
}

.bg-warning.bg-opacity-10 {
    background-color: rgba(255, 193, 7, 0.1);
}

.bg-info.bg-opacity-10 {
    background-color: rgba(13, 202, 240, 0.1);
}
</style>
@endsection
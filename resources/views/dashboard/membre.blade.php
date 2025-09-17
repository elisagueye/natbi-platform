@extends('layouts.app')

@section('title', 'Tableau de bord - Membre')

@section('content')
<div class="container py-4">
    <!-- En-tête amélioré -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 p-4 bg-white rounded shadow-sm natbi-card">
        <div class="d-flex align-items-center mb-3 mb-md-0">
            <div class="natbi-icon-container bg-success bg-opacity-10 me-3">
                <i class="bi bi-person-badge fs-3 text-success"></i>
            </div>
            <div>
                <h1 class="h4 fw-bold mb-1 text-dark">Tableau de bord</h1>
                <p class="small text-muted mb-0">Bienvenue, {{ auth()->user()->name }} - Vos statistiques personnelles</p>
            </div>
        </div>
        <div class="d-flex align-items-center">
            <span class="badge natbi-bg-primary text-white fs-6 px-3 py-2">
                <i class="bi bi-calendar-check me-1"></i> Màj : {{ now()->format('d/m/Y') }}
            </span>
        </div>
    </div>

    <!-- Cartes de statistiques améliorées -->
    <div class="row g-4 mb-4">
        <!-- Produits publiés -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-success bg-opacity-10 mb-3">
                        <i class="bi bi-basket-fill fs-3 text-success"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Produits publiés</h3>
                    <p class="display-6 fw-bold text-success mb-1">{{ auth()->user()->produits()->count() }}</p>
                    <a href="{{ route('membre.produits.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                        Voir <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Projets soumis -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-primary bg-opacity-10 mb-3">
                        <i class="bi bi-lightbulb-fill fs-3 text-primary"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Projets soumis</h3>
                    <p class="display-6 fw-bold text-primary mb-1">{{ auth()->user()->projets()->count() }}</p>
                    <a href="{{ route('membre.projets.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        Voir <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Montant des cotisations -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-warning bg-opacity-10 mb-3">
                        <i class="bi bi-cash-stack fs-3 text-warning"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Cotisations</h3>
                    <p class="display-6 fw-bold text-warning mb-1">{{ number_format(auth()->user()->cotisations()->sum('montant'), 0, ',', ' ') }} FCFA</p>
                    <a href="{{ route('membre.cotisations.index') }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                        Historique <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Activités participées -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-info bg-opacity-10 mb-3">
                        <i class="bi bi-calendar-check-fill fs-3 text-info"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Activités</h3>
                    <p class="display-6 fw-bold text-info mb-1">{{ auth()->user()->participations()->count() }}</p>
                    <a href="{{ route('membre.participations.index') }}" class="btn btn-sm btn-outline-info rounded-pill px-3">
                        Participer <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section d'actions rapides améliorée -->
    <div class="card border-0 shadow-sm mb-4 natbi-card">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h3 class="h5 mb-0 fw-bold">Actions rapides</h3>
            <span class="badge natbi-bg-primary">Accès direct</span>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <!-- Ajouter un produit -->
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('membre.produits.create') }}" class="action-card d-block p-4 text-center rounded border hover-shadow">
                        <div class="natbi-icon-container bg-success bg-opacity-10 mb-3 mx-auto">
                            <i class="bi bi-plus-circle-fill fs-3 text-success"></i>
                        </div>
                        <h4 class="h6 fw-bold mb-2">Ajouter un produit</h4>
                        <p class="small text-muted mb-0">Publiez vos produits agricoles</p>
                    </a>
                </div>
                
                <!-- Proposer un projet -->
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('membre.projets.create') }}" class="action-card d-block p-4 text-center rounded border hover-shadow">
                        <div class="natbi-icon-container bg-primary bg-opacity-10 mb-3 mx-auto">
                            <i class="bi bi-lightbulb-fill fs-3 text-primary"></i>
                        </div>
                        <h4 class="h6 fw-bold mb-2">Proposer un projet</h4>
                        <p class="small text-muted mb-0">Soumettez vos initiatives</p>
                    </a>
                </div>
                
                <!-- Faire une cotisation -->
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('membre.cotisations.create') }}" class="action-card d-block p-4 text-center rounded border hover-shadow">
                        <div class="natbi-icon-container bg-warning bg-opacity-10 mb-3 mx-auto">
                            <i class="bi bi-cash-coin fs-3 text-warning"></i>
                        </div>
                        <h4 class="h6 fw-bold mb-2">Faire une cotisation</h4>
                        <p class="small text-muted mb-0">Contribuez à la coopérative</p>
                    </a>
                </div>
                
                <!-- Participer à une activité -->
                <div class="col-xl-3 col-md-6">
                    <a href="{{ route('membre.participations.index') }}" class="action-card d-block p-4 text-center rounded border hover-shadow">
                        <div class="natbi-icon-container bg-info bg-opacity-10 mb-3 mx-auto">
                            <i class="bi bi-calendar-event fs-3 text-info"></i>
                        </div>
                        <h4 class="h6 fw-bold mb-2">Participer</h4>
                        <p class="small text-muted mb-0">Activités à venir</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section des dernières activités (nouvelle section ajoutée) -->
    <div class="card border-0 shadow-sm natbi-card">
        <div class="card-header bg-white border-0 py-3">
            <h3 class="h5 mb-0 fw-bold">Vos dernières activités</h3>
        </div>
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                <!-- Exemple d'item d'activité -->
                <div class="list-group-item border-0 py-3 px-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                            <i class="bi bi-basket-fill text-success"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-1 fw-bold">Nouveau produit ajouté</h5>
                            <p class="mb-0 small text-muted">Mangues bio - Ajouté le 15/06/2025</p>
                        </div>
                        <span class="badge bg-success bg-opacity-10 text-success">Terminé</span>
                    </div>
                </div>
                
                <!-- Autre item -->
                <div class="list-group-item border-0 py-3 px-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                            <i class="bi bi-lightbulb-fill text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-1 fw-bold">Projet en revue</h5>
                            <p class="mb-0 small text-muted">Serre agricole - Soumis le 10/06/2025</p>
                        </div>
                        <span class="badge bg-primary bg-opacity-10 text-primary">En cours</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white border-0 py-3 text-center">
            <a href="#" class="btn btn-sm btn-outline-secondary">Voir toutes les activités</a>
        </div>
    </div>
</div>

<style>
    /* Styles cohérents avec public.blade.php */
    .natbi-card {
        transition: transform 0.3s ease;
        border-radius: 10px;
    }
    .natbi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .action-card {
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.1);
        text-decoration: none;
        color: inherit;
    }
    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border-color: var(--natbi-primary);
    }
    .hover-shadow {
        transition: box-shadow 0.3s ease;
    }
    .hover-shadow:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    /* Couleurs cohérentes */
    :root {
        --natbi-primary: #2a7f3a;
    }
    .btn-outline-success {
        color: var(--natbi-primary);
        border-color: var(--natbi-primary);
    }
    .btn-outline-success:hover {
        background-color: var(--natbi-primary);
        color: white;
    }
</style>
@endsection
@extends('layouts.app')

@section('title', 'Rapport Global')

@section('content')
<div class="container py-4">
    <!-- En-tête avec icône et badge -->
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white rounded shadow-sm">
        <div class="d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                <i class="bi bi-graph-up text-primary" style="font-size: 1.5rem;"></i>
            </div>
            <div>
                <h2 class="h4 mb-1">Rapport Global Administrateur</h2>
                <p class="small text-muted mb-0">Statistiques complètes de la plateforme</p>
            </div>
        </div>
        <span class="badge text-white fs-6" style="background-color: #2a7f3a;">Mise à jour : {{ now()->format('d/m/Y') }}</span>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-4">
        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="h6 text-muted mb-2">Utilisateurs</h3>
                            <h2 class="h3 mb-0">{{ $nbUsers }}</h2>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-people-fill text-primary" style="font-size: 1.25rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="h6 text-muted mb-2">Produits</h3>
                            <h2 class="h3 mb-0">{{ $nbProduits }}</h2>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-basket-fill text-success" style="font-size: 1.25rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="h6 text-muted mb-2">Stock Total</h3>
                            <h2 class="h3 mb-0">{{ $stockTotal }}</h2>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-box-seam-fill text-warning" style="font-size: 1.25rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="h6 text-muted mb-2">Cotisations</h3>
                            <h2 class="h3 mb-0">{{ $nbCotisations }}</h2>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-cash-stack text-info" style="font-size: 1.25rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="h6 text-muted mb-2">Projets</h3>
                            <h2 class="h3 mb-0">{{ $nbProjets }}</h2>
                        </div>
                        <div class="bg-danger bg-opacity-10 p-3 rounded">
                            <i class="bi bi-lightbulb-fill text-danger" style="font-size: 1.25rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="h6 text-muted mb-2">Participations</h3>
                            <h2 class="h3 mb-0">{{ $nbParticipations }}</h2>
                        </div>
                        <div class="bg-secondary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-calendar-check-fill text-secondary" style="font-size: 1.25rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bouton de génération -->
    <div class="text-center mt-4">
        <form action="{{ route('admin.rapports.generate') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-success px-4 py-2">
                <i class="bi bi-file-earmark-pdf-fill me-2"></i> Générer le rapport PDF
            </button>
        </form>
    </div>
</div>

<style>
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .bg-opacity-10 {
        background-color: rgba(var(--bs-primary-rgb), 0.1);
    }
</style>
@endsection
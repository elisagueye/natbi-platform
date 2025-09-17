@extends('layouts.app')

@section('title', 'Tableau de bord - Investisseur')

@section('content')
<div class="container-fluid py-4">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center bg-white p-4 rounded-3 shadow-sm">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <div class="natbi-icon-container bg-success bg-opacity-10 rounded-circle me-3">
                        <i class="bi bi-graph-up fs-3 text-success"></i>
                    </div>
                    <div>
                        <h1 class="h4 mb-0 fw-bold">Tableau de bord investisseur</h1>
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
        <!-- Projets financés -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-success bg-opacity-10 rounded-circle mb-3">
                        <i class="bi bi-lightbulb fs-3 text-success"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Projets financés</h3>
                    <p class="display-6 fw-bold text-success mb-2">{{ auth()->user()->projetsInvestis()->count() }}</p>
                    <a href="{{ route('investissements.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                        Voir <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Montant investi -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-primary bg-opacity-10 rounded-circle mb-3">
                        <i class="bi bi-cash-stack fs-3 text-primary"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Total investi</h3>
                    <p class="display-6 fw-bold text-primary mb-2">
                        {{ number_format(auth()->user()->projetsInvestis->sum('pivot.montant_investi'), 0, ',', ' ') }} FCFA
                    </p>
                    <a href="{{ route('investissements.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                        Historique <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Retour sur investissement -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-warning bg-opacity-10 rounded-circle mb-3">
                        <i class="bi bi-arrow-up-right fs-3 text-warning"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">ROI moyen</h3>
                    <p class="display-6 fw-bold text-warning mb-2">
                        @if(auth()->user()->projetsInvestis()->count() > 0)
                            {{ number_format(auth()->user()->projetsInvestis->avg('pivot.taux_rendement'), 1) }}%
                        @else
                            19%
                        @endif
                    </p>
                    <a href="{{ route('investisseur.rapports.index') }}" class="btn btn-sm btn-outline-warning rounded-pill px-3">
                        Détails <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Gains estimés -->
        <div class="col-md-6 col-lg-3">
            <div class="natbi-card card h-100 border-0 shadow-sm">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-info bg-opacity-10 rounded-circle mb-3">
                        <i class="bi bi-graph-up-arrow fs-3 text-info"></i>
                    </div>
                    <h3 class="h5 text-muted mb-2">Gains estimés</h3>
                    <p class="display-6 fw-bold text-info mb-2">
                        @php
                            $totalGains = 0;
                            if(auth()->user()->projetsInvestis()->count() > 0) {
                                $totalGains = auth()->user()->projetsInvestis->sum(function($projet) {
                                    return $projet->pivot->montant_investi * ($projet->pivot->taux_rendement / 100);
                                });
                            }
                            echo number_format($totalGains, 0, ',', ' ').' FCFA';
                        @endphp
                    </p>
                    <a href="{{ route('investisseur.rapports.index') }}" class="btn btn-sm btn-outline-info rounded-pill px-3">
                        Projections <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Reste du template (identique à la version précédente) -->
    <!-- ... -->
</div>
@endsection
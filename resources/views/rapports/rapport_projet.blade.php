@extends('layouts.app')

@section('title', 'Rapport des Projets')

@section('content')
<div class="container py-4">
    <!-- En-tête -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5">
        <div>
            <h1 class="h3 fw-bold text-success mb-2">
                <i class="bi bi-file-earmark-text me-2"></i>Rapport des Projets
            </h1>
            <p class="text-muted mb-0">Synthèse des projets pour {{ $user->name }}</p>
        </div>
        <a href="{{ route('investisseur.rapport.pdf') }}" class="btn btn-success mt-3 mt-md-0">
            <i class="bi bi-file-earmark-pdf-fill me-2"></i>Générer PDF
        </a>
    </div>

    <!-- Informations investisseur -->
    <div class="card border-0 shadow-sm mb-4 natbi-card">
        <div class="card-header natbi-bg-primary text-white d-flex align-items-center">
            <i class="bi bi-person-badge fs-5 me-2"></i>
            <h2 class="h5 mb-0">Informations investisseur</h2>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3 mb-md-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                            <i class="bi bi-person text-success"></i>
                        </div>
                        <div>
                            <p class="mb-0 text-muted small">Nom complet</p>
                            <p class="mb-0 fw-bold">{{ $user->name }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                            <i class="bi bi-envelope text-success"></i>
                        </div>
                        <div>
                            <p class="mb-0 text-muted small">Adresse email</p>
                            <p class="mb-0 fw-bold">{{ $user->email }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Projets financés -->
    <div class="card border-0 shadow-sm mb-4 natbi-card">
        <div class="card-header natbi-bg-primary text-white d-flex align-items-center">
            <i class="bi bi-lightbulb fs-5 me-2"></i>
            <h2 class="h5 mb-0">Projets financés</h2>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Titre du projet</th>
                            <th>Montant investi (FCFA)</th>
                            <th>Membre porteur</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($projets as $index => $projet)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $projet->titre }}</td>
                            <td>{{ number_format($projet->pivot->montant_investi, 0, ',', ' ') }}</td>
                            <td>{{ $projet->membre->name }}</td>
                            <td>
                                <span class="badge {{ $projet->statut === 'termine' ? 'bg-success bg-opacity-10 text-dark border border-success' : 'bg-primary bg-opacity-10 text-dark border border-primary' }}">
                                    {{ ucfirst($projet->statut) }}
                                </span>
                            </td>
                        </tr>
                        @php $total += $projet->pivot->montant_investi; @endphp
                        @endforeach
                        <tr class="bg-light">
                            <td colspan="2" class="fw-bold">Total investi</td>
                            <td colspan="3" class="fw-bold text-success">{{ number_format($total, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 natbi-card">
                <div class="card-header natbi-bg-primary text-white d-flex align-items-center">
                    <i class="bi bi-check-circle fs-5 me-2"></i>
                    <h2 class="h5 mb-0">Projets terminés</h2>
                </div>
                <div class="card-body text-center py-4">
                    <div class="natbi-icon-container bg-success bg-opacity-10 mb-3 mx-auto">
                        <i class="bi bi-check-lg text-success fs-1"></i>
                    </div>
                    <p class="h2 fw-bold text-success">{{ $projets->where('statut', 'termine')->count() }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100 natbi-card">
                <div class="card-header natbi-bg-primary text-white d-flex align-items-center">
                    <i class="bi bi-arrow-repeat fs-5 me-2"></i>
                    <h2 class="h5 mb-0">Projets en cours</h2>
                </div>
                <div class="card-body text-center py-4">
                    <div class="natbi-icon-container bg-primary bg-opacity-10 mb-3 mx-auto">
                        <i class="bi bi-hourglass text-primary fs-1"></i>
                    </div>
                    <p class="h2 fw-bold text-primary">{{ $projets->where('statut', '!=', 'termine')->count() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .natbi-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 10px;
        overflow: hidden;
    }
    .natbi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .natbi-card .card-header {
        border-bottom: none;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(42, 127, 58, 0.05);
    }
    .natbi-icon-container {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .natbi-bg-primary {
        background-color: #2a7f3a;
    }
</style>
@endsection
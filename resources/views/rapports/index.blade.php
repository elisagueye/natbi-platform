@extends('layouts.app')

@section('title', 'Mon Rapport Individuel')

@section('content')
<div class="container py-4">
    <!-- En-tête amélioré -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-5">
        <div>
            <h1 class="h3 fw-bold text-success mb-2">
                <i class="bi bi-file-earmark-text me-2"></i>Mon Rapport Individuel
            </h1>
            <p class="text-muted mb-0">Synthèse complète de vos activités dans la coopérative</p>
        </div>
        <form action="{{ route('membre.rapports.generer') }}" method="POST" target="_blank" class="mt-3 mt-md-0">
            @csrf
            <button type="submit" class="btn btn-success">
                <i class="bi bi-file-earmark-pdf-fill me-2"></i>Exporter en PDF
            </button>
        </form>
    </div>

    <!-- Informations personnelles -->
    <div class="card border-0 shadow-sm mb-4 natbi-card">
        <div class="card-header natbi-bg-primary text-white d-flex align-items-center">
            <i class="bi bi-person-badge fs-5 me-2"></i>
            <h2 class="h5 mb-0">Informations personnelles</h2>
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

    <!-- Statistiques rapides -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 natbi-card">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-success bg-opacity-10 mb-3 mx-auto">
                        <i class="bi bi-basket text-success fs-3"></i>
                    </div>
                    <h3 class="h6 text-muted mb-2">Produits</h3>
                    <p class="h4 fw-bold text-success mb-1">{{ $produits->count() }}</p>
                    <p class="small text-muted mb-0">enregistrés</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 natbi-card">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-primary bg-opacity-10 mb-3 mx-auto">
                        <i class="bi bi-lightbulb text-primary fs-3"></i>
                    </div>
                    <h3 class="h6 text-muted mb-2">Projets</h3>
                    <p class="h4 fw-bold text-primary mb-1">{{ $projets->count() }}</p>
                    <p class="small text-muted mb-0">soumis</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 natbi-card">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-warning bg-opacity-10 mb-3 mx-auto">
                        <i class="bi bi-cash-coin text-warning fs-3"></i>
                    </div>
                    <h3 class="h6 text-muted mb-2">Cotisations</h3>
                    <p class="h4 fw-bold text-warning mb-1">{{ number_format($cotisations->sum('montant'), 0, ',', ' ') }}</p>
                    <p class="small text-muted mb-0">FCFA total</p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100 natbi-card">
                <div class="card-body text-center p-4">
                    <div class="natbi-icon-container bg-info bg-opacity-10 mb-3 mx-auto">
                        <i class="bi bi-calendar-event text-info fs-3"></i>
                    </div>
                    <h3 class="h6 text-muted mb-2">Activités</h3>
                    <p class="h4 fw-bold text-info mb-1">{{ $participations->count() }}</p>
                    <p class="small text-muted mb-0">participations</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Détails des sections -->
    <div class="row g-4">
        <!-- Produits -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 natbi-card">
                <div class="card-header natbi-bg-primary text-white d-flex align-items-center">
                    <i class="bi bi-basket fs-5 me-2"></i>
                    <h2 class="h5 mb-0">Produits proposés</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nom</th>
                                    <th>Prix</th>
                                    <th>Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($produits as $produit)
                                <tr>
                                    <td>{{ $produit->nom }}</td>
                                    <td>{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        <span class="badge {{ $produit->stock > 0 ? 'bg-success bg-opacity-10 text-dark' : 'bg-secondary bg-opacity-10' }}">
                                            {{ $produit->stock }} {{ $produit->stock > 0 ? 'disponible(s)' : 'épuisé' }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        <i class="bi bi-basket text-muted me-2"></i>Aucun produit enregistré
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projets -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 natbi-card">
                <div class="card-header natbi-bg-primary text-white d-flex align-items-center">
                    <i class="bi bi-lightbulb fs-5 me-2"></i>
                    <h2 class="h5 mb-0">Projets soumis</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Titre</th>
                                    <th>Montant</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projets as $projet)
                                <tr>
                                    <td>{{ $projet->titre }}</td>
                                    <td>{{ number_format($projet->montant_total, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        @if($projet->statut === 'termine')
                                        <span class="badge bg-success bg-opacity-10 text-dark border border-success">
                                            <i class="bi bi-check-circle me-1"></i>Terminé
                                        </span>
                                        @else
                                        <span class="badge bg-primary bg-opacity-10 text-dark border border-primary">
                                            {{ ucfirst($projet->statut) }}
                                        </span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        <i class="bi bi-lightbulb text-muted me-2"></i>Aucun projet soumis
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cotisations -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 natbi-card">
                <div class="card-header natbi-bg-primary text-white d-flex align-items-center">
                    <i class="bi bi-cash-coin fs-5 me-2"></i>
                    <h2 class="h5 mb-0">Cotisations</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Montant</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cotisations as $cotisation)
                                <tr>
                                    <td>{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ $cotisation->created_at->format('d/m/Y') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center py-4 text-muted">
                                        <i class="bi bi-cash-coin text-muted me-2"></i>Aucune cotisation enregistrée
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Participations -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 natbi-card">
                <div class="card-header natbi-bg-primary text-white d-flex align-items-center">
                    <i class="bi bi-calendar-event fs-5 me-2"></i>
                    <h2 class="h5 mb-0">Participations</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Activité</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($participations as $p)
                                <tr>
                                    <td>{{ $p->activite->titre ?? 'Non disponible' }}</td>
                                    <td>{{ ucfirst($p->activite->type ?? 'Non défini') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($p->activite->date)->format('d/m/Y') ?? '' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        <i class="bi bi-calendar-x text-muted me-2"></i>Aucune participation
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
        width: 50px;
        height: 50px;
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
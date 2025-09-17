@extends('layouts.app')

@section('title', 'Mes Cotisations')

@section('content')
<div class="container py-4">
    <!-- Carte principale -->
    <div class="card border-0 shadow-sm natbi-card">
        <div class="card-body p-4">
            <!-- En-tête avec icône bien visible -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div class="d-flex align-items-center mb-3 mb-md-0">
                    <div class="natbi-icon-container-lg me-3">
                        <i class="bi bi-cash-stack fs-2 text-success-emphasis"></i>
                    </div>
                    <div>
                        <h2 class="h4 fw-bold mb-1 text-dark">Mes Cotisations</h2>
                        <p class="small text-muted mb-0">Historique de vos cotisations personnelles</p>
                    </div>
                </div>
                <a href="{{ route('cotisations.create') }}" class="btn btn-success px-4 py-2">
                    <i class="bi bi-plus-circle me-2"></i>Nouvelle cotisation
                </a>
            </div>

            @if($cotisations->count())
                <!-- Tableau des cotisations -->
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-success text-white">
                            <tr>
                                <th class="ps-4"><i class="bi bi-calendar-date me-2"></i>Date</th>
                                <th class="text-end"><i class="bi bi-currency-exchange me-2"></i>Montant</th>
                                <th><i class="bi bi-tag me-2"></i>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cotisations as $cotisation)
                                <tr>
                                    <td class="ps-4">{{ \Carbon\Carbon::parse($cotisation->date)->format('d/m/Y') }}</td>
                                    <td class="text-end fw-semibold">{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        <span class="badge {{ $cotisation->type === 'Mensuelle' ? 'bg-success' : 'bg-warning' }} bg-opacity-15 text-dark border border-opacity-50">
                                            <i class="bi {{ $cotisation->type === 'Mensuelle' ? 'bi-arrow-repeat' : 'bi-star-fill' }} me-1"></i>
                                            {{ $cotisation->type }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- État vide -->
                <div class="text-center py-5 bg-light rounded-3">
                    <div class="natbi-icon-container-lg mx-auto mb-3">
                        <i class="bi bi-cash-stack fs-1 text-success-emphasis"></i>
                    </div>
                    <h3 class="h5 mb-2">Aucune cotisation trouvée</h3>
                    <p class="text-muted mb-4">Commencez par enregistrer votre première cotisation</p>
                    <a href="{{ route('cotisations.create') }}" class="btn btn-success px-4 py-2">
                        <i class="bi bi-plus-circle me-2"></i>Ajouter une cotisation
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    :root {
        --natbi-primary: #2a7f3a;
        --natbi-secondary: #1e6b2d;
        --natbi-icon-color: #3a8f4a; /* Vert plus clair pour les icônes */
    }
    
    /* Conteneur d'icône */
    .natbi-icon-container-lg {
        width: 60px;
        height: 60px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(42, 127, 58, 0.08);
    }
    
    /* Icône bien visible */
    .text-success-emphasis {
        color: var(--natbi-icon-color) !important;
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
    
    /* Badges */
    .badge {
        padding: 0.5em 0.8em;
        font-weight: 500;
        border-width: 1px;
    }
    
    .bg-success {
        background-color: var(--natbi-primary) !important;
    }
</style>
@endsection
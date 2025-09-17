@extends('layouts.app')

@section('title', 'Mes investissements - Nat-Bi')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    :root {
        --natbi-primary: #2a7f3a; /* Vert Nat-Bi */
        --natbi-secondary: #1e6b2d; /* Vert plus foncé */
        --natbi-accent: #f8a51b; /* Orange doré pour les accents */
        --natbi-light: #f8f9fa;
        --natbi-dark: #343a40;
    }
    
    .investissements-container {
        background-color: var(--natbi-light);
        padding: 2rem;
    }
    
    .investissement-card {
        border-radius: 10px;
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        border-left: 4px solid var(--natbi-primary);
    }
    
    .investissement-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
    }
    
    .investissement-title {
        color: var(--natbi-primary);
        font-weight: 600;
        margin-bottom: 1rem;
    }
    
    .progress-bar {
        background-color: var(--natbi-primary);
    }
    
    .statut-badge {
        background-color: var(--natbi-primary);
        color: white;
        padding: 0.3rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
    }
    
    .statut-finance {
        background-color: var(--natbi-secondary);
    }
    
    .statut-en_attente {
        background-color: var(--natbi-accent);
    }
    
    .page-title {
        background: linear-gradient(135deg, var(--natbi-primary), var(--natbi-secondary));
        color: white;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 2rem;
        text-align: center;
        box-shadow: 0 4px 12px rgba(42, 127, 58, 0.2);
    }
    
    .montant-label {
        font-weight: 600;
        color: var(--natbi-dark);
    }
    
    .montant-valeur {
        color: var(--natbi-primary);
        font-weight: 700;
    }
    
    .empty-state {
        background-color: white;
        border-radius: 10px;
        padding: 2rem;
        text-align: center;
        border: 1px solid rgba(0, 0, 0, 0.1);
    }
    
    .empty-state i {
        font-size: 3rem;
        color: var(--natbi-primary);
        margin-bottom: 1rem;
    }
    
    .accordion-button {
        color: var(--natbi-primary);
        font-weight: 500;
    }
    
    .accordion-button:not(.collapsed) {
        background-color: rgba(42, 127, 58, 0.1);
        color: var(--natbi-primary);
    }
    
    .btn-success {
        background-color: var(--natbi-primary);
        border-color: var(--natbi-primary);
    }
    
    .btn-success:hover {
        background-color: var(--natbi-secondary);
        border-color: var(--natbi-secondary);
    }
    
    .text-natbi {
        color: var(--natbi-primary);
    }
</style>

<div class="container investissements-container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h2 class="page-title fw-bold">
                <i class="bi bi-wallet2 me-2 text-white"></i> Mes investissements
            </h2>

            @forelse ($investissements as $investissement)
                <div class="investissement-card card mb-4">
                    <div class="card-body">
                        <h3 class="investissement-title card-title">
                            <i class="bi bi-lightbulb me-2 text-natbi"></i> {{ $investissement->titre }}
                        </h3>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="montant-label">
                                    <i class="bi bi-cash-coin me-1 text-natbi"></i> 
                                    Montant investi par vous :
                                    <span class="montant-valeur">
                                        {{ number_format($investissement->pivot->montant_investi, 0, ',', ' ') }} FCFA
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="montant-label">
                                    <i class="bi bi-graph-up-arrow me-1 text-natbi"></i>
                                    Montant total collecté :
                                    <span class="montant-valeur">
                                        {{ number_format($investissement->montantCollecte(), 0, ',', ' ') }} FCFA
                                    </span>
                                    / {{ number_format($investissement->montant_total, 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                        </div>

                        @php
                            $progress = $investissement->progressionFinancement();
                        @endphp
                        <div class="progress mb-3" style="height: 10px;">
                            <div class="progress-bar" role="progressbar" 
                                 style="width: {{ $progress }}%" 
                                 aria-valuenow="{{ $progress }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>

                        <p class="text-center mb-3 text-natbi">
                            Avancement : <strong>{{ $progress }}%</strong>
                        </p>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <span class="statut-badge 
                                    @if($progress >= 100) statut-finance
                                    @elseif($investissement->statut === 'en_attente') statut-en_attente
                                    @endif">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Statut : 
                                    @if($progress >= 100)
                                        Financé
                                    @else
                                        {{ ucfirst($investissement->statut) }}
                                    @endif
                                </span>
                            </div>
                            <div>
                                <span class="text-muted">
                                    <i class="bi bi-calendar me-1"></i>
                                    {{ $investissement->pivot->created_at->format('d/m/Y') }}
                                </span>
                            </div>
                        </div>

                        <div class="accordion" id="accordionInvestissement{{ $investissement->id }}">
                            <div class="accordion-item border-0">
                                <h2 class="accordion-header" id="heading{{ $investissement->id }}">
                                    <button class="accordion-button collapsed" type="button" 
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#collapse{{ $investissement->id }}" 
                                            aria-expanded="false" 
                                            aria-controls="collapse{{ $investissement->id }}">
                                        <i class="bi bi-clock-history me-2 text-natbi"></i> Détails de l'investissement
                                    </button>
                                </h2>
                                <div id="collapse{{ $investissement->id }}" 
                                     class="accordion-collapse collapse" 
                                     aria-labelledby="heading{{ $investissement->id }}" 
                                     data-bs-parent="#accordionInvestissement{{ $investissement->id }}">
                                    <div class="accordion-body">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item">
                                                <i class="bi bi-calendar-check me-2 text-natbi"></i>
                                                Date d'investissement : 
                                                {{ $investissement->pivot->created_at->format('d/m/Y à H:i') }}
                                            </li>
                                            <li class="list-group-item">
                                                <i class="bi bi-cash-stack me-2 text-natbi"></i>
                                                Montant investi : 
                                                {{ number_format($investissement->pivot->montant_investi, 0, ',', ' ') }} FCFA
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="bi bi-wallet text-natbi"></i>
                    <h4 class="mb-3">Aucun investissement enregistré</h4>
                    <p class="text-muted">Vous n'avez pas encore investi dans un projet</p>
                    <a href="{{ route('projets.index') }}" class="btn btn-success mt-3">
                        <i class="bi bi-lightbulb me-1"></i> Voir les projets disponibles
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
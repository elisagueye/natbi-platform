@extends('layouts.app')

@section('title', 'Mes projets soumis')

@section('content')
<div class="container py-4">
    <!-- En-tête -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 p-4 bg-white rounded-3 shadow-sm natbi-card">
        <div class="d-flex align-items-center mb-3 mb-md-0">
            <div class="natbi-icon-container bg-success bg-opacity-10 me-3">
                <i class="bi bi-lightbulb fs-3 text-success"></i>
            </div>
            <div>
                <h1 class="h4 fw-bold mb-1 text-dark">Mes projets soumis</h1>
                <p class="small text-muted mb-0">Suivi de vos projets et de leur financement</p>
            </div>
        </div>
        <a href="{{ route('membre.projets.create') }}" class="btn btn-success px-4 py-2">
            <i class="bi bi-plus-circle me-2"></i>Soumettre un projet
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success bg-success bg-opacity-10 border border-success border-opacity-25 mb-4">
            <i class="bi bi-check-circle-fill me-2 text-success"></i>{{ session('success') }}
        </div>
    @endif

    @if ($projets->isEmpty())
        <div class="alert alert-info bg-info bg-opacity-10 border border-info border-opacity-25">
            <i class="bi bi-info-circle-fill me-2 text-info"></i>Vous n'avez soumis aucun projet pour le moment.
        </div>
    @else
        <div class="card border-0 shadow-sm natbi-card overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-success text-white">
                            <tr>
                                <th class="ps-4"><i class="bi bi-card-heading me-2"></i>Titre</th>
                                <th style="width: 30%"><i class="bi bi-text-paragraph me-2"></i>Description</th>
                                <th><i class="bi bi-cash-stack me-2"></i>Montant total</th>
                                <th><i class="bi bi-cash-coin me-2"></i>Collecté</th>
                                <th><i class="bi bi-graph-up me-2"></i>Progression</th>
                                <th><i class="bi bi-activity me-2"></i>Statut</th>
                                <th><i class="bi bi-calendar me-2"></i>Date</th>
                                <th class="pe-4"><i class="bi bi-gear me-2"></i>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($projets as $projet)
                                @php
                                    $pourcentage = $projet->montant_total > 0
                                        ? min(100, round(($projet->montant_collecte / $projet->montant_total) * 100))
                                        : 0;
                                @endphp
                                <tr class="{{ $pourcentage === 100 ? 'bg-success bg-opacity-05' : '' }}">
                                    <td class="fw-semibold ps-4">{{ $projet->titre }}</td>
                                    <td class="description-cell">
                                        <div class="description-content">
                                            {{ $projet->description }}
                                        </div>
                                    </td>
                                    <td class="text-nowrap">{{ number_format($projet->montant_total, 0, ',', ' ') }} FCFA</td>
                                    <td class="text-nowrap">{{ number_format($projet->montant_collecte, 0, ',', ' ') }} FCFA</td>
                                    <td style="min-width: 160px;">
                                        <div class="progress" style="height: 24px;">
                                            <div class="progress-bar bg-success" 
                                                 role="progressbar"
                                                 style="width: {{ $pourcentage }}%;" 
                                                 aria-valuenow="{{ $pourcentage }}"
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                                <span class="position-absolute" style="font-size: 0.75rem;">{{ $pourcentage }}%</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($projet->statut === 'en_attente')
                                            <span class="badge bg-warning bg-opacity-15 text-dark border border-warning border-opacity-50">
                                                <i class="bi bi-hourglass me-1"></i>En attente
                                            </span>
                                        @elseif ($projet->statut === 'valide')
                                            <span class="badge bg-success bg-opacity-15 text-dark border border-success border-opacity-50">
                                                <i class="bi bi-check-circle me-1"></i>Validé
                                            </span>
                                        @else
                                            <span class="badge bg-danger bg-opacity-15 text-dark border border-danger border-opacity-50">
                                                <i class="bi bi-x-circle me-1"></i>Rejeté
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">{{ $projet->created_at->format('d/m/Y') }}</td>
                                    <td class="pe-4">
                                        @if ($pourcentage >= 100 && !$projet->desactive)
                                            <form action="{{ route('membre.projets.desactiver', $projet->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-power me-1"></i>Désactiver
                                                </button>
                                            </form>
                                        @elseif($projet->desactive)
                                            <span class="badge bg-secondary bg-opacity-15 border border-secondary border-opacity-50">
                                                <i class="bi bi-slash-circle me-1"></i>Désactivé
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
    :root {
        --natbi-primary: #2a7f3a;
        --natbi-secondary: #1e6b2d;
    }
    
    .natbi-card {
        transition: all 0.3s ease;
        border-radius: 12px;
        overflow: hidden;
    }
    .natbi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    }
    
    /* Amélioration des bordures */
    .border-success {
        border-color: rgba(42, 127, 58, 0.25) !important;
    }
    
    /* Style des badges améliorés */
    .badge {
        padding: 0.5em 0.8em;
        font-weight: 500;
        letter-spacing: 0.5px;
    }
    
    /* Barre de progression */
    .progress {
        position: relative;
        background-color: #f0f2f5;
        border-radius: 12px;
        overflow: hidden;
    }
    .progress-bar {
        position: relative;
    }
    .progress-bar span {
        position: absolute;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        font-weight: 600;
        text-shadow: 0 1px 2px rgba(0,0,0,0.2);
    }
    
    /* Tableau amélioré */
    .table-hover tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(42, 127, 58, 0.05) !important;
    }
    
    /* Icône container */
    .natbi-icon-container {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Bouton principal */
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
    
    /* Styles pour les descriptions */
    .description-cell {
        max-width: 400px;
        white-space: normal;
        word-wrap: break-word;
    }
    
    .description-content {
        padding: 0.5rem 0;
        line-height: 1.5;
    }
    
    /* Amélioration de l'espacement */
    .table td, .table th {
        padding: 1rem 0.75rem;
        vertical-align: middle;
    }
</style>
@endsection
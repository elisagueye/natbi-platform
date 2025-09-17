@extends('layouts.app')

@section('title', 'Suivi des Projets Validés')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    .project-track-card {
        border-radius: 0.75rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    .table-header {
        background-color: #2a7f3a;
        color: white;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(42, 127, 58, 0.05);
    }
    .progress-container {
        height: 1rem;
        background-color: #e9ecef;
        border-radius: 50rem;
    }
    .progress-bar {
        height: 100%;
        border-radius: 50rem;
        transition: width 0.6s ease;
    }
    .progress-under-100 {
        background-color: #28a745;
    }
    .progress-completed {
        background-color: #007bff;
    }
    .status-active {
        color: #28a745;
        font-weight: 500;
    }
    .status-inactive {
        color: #dc3545;
        font-weight: 500;
    }
    .action-btn {
        transition: all 0.3s;
    }
    .manage-btn {
        background-color: #2a7f3a;
        color: white;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        transition: all 0.3s;
        text-decoration: none !important;
    }
    .manage-btn:hover {
        background-color: #1e6b2d;
        color: white;
        transform: translateY(-2px);
    }
    .empty-state {
        background-color: #f8f9fa;
        border-radius: 0.75rem;
    }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('admin.projets.index') }}" class="manage-btn d-flex align-items-center">
            <i class="bi bi-clipboard-check me-2"></i>
            Gérer les projets en attente
        </a>
    </div>

    <div class="card project-track-card border-0 mb-4">
        <div class="card-body">
            <!-- En-tête -->
            <div class="d-flex align-items-center mb-4">
                <div class="bg-success bg-opacity-10 p-3 rounded me-3">
                    <i class="bi bi-graph-up text-success fs-4"></i>
                </div>
                <div>
                    <h2 class="h4 mb-0 fw-bold">Suivi des projets validés</h2>
                    <p class="text-muted small mb-0">Suivi des investissements et progression des projets</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($projets->count())
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-header">
                            <tr>
                                <th>#</th>
                                <th>Titre</th>
                                <th>Membre</th>
                                <th class="text-end">Montant total</th>
                                <th class="text-end">Montant collecté</th>
                                <th>Progression</th>
                                <th>Statut</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($projets as $projet)
                                @php
                                    $montantCollecte = $projet->investisseurs->sum(function ($investisseur) {
                                        return $investisseur->pivot->montant_investi;
                                    });
                                    $pourcentage = $projet->montant_total > 0 
                                        ? min(100, round(($montantCollecte / $projet->montant_total) * 100)) 
                                        : 0;
                                @endphp
                                <tr>
                                    <td>{{ $projet->id }}</td>
                                    <td class="fw-semibold">{{ $projet->titre }}</td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            {{ $projet->membre->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="text-end">{{ number_format($projet->montant_total, 0, ',', ' ') }} FCFA</td>
                                    <td class="text-end">{{ number_format($montantCollecte, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress-container flex-grow-1 me-2">
                                                <div class="progress-bar @if($pourcentage < 100) progress-under-100 @else progress-completed @endif" 
                                                     style="width: {{ $pourcentage }}%;">
                                                </div>
                                            </div>
                                            <small class="text-muted">{{ $pourcentage }}%</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($projet->valide)
                                            <span class="status-active">
                                                <i class="bi bi-check-circle me-1"></i>Actif
                                            </span>
                                        @else
                                            <span class="status-inactive">
                                                <i class="bi bi-x-circle me-1"></i>Inactif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if($pourcentage < 100)
                                            <form action="{{ route('admin.projets.desactiver', $projet->id) }}" method="POST" 
                                                  onsubmit="return confirm('Confirmez-vous la désactivation de ce projet ?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger action-btn">
                                                    <i class="bi bi-power me-1"></i>Désactiver
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge bg-success bg-opacity-10 text-success">
                                                <i class="bi bi-check-circle me-1"></i>Terminé
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 empty-state">
                    <i class="bi bi-folder-x text-muted" style="font-size: 2.5rem;"></i>
                    <h3 class="h5 mt-3">Aucun projet validé</h3>
                    <p class="text-muted">Aucun projet n'a été validé pour le moment</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
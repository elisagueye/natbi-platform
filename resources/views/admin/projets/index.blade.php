@extends('layouts.app')

@section('title', 'Validation des Projets')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    .project-card {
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
    .description-cell {
        max-width: 400px;
        white-space: normal;
        word-wrap: break-word;
    }
    .action-btn {
        min-width: 100px;
    }
    .back-to-track-btn {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 1rem;
        background-color: #f8f9fa;
        color: #2a7f3a;
        border: 1px solid #2a7f3a;
        border-radius: 0.5rem;
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 500;
    }
    .back-to-track-btn:hover {
        background-color: #2a7f3a;
        color: white;
        transform: translateX(-3px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .back-to-track-btn i {
        margin-right: 0.5rem;
        transition: transform 0.3s ease;
    }
    .back-to-track-btn:hover i {
        transform: translateX(-3px);
    }
    /* Styles spécifiques pour l'affichage des descriptions */
    .description-content {
        padding: 0.5rem 0;
        line-height: 1.5;
    }
    .table td, .table th {
        padding: 1rem 0.75rem;
        vertical-align: middle;
    }
</style>

<div class="container py-4">
    <div class="card project-card border-0 mb-4">
        <div class="card-body">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded me-3">
                        <i class="bi bi-clipboard-check text-success fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-0 fw-bold">Projets en attente de validation</h2>
                        <p class="text-muted small mb-0">Liste des projets soumis par les membres</p>
                    </div>
                </div>
                <a href="{{ route('admin.projets.suivi') }}" class="back-to-track-btn">
                    <i class="bi bi-arrow-left"></i>
                    Revenir au suivi
                </a>
            </div>

            <!-- Message de succès -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Tableau avec descriptions complètes -->
            @if ($projets->isEmpty())
                <div class="text-center py-5 bg-light rounded">
                    <i class="bi bi-clipboard-x text-muted" style="font-size: 2.5rem;"></i>
                    <h3 class="h5 mt-3">Aucun projet en attente</h3>
                    <p class="text-muted">Tous les projets ont été traités</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-header">
                            <tr>
                                <th>Titre</th>
                                <th style="width: 30%">Description</th>
                                <th class="text-end">Montant</th>
                                <th>Membre</th>
                                <th>Date</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($projets as $projet)
                                <tr>
                                    <td class="fw-semibold">{{ $projet->titre }}</td>
                                    <td class="description-cell">
                                        <div class="description-content">
                                            {{ $projet->description }}
                                        </div>
                                    </td>
                                    <td class="text-end">{{ number_format($projet->montant_total, 0, ',', ' ') }} FCFA</td>
                                    <td>
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            {{ $projet->membre->name ?? 'Inconnu' }}
                                        </span>
                                    </td>
                                    <td>
                                        <i class="bi bi-calendar3 me-1 text-muted"></i>
                                        {{ $projet->created_at->format('d/m/Y') }}
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <form action="{{ route('admin.projets.valider', $projet) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success action-btn">
                                                    <i class="bi bi-check-circle me-1"></i> Valider
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.projets.rejeter', $projet) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger action-btn">
                                                    <i class="bi bi-x-circle me-1"></i> Rejeter
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
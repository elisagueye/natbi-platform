@extends('layouts.app')

@section('title', 'Gestion des Activités')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    :root {
        --natbi-primary: #2a7f3a;
        --natbi-primary-hover: #1e6b2d;
        --natbi-primary-light: rgba(42, 127, 58, 0.1);
    }

    .activity-card {
        border-radius: 0.75rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        border: none;
    }

    .table-header {
        background-color: var(--natbi-primary);
        color: white;
    }

    .table-hover tbody tr:hover {
        background-color: var(--natbi-primary-light);
    }

    .action-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        transition: all 0.3s;
    }

    .action-btn:hover {
        transform: scale(1.1);
    }

    .description-cell {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .badge-pill {
        border-radius: 50rem;
        padding: 0.35em 0.65em;
    }

    .bg-success {
        background-color: var(--natbi-primary) !important;
    }

    .text-success {
        color: var(--natbi-primary) !important;
    }

    .btn-success {
        background-color: var(--natbi-primary);
        border-color: var(--natbi-primary);
    }

    .btn-success:hover {
        background-color: var(--natbi-primary-hover);
        border-color: var(--natbi-primary-hover);
    }

    .bg-opacity-10 {
        background-color: var(--natbi-primary-light);
    }

    .alert-success {
        background-color: var(--natbi-primary-light);
        border-color: var(--natbi-primary);
        color: var(--natbi-primary);
    }
</style>

<div class="container py-4">
    <div class="card activity-card">
        <div class="card-body">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <div class="bg-opacity-10 p-3 rounded me-3">
                        <i class="bi bi-calendar-event text-success fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-0 fw-bold">Gestion des Activités</h2>
                        <p class="text-muted small mb-0">Liste complète des activités de la coopérative</p>
                    </div>
                </div>
                <div>
                    <a href="{{ route('admin.activites.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Nouvelle activité
                    </a>
                </div>
            </div>

            <!-- Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Tableau -->
            @if($activites->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-header">
                            <tr>
                                <th class="text-center">#</th>
                                <th>Titre</th>
                                <th><i class="bi bi-tag me-1"></i>Type</th>
                                <th><i class="bi bi-calendar-date me-1"></i>Date</th>
                                <th><i class="bi bi-geo-alt me-1"></i>Lieu</th>
                                <th>Description</th>
                                <th class="text-center">Statut</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activites as $activite)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $activite->titre }}</td>
                                    <td>
                                        <span class="badge bg-opacity-10 text-success">
                                            {{ $activite->type }}
                                        </span>
                                    </td>
                                    <td>
                                        <i class="bi bi-calendar3 me-1 text-muted"></i>
                                        {{ \Carbon\Carbon::parse($activite->date)->format('d/m/Y') }}
                                    </td>
                                    <td>{{ $activite->lieu }}</td>
                                    <td class="description-cell" title="{{ $activite->description }}">
                                        {{ $activite->description }}
                                    </td>
                                    <td class="text-center">
                                        @if($activite->publie)
                                            <span class="badge bg-opacity-10 text-success border border-success">
                                                <i class="bi bi-check-circle me-1"></i> Publié
                                            </span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                                <i class="bi bi-clock me-1"></i> Brouillon
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            @if(!$activite->publie)
                                                <form action="{{ route('admin.activites.publier', $activite) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-success action-btn" title="Publier">
                                                        <i class="bi bi-check-circle"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ route('admin.activites.edit', $activite) }}" 
                                               class="btn btn-sm btn-outline-primary action-btn" 
                                               title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.activites.destroy', $activite) }}" method="POST" 
                                                  onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette activité ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger action-btn" title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 bg-light rounded">
                    <i class="bi bi-calendar-x text-muted" style="font-size: 2.5rem;"></i>
                    <h3 class="h5 mt-3">Aucune activité enregistrée</h3>
                    <p class="text-muted">Commencez par créer une nouvelle activité</p>
                    <a href="{{ route('admin.activites.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Créer une activité
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
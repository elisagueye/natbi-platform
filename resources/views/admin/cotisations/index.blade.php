@extends('layouts.app')

@section('title', 'Gestion des Cotisations')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    :root {
        --natbi-primary: #2a7f3a;
        --natbi-primary-hover: #1e6b2d;
        --natbi-primary-light: rgba(42, 127, 58, 0.1);
    }

    .cotisation-card {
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

    .badge-type {
        padding: 0.35em 0.65em;
        border-radius: 50rem;
        font-weight: 500;
    }

    .badge-mensuelle {
        background-color: rgba(42, 127, 58, 0.1);
        color: var(--natbi-primary);
    }

    .badge-exceptionnelle {
        background-color: rgba(255, 193, 7, 0.1);
        color: #ffc107;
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

    .btn-success {
        background-color: var(--natbi-primary);
        border-color: var(--natbi-primary);
    }

    .btn-success:hover {
        background-color: var(--natbi-primary-hover);
        border-color: var(--natbi-primary-hover);
    }

    .text-success {
        color: var(--natbi-primary) !important;
    }

    .bg-opacity-10 {
        background-color: var(--natbi-primary-light);
    }
</style>

<div class="container py-4">
    <div class="card cotisation-card">
        <div class="card-body">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <div class="bg-opacity-10 p-3 rounded me-3">
                        <i class="bi bi-cash-stack text-success fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-0 fw-bold">Gestion des Cotisations</h2>
                        <p class="text-muted small mb-0">Liste complète des cotisations des membres</p>
                    </div>
                </div>
                <div>
                    <a href="{{ route('admin.cotisations.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Nouvelle cotisation
                    </a>
                </div>
            </div>

            <!-- Tableau -->
            @if($cotisations->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-header">
                            <tr>
                                <th><i class="bi bi-person-fill me-1"></i>Membre</th>
                                <th class="text-end"><i class="bi bi-currency-exchange me-1"></i>Montant</th>
                                <th><i class="bi bi-calendar-date me-1"></i>Date</th>
                                <th><i class="bi bi-tag-fill me-1"></i>Type</th>
                                <th class="text-center"><i class="bi bi-gear-fill me-1"></i>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cotisations as $cotisation)
                                <tr>
                                    <td class="fw-semibold">{{ $cotisation->membre->name }}</td>
                                    <td class="text-end">{{ number_format($cotisation->montant, 0, ',', ' ') }} FCFA</td>
                                    <td>{{ \Carbon\Carbon::parse($cotisation->date)->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge badge-type {{ $cotisation->type === 'Mensuelle' ? 'badge-mensuelle' : 'badge-exceptionnelle' }}">
                                            {{ $cotisation->type }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.cotisations.destroy', $cotisation) }}" method="POST" 
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette cotisation ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger action-btn" title="Supprimer">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 bg-light rounded">
                    <i class="bi bi-cash text-muted" style="font-size: 2.5rem;"></i>
                    <h3 class="h5 mt-3">Aucune cotisation enregistrée</h3>
                    <p class="text-muted">Commencez par enregistrer une nouvelle cotisation</p>
                    <a href="{{ route('admin.cotisations.create') }}" class="btn btn-success">
                        <i class="bi bi-plus-circle me-1"></i> Ajouter une cotisation
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
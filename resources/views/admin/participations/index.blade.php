@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    .natbi-primary {
        background-color: #2a7f3a;
    }
    .natbi-primary-text {
        color: #2a7f3a;
    }
    .hover-shadow {
        transition: all 0.3s ease;
    }
    .hover-shadow:hover {
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
    }
    .table-rounded {
        border-radius: 0.5rem;
        overflow: hidden;
    }
    .filter-card {
        background-color: #f8f9fa;
        border-left: 4px solid #2a7f3a;
    }
</style>

<div class="container py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <i class="bi bi-people-fill fs-3 natbi-primary-text me-3"></i>
            <h1 class="h2 mb-0 fw-bold">Participations des membres</h1>
        </div>
        <span class="text-muted">{{ now()->format('d/m/Y') }}</span>
    </div>

    <!-- Filtres -->
    <div class="card filter-card mb-4 hover-shadow">
        <div class="card-body">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Membre</label>
                    <select name="membre_id" class="form-select">
                        <option value="">Tous les membres</option>
                        @foreach($membres as $membre)
                        <option value="{{ $membre->id }}" {{ request('membre_id') == $membre->id ? 'selected' : '' }}>
                            {{ $membre->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Activité</label>
                    <input type="text" name="activite" value="{{ request('activite') }}" 
                           class="form-control" placeholder="Rechercher...">
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" name="date" value="{{ request('date') }}" class="form-control">
                </div>
                
                <div class="col-md-3 d-flex flex-column">
                    <button type="submit" class="btn natbi-primary text-white">
                        <i class="bi bi-funnel me-2"></i>Filtrer
                    </button>
                    @if(request()->hasAny(['membre_id', 'activite', 'date']))
                    <a href="{{ route('admin.participations.index') }}" class="text-decoration-none mt-2 natbi-primary-text">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Réinitialiser
                    </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Résultats -->
    @if($participations->isEmpty())
        <div class="card text-center py-5">
            <i class="bi bi-clipboard-x text-muted fs-1 mb-3"></i>
            <h3 class="h5">Aucune participation trouvée</h3>
            <p class="text-muted">Aucun résultat ne correspond à vos critères</p>
            @if(request()->hasAny(['membre_id', 'activite', 'date']))
            <a href="{{ route('admin.participations.index') }}" class="btn btn-sm btn-outline-secondary mt-3">
                <i class="bi bi-arrow-left me-1"></i>Voir toutes
            </a>
            @endif
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover table-rounded">
                <thead class="natbi-primary text-white">
                    <tr>
                        <th>Membre</th>
                        <th>Activité</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($participations as $p)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px;">
                                    <i class="bi bi-person text-muted"></i>
                                </div>
                                <div class="ms-3">
                                    <div class="fw-bold">{{ $p->membre->name }}</div>
                                    <small class="text-muted">Membre depuis {{ $p->membre->created_at->format('m/Y') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold">{{ $p->activite->type ?? 'Non défini' }}</div>
                        
                        </td>
                        <td>
                            <div>{{ \Carbon\Carbon::parse($p->date)->format('d/m/Y') }}</div>
                            <small class="text-muted">
                                <i class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($p->date)->diffForHumans() }}
                            </small>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($participations->hasPages())
        <div class="mt-4">
            {{ $participations->links() }}
        </div>
        @endif
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
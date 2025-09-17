@extends('layouts.app')

@section('title', 'Modifier une activité')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    :root {
        --natbi-primary: #2a7f3a;
        --natbi-primary-hover: #1e6b2d;
        --natbi-primary-light: rgba(42, 127, 58, 0.1);
    }

    .form-container {
        border-radius: 0.75rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        border: none;
    }

    .form-label {
        font-weight: 500;
        color: #495057;
    }

    .form-control:focus, 
    .form-select:focus {
        border-color: var(--natbi-primary);
        box-shadow: 0 0 0 0.25rem rgba(42, 127, 58, 0.25);
    }

    .btn-natbi {
        background-color: var(--natbi-primary);
        color: white;
        transition: all 0.3s;
        border: none;
    }

    .btn-natbi:hover {
        background-color: var(--natbi-primary-hover);
        color: white;
    }

    .header-icon {
        background-color: var(--natbi-primary-light);
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }

    .text-success {
        color: var(--natbi-primary) !important;
    }

    .alert-danger {
        border-left: 4px solid #dc3545;
        background-color: rgba(220, 53, 69, 0.1);
    }

    .btn-outline-secondary:hover {
        color: white;
    }
</style>

<div class="container py-4">
    <div class="card form-container">
        <div class="card-body p-4">
            <!-- En-tête -->
            <div class="d-flex align-items-center mb-4">
                <div class="header-icon me-3">
                    <i class="bi bi-calendar-check text-success fs-4"></i>
                </div>
                <div>
                    <h2 class="h4 mb-0 fw-bold">Modifier l'activité</h2>
                    <p class="text-muted small mb-0">Mettez à jour les détails de l'activité</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <h5 class="alert-heading"><i class="bi bi-exclamation-triangle-fill me-2"></i>Erreurs de validation</h5>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.activites.update', $activite->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Titre -->
                <div class="mb-4">
                    <label for="titre" class="form-label">Titre de l'activité</label>
                    <input type="text" name="titre" id="titre" 
                           value="{{ old('titre', $activite->titre) }}" 
                           class="form-control" required>
                </div>

                <!-- Type -->
                <div class="mb-4">
                    <label for="type" class="form-label">Type d'activité</label>
                    <select name="type" id="type" class="form-select" required>
                        <option value="réunion" {{ old('type', $activite->type) == 'réunion' ? 'selected' : '' }}>Réunion</option>
                        <option value="formation" {{ old('type', $activite->type) == 'formation' ? 'selected' : '' }}>Formation</option>
                        <option value="récolte" {{ old('type', $activite->type) == 'récolte' ? 'selected' : '' }}>Récolte</option>
                        <option value="autre" {{ old('type', $activite->type) == 'autre' ? 'selected' : '' }}>Autre</option>
                    </select>
                </div>

                <!-- Date et Lieu -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="date" class="form-label">Date</label>
                        @php
                            $dateValue = old('date', $activite->date);
                            if (!$dateValue instanceof \DateTimeInterface) {
                                $dateValue = \Carbon\Carbon::parse($dateValue);
                            }
                        @endphp
                        <input type="date" name="date" id="date" 
                               value="{{ $dateValue->format('Y-m-d') }}" 
                               class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="lieu" class="form-label">Lieu</label>
                        <input type="text" name="lieu" id="lieu" 
                               value="{{ old('lieu', $activite->lieu) }}" 
                               class="form-control" required>
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="4" 
                              class="form-control">{{ old('description', $activite->description) }}</textarea>
                </div>

                <!-- Boutons -->
                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ route('admin.activites.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-natbi">
                        <i class="bi bi-check-circle me-1"></i> Mettre à jour
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
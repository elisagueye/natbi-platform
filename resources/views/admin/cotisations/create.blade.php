@extends('layouts.app')

@section('title', 'Ajouter une cotisation')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    :root {
        --natbi-primary: #2a7f3a;
        --natbi-primary-hover: #1e6b2d;
        --natbi-primary-light: rgba(42, 127, 58, 0.1);
    }

    .cotisation-form {
        border-radius: 0.75rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        border: none;
    }

    .form-header {
        background-color: var(--natbi-primary-light);
        border-radius: 0.75rem 0.75rem 0 0;
        padding: 1rem;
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
        transform: translateY(-2px);
    }

    .text-success {
        color: var(--natbi-primary) !important;
    }

    .input-group-text {
        background-color: var(--natbi-primary-light);
        color: var(--natbi-primary);
        font-weight: 500;
    }

    .btn-outline-secondary:hover {
        background-color: #6c757d;
        color: white;
    }
</style>

<div class="container py-4">
    <div class="card cotisation-form">
        <!-- En-tête -->
        <div class="card-header form-header border-0">
            <div class="d-flex align-items-center">
                <div class="bg-opacity-10 p-3 rounded me-3">
                    <i class="bi bi-cash-stack text-success fs-4"></i>
                </div>
                <div>
                    <h2 class="h4 mb-1 fw-bold">Ajouter une cotisation</h2>
                    <p class="small text-muted mb-0">Enregistrez une nouvelle cotisation pour un membre</p>
                </div>
            </div>
        </div>

        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.cotisations.store') }}">
                @csrf

                <!-- Sélection du membre -->
                <div class="mb-4">
                    <label for="membre_id" class="form-label">
                        <i class="bi bi-person-fill me-1 text-success"></i>Membre
                    </label>
                    <select name="membre_id" id="membre_id" class="form-select" required>
                        <option value="">-- Choisir un membre --</option>
                        @foreach($membres as $membre)
                            <option value="{{ $membre->id }}">{{ $membre->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Montant et Date -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="montant" class="form-label">
                            <i class="bi bi-currency-exchange me-1 text-success"></i>Montant (FCFA)
                        </label>
                        <div class="input-group">
                            <input type="number" name="montant" id="montant" class="form-control" required>
                            <span class="input-group-text">FCFA</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="date" class="form-label">
                            <i class="bi bi-calendar-date me-1 text-success"></i>Date
                        </label>
                        <input type="date" name="date" id="date" class="form-control" required>
                    </div>
                </div>

                <!-- Type de cotisation -->
                <div class="mb-4">
                    <label for="type" class="form-label">
                        <i class="bi bi-tag-fill me-1 text-success"></i>Type de cotisation
                    </label>
                    <select name="type" id="type" class="form-select" required>
                        <option value="Mensuelle">Mensuelle</option>
                        <option value="Exceptionnelle">Exceptionnelle</option>
                    </select>
                </div>

                <!-- Boutons -->
                <div class="d-flex justify-content-end gap-3 pt-2">
                    <a href="{{ route('admin.cotisations.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-natbi">
                        <i class="bi bi-check-circle me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
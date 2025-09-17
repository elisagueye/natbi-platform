@extends('layouts.app')

@section('title', 'Ajouter une cotisation')

@section('content')
<div class="container py-4">
    <!-- Carte principale -->
    <div class="card border-0 shadow-sm natbi-card">
        <!-- En-tête avec icône bien visible -->
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex align-items-center">
                <div class="natbi-icon-container-lg bg-success bg-opacity-10 me-3">
                    <i class="bi bi-cash-stack fs-3 text-success-emphasis"></i>
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-1 text-dark">Nouvelle Cotisation</h2>
                    <p class="small text-muted mb-0">Soumettez une nouvelle cotisation</p>
                </div>
            </div>
        </div>
        
        <div class="card-body pt-0">
            <form action="{{ route('cotisations.store') }}" method="POST">
                @csrf
                <input type="hidden" name="membre_id" value="{{ auth()->id() }}">

                <!-- Champ Montant -->
                <div class="mb-4">
                    <label for="montant" class="form-label fw-bold">Montant (FCFA)</label>
                    <div class="input-group">
                        <input type="number" class="form-control py-2" id="montant" name="montant" required 
                               placeholder="Entrez le montant">
                        <span class="input-group-text bg-light">FCFA</span>
                    </div>
                </div>

                <!-- Champ Date -->
                <div class="mb-4">
                    <label for="date" class="form-label fw-bold">Date</label>
                    <input type="date" class="form-control py-2" id="date" name="date" required>
                </div>

                <!-- Champ Type -->
                <div class="mb-4">
                    <label for="type" class="form-label fw-bold">Type de cotisation</label>
                    <select class="form-select py-2" id="type" name="type" required>
                        <option value="">-- Sélectionnez un type --</option>
                        <option value="Mensuelle">Mensuelle</option>
                        <option value="Exceptionnelle">Exceptionnelle</option>
                    </select>
                </div>

                <!-- Boutons -->
                <div class="d-flex justify-content-end pt-3 border-top">
                    <a href="{{ route('cotisations.index') }}" class="btn btn-outline-secondary me-3 px-4">
                        <i class="bi bi-arrow-left me-2"></i>Annuler
                    </a>
                    <button type="submit" class="btn btn-success px-4">
                        <i class="bi bi-check-circle me-2"></i>Enregistrer
                    </button>
                </div>
            </form>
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
        width: 54px;
        height: 54px;
        border-radius: 12px;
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
    
    /* Champs de formulaire */
    .form-control, .form-select {
        border-radius: 8px;
        padding: 0.5rem 1rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--natbi-primary);
        box-shadow: 0 0 0 0.25rem rgba(42, 127, 58, 0.25);
    }
    
    /* Bouton Annuler */
    .btn-outline-secondary {
        border-color: #dee2e6;
    }
    
    .btn-outline-secondary:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection
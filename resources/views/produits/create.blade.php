@extends('layouts.app')

@section('title', 'Ajouter un produit')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm natbi-card">
        <!-- En-tête avec icône -->
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex align-items-center">
                <div class="natbi-icon-container-lg bg-success bg-opacity-10 me-3">
                    <i class="bi bi-basket fs-3 text-success-emphasis"></i>
                </div>
                <div>
                    <h2 class="h5 fw-bold mb-1 text-dark">Nouveau Produit</h2>
                    <p class="small text-muted mb-0">Ajoutez un nouveau produit au catalogue</p>
                </div>
            </div>
        </div>

        <div class="card-body pt-0">
            <form action="{{ route('produits.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                @csrf

                <div class="row">
                    <!-- Colonne gauche -->
                    <div class="col-md-6">
                        <!-- Nom du produit -->
                        <div class="mb-4">
                            <label for="nom" class="form-label fw-bold">Nom du produit <span class="text-danger">*</span></label>
                            <input type="text" name="nom" class="form-control py-2" required>
                            <div class="invalid-feedback">Veuillez saisir le nom du produit.</div>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold">Description</label>
                            <textarea name="description" class="form-control py-2" rows="3"></textarea>
                        </div>

                        <!-- Catégorie -->
                        <div class="mb-4">
                            <label for="categorie" class="form-label fw-bold">Catégorie <span class="text-danger">*</span></label>
                            <input type="text" name="categorie" class="form-control py-2" required>
                            <div class="invalid-feedback">Veuillez saisir la catégorie.</div>
                        </div>

                        <!-- Image -->
                        <div class="mb-4">
                            <label for="image" class="form-label fw-bold">Image du produit</label>
                            <input type="file" name="image" accept="image/*" class="form-control py-2">
                            <div class="form-text">Formats acceptés : JPG, PNG, WEBP (max 2MB)</div>
                        </div>
                    </div>

                    <!-- Colonne droite -->
                    <div class="col-md-6">
                        <!-- Prix -->
                        <div class="mb-4">
                            <label for="prix" class="form-label fw-bold">Prix (FCFA) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="prix" step="0.01" class="form-control py-2" required>
                                <span class="input-group-text">FCFA</span>
                            </div>
                            <div class="invalid-feedback">Veuillez saisir un prix valide.</div>
                        </div>

                        <!-- Quantité -->
                        <div class="mb-4">
                            <label for="quantite" class="form-label fw-bold">Quantité <span class="text-danger">*</span></label>
                            <input type="number" name="quantite" class="form-control py-2" required>
                            <div class="invalid-feedback">Veuillez saisir la quantité.</div>
                        </div>

                        <!-- Stock -->
                        <div class="mb-4">
                            <label for="stock" class="form-label fw-bold">Stock <span class="text-danger">*</span></label>
                            <input type="number" name="stock" class="form-control py-2" required>
                            <div class="invalid-feedback">Veuillez saisir le stock disponible.</div>
                        </div>

                        <!-- Téléphone -->
                        <div class="mb-4">
                            <label for="telephone" class="form-label fw-bold">Numéro de téléphone <span class="text-danger">*</span></label>
                            <input type="tel" name="telephone" class="form-control py-2" required>
                            <div class="invalid-feedback">Veuillez saisir un numéro valide.</div>
                        </div>
                    </div>
                </div>

                <!-- Boutons -->
                <div class="d-flex justify-content-end pt-3 border-top mt-4">
                    <a href="{{ route('produits.index') }}" class="btn btn-outline-secondary me-3 px-4">
                        <i class="bi bi-x-circle me-2"></i>Annuler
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
        --natbi-icon-color: #3a8f4a;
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
    
    /* Validation */
    .was-validated .form-control:invalid,
    .was-validated .form-control:invalid:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
    }
</style>

<script>
    // Validation Bootstrap
    (function () {
        'use strict'
        
        var forms = document.querySelectorAll('.needs-validation')
        
        Array.prototype.slice.call(forms)
            .forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    
                    form.classList.add('was-validated')
                }, false)
            })
    })()
</script>
@endsection
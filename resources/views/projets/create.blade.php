@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- En-tête de la carte -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header text-white py-3" style="background-color: #2a7f3a;">
                    <h1 class="h4 mb-0">
                        <i class="bi bi-lightbulb me-2"></i>Soumettre un nouveau projet
                    </h1>
                </div>
                
                <div class="card-body" style="background-color: #f8f9fa;">
                    <!-- Message de succès -->
                    @if(session('success'))
                    <div class="alert alert-success d-flex align-items-center">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    @endif

                    <!-- Formulaire -->
                    <form id="projectForm" action="{{ route('membre.projets.store') }}" method="POST" class="needs-validation" novalidate>
                        @csrf

                        <!-- Champ Titre -->
                        <div class="mb-4">
                            <label for="titre" class="form-label fw-bold" style="color: #2a7f3a;">Titre du projet <span class="text-danger">*</span></label>
                            <input type="text" name="titre" id="titre" class="form-control py-2" required placeholder="Donnez un titre clair à votre projet" style="border-color: #2a7f3a;">
                            <div class="invalid-feedback">Veuillez saisir un titre pour votre projet.</div>
                        </div>

                        <!-- Champ Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-bold" style="color: #2a7f3a;">Description détaillée <span class="text-danger">*</span></label>
                            <textarea name="description" id="description" class="form-control py-2" rows="5" required placeholder="Décrivez votre projet en détail (objectifs, bénéfices, localisation...)" style="border-color: #2a7f3a;"></textarea>
                            <div class="invalid-feedback">Veuillez fournir une description complète.</div>
                        </div>

                        <!-- Champ Montant -->
                        <div class="mb-4">
                            <label for="montant_total" class="form-label fw-bold" style="color: #2a7f3a;">Montant demandé (FCFA) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="number" name="montant_total" id="montant_total" class="form-control py-2" required placeholder="Montant total nécessaire" style="border-color: #2a7f3a;">
                                <span class="input-group-text" style="background-color: #2a7f3a; color: white;">FCFA</span>
                            </div>
                            <div class="invalid-feedback">Veuillez indiquer un montant valide.</div>
                        </div>

                        <!-- Boutons alignés dans le formulaire -->
                        <div class="d-flex justify-content-between mt-5 pt-3 border-top">
                            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-left me-1"></i> Retour
                            </a>
                            <button type="submit" class="btn text-white px-4" style="background-color: #2a7f3a;">
                                <i class="bi bi-send-check me-1"></i> Soumettre
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Information supplémentaire -->
            <div class="alert alert-info border-0 shadow-sm">
                <div class="d-flex">
                    <i class="bi bi-info-circle-fill text-info me-2"></i>
                    <div>
                        <strong>Conseil :</strong> Soyez aussi précis que possible dans votre description. 
                        Les projets bien détaillés ont plus de chances d'être financés.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styles spécifiques à cette vue */
    .card {
        border-radius: 10px;
        overflow: hidden;
    }
    
    .form-control, .input-group-text {
        border-radius: 8px;
    }
    
    .form-control:focus {
        border-color: #2a7f3a;
        box-shadow: 0 0 0 0.25rem rgba(42, 127, 58, 0.25);
    }
    
    .btn-outline-secondary {
        border-color: #6c757d;
        color: #6c757d;
    }
    
    .btn-outline-secondary:hover {
        background-color: #6c757d;
        color: white;
    }
    
    /* Style pour les boutons alignés */
    .border-top {
        border-top: 1px solid #dee2e6 !important;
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
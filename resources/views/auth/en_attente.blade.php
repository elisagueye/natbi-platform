@extends('layouts.app')

@section('title', 'Demande en attente - Nat-Bi')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    .pending-container {
        background-color: rgba(255, 193, 7, 0.15);
        border: 1px solid rgba(255, 193, 7, 0.3);
        border-radius: 10px;
        padding: 2rem;
        max-width: 600px;
        margin: 2rem auto;
    }
    
    .pending-title {
        color: #2a7f3a;
        font-weight: 600;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .pending-icon {
        font-size: 2rem;
        margin-right: 1rem;
        color: #ffc107;
    }
    
    .btn-primary-custom {
        background-color: #2a7f3a;
        border-color: #2a7f3a;
        color: white;
        margin-top: 1.5rem;
        padding: 0.5rem 1.5rem;
    }
    
    .btn-primary-custom:hover {
        background-color: #1e6b2d;
        border-color: #1e6b2d;
        color: white;
    }
</style>

<div class="container">
    <div class="pending-container text-center">
        <h2 class="pending-title">
            <i class="bi bi-hourglass-split pending-icon"></i>
            Demande en attente de validation
        </h2>
        
        <div class="alert alert-warning bg-white border-warning">
            <p class="mb-3">
                <i class="bi bi-info-circle-fill me-2"></i>
                Votre demande d'inscription est en cours de traitement par notre équipe.
            </p>
            
            <p class="mb-0">
                Un administrateur doit valider votre compte avant que vous puissiez accéder à toutes les fonctionnalités.
            </p>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            <div class="text-start">
                <p class="mb-2">
                    <i class="bi bi-check-circle text-success me-2"></i> 
                    Profil enregistré avec succès
                </p>
                <p class="mb-2">
                    <i class="bi bi-clock-history text-warning me-2"></i> 
                    Validation en cours
                </p>
                <p>
                    Veuilez vous reconnecter dans 24H
                </p>
            </div>
        </div>
        
        <p class="mt-4 text-muted">
            <i class="bi bi-lightbulb me-1"></i>
            Merci pour votre patience.
        </p>
        
        <!-- Lien absolu vers la page d'accueil -->
        <a href="/" class="btn btn-primary-custom">
            <i class="bi bi-house-door me-1"></i> Page d'accueil
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
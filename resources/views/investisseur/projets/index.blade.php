@extends('layouts.app')

@section('title', 'Projets à financer - Nat-Bi')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    .projets-container {
        background-color: #f8f9fa;
        padding: 2rem;
    }
    
    .projet-card {
        border-radius: 10px;
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        height: 100%;
    }
    
    .projet-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
    }
    
    .projet-title {
        color: #2a7f3a;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    
    .projet-description {
        color: #495057;
        margin-bottom: 1.5rem;
    }
    
    .projet-montant {
        font-weight: 600;
        color: #2a7f3a;
    }
    
    .btn-financer {
        background-color: #2a7f3a;
        border-color: #2a7f3a;
        color: white;
        transition: all 0.3s;
    }
    
    .btn-financer:hover {
        background-color: #1e6b2d;
        border-color: #1e6b2d;
        color: white;
        transform: translateY(-2px);
    }
    
    .empty-state {
        background-color: white;
        border-radius: 10px;
        padding: 2rem;
        text-align: center;
    }
    
    .empty-state i {
        font-size: 3rem;
        color: #6c757d;
        margin-bottom: 1rem;
    }
    
    .page-title {
        background-color: #2a7f3a;
        color: white;
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 2rem;
    }
    
    .badge-category {
        background-color: rgba(42, 127, 58, 0.1);
        color: #2a7f3a;
    }
</style>

<div class="container-fluid projets-container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <h2 class="text-center page-title fw-bold">
                <i class="bi bi-lightbulb me-2 text-white"></i> Projets disponibles à financer
            </h2>

            @if($projets->isEmpty())
                <div class="empty-state natbi-card">
                    <i class="bi bi-folder-x"></i>
                    <h4 class="mb-3">Aucun projet disponible pour le moment</h4>
                    <p class="text-muted">Revenez plus tard pour découvrir de nouveaux projets</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($projets as $projet)
                    <div class="col-md-6 col-lg-4">
                        <div class="projet-card card h-100">
                            <div class="card-body">
                                <h3 class="projet-title card-title">{{ $projet->titre }}</h3>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-person-circle me-1"></i> 
                                    Proposé par : {{ $projet->membre->user->name ?? 'Non défini' }}
                                </p>
                                <p class="projet-description card-text">{{ $projet->description }}</p>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <span class="projet-montant">
                                            <i class="bi bi-cash-stack me-1"></i>
                                            {{ number_format($projet->montant_total, 0, ',', ' ') }} FCFA
                                        </span>
                                    </div>
                                    <div>
                                        <span class="badge badge-category">
                                            <i class="bi bi-arrow-up-right me-1"></i>
                                            {{ $projet->categorie }}
                                        </span>
                                    </div>
                                </div>
                                
                                <a href="{{ route('projets.form', $projet->id) }}" 
                                   class="btn btn-financer w-100">
                                    <i class="bi bi-coin me-1 text-white"></i> Financer ce projet
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection
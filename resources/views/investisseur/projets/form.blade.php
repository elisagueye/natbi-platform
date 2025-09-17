@extends('layouts.app')

@section('title', 'Investir dans le projet - Nat-Bi')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    .invest-container {
        background-color: #f8f9fa;
        padding: 2rem;
        border-radius: 10px;
        max-width: 800px;
        margin: 0 auto;
    }
    
    .invest-title {
        background-color: #2a7f3a;
        color: white;
        font-weight: 600;
        margin-bottom: 1.5rem;
        text-align: center;
        padding: 1rem;
        border-radius: 8px;
    }
    
    .alert-warning-custom {
        background-color: rgba(255, 193, 7, 0.15);
        border-color: rgba(255, 193, 7, 0.3);
        color: #856404;
    }
    
    .form-label {
        font-weight: 600;
        color: #495057;
    }
    
    .form-control {
        border-radius: 8px;
        padding: 10px 15px;
        border: 1px solid #ced4da;
    }
    
    .form-control:focus {
        border-color: #2a7f3a;
        box-shadow: 0 0 0 0.25rem rgba(42, 127, 58, 0.25);
    }
    
    .btn-investir {
        background-color: #2a7f3a;
        border-color: #2a7f3a;
        color: white;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-investir:hover {
        background-color: #1e6b2d;
        border-color: #1e6b2d;
        color: white;
        transform: translateY(-2px);
    }
    
    .input-group-text {
        background-color: #2a7f3a;
        color: white;
        border-color: #2a7f3a;
    }
</style>

<div class="container invest-container my-5">
    <h2 class="invest-title">
        <i class="bi bi-coin me-2 text-white"></i>Investir dans le projet : {{ $projet->titre }}
    </h2>

    {{-- Message d'avertissement si l'utilisateur a déjà investi --}}
    @if(isset($dejaInvesti) && $dejaInvesti)
        <div class="alert alert-warning-custom alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Vous avez déjà investi dans ce projet.</strong>
            <br>Vous pouvez ajouter un nouveau montant si vous souhaitez continuer à soutenir ce projet.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('projets.investir', $projet->id) }}" method="POST" class="mt-4" id="form-investissement">
        @csrf
        
        <div class="mb-4">
            <label for="montant" class="form-label">Montant à investir (FCFA)</label>
            <div class="input-group">
                <span class="input-group-text">
                    <i class="bi bi-cash-coin text-white"></i>
                </span>
                <input type="number" name="montant" id="montant" 
                       class="form-control" min="1000" required
                       placeholder="Entrez le montant en FCFA">
            </div>
            @error('montant')
                <div class="text-danger mt-2">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ $message }}
                </div>
            @enderror
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-investir btn-lg">
                <i class="bi bi-check-circle-fill me-2 text-white"></i>Confirmer l'investissement
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

@section('scripts')
@if(isset($dejaInvesti) && $dejaInvesti)
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('form-investissement');
        form.addEventListener('submit', function (e) {
            const confirmMessage = "⚠️ Vous avez déjà investi dans ce projet.\nSouhaitez-vous vraiment continuer ?";
            if (!confirm(confirmMessage)) {
                e.preventDefault();
            }
        });
    });
</script>
@endif
@endsection
@endsection
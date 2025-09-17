@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h2 class="h4 mb-0">
                        <i class="bi bi-credit-card me-2"></i>Paiement de la commande #{{ $commande->id }}
                    </h2>
                </div>
                
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Montant à payer :</strong> 
                        <span class="fw-bold">
                            @if($commande->total > 0)
                                {{ number_format($commande->total, 2, ',', ' ') }} FCFA
                            @else
                                Montant non disponible
                            @endif
                        </span>
                    </div>

                    <form method="POST" action="{{ route('paiement.process', $commande->id) }}">
                        @csrf

                        <div class="mb-4">
                            <label for="adresse" class="form-label fw-bold">Adresse de livraison</label>
                            <input type="text" name="adresse" id="adresse" 
                                   class="form-control form-control-lg" 
                                   value="{{ old('adresse', $commande->adresse_livraison ?? '') }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold mb-3">Méthode de paiement</label>
                            
                            <div class="payment-methods">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="methode" id="orange_money" value="orange_money" required checked>
                                    <label class="form-check-label d-flex align-items-center" for="orange_money">
                                        <img src="{{ asset('images/orangemoney.png') }}" alt="Orange Money" class="payment-logo me-3">
                                        Orange Money
                                    </label>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="methode" id="wave" value="wave">
                                    <label class="form-check-label d-flex align-items-center" for="wave">
                                        <img src="{{ asset('images/wave.png') }}" alt="Wave" class="payment-logo me-3">
                                        Wave
                                    </label>
                                </div>
                                
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="methode" id="mixbyyas" value="mixbyyas">
                                    <label class="form-check-label d-flex align-items-center" for="mixbyyas">
                                        <img src="{{ asset('images/mixxbyyas.png') }}" alt="Mixbyyas" class="payment-logo me-3">
                                        Mixbyyas
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg py-3">
                                <i class="bi bi-lock-fill me-2"></i>Payer maintenant
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .payment-logo {
        width: 40px;
        height: auto;
    }
    
    .payment-methods {
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 1.5rem;
    }
    
    .form-check-input {
        width: 1.2em;
        height: 1.2em;
        margin-top: 0.2em;
    }
    
    .form-check-label {
        font-size: 1.1rem;
    }
    
    .card {
        border-radius: 12px;
        overflow: hidden;
    }
</style>
@endsection
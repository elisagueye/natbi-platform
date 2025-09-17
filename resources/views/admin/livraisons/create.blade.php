@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h2 class="h5 mb-0">Créer une livraison</h2>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.livraisons.store', $commande) }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Commande</label>
                        <input type="text" class="form-control" value="CMD-{{ $commande->id }}" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Client</label>
                        <input type="text" class="form-control" value="{{ $commande->user->name }}" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="transporteur" class="form-label">Transporteur *</label>
                    <select class="form-select" id="transporteur" name="transporteur" required>
                        <option value="">Sélectionner...</option>
                        <option value="Natbi Express">Natbi Express</option>
                       
                    </select>
                </div>

                <div class="mb-3">
                    <label for="date_livraison" class="form-label">Date de livraison *</label>
                    <input type="date" class="form-control" id="date_livraison" name="date_livraison" 
                           min="{{ now()->format('Y-m-d') }}" required>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.livraisons.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <!-- En-tête avec style Nat-Bi -->
        <div class="card-header text-white" style="background-color: #2a7f3a !important;">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">
                    <i class="bi bi-truck me-2"></i>Modifier la livraison LIV-{{ $livraison->id }}
                </h2>
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.livraisons.update', $livraison) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Commande</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-file-earmark-text"></i>
                            </span>
                            <input type="text" class="form-control" value="CMD-{{ $livraison->commande_id }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Statut actuel</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="bi bi-info-circle"></i>
                            </span>
                            <input type="text" class="form-control" value="{{ ucfirst(str_replace('_', ' ', $livraison->statut)) }}" readonly>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="transporteur" class="form-label">Transporteur <span class="text-danger">*</span></label>
                    <select class="form-select" id="transporteur" name="transporteur" required>
                        @foreach(['Natbi Express'] as $transporteur)
                        <option value="{{ $transporteur }}" {{ $livraison->transporteur === $transporteur ? 'selected' : '' }}>
                            {{ $transporteur }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="date_livraison" class="form-label">Date de livraison <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-calendar"></i>
                        </span>
                        <input type="date" class="form-control" id="date_livraison" name="date_livraison" 
                               value="{{ $livraison->date_livraison ? $livraison->date_livraison->format('Y-m-d') : '' }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="numero_suivi" class="form-label">Numéro de suivi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-upc-scan"></i>
                        </span>
                        <input type="text" class="form-control" id="numero_suivi" name="numero_suivi" 
                               value="{{ $livraison->numero_suivi }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="notes" class="form-label">Notes</label>
                    <textarea class="form-control" id="notes" name="notes" rows="3">{{ $livraison->notes }}</textarea>
                </div>

                <div class="d-flex justify-content-between pt-3 border-top">
                    <a href="{{ route('admin.livraisons.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Annuler
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-1"></i> Enregistrer
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
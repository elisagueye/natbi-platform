@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="card shadow-lg">
        <div class="card-header text-white" style="background-color: #2a7f3a !important;">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="h5 mb-0">
                    <i class="bi bi-truck me-2"></i>Gestion des Livraisons
                </h2>
                <div>
                    <span class="badge bg-light text-dark">
                        {{ $livraisons->total() }} livraison(s)
                    </span>
                </div>
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Commande</th>
                            <th>Transporteur</th>
                            <th>Statut</th>
                            <th>Date Livraison</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($livraisons as $livraison)
                        <tr>
                            <td>LIV-{{ $livraison->id }}</td>
                            <td>
                                <a href="{{ route('commandes.show', $livraison->commande_id) }}" class="text-success">
                                    CMD-{{ $livraison->commande_id }}
                                </a>
                            </td>
                            <td>{{ $livraison->transporteur }}</td>
                            <td>
                                <span class="badge {{ $livraison->statut === 'en_preparation' ? 'bg-warning' : ($livraison->statut === 'expediee' ? 'bg-primary' : 'bg-success') }}">
                                    {{ ucfirst(str_replace('_', ' ', $livraison->statut)) }}
                                </span>
                            </td>
                            <td>
                                @if($livraison->date_livraison)
                                    {{ $livraison->date_livraison->format('d/m/Y') }}
                                @else
                                    <span class="text-muted">Non définie</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.livraisons.edit', $livraison) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.livraisons.changerStatut', $livraison) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="statut" value="{{ $livraison->statut === 'en_preparation' ? 'expediee' : 'livree' }}">
                                        <button type="submit" class="btn btn-sm {{ $livraison->statut === 'en_preparation' ? 'btn-info' : 'btn-success' }}">
                                            <i class="bi bi-arrow-right"></i> {{ $livraison->statut === 'en_preparation' ? 'Expédier' : 'Livrer' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.livraisons.destroy', $livraison) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" 
                                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette livraison?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $livraisons->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
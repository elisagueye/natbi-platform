@extends('layouts.app')

@section('title', 'Utilisateurs en attente')

@section('content')
<div class="container py-4">
    <!-- En-tête -->
     <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white border-bottom">
        <h2 class="h4 mb-0">
            <i class="bi bi-people-fill"></i> Utilisateurs en attente de validation
        </h2>
        <span class="badge text-white fs-6" style="background-color: #2a7f3a;">{{ $utilisateurs->count() }} en attente</span>
    </div>

    <!-- Filtres -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label for="role" class="form-label">Rôle :</label>
                    <select name="role" id="role" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous les rôles</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="membre" {{ request('role') === 'membre' ? 'selected' : '' }}>Membre</option>
                        <option value="client" {{ request('role') === 'client' ? 'selected' : '' }}>Client</option>
                        <option value="investisseur" {{ request('role') === 'investisseur' ? 'selected' : '' }}>Investisseur</option>
                    </select>
                </div>

                @if(request('role') === 'membre')
                <div class="col-md-4">
                    <label for="sous_role" class="form-label">Fonction :</label>
                    <select name="sous_role" id="sous_role" class="form-select" onchange="this.form.submit()">
                        <option value="">Toutes fonctions</option>
                        <option value="producteur" {{ request('sous_role') === 'producteur' ? 'selected' : '' }}>Producteur</option>
                        <option value="vendeur" {{ request('sous_role') === 'vendeur' ? 'selected' : '' }}>Vendeur</option>
                        <option value="fournisseur" {{ request('sous_role') === 'fournisseur' ? 'selected' : '' }}>Fournisseur</option>
                        <option value="transformateur" {{ request('sous_role') === 'transformateur' ? 'selected' : '' }}>Transformateur</option>
                    </select>
                </div>
                @endif
            </form>
        </div>
    </div>

    <!-- Tableau -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($utilisateurs->isEmpty())
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                    <p class="mt-2 mb-0">Aucun utilisateur en attente</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Nom</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Fonction</th>
                                <th>Justificatif</th>
                                <th>Inscrit le</th>
                                <th class="pe-4 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($utilisateurs as $user)
                            <tr>
                                <td class="ps-4 fw-medium">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ ucfirst($user->role) }}</td>
                                <td>{{ $user->sous_role ?? '-' }}</td>
                                <td>
                                    @if($user->justificatif)
                                        <a href="{{ asset('storage/' . $user->justificatif) }}" 
                                           target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-file-earmark-text"></i> Voir
                                        </a>
                                    @else
                                        <span class="text-muted">Aucun</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                                <td class="pe-4 text-end">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <!-- Valider -->
                                        <form action="{{ route('admin.validations.valider', $user) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                        
                                        <!-- Bloquer -->
                                        <form action="{{ route('admin.validations.bloquer', $user) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-warning">
                                                <i class="bi bi-slash-circle"></i>
                                            </button>
                                        </form>
                                        
                                        <!-- Supprimer -->
                                        <form action="{{ route('admin.validations.supprimer', $user) }}" method="POST" 
                                              onsubmit="return confirm('Confirmer la suppression ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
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
            @endif
        </div>
    </div>
</div>

<!-- Liens Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<!-- Script Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(42, 127, 58, 0.05);
    }
    .btn-sm {
        padding: 0.35rem 0.5rem;
        font-size: 0.875rem;
    }
</style>
@endsection
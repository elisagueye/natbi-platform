@extends('layouts.app')

@section('title', 'Utilisateurs validés')

@section('content')
<div class="container py-4">
    <!-- En-tête -->
    <div class="container py-4">
    <!-- En-tête avec badge vert -->
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white border-bottom">
        <h2 class="h4 mb-0">
            <i class="bi bi-people-fill"></i> Utilisateurs validés
        </h2>
        <span class="badge text-white fs-6" style="background-color: #2a7f3a;">Total : {{ $utilisateurs->count() }}</span>
    </div>

    <!-- Filtres -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="role" class="form-label">Rôle :</label>
                    <select name="role" id="role" class="form-select">
                        <option value="">Tous les rôles</option>
                        <option value="membre" @if(request('role') == 'membre') selected @endif>Membre</option>
                        <option value="investisseur" @if(request('role') == 'investisseur') selected @endif>Investisseur</option>
                        <option value="client" @if(request('role') == 'client') selected @endif>Client</option>
                        <option value="admin" @if(request('role') == 'admin') selected @endif>Administrateur</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="sous_role" class="form-label">Fonction :</label>
                    <select name="sous_role" id="sous_role" class="form-select">
                        <option value="">Toutes fonctions</option>
                        <option value="producteur" @if(request('sous_role') == 'producteur') selected @endif>Producteur</option>
                        <option value="transformateur" @if(request('sous_role') == 'transformateur') selected @endif>Transformateur</option>
                        <option value="vendeur" @if(request('sous_role') == 'vendeur') selected @endif>Vendeur</option>
                        <option value="fournisseur" @if(request('sous_role') == 'fournisseur') selected @endif>Fournisseur</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="date_inscription" class="form-label">Date d'inscription :</label>
                    <input type="date" name="date_inscription" id="date_inscription" 
                           class="form-control" value="{{ request('date_inscription') }}">
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-funnel"></i> Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tableau -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nom</th>
                            <th>Email</th>
                            <th>Rôle</th>
                            <th>Fonction</th>
                            <th>Inscription</th>
                            <th>Justificatif</th>
                            <th class="pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($utilisateurs as $user)
                        <tr>
                            <td class="ps-4 fw-medium">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>{{ $user->sous_role ? ucfirst($user->sous_role) : '-' }}</td>
                            <td>{{ $user->created_at->format('d/m/Y') }}</td>
                            <td>
                                @if($user->justificatif)
                                    <a href="{{ asset('storage/' . $user->justificatif) }}" 
                                       target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-file-earmark-text"></i> Voir
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="pe-4 text-end">
                                <form action="{{ route('admin.utilisateurs.supprimer', $user) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Supprimer définitivement cet utilisateur ?')">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-people" style="font-size: 2rem;"></i>
                                <p class="mt-2 mb-0">Aucun utilisateur trouvé</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(42, 127, 58, 0.05);
    }
</style>
@endsection
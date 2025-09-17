@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-3">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Menu Profil</h5>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('profile.edit', ['tab' => 'profile']) }}" 
                       class="list-group-item list-group-item-action {{ $activeTab === 'profile' ? 'active' : '' }}">
                        <i class="bi bi-person me-2"></i>Informations
                    </a>
                    <a href="{{ route('profile.edit', ['tab' => 'password']) }}" 
                       class="list-group-item list-group-item-action {{ $activeTab === 'password' ? 'active' : '' }}">
                        <i class="bi bi-lock me-2"></i>Mot de passe
                    </a>
                    <a href="{{ route('profile.edit', ['tab' => 'delete']) }}" 
                       class="list-group-item list-group-item-action {{ $activeTab === 'delete' ? 'active' : '' }}">
                        <i class="bi bi-trash me-2"></i>Supprimer le compte
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            @if (session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if($activeTab === 'profile')
                @include('profile.update-profile-information-form')
            @elseif($activeTab === 'password')
                @include('profile.update-password-form')
            @elseif($activeTab === 'delete')
                @include('profile.delete-user-form')
            @endif
        </div>
    </div>
</div>
@endsection
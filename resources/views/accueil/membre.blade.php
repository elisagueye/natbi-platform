@extends('layouts.app')

@section('content')
<div class="mt-6">
    <h1 class="text-xl font-semibold">Bonjour {{ $user->name }} 👋</h1>
    <p class="mt-2">Bienvenue dans votre espace membre.</p>

    <ul class="mt-4 list-disc list-inside">
        <li>Soumettre un projet</li>
        <li>Ajouter vos produits</li>
        <li>Suivre vos cotisations</li>
    </ul>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="mt-6">
    <h1 class="text-xl font-semibold">Bienvenue cher investisseur {{ $user->name }} 👋</h1>
    <p class="mt-2">Accédez aux projets à financer ou suivez ceux déjà soutenus.</p>
    <a href="{{ route('projets.index') }}" class="text-green-600 underline">Voir les projets</a>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="mt-6">
    <h1 class="text-xl font-semibold">Bienvenue {{ $user->name }} 👋</h1>
    <p class="mt-2">Explorez notre catalogue de produits frais et bio.</p>
    <a href="{{ route('catalogue.index') }}" class="text-blue-600 underline">Voir le catalogue</a>
</div>
@endsection

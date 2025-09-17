@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto mt-10 p-6 bg-white rounded shadow">
        <h1 class="text-2xl font-bold text-green-600 mb-4">Paiement réussi</h1>
        <p>Merci pour votre paiement. Votre commande a été prise en compte.</p>
        <a href="{{ route('dashboard') }}" class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Retour au tableau de bord
        </a>
    </div>
@endsection

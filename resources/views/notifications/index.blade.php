@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 fw-bold mb-4 text-success">
        <i class="bi bi-bell-fill me-2"></i>Mes notifications
    </h1>

    @if ($notifications->count())
        <div class="row g-3">
            @foreach ($notifications as $notification)
                <div class="col-12">
                    <div class="card shadow-sm mb-3 
                        @if($notification->read_at)
                            border-left border-2 border-light
                        @else
                            border-left border-3 border-success
                        @endif
                    ">
                        <div class="card-body py-3">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="card-title mb-1">
                                        {{ $notification->data['message'] ?? 'Nouvelle notification' }}
                                    </h5>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        Reçue {{ $notification->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                <div class="col-md-4 text-md-end mt-2 mt-md-0">
                                    <div class="d-flex flex-column flex-md-row justify-content-end gap-2">
                                        @if (!$notification->read_at)
                                            <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success">
                                                    <i class="bi bi-check-lg me-1"></i>Marquer comme lue
                                                </button>
                                            </form>
                                        @endif
                                        <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" onsubmit="return confirm('Supprimer cette notification ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i>Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5 bg-light rounded">
            <i class="bi bi-bell-slash fs-1 text-muted mb-3"></i>
            <h3 class="h5 text-muted">Aucune notification pour l'instant</h3>
            <p class="text-muted">Vous serez notifié dès qu'une action importante sera effectuée.</p>
        </div>
    @endif
</div>

<style>
    .card {
        transition: all 0.2s ease;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
</style>
@endsection
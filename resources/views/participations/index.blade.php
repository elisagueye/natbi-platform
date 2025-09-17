@extends('layouts.app')

@section('title', 'Activités de la Coopérative')

@section('content')
<div class="container py-4">
    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-white rounded shadow-sm">
        <div class="d-flex align-items-center">
            <div class="bg-success bg-opacity-10 p-3 rounded me-3">
                <i class="bi bi-calendar-event text-success" style="font-size: 1.5rem;"></i>
            </div>
            <div>
                <h2 class="h4 mb-1">Activités proposées par la coopérative</h2>
                <p class="small text-muted mb-0">Participez aux activités collectives</p>
            </div>
        </div>
        <span class="badge bg-success text-white fs-6">{{ $activites->count() }} activité(s)</span>
    </div>

    <!-- Tableau des activités -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="align-middle"><i class="bi bi-card-heading me-2"></i>Titre</th>
                            <th class="align-middle"><i class="bi bi-tag me-2"></i>Type</th>
                            <th class="align-middle"><i class="bi bi-calendar-date me-2"></i>Date</th>
                            <th class="align-middle"><i class="bi bi-geo-alt me-2"></i>Lieu</th>
                            <th class="align-middle"><i class="bi bi-text-paragraph me-2"></i>Description</th>
                            <th class="align-middle text-center"><i class="bi bi-activity me-2"></i>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activites as $activite)
                            <tr class="align-middle">
                                <td class="fw-semibold">{{ $activite->titre }}</td>
                                <td>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        {{ $activite->type }}
                                    </span>
                                </td>
                                <td>
                                    <span class="d-inline-flex align-items-center">
                                        <i class="bi bi-calendar3 me-2 text-muted"></i>
                                        {{ \Carbon\Carbon::parse($activite->date)->format('d/m/Y') }}
                                    </span>
                                </td>
                                <td>{{ $activite->lieu }}</td>
                                <td>
                                    <div class="description-container" style="max-height: 60px; overflow: hidden;">
                                        {{ $activite->description }}
                                    </div>
                                    @if(strlen($activite->description) > 100)
                                    <button class="btn btn-sm toggle-description" style="
                                        background: transparent;
                                        color: #2a7f3a;
                                        border: none;
                                        padding: 0;
                                        font-size: 0.8rem;
                                        font-weight: 500;
                                        display: inline-flex;
                                        align-items: center;
                                        gap: 4px;
                                        transition: all 0.2s ease;
                                    ">
                                        <span>Voir plus</span>
                                        <i class="bi bi-chevron-down" style="font-size: 0.7rem;"></i>
                                    </button>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($activite->participants->contains(auth()->user()->id))
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                            <i class="bi bi-check-circle me-1"></i>Inscrit
                                        </span>
                                    @else
                                        <form method="POST" action="{{ route('participations.store') }}" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="activite_id" value="{{ $activite->id }}">
                                            <button type="submit" class="btn btn-sm btn-success">
                                                <i class="bi bi-plus-circle me-1"></i>Participer
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="d-flex flex-column align-items-center">
                                        <i class="bi bi-calendar-x text-muted" style="font-size: 2rem;"></i>
                                        <p class="text-muted mt-2 mb-0">Aucune activité disponible pour le moment</p>
                                    </div>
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
    .table thead th {
        border-bottom: 2px solid #2a7f3a;
        border-top: none;
    }
    .description-container {
        transition: max-height 0.3s ease;
    }
    .description-container.expanded {
        max-height: none !important;
    }
    .toggle-description:hover {
        color: #1e6b2d !important;
        text-decoration: underline;
        text-underline-offset: 2px;
    }
    .toggle-description:focus {
        outline: none;
        box-shadow: 0 0 0 2px rgba(42, 127, 58, 0.3);
    }
    .toggle-description i {
        transition: transform 0.2s ease;
    }
    .description-container.expanded + .toggle-description i {
        transform: rotate(180deg);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion du "Voir plus" pour les descriptions
    document.querySelectorAll('.toggle-description').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const container = this.previousElementSibling;
            container.classList.toggle('expanded');
            
            const icon = this.querySelector('i');
            const textSpan = this.querySelector('span');
            
            if (container.classList.contains('expanded')) {
                textSpan.textContent = 'Voir moins';
                icon.style.transform = 'rotate(180deg)';
            } else {
                textSpan.textContent = 'Voir plus';
                icon.style.transform = 'rotate(0deg)';
            }
        });
    });
});
</script>
@endsection

@extends('layouts.app')

@section('styles')
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<style>
    /* Styles Nat-Bi renforcés */
    .natbi-bg-primary, 
    .card-header.natbi-bg-primary, 
    .btn.natbi-bg-primary,
    .bg-natbi-primary {
        background-color: #2a7f3a !important;
        border-color: #2a7f3a !important;
        color: white !important;
    }
    
    .natbi-bg-primary *:not(.btn-close),
    .bg-natbi-primary * {
        color: white !important;
    }
    
    .natbi-card {
        border-radius: 10px;
        transition: transform 0.3s;
        border: 1px solid rgba(42, 127, 58, 0.1);
    }
    
    .natbi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(42, 127, 58, 0.1);
    }
    
    .btn-success {
        background-color: #2a7f3a !important;
        border-color: #2a7f3a !important;
    }
    
    .btn-success:hover {
        background-color: #1e6b2d !important;
        border-color: #1e6b2d !important;
    }
    
    .btn-outline-success {
        border-color: #2a7f3a !important;
        color: #2a7f3a !important;
    }
    
    .btn-outline-success:hover {
        background-color: #2a7f3a !important;
        color: white !important;
    }
    
    .badge.bg-success {
        background-color: #2a7f3a !important;
    }
    
    .text-success {
        color: #2a7f3a !important;
    }
    
    .new-livraison {
        position: relative;
        animation: highlight-pulse 3s ease-in-out;
        background-color: rgba(42, 127, 58, 0.05);
    }
    
    @keyframes highlight-pulse {
        0% { background-color: rgba(42, 127, 58, 0.1); }
        50% { background-color: rgba(42, 127, 58, 0.2); }
        100% { background-color: rgba(42, 127, 58, 0.05); }
    }
    
    .new-livraison::before {
        content: "Nouveau";
        position: absolute;
        left: -10px;
        top: 50%;
        transform: translateY(-50%);
        background-color: #2a7f3a;
        color: white;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 0.7rem;
        animation: fadeOut 3s forwards;
    }
    
    @keyframes fadeOut {
        to { opacity: 0; }
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(42, 127, 58, 0.05) !important;
    }
    
    /* Styles pour les badges de statut */
    .statut-badge {
        padding: 0.35em 0.65em;
        font-size: 0.85em;
        border-radius: 50rem;
        display: inline-flex;
        align-items: center;
    }
    
    .statut-badge i {
        margin-right: 5px;
    }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="card shadow-sm natbi-card">
        <div class="card-header natbi-bg-primary text-white" style="background-color: #2a7f3a !important;">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0">
                    <i class="bi bi-truck me-2"></i>Suivi des Livraisons
                </h1>
                <div class="d-flex align-items-center">
                    <span class="badge bg-white text-success me-3">
                        <i class="bi bi-check-circle me-1"></i>
                        {{ $livraisons->total() }} livraison(s)
                    </span>
                    
                    @if($commandes_sans_livraison > 0)
                    <a href="{{ route('commandes.index', ['statut' => 'payée']) }}" 
                       class="badge bg-warning text-dark text-decoration-none"
                       data-bs-toggle="tooltip" 
                       title="Voir les commandes à préparer">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        {{ $commandes_sans_livraison }} à traiter
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4 d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                <div>
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if($livraisons->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-box-seam display-5 text-muted mb-4"></i>
                    <h3 class="h5">Aucune livraison en cours</h3>
                    <p class="text-muted mb-4">
                        @if($commandes_sans_livraison > 0)
                            <span class="d-inline-block mb-2">
                                <i class="bi bi-info-circle"></i>
                                {{ $commandes_sans_livraison }} commande(s) en attente de préparation
                            </span>
                        @else
                            Vos commandes payées apparaîtront ici automatiquement
                        @endif
                    </p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('commandes.index') }}" class="btn btn-success">
                            <i class="bi bi-cart me-2"></i>Voir mes commandes
                        </a>
                        @if($commandes_sans_livraison > 0)
                        <a href="{{ route('commandes.index', ['statut' => 'payée']) }}" 
                           class="btn btn-outline-success">
                            <i class="bi bi-clock-history me-2"></i>Voir les commandes
                        </a>
                        @endif
                    </div>
                </div>
            @else
                @if($commandes_sans_livraison > 0)
                <div class="alert alert-warning d-flex align-items-center mb-4">
                    <i class="bi bi-info-circle-fill me-3 fs-4"></i>
                    <div>
                        <h5 class="alert-heading mb-2">Nouvelles commandes</h5>
                        <p class="mb-0">
                            {{ $commandes_sans_livraison }} commande(s) payée(s) en attente de préparation
                            <a href="javascript:location.reload()" class="btn btn-sm btn-outline-dark ms-2">
                                <i class="bi bi-arrow-clockwise"></i> Actualiser
                            </a>
                        </p>
                    </div>
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="180">Commande</th>
                                <th>Transporteur</th>
                                <th>Suivi</th>
                                <th>Date prévue</th>
                                <th>Statut</th>
                                <th width="40"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($livraisons as $livraison)
                            <tr @if(session('nouvelle_livraison') == $livraison->id) class="new-livraison" @endif>
                                <td>
                                    <div class="d-flex flex-column">
                                        <strong>
                                            <a href="{{ route('commandes.show', $livraison->commande_id) }}" 
                                               class="text-decoration-none text-success"
                                               data-bs-toggle="tooltip"
                                               title="Voir détails commande">
                                                CMD-{{ $livraison->commande_id }}
                                            </a>
                                        </strong>
                                        <span class="text-muted small">
                                            <i class="bi bi-calendar me-1"></i>
                                            {{ $livraison->created_at->format('d/m/Y H:i') }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-truck me-2 text-muted"></i>
                                        {{ $livraison->transporteur ?? 'En attente' }}
                                    </div>
                                </td>
                                <td>
                                    @if($livraison->numero_suivi)
                                    <a href="{{ $livraison->lien_suivi ?? '#' }}" 
                                       target="_blank"
                                       class="badge bg-light text-dark font-monospace text-decoration-none border"
                                       data-bs-toggle="tooltip" 
                                       title="Suivre le colis">
                                        {{ $livraison->numero_suivi }}
                                        <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </a>
                                    @else
                                    <span class="badge bg-secondary">En attente</span>
                                    @endif
                                </td>
                                <td>
                                    @if($livraison->date_livraison)
                                    <div class="d-flex flex-column">
                                        <span>{{ $livraison->date_livraison->format('d/m/Y') }}</span>
                                        <small class="text-muted">
                                            @if($livraison->date_livraison->isToday())
                                            <i class="bi bi-lightning text-warning"></i> Aujourd'hui
                                            @elseif($livraison->date_livraison->isTomorrow())
                                            <i class="bi bi-sun text-info"></i> Demain
                                            @else
                                            <i class="bi bi-calendar-week text-primary"></i> {{ $livraison->date_livraison->diffForHumans() }}
                                            @endif
                                        </small>
                                    </div>
                                    @else
                                    <span class="text-muted">À programmer</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $badgeConfig = [
                                            'prete_a_expedier' => ['class' => 'bg-info text-white', 'icon' => 'bi-package'],
                                            'en_preparation' => ['class' => 'bg-warning text-dark', 'icon' => 'bi-clock'],
                                            'expediee' => ['class' => 'bg-primary text-white', 'icon' => 'bi-truck'],
                                            'livree' => ['class' => 'bg-success text-white', 'icon' => 'bi-check-circle'],
                                            'default' => ['class' => 'bg-secondary text-white', 'icon' => 'bi-question']
                                        ];
                                        
                                        $config = $badgeConfig[$livraison->statut] ?? $badgeConfig['default'];
                                    @endphp
                                    
                                    <span class="badge {{ $config['class'] }} rounded-pill d-inline-flex align-items-center">
                                        <i class="bi {{ $config['icon'] }} me-1"></i>
                                        {{ \App\Models\Livraison::STATUTS[$livraison->statut] ?? $livraison->statut }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('commandes.show', $livraison->commande_id) }}" 
                                       class="btn btn-sm btn-outline-success" 
                                       title="Détails commande"
                                       data-bs-toggle="tooltip">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($livraisons->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted small">
                        Affichage de {{ $livraisons->firstItem() }} à {{ $livraisons->lastItem() }} sur {{ $livraisons->total() }} livraisons
                    </div>
                    <div>
                        {{ $livraisons->onEachSide(1)->links() }}
                    </div>
                </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Vérification périodique des mises à jour
    setInterval(checkForUpdates, 30000); // Toutes les 30 secondes
    
    function checkForUpdates() {
        fetch("{{ route('livraisons.check-update') }}", {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Network response was not ok');
            return response.json();
        })
        .then(data => {
            if (new Date(data.last_update) > new Date("{{ $last_update }}")) {
                window.location.reload();
            }
        })
        .catch(error => console.error('Error checking updates:', error));
    }

    // Initialiser les tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection
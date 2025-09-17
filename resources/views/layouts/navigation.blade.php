<!-- navigation.blade.php -->
<style>
    /* Style pour la navbar verticale */
    .navbar-vertical {
        width: 220px;
        min-height: 100vh;
        background: linear-gradient(to bottom, #2a7f3a, #1e6b2d);
        color: white;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1030;
        box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        overflow-y: auto;
    }

    /* Conteneur du logo circulaire */
    .logo-container {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 2px solid white;
        margin: 0 auto;
    }

    .logo-img {
        max-width: 80%;
        max-height: 80%;
        object-fit: contain;
    }

    .navbar-vertical .navbar-brand {
        padding: 1.5rem 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .navbar-vertical .nav-item {
        margin: 0.25rem 0;
    }

    .navbar-vertical .nav-link {
        color: rgba(255, 255, 255, 0.8);
        padding: 0.75rem 1.5rem;
        border-radius: 0 30px 30px 0;
        margin-right: 1rem;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }

    .navbar-vertical .nav-link:hover {
        color: white;
        background-color: rgba(255, 255, 255, 0.1);
    }

    .navbar-vertical .nav-link.active {
        color: white;
        background-color: rgba(255, 255, 255, 0.2);
        font-weight: 500;
    }

    .navbar-vertical .nav-link i {
        margin-right: 12px;
        font-size: 1.1rem;
        width: 24px;
        text-align: center;
    }

    /* Style pour le contenu principal */
    .main-content {
        margin-left: 280px;
        transition: all 0.3s;
    }

    /* Style pour le toggle mobile */
    .navbar-toggler-vertical {
        display: none;
        position: fixed;
        top: 10px;
        left: 10px;
        z-index: 1040;
        background: #2a7f3a;
        color: white;
        border: none;
    }

    @media (max-width: 992px) {
        .navbar-vertical {
            transform: translateX(-100%);
        }
        .navbar-vertical.show {
            transform: translateX(0);
        }
        .main-content {
            margin-left: 0;
        }
        .navbar-toggler-vertical {
            display: block;
        }
    }

    /* Style pour la section utilisateur */
    .user-section {
        padding: 1rem;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        margin-top: auto;
    }
</style>

<!-- Bouton toggle pour mobile -->
<button class="navbar-toggler-vertical btn btn-sm rounded-circle p-2" type="button" onclick="toggleNavbar()">
    <i class="bi bi-list"></i>
</button>

<!-- Barre de navigation verticale -->
<nav class="navbar-vertical d-flex flex-column">
    <!-- Logo dans un cercle -->
    <a class="navbar-brand" href="{{ route('dashboard') }}">
        <div class="logo-container">
            <img src="{{ asset('images/logo.png') }}" alt="Nat-Bi Logo" class="logo-img">
        </div>
    </a>

    <!-- Menu principal -->
    <div class="flex-grow-1 overflow-auto">
        <ul class="navbar-nav flex-column w-100">
            @auth
                @php $role = Auth::user()->role; @endphp
                
                <li class="nav-item">
                    <a class="nav-link @if(request()->routeIs('dashboard')) active @endif" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Tableau de bord</span>
                    </a>
                </li>

                @if($role === 'admin')
                    <!-- Menu Admin -->
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('admin.livraisons.*')) active @endif" href="{{ route('admin.livraisons.index') }}">
                            <i class="bi bi-truck"></i>
                            <span>Livraisons</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('admin.activites.*')) active @endif" href="{{ route('admin.activites.index') }}">
                            <i class="bi bi-calendar-check"></i>
                            <span>Activités</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('admin.participations.index')) active @endif" href="{{ route('admin.participations.index') }}">
                            <i class="bi bi-people-fill"></i>
                            <span>Participations</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('admin.cotisations.*')) active @endif" href="{{ route('admin.cotisations.index') }}">
                            <i class="bi bi-cash-coin"></i>
                            <span>Cotisations</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('admin.suivi*')) active @endif" href="{{ route('admin.projets.suivi') }}">
                            <i class="bi bi-folder"></i>
                            <span>Projets</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('admin.rapports.*')) active @endif" href="{{ route('admin.rapports.global') }}">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Rapports</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('admin.utilisateurs.*')) active @endif" href="{{ route('admin.utilisateurs.index') }}">
                            <i class="bi bi-person-lines-fill"></i>
                            <span>Utilisateurs</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('admin.validations.*')) active @endif" href="{{ route('admin.validations.index') }}">
                            <i class="bi bi-person-plus"></i>
                            <span>Inscriptions</span>
                        </a>
                    </li>

                @elseif($role === 'membre')
                    @php $sous_role = Auth::user()->sous_role; @endphp

                    <!-- Navigation commune -->
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('membre.participations.index')) active @endif" href="{{ route('membre.participations.index') }}">
                            <i class="bi bi-calendar-event"></i>
                            <span>Activités disponibles</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('membre.cotisations.index')) active @endif" href="{{ route('membre.cotisations.index') }}">
                            <i class="bi bi-cash-coin"></i>
                            <span>Cotisations</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('membre.rapports.index')) active @endif" href="{{ route('membre.rapports.index') }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Mon Rapport</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('membre.projets.index')) active @endif" href="{{ route('membre.projets.index') }}">
                            <i class="bi bi-lightbulb"></i>
                            <span>Mes Projets</span>
                        </a>
                    </li>

                    <!-- Liens spécifiques au vendeur -->
                    @if($sous_role === 'vendeur')
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('membre.produits.index')) active @endif" href="{{ route('membre.produits.index') }}">
                                <i class="bi bi-box-seam"></i>
                                <span>Mes Produits</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(request()->routeIs('membre.ventes.index')) active @endif" href="{{ route('membre.ventes.index') }}">
                                <i class="bi bi-bar-chart-line"></i>
                                <span>Mes Ventes</span>
                            </a>
                        </li>
                    @endif

                @elseif($role === 'investisseur')
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('projets.index')) active @endif" href="{{ route('projets.index') }}">
                            <i class="bi bi-graph-up-arrow"></i>
                            <span>Projets à financer</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('investissements.index')) active @endif" href="{{ route('investissements.index') }}">
                            <i class="bi bi-cash-coin"></i>
                            <span>Mes Investissements</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('investisseur.rapports.index')) active @endif" href="{{ route('investisseur.rapports.index') }}">
                            <i class="bi bi-file-earmark-text"></i>
                            <span>Mon Rapport</span>
                        </a>
                    </li>

                @elseif($role === 'client')
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('catalogue.index')) active @endif" href="{{ route('catalogue.index') }}">
                            <i class="bi bi-shop"></i>
                            <span>Catalogue</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('panier.afficher')) active @endif" href="{{ route('panier.afficher') }}">
                            <i class="bi bi-cart"></i>
                            <span>Panier</span>
                            @php
                                $panierCount = count(session('panier', []));
                            @endphp
                            @if($panierCount > 0)
                                <span class="badge bg-success">{{ $panierCount }}</span>
                            @endif
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('commandes.client')) active @endif" href="{{ route('commandes.client') }}">
                            <i class="bi bi-cart4"></i>
                            <span>Commandes</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('livraisons.client')) active @endif" href="{{ route('livraisons.client') }}">
                            <i class="bi bi-truck"></i>
                            <span>Mes Livraisons</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link @if(request()->routeIs('paiements.index')) active @endif" href="{{ route('paiements.index') }}">
                            <i class="bi bi-credit-card"></i>
                            <span>Paiements</span>
                        </a>
                    </li>
                @endif
            @endauth
        </ul>
    </div>

    <!-- Section utilisateur -->
    <div class="user-section">
        @auth
            <div class="d-flex align-items-center">
                <div class="flex-shrink-0">
                    <i class="bi bi-person-circle fs-3"></i>
                </div>
                <div class="flex-grow-1 ms-3">
                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                    <small>{{ ucfirst(Auth::user()->role) }}</small>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-light w-100 mb-2">
                    <i class="bi bi-gear me-1"></i> Profil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light w-100">
                        <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
                    </button>
                </form>
            </div>
        @else
            <div class="d-grid gap-2">
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Connexion
                </a>
                <a href="{{ route('register') }}" class="btn btn-sm btn-success">
                    <i class="bi bi-person-plus me-1"></i> Inscription
                </a>
            </div>
        @endauth
    </div>
</nav>

<!-- Script pour le toggle mobile -->
<script>
    function toggleNavbar() {
        document.querySelector('.navbar-vertical').classList.toggle('show');
    }
</script>
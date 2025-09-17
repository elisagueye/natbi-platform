<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nat-Bi - Espace Membre</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- Bootstrap (si utilisé) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <!-- Barre de navigation membre -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="{{ route('membre.dashboard') }}">🏠 Tableau de bord</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMembre" aria-controls="navbarMembre" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMembre">
                <ul class="navbar-nav ms-auto">
                    <!-- Cotisations -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('membre.cotisations.index') }}">Cotisations</a>
                    </li>

                    <!-- Projets -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('membre.projets.index') }}">Projets</a>
                    </li>

                    <!-- Rapport -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('membre.rapports.index') }}">Rapport</a>
                    </li>

                    <!-- Activités -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('membre.participations.index') }}">Activités</a>
                    </li>

                    <!-- Notifications -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('membre.notifications.index') }}">Notifications</a>
                    </li>

                    <!-- Produits & Ventes (vendeur uniquement) -->
                    @if($sous_role === 'vendeur')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('membre.produits.index') }}">Produits</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('membre.ventes.index') }}">Ventes</a>
                        </li>
                    @endif

                    <!-- Profil -->
                    <li class="nav-item">
                       <a href="{{ route('membre.profil.edit') }}">Mon profil</a>

                    </li>

                    <!-- Déconnexion -->
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="nav-link btn btn-link text-white">Déconnexion</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main class="container py-4">
        @yield('content')
    </main>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

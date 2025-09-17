<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Nat-Bi Platform') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --natbi-primary: #2a7f3a;
            --natbi-primary-dark: #1e6b2d;
            --natbi-light: #f8f9fa;
        }
        
        body {
            font-family: 'Figtree', sans-serif;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .bg-app {
            position: relative;
            flex: 1;
            background-color: #f8f9fa;
        }
        
        .bg-app::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url("{{ asset('images/background.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            opacity: 0.6;
            z-index: -1;
        }
        
        .app-container {
            display: flex;
            flex: 1;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
            transition: margin-left 0.3s;
            margin-left: 220px;
            display: flex;
            flex-direction: column;
            min-height: calc(100vh - 60px);
        }
        
        .content-wrapper {
            flex: 1;
        }
        
        .content-card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 25px;
            margin-bottom: 20px;
        }
        
        /* Header horizontal */
        .top-header {
            height: 60px;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            padding: 0 20px;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        
        /* Footer fixe */
        .app-footer {
            background-color: rgba(51, 51, 51, 0.9);
            color: white;
            padding: 15px 0;
            backdrop-filter: blur(5px);
            margin-top: auto;
        }
        
        /* Notification bell */
        .notification-bell {
            position: relative;
            margin-right: 15px;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
        }
        
        /* Mobile adaptation */
        @media (max-width: 992px) {
            .main-content {
                margin-left: 0;
            }
            
            .navbar-vertical {
                transform: translateX(-100%);
            }
            
            .navbar-vertical.show {
                transform: translateX(0);
            }
        }

        /* Style pour les liens */
        .nav-icon-link {
            color: #212529;
            transition: color 0.2s;
            display: flex;
            align-items: center;
            padding: 0.5rem;
        }
        
        .nav-icon-link:hover {
            color: var(--natbi-primary);
            text-decoration: none;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="bg-app">
        <!-- Header horizontal -->
        <header class="top-header">
            <button class="navbar-toggler-vertical btn btn-sm me-3 d-lg-none" type="button" onclick="toggleNavbar()">
                <i class="bi bi-list"></i>
            </button>
            
            <!-- Lien Accueil principal -->
            <a href="{{ url('/') }}" class="nav-icon-link me-3 d-none d-md-flex">
                <i class="bi bi-house-door fs-5 me-1"></i>
                <span>Accueil</span>
            </a>
            
            <div class="d-flex align-items-center ms-auto">
                @auth
                    <!-- Notifications -->
                    <div class="notification-bell">
                        <a href="{{ route('notifications.index') }}" class="nav-icon-link">
                            <i class="bi bi-bell fs-5"></i>
                            @php
                                $notificationsNonLues = Auth::user()->unreadNotifications()->count();
                            @endphp
                            @if($notificationsNonLues > 0)
                                <span class="notification-badge badge bg-danger">{{ $notificationsNonLues }}</span>
                            @endif
                        </a>
                    </div>
                    
                    <!-- User menu -->
                    <div class="dropdown">
                        <button class="btn btn-link text-dark dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle fs-5 me-1"></i>
                            {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Déconnexion</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <!-- Guest links - Modifié selon votre demande -->
                    <a href="{{ url('/') }}" class="nav-icon-link me-2 d-md-none">
                        <i class="bi bi-house-door fs-5"></i>
                    </a>
                    
                    <a href="{{ url('/') }}" class="nav-icon-link me-2 d-none d-md-flex">
                        <i class="bi bi-house-door fs-5"></i>
                    </a>
                    
                    <a href="{{ route('panier.afficher') }}" class="nav-icon-link position-relative me-2">
                        <i class="bi bi-cart fs-5"></i>
                        @php
                            $panierCount = count(session('panier', []));
                        @endphp
                        @if($panierCount > 0)
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                {{ $panierCount }}
                            </span>
                        @endif
                    </a>
                    
                    <a href="{{ route('login') }}" class="btn btn-outline-dark me-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Connexion
                    </a>
                    
                    <a href="{{ route('register') }}" class="btn btn-success">
                        <i class="bi bi-person-plus me-1"></i> Inscription
                    </a>
                @endauth
            </div>
        </header>

        <div class="app-container">
            <!-- Navigation verticale -->
            @include('layouts.navigation')
            
            <!-- Contenu principal -->
            <div class="main-content">
                <div class="content-wrapper">
                    <!-- Header conditionnel -->
                    @isset($header)
                        <header class="content-card mb-4">
                            <div class="max-w-7xl mx-auto py-3">
                                {{ $header }}
                            </div>
                        </header>
                    @endisset

                    <!-- Contenu dynamique -->
                    <main class="content-card">
                        <div class="max-w-7xl mx-auto">
                            @yield('content')
                        </div>
                    </main>
                </div>

                <!-- Footer fixe -->
                <footer class="app-footer">
                    <div class="max-w-6xl mx-auto px-4 text-center text-sm">
                        © {{ now()->year }} Nat-Bi. Tous droits réservés.
                    </div>
                </footer>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle navbar mobile
        function toggleNavbar() {
            document.querySelector('.navbar-vertical').classList.toggle('show');
        }
        
        // Fermer le menu en cliquant à l'extérieur
        document.addEventListener('click', function(event) {
            const navbar = document.querySelector('.navbar-vertical');
            const toggleBtn = document.querySelector('.navbar-toggler-vertical');
            
            if (window.innerWidth <= 992 && !navbar.contains(event.target)) {
                if (event.target !== toggleBtn && !toggleBtn.contains(event.target)) {
                    navbar.classList.remove('show');
                }
            }
        });
    </script>
</body>
</html>
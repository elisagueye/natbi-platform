<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Nat-Bi - Coopérative Agricole</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
  <style>
    /* Style pour la flèche de retour en haut */
    .back-to-top {
        position: fixed;
        bottom: 80px;
        right: 25px;
        width: 50px;
        height: 50px;
        background-color: #2a7f3a;
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        z-index: 999;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s;
    }

    .back-to-top.show {
        opacity: 1;
        visibility: visible;
    }

    .back-to-top:hover {
        background-color: #1e6b2d;
        transform: translateY(-3px);
    }

    .natbi-bg-primary {
        background-color: #2a7f3a;
    }
    
    .natbi-card {
        transition: transform 0.3s;
        border-radius: 10px;
    }
    
    .natbi-card:hover {
        transform: translateY(-5px);
    }
    
    .natbi-icon-container {
        width: 70px;
        height: 70px;
        margin: 0 auto 20px;
    }
    
    .natbi-modal .modal-content {
        border-radius: 10px;
        border: none;
    }
    
    .natbi-modal .modal-header {
        background-color: #2a7f3a;
        color: white;
        border-radius: 10px 10px 0 0;
    }
    
    .natbi-modal .btn-close {
        filter: invert(1);
    }
    
    .error-message {
        color: #dc3545;
        font-size: 0.875em;
        margin-top: 0.25rem;
    }
    
    .navbar {
        border-bottom: 1px solid rgba(0,0,0,0.1);
    }
    
    .nav-link {
        font-weight: 500;
        position: relative;
        padding: 0.5rem 1rem;
    }
    
    .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 1rem;
        right: 1rem;
        height: 2px;
        background-color: #2a7f3a;
    }
    
    .btn-success {
        background-color: #2a7f3a;
        border-color: #2a7f3a;
    }
    
    .btn-success:hover {
        background-color: #1e6b2d;
        border-color: #1e6b2d;
    }
    
    /* Styles pour les nouvelles sections */
    .stat-item {
        background-color: rgba(42, 127, 58, 0.05);
        padding: 20px;
        border-radius: 10px;
    }
    
    .testimonial-card {
        border-left: 3px solid #2a7f3a;
    }
    
    .news-img-container {
        height: 200px;
        overflow: hidden;
    }
    
    .news-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }
    
    .natbi-card:hover .news-img {
        transform: scale(1.05);
    }
    
    .partner-img {
        filter: grayscale(100%);
        opacity: 0.7;
        transition: all 0.3s;
    }
    
    .partner-img:hover {
        filter: grayscale(0%);
        opacity: 1;
    }
    
    footer {
        background-color: #2a7f3a;
        color: white;
    }
    
    footer a {
        color: rgba(255,255,255,0.8);
    }
    
    footer a:hover {
        color: white;
        text-decoration: none;
    }

    /* Styles pour le chatbot */
    #natbi-chatbot {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
    }

    .chatbot-toggler {
        width: 60px;
        height: 60px;
        background-color: #2a7f3a;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }

    .chatbot-toggler:hover {
        background-color: #1e6b2d;
        transform: scale(1.05);
    }

    .chatbot-interface {
        width: 350px;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        display: none;
        position: absolute;
        bottom: 70px;
        right: 0;
        background: white;
    }

    .chatbot-header {
        background-color: #2a7f3a;
        color: white;
        padding: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chatbot-messages {
        height: 300px;
        overflow-y: auto;
        padding: 15px;
        background-color: #f8f9fa;
    }

    .message {
        margin-bottom: 15px;
        max-width: 80%;
        padding: 10px 15px;
        border-radius: 18px;
        line-height: 1.4;
        position: relative;
    }

    .bot-message {
        background-color: #e9f5eb;
        border-bottom-left-radius: 5px;
        color: #333;
        float: left;
        clear: both;
    }

    .user-message {
        background-color: #2a7f3a;
        color: white;
        border-bottom-right-radius: 5px;
        float: right;
        clear: both;
    }

    .chatbot-input {
        display: flex;
        padding: 10px;
        background: white;
        border-top: 1px solid #eee;
    }

    .chatbot-input input {
        flex: 1;
        padding: 10px 15px;
        border: 1px solid #ddd;
        border-radius: 30px;
        outline: none;
    }

    .chatbot-input button {
        background: #2a7f3a;
        color: white;
        border: none;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        margin-left: 10px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .chatbot-input button:hover {
        background: #1e6b2d;
    }

    .quick-replies {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .quick-reply {
        background-color: #e9f5eb;
        border: 1px solid #2a7f3a;
        border-radius: 15px;
        padding: 5px 12px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .quick-reply:hover {
        background-color: #2a7f3a;
        color: white;
    }

    /* ================ NOUVEAUX STYLES POUR IMAGES DE FOND ================ */
    .hero-with-bg {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                    url('/images/hero-bg.jpeg') no-repeat center center/cover;
        min-height: 70vh;
        color: white;
    }

    .stats-with-bg {
        background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), 
                    url('/images/stats-bg.jpg') no-repeat center center/cover;
    }

    .testimonials-with-bg {
        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                    url('/images/testimonials-bg.jpg') no-repeat center center/cover;
        color: white;
    }

    .partners-with-bg {
        background: linear-gradient(rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.95)), 
                    url('/images/partners-bg.jpg') no-repeat center center/cover;
    }
    

    .cta-with-bg {
        background: linear-gradient(rgba(42, 127, 58, 0.8), rgba(42, 127, 58, 0.8)), 
                    url('/images/cta-bg.jpg') no-repeat center center/cover;
        color: white;
    }

    @media (max-width: 576px) {
        .chatbot-interface {
            width: 300px;
        }
        
        .hero-with-bg {
            min-height: 50vh;
        }
    }
</style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('images/logo.png') }}" alt="Nat-Bi Logo" height="40">
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
                <span class="navbar-toggler-icon text-dark"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-dark active" href="/">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="/about">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="/catalogue">Catalogue</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="/projets">Projets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="/support/create">Contact</a>
                    </li>
                </ul>
                
                <div class="d-flex align-items-center">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-dark dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>
                                {{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#">Mon profil</a></li>
                                <li><a class="dropdown-item" href="#">Tableau de bord</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <button class="btn btn-outline-dark me-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Connexion
                        </button>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#registerModal">
                            <i class="bi bi-person-plus me-1"></i>Inscription
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Section Hero -->
    <header class="hero-with-bg text-white py-5">
        <div class="container py-4">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h1 class="display-4 fw-bold mb-3">Nat-Bi</h1>
                    <p class="lead mb-4">"Que chacun amène sa contribution"<br>Coopérative agricole biologique au Sénégal</p>
                    <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                        <button class="btn btn-light btn-lg px-4 fw-bold text-success" data-bs-toggle="modal" data-bs-target="#registerModal">
                            S'inscrire
                        </button>
                        <button class="btn btn-outline-light btn-lg px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">
                            Se connecter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Section Statistiques -->
    <section class="container my-5">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="stat-item">
                    <div class="display-4 fw-bold text-success mb-2">50+</div>
                    <p class="mb-0">Membres actifs</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-item">
                    <div class="display-4 fw-bold text-success mb-2">15+</div>
                    <p class="mb-0">Projets réalisés</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-item">
                    <div class="display-4 fw-bold text-success mb-2">200+</div>
                    <p class="mb-0">Clients satisfaits</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Services -->
    <section class="container my-5">
        <h2 class="text-center fw-bold mb-5">Comment Nat-Bi peut vous aider ?</h2>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="natbi-card card h-100 border-0 shadow-sm p-3">
                    <div class="card-body text-center">
                        <div class="natbi-icon-container bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bi bi-people-fill fs-3 text-success"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Pour les membres</h3>
                        <p class="text-muted">
                            Gestion des produits, cotisations et participation aux activités.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="natbi-card card h-100 border-0 shadow-sm p-3">
                    <div class="card-body text-center">
                        <div class="natbi-icon-container bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bi bi-cash-coin fs-3 text-warning"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Pour les investisseurs</h3>
                        <p class="text-muted">
                            Financement de projets agricoles et suivi des investissements.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="natbi-card card h-100 border-0 shadow-sm p-3">
                    <div class="card-body text-center">
                        <div class="natbi-icon-container bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                            <i class="bi bi-cart-fill fs-3 text-info"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Pour les clients</h3>
                        <p class="text-muted">
                            Achat de produits biologiques locaux de qualité.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Section Témoignages -->
    <section class="testimonials-with-bg py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Témoignages</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="natbi-card card h-100 border-0 shadow-sm p-4 testimonial-card">
                        <div class="card-body">
                            <div class="mb-3 text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="mb-4">"Grâce à Nat-Bi, j'ai pu développer mon activité agricole de manière durable et trouver des débouchés stables pour mes produits."</p>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('images/testimonial1.jpg') }}" alt="Photo" class="rounded-circle me-3" width="50" height="50">
                                <div>
                                    <h6 class="mb-0">Mamadou Diop</h6>
                                    <small class="text-muted">Producteur membre</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="natbi-card card h-100 border-0 shadow-sm p-4 testimonial-card">
                        <div class="card-body">
                            <div class="mb-3 text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-half"></i>
                            </div>
                            <p class="mb-4">"Investir dans Nat-Bi a été la meilleure décision. Des rendements intéressants et un impact social positif."</p>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('/images/testimonial2.jpg') }}" alt="Photo" class="rounded-circle me-3" width="50" height="50">
                                <div>
                                    <h6 class="mb-0">Aïssatou Ndiaye</h6>
                                    <small class="text-muted">Investisseur</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="natbi-card card h-100 border-0 shadow-sm p-4 testimonial-card">
                        <div class="card-body">
                            <div class="mb-3 text-warning">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <p class="mb-4">"Des produits frais, bio et locaux. Je recommande Nat-Bi à tous ceux qui veulent manger sainement."</p>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset('images/testimonial3.jpg') }}" alt="Photo" class="rounded-circle me-3" width="50" height="50">
                                <div>
                                    <h6 class="mb-0">Jean Diatta</h6>
                                    <small class="text-muted">Client</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Actualités -->
    <section class="container my-5">
        <h2 class="text-center fw-bold mb-5">Actualités & Événements</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="natbi-card card h-100 border-0 shadow-sm overflow-hidden">
                    <div class="news-img-container">
                        <img src="{{ asset('images/news1.jpg') }}" class="news-img" alt="Actualité">
                    </div>
                    <div class="card-body">
                        <small class="text-muted">15 Juin 2025</small>
                        <h5 class="mt-2">Formation en agriculture biologique</h5>
                        <p>Une journée de formation pour nos membres sur les techniques d'agriculture biologique.</p>
                        <a href="#" class="text-success text-decoration-none">Lire plus <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="natbi-card card h-100 border-0 shadow-sm overflow-hidden">
                    <div class="news-img-container">
                        <img src="{{ asset('images/news2.jpg') }}" class="news-img" alt="Actualité">
                    </div>
                    <div class="card-body">
                        <small class="text-muted">2 Juillet 2025</small>
                        <h5 class="mt-2">Nouveau marché bio à Dakar</h5>
                        <p>Ouverture d'un nouveau point de vente pour nos produits à Mbour3/Thies Plateau.</p>
                        <a href="#" class="text-success text-decoration-none">Lire plus <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="natbi-card card h-100 border-0 shadow-sm overflow-hidden">
                    <div class="news-img-container">
                        <img src="{{ asset('images/news3.jpg') }}" class="news-img" alt="Actualité">
                    </div>
                    <div class="card-body">
                        <small class="text-muted">10 Août 2025</small>
                        <h5 class="mt-2">Récolte record de mangues</h5>
                        <p>Cette année, nos producteurs ont atteint une production record de mangues biologiques.</p>
                        <a href="#" class="text-success text-decoration-none">Lire plus <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="#" class="btn btn-outline-success">Voir toutes les actualités</a>
        </div>
    </section>

    <!-- Section Partenaires -->
    <section class="partners-with-bg bg-light py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-5">Nos Partenaires</h2>
            <div class="row align-items-center justify-content-center g-4">
                <div class="col-6 col-md-3 text-center">
                    <img src="{{ asset('/images/partner1.png') }}" alt="Partenaire" class="img-fluid partner-img" style="max-height: 80px;">
                </div>
                <div class="col-6 col-md-3 text-center">
                    <img src="{{ asset('/images/partner2.png') }}" alt="Partenaire" class="img-fluid partner-img" style="max-height: 80px;">
                </div>
                <div class="col-6 col-md-3 text-center">
                    <img src="{{ asset('/images/partner3.png') }}" alt="Partenaire" class="img-fluid partner-img" style="max-height: 80px;">
                </div>
                <div class="col-6 col-md-3 text-center">
                    <img src="{{ asset('/images/partner4.png') }}" alt="Partenaire" class="img-fluid partner-img" style="max-height: 80px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Section FAQ -->
    <section class="container my-5">
        <div class="row">
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Questions Fréquentes</h2>
                <div class="accordion" id="faqAccordion">
                    <div class="accordion-item border-0 shadow-sm mb-3 rounded">
                        <h3 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                Comment devenir membre de la coopérative ?
                            </button>
                        </h3>
                        <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Pour devenir membre, inscrivez-vous via notre formulaire en ligne et choisissez le rôle "Membre". Vous devrez fournir quelques justificatifs et payer la cotisation annuelle.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 shadow-sm mb-3 rounded">
                        <h3 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                Quels sont les avantages pour les investisseurs ?
                            </button>
                        </h3>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Les investisseurs bénéficient d'un retour sur investissement compétitif, de rapports trimestriels détaillés et de la satisfaction de soutenir l'agriculture locale et durable.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0 shadow-sm rounded">
                        <h3 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                Où puis-je acheter vos produits ?
                            </button>
                        </h3>
                        <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Nos produits sont disponibles dans nos points de vente à Dakar et Thiès, ainsi que sur notre plateforme en ligne avec livraison à domicile.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0">
                <div class="natbi-card card h-100 border-0 shadow-sm overflow-hidden">
                    <img src="{{ asset('images/faq.jpg') }}" class="card-img-top" alt="FAQ Image" style="height: 300px; object-fit: cover;">
                    <div class="card-body text-center">
                        <h4 class="card-title">Vous avez d'autres questions ?</h4>
                        <p class="card-text">Notre équipe est à votre disposition pour toute information complémentaire.</p>
                        <a href="/contact" class="btn btn-success">Nous contacter</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section CTA -->
    <section class="bg-dark text-white py-5">
        <div class="container text-center py-4">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-4">Prêt à nous rejoindre ?</h2>
                    <p class="lead mb-4">Découvrez comment Nat-Bi peut vous aider dans votre activité agricole ou vos achats responsables.</p>
                    <button class="btn btn-light btn-lg px-5 fw-bold" data-bs-toggle="modal" data-bs-target="#registerModal">
                        Commencer maintenant
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <img src="{{ asset('images/logo.png') }}" alt="Nat-Bi Logo" height="40">
                    <p class="mt-2 mb-0">Coopérative agricole biologique au Sénégal</p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5>Liens utiles</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Mentions légales</a></li>
                        <li><a href="#">CGU</a></li>
                        <li><a href="#">Politique de confidentialité</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <p class="mb-1"><i class="bi bi-geo-alt-fill me-2"></i> Thies,quartier Mbour 3,
Rocade de contournement de Thiès </p>
                    <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i> +221 33 951 42 06</p>
                    <p class="mb-0"><i class="bi bi-envelope-fill me-2"></i> agrecol@agrecolafrique.org</p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <small>© 2025 Nat-Bi. Tous droits réservés.</small>
            </div>
        </div>
    </footer>

    <!-- Modal de connexion -->
    <div class="modal fade natbi-modal" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Connexion à votre compte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('login') }}" id="loginForm">
                        @csrf
                        <div class="mb-3">
                            <label for="loginEmail" class="form-label">Adresse Email</label>
                            <input type="email" class="form-control" id="loginEmail" name="email" required>
                            <div class="error-message" id="emailError"></div>
                        </div>
                        <div class="mb-3">
                            <label for="loginPassword" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="loginPassword" name="password" required>
                            <div class="error-message" id="passwordError"></div>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                            <label class="form-check-label" for="rememberMe">Se souvenir de moi</label>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">Se connecter</button>
                        </div>
                    </form>
                </div>
                <div class="modal-footer justify-content-center">
                    <p class="mb-0">Pas encore membre ? <a href="#" class="text-white" onclick="switchToRegister()">S'inscrire</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal d'inscription -->
    <div class="modal fade natbi-modal" id="registerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Créer un compte</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" id="registerForm">
                    @csrf
                    <div class="modal-body">
                        <!-- Nom complet -->
                        <div class="mb-3">
                            <label for="registerName" class="form-label">Nom complet <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="registerName" name="name" required>
                            <div class="error-message" id="nameError"></div>
                        </div>
                        
                        <!-- Email -->
                        <div class="mb-3">
                            <label for="registerEmail" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="registerEmail" name="email" required>
                            <div class="error-message" id="emailRegisterError"></div>
                        </div>
                        
                        <!-- Rôle -->
                        <div class="mb-3">
                            <label for="registerRole" class="form-label">Rôle <span class="text-danger">*</span></label>
                            <select class="form-select" id="registerRole" name="role" required>
                                <option value="">-- Choisir un rôle --</option>
                                <option value="client">Client</option>
                                <option value="membre">Membre</option>
                                <option value="investisseur">Investisseur</option>
                            </select>
                            <div class="error-message" id="roleError"></div>
                        </div>
                        
                        <!-- Sous-rôle (conditionnel) -->
                        <div class="mb-3" id="sousRoleField" style="display: none;">
                            <label for="registerSousRole" class="form-label">Fonction <span class="text-danger">*</span></label>
                            <select class="form-select" id="registerSousRole" name="sous_role">
                                <option value="">-- Sélectionner --</option>
                                <option value="producteur">Producteur</option>
                                <option value="transformateur">Transformateur</option>
                                <option value="vendeur">Vendeur</option>
                                <option value="fournisseur">Fournisseur d'intrants</option>
                            </select>
                            <div class="error-message" id="sousRoleError"></div>
                        </div>
                        
                        <!-- Justificatif (conditionnel) -->
                        <div class="mb-3" id="justificatifField" style="display: none;">
                            <label for="registerJustificatif" class="form-label">Justificatif <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" id="registerJustificatif" name="justificatif" accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text">Fichiers acceptés : PDF, JPG, PNG (max 2MB)</div>
                            <div class="error-message" id="justificatifError"></div>
                        </div>
                        
                        <!-- Mot de passe -->
                        <div class="mb-3">
                            <label for="registerPassword" class="form-label">Mot de passe <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="registerPassword" name="password" required>
                            <div class="error-message" id="passwordRegisterError"></div>
                        </div>
                        
                        <!-- Confirmation mot de passe -->
                        <div class="mb-3">
                            <label for="registerPasswordConfirmation" class="form-label">Confirmation <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="registerPasswordConfirmation" name="password_confirmation" required>
                            <div class="error-message" id="passwordConfirmationError"></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                        <button type="submit" class="btn btn-success">S'inscrire</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Chatbot Container -->
    <div id="natbi-chatbot">
        <div class="chatbot-toggler">
            <i class="bi bi-chat-dots-fill text-white fs-4"></i>
        </div>
        <div class="chatbot-interface card shadow">
            <div class="chatbot-header">
                <h6 class="mb-0">Assistant Nat-Bi</h6>
                <button class="btn btn-sm btn-light close-chatbot">
                    <i class="bi bi-x"></i>
                </button>
            </div>
            <div class="chatbot-messages">
                <!-- Messages will appear here -->
            </div>
            <div class="chatbot-input">
                <input type="text" placeholder="Posez votre question..." class="chatbot-input-field">
                <button class="chatbot-send-btn">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </div>
    </div>
    <!-- Bouton de retour en haut -->
<div class="back-to-top">
    <i class="bi bi-arrow-up"></i>
</div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // Fonction pour afficher/masquer les champs conditionnels
    function toggleRoleFields() {
        const role = document.getElementById('registerRole').value;
        const sousRoleField = document.getElementById('sousRoleField');
        const justificatifField = document.getElementById('justificatifField');
        
        // Réinitialiser les messages d'erreur
        document.getElementById('sousRoleError').textContent = '';
        document.getElementById('justificatifError').textContent = '';
        
        // Afficher/masquer les champs selon le rôle
        sousRoleField.style.display = role === 'membre' ? 'block' : 'none';
        justificatifField.style.display = (role === 'membre' || role === 'investisseur') ? 'block' : 'none';
        
        // Gérer le required
        document.getElementById('registerSousRole').required = role === 'membre';
        document.getElementById('registerJustificatif').required = (role === 'membre' || role === 'investisseur');
    }

    // Initialiser au chargement de la page
    document.addEventListener('DOMContentLoaded', function() {
        // Écouter les changements sur le select de rôle
        document.getElementById('registerRole').addEventListener('change', toggleRoleFields);
        
        // Appel initial pour configurer l'état par défaut
        toggleRoleFields();
    });

    // Gestion de la soumission du formulaire d'inscription
    document.getElementById('registerForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        
        // Désactiver le bouton pendant le traitement
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Traitement...';
        
        // Réinitialiser les messages d'erreur
        document.querySelectorAll('.error-message').forEach(el => el.textContent = '');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok) {
                // Redirection après succès
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } else if (response.status === 422) {
                // Gestion des erreurs de validation
                for (const [field, errors] of Object.entries(data.errors)) {
                    const errorElement = document.getElementById(`${field}Error`);
                    if (errorElement) {
                        errorElement.textContent = errors[0];
                    }
                }
            } else {
                alert(data.message || 'Une erreur est survenue');
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Une erreur réseau est survenue');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'S\'inscrire';
        }
    });

    // Gestion de la soumission du formulaire de connexion
    document.getElementById('loginForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        
        // Désactiver le bouton pendant le traitement
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Connexion...';
        
        // Réinitialiser les messages d'erreur
        document.getElementById('emailError').textContent = '';
        document.getElementById('passwordError').textContent = '';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok) {
                // Redirection après succès
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } else if (response.status === 422) {
                // Gestion des erreurs de validation
                for (const [field, errors] of Object.entries(data.errors)) {
                    const errorElement = document.getElementById(`${field}Error`);
                    if (errorElement) {
                        errorElement.textContent = errors[0];
                    }
                }
            } else {
                alert(data.message || 'Identifiants incorrects');
            }
        } catch (error) {
            console.error('Erreur:', error);
            alert('Une erreur réseau est survenue');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Se connecter';
        }
    });

    // Fonctions pour basculer entre les modals
    function switchToRegister() {
        const loginModal = bootstrap.Modal.getInstance(document.getElementById('loginModal'));
        loginModal.hide();
        const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
        registerModal.show();
    }
    
    function switchToLogin() {
        const registerModal = bootstrap.Modal.getInstance(document.getElementById('registerModal'));
        registerModal.hide();
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    }

    // Chatbot Implementation
    $(document).ready(function() {
        const chatbot = {
            init: function() {
                this.cacheElements();
                this.bindEvents();
                this.showWelcomeMessage();
            },
            
            cacheElements: function() {
                this.$toggler = $('.chatbot-toggler');
                this.$interface = $('.chatbot-interface');
                this.$messagesContainer = $('.chatbot-messages');
                this.$inputField = $('.chatbot-input-field');
                this.$sendBtn = $('.chatbot-send-btn');
                this.$closeBtn = $('.close-chatbot');
            },
            
            bindEvents: function() {
                this.$toggler.on('click', this.toggleInterface.bind(this));
                this.$sendBtn.on('click', this.sendMessage.bind(this));
                this.$inputField.on('keypress', (e) => {
                    if (e.which === 13) this.sendMessage();
                });
                this.$closeBtn.on('click', this.toggleInterface.bind(this));
            },
            
            toggleInterface: function() {
                this.$interface.toggle();
            },
            
            showWelcomeMessage: function() {
                const welcomeMessage = "Bonjour ! Je suis l'assistant Nat-Bi. Comment puis-je vous aider aujourd'hui ?";
                const quickReplies = [
                    "Devenir membre",
                    "Nos produits",
                    "Points de vente",
                    "Contact humain"
                ];
                
                this.addMessage(welcomeMessage, false);
                
                // Show quick replies after a short delay
                setTimeout(() => {
                    this.showQuickReplies(quickReplies);
                }, 500);
            },
            
            showQuickReplies: function(replies) {
                let html = '<div class="quick-replies mt-2">';
                replies.forEach(reply => {
                    html += `<div class="quick-reply" data-message="${reply}">${reply}</div>`;
                });
                html += '</div>';
                
                this.$messagesContainer.append(html);
                
                // Bind click event to quick replies
                $('.quick-reply').on('click', (e) => {
                    const message = $(e.target).data('message');
                    this.addMessage(message, true);
                    this.$messagesContainer.find('.quick-replies').remove();
                    this.processMessage(message);
                });
            },
            
            addMessage: function(text, isUser) {
                const messageClass = isUser ? 'user-message' : 'bot-message';
                const messageHtml = `<div class="message ${messageClass}">${text}</div>`;
                
                this.$messagesContainer.append(messageHtml);
                this.$messagesContainer.scrollTop(this.$messagesContainer[0].scrollHeight);
            },
            
            sendMessage: function() {
                const message = this.$inputField.val().trim();
                if (message) {
                    this.addMessage(message, true);
                    this.$inputField.val('');
                    this.processMessage(message);
                }
            },
            
            processMessage: function(message) {
                // Simulate typing indicator
                this.addMessage('<i class="bi bi-three-dots"></i>', false);
                
                // Process after a short delay
                setTimeout(() => {
                    this.$messagesContainer.find('.message').last().remove(); // Remove typing indicator
                    this.getBotResponse(message.toLowerCase());
                }, 1000);
            },
            
            getBotResponse: function(message) {
                let response = "";
                let showQuickReplies = true;
                
                if (message.includes('bonjour') || message.includes('salut') || message.includes('hello')) {
                    response = "Bonjour ! Comment puis-je vous aider aujourd'hui ?";
                } 
                else if (message.includes('membre') || message.includes('adhésion') || message.includes('adhérer')) {
                    response = "Pour devenir membre de Nat-Bi :<br><br>" +
                               "1. Remplissez notre <a href='#' onclick='showRegisterModal()'>formulaire d'inscription en ligne</a><br>" +
                               "2. Fournissez les documents justificatifs requis<br>" +
                               "3. Payez la cotisation annuelle<br><br>" +
                               "Nos conseillers sont disponibles pour vous guider dans le processus.";
                    showQuickReplies = false;
                }
                else if (message.includes('produit') || message.includes('achat') || message.includes('acheter')) {
                    response = "Nous proposons une large gamme de produits biologiques :<br><br>" +
                               "- Fruits et légumes frais<br>" +
                               "- Produits transformés (jus, confitures...)<br>" +
                               "- Céréales et légumineuses<br><br>" +
                               "Consultez notre <a href='/catalogue'>catalogue en ligne</a> ou visitez nos points de vente à Dakar et Thiès.";
                }
                else if (message.includes('vente') || message.includes('point') || message.includes('magasin')) {
                    response = "Nos points de vente :<br><br>" +
                               "<strong>Dakar</strong>:<br>" +
                               "- Marché Bio des Almadies<br>" +
                               "- Boutique Naturelle, Sacré Coeur<br><br>" +
                               "<strong>Thiès</strong>:<br>" +
                               "- Magasin principal, Mbour 3<br>" +
                               "- Marché central de Thiès";
                }
                else if (message.includes('contact') || message.includes('appeler') || message.includes('email')) {
                    response = "Vous pouvez nous contacter :<br><br>" +
                               "- Par téléphone : +221 33 951 42 06<br>" +
                               "- Par email : contact@natbi.sn<br>" +
                               "- En personne dans nos locaux à Thiès<br><br>" +
                               "Horaires : Lundi-Vendredi, 8h-17h";
                }
                else {
                    response = "Je n'ai pas bien compris votre demande. Voici ce que je peux vous renseigner :<br>" +
                               "- Devenir membre<br>" +
                               "- Nos produits<br>" +
                               "- Points de vente<br>" +
                               "- Contact";
                }
                
                this.addMessage(response, false);
                
                if (showQuickReplies) {
                    setTimeout(() => {
                        this.showQuickReplies([
                            "Devenir membre",
                            "Nos produits",
                            "Points de vente",
                            "Contact humain"
                        ]);
                    }, 500);
                }
            }
        };
        
        chatbot.init();
    });

    function showRegisterModal() {
        const registerModal = new bootstrap.Modal(document.getElementById('registerModal'));
        registerModal.show();
    }

     // Back to top button
const backToTopButton = document.querySelector('.back-to-top');

window.addEventListener('scroll', () => {
    if (window.pageYOffset > 300) {
        backToTopButton.classList.add('show');
    } else {
        backToTopButton.classList.remove('show');
    }
});

backToTopButton.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});


    </script>
</body>
</html>
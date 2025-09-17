<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>À propos - Label Nat-Bi</title>
    <!-- Liens Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icônes Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --natbi-primary: #2a7f3a;
            --natbi-secondary: #1e6b2d;
            --natbi-light: #f8f9fa;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .natbi-bg-primary {
            background-color: var(--natbi-primary) !important;
        }
        
        .text-success {
            color: var(--natbi-primary) !important;
        }
        
        .btn-success {
            background-color: var(--natbi-primary);
            border-color: var(--natbi-primary);
        }
        
        .btn-success:hover {
            background-color: var(--natbi-secondary);
            border-color: var(--natbi-secondary);
        }
        
        .card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            font-weight: 600;
        }
        
        .bg-light-custom {
            background-color: rgba(42, 127, 58, 0.05);
        }
        
        .border-success-custom {
            border-color: rgba(42, 127, 58, 0.3) !important;
        }
        
        .list-group-item {
            border-left: none;
            border-right: none;
        }
        
        .img-thumbnail-custom {
            border: 1px solid rgba(42, 127, 58, 0.3);
            border-radius: 8px;
        }
        
        .alert-custom {
            background-color: rgba(42, 127, 58, 0.1);
            border-color: rgba(42, 127, 58, 0.3);
            color: #2a7f3a;
        }
        
        blockquote {
            border-left: 4px solid var(--natbi-primary);
            padding-left: 1rem;
            font-style: italic;
        }
        
        @media (max-width: 768px) {
            .display-4 {
                font-size: 2.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation (identique à votre site principal) -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('images/logo.png') }}" alt="Nat-Bi Logo" height="40">
            </a>
            <!-- Votre menu de navigation ici -->
        </div>
    </nav>

    <!-- Contenu À propos -->
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card mb-4">
                    <div class="card-header natbi-bg-primary text-white py-3">
                        <h1 class="h3 mb-0"><i class="bi bi-info-circle me-2"></i>À propos du Label Nat-Bi</h1>
                    </div>
                    <div class="card-body">
                        <!-- Mission -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <div class="h-100 p-4 border border-success-custom rounded-3 bg-light-custom">
                                    <h3 class="text-success"><i class="bi bi-bullseye me-2"></i>Notre Mission</h3>
                                    <div class="mt-3">
                                        <div class="d-flex mb-3">
                                            <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                            <div>
                                                <h5 class="text-success">Participation des consommateurs</h5>
                                                <p>Impliquer directement les consommateurs dans les processus de certification et de contrôle qualité.</p>
                                            </div>
                                        </div>
                                        <div class="d-flex mb-3">
                                            <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                            <div>
                                                <h5 class="text-success">Traçabilité totale</h5>
                                                <p>Transparence complète sur l'origine et le parcours des produits.</p>
                                            </div>
                                        </div>
                                        <div class="d-flex mb-3">
                                            <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                            <div>
                                                <h5 class="text-success">Développement du secteur bio</h5>
                                                <p>Structurer la commercialisation des produits biologiques au Sénégal.</p>
                                            </div>
                                        </div>
                                        <div class="d-flex">
                                            <i class="bi bi-check-circle-fill text-success me-3 mt-1"></i>
                                            <div>
                                                <h5 class="text-success">Anticipation réglementaire</h5>
                                                <p>Devancer l'évolution de la législation sénégalaise sur le bio.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Objectifs -->
                            <div class="col-md-6">
                                <div class="h-100 p-4 border border-success-custom rounded-3 bg-light-custom">
                                    <h3 class="text-success"><i class="bi bi-trophy me-2"></i>Objectifs & Moyens</h3>
                                    <div class="mt-3">
                                        <p>Pour atteindre ses objectifs, Nat-Bi dispose de :</p>
                                        <ul class="list-unstyled">
                                            <li class="mb-2"><i class="bi bi-file-text text-success me-2"></i><strong>Cahier de charges</strong> strict conforme aux normes FENAB</li>
                                            <li class="mb-2"><i class="bi bi-tags text-success me-2"></i><strong>Étiquetage clair</strong> sur l'état organique</li>
                                            <li class="mb-2"><i class="bi bi-shield-check text-success me-2"></i><strong>Système de contrôle</strong> rigoureux</li>
                                        </ul>
                                        <div class="alert alert-custom mt-3">
                                            <i class="bi bi-lightbulb me-2"></i>Tous les produits satisfont aux normes FENAB.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Zones et Certification -->
                        <div class="row mb-4">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <div class="h-100 p-4 border border-success-custom rounded-3 bg-light-custom">
                                    <h3 class="text-success"><i class="bi bi-geo-alt me-2"></i>Zones d'Intervention</h3>
                                    <div class="mt-3">
                                        <div class="row">
                                            <div class="col-6">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item bg-transparent"><i class="bi bi-geo-fill text-success me-2"></i>Thiès</li>
                                                    <li class="list-group-item bg-transparent"><i class="bi bi-geo-fill text-success me-2"></i>Mbour</li>
                                                </ul>
                                            </div>
                                            <div class="col-6">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item bg-transparent"><i class="bi bi-geo-fill text-success me-2"></i>Kaffrine</li>
                                                    <li class="list-group-item bg-transparent"><i class="bi bi-geo-fill text-success me-2"></i>Kaolack</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="mt-3 text-center">
                                            <img src="{{ asset('images/senegal-map.png') }}" alt="Zones d'intervention" class="img-fluid img-thumbnail-custom" style="max-height: 200px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="h-100 p-4 border border-success-custom rounded-3 bg-light-custom">
                                    <h3 class="text-success"><i class="bi bi-award me-2"></i>Certification</h3>
                                    <div class="mt-3">
                                        <p>Nat-Bi reconnaît des organismes de certification :</p>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item bg-transparent"><i class="bi bi-check-circle text-success me-2"></i>Organismes sénégalais et internationaux</li>
                                            <li class="list-group-item bg-transparent"><i class="bi bi-check-circle text-success me-2"></i>Attribution du label selon annexe technique</li>
                                            <li class="list-group-item bg-transparent"><i class="bi bi-check-circle text-success me-2"></i>Pouvoir de sanction des contrevenants</li>
                                        </ul>
                                        <div class="alert alert-info mt-3">
                                            <i class="bi bi-info-circle me-2"></i>Les organismes certificateurs assurent la crédibilité du label.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cibles et Vision -->
                        <div class="row">
                            <div class="col-md-6 mb-4 mb-md-0">
                                <div class="h-100 p-4 border border-success-custom rounded-3 bg-light-custom">
                                    <h3 class="text-success"><i class="bi bi-people-fill me-2"></i>Nos Cibles</h3>
                                    <div class="mt-3">
                                        <div class="row">
                                            <div class="col-6">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item bg-transparent"><i class="bi bi-person-badge text-success me-2"></i>Producteurs</li>
                                                    <li class="list-group-item bg-transparent"><i class="bi bi-gear text-success me-2"></i>Transformateurs</li>
                                                    <li class="list-group-item bg-transparent"><i class="bi bi-shop text-success me-2"></i>Commerçants</li>
                                                </ul>
                                            </div>
                                            <div class="col-6">
                                                <ul class="list-group list-group-flush">
                                                    <li class="list-group-item bg-transparent"><i class="bi bi-cart-check text-success me-2"></i>Consommateurs</li>
                                                    <li class="list-group-item bg-transparent"><i class="bi bi-building text-success me-2"></i>AGRECOL Afrique</li>
                                                    <li class="list-group-item bg-transparent"><i class="bi bi-building text-success me-2"></i>Agribio Service</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="h-100 p-4 border border-success-custom rounded-3 bg-light-custom">
                                    <h3 class="text-success"><i class="bi bi-eye-fill me-2"></i>Notre Vision</h3>
                                    <div class="mt-3">
                                        <blockquote class="blockquote">
                                            <p>"Établir un climat de confiance entre tous les acteurs de la chaîne de valeur biologique, en promouvant la durabilité selon les principes de l'IFOAM."</p>
                                            <footer class="blockquote-footer">Charte Nat-Bi</footer>
                                        </blockquote>
                                        <div class="text-center mt-3">
                                            <img src="{{ asset('images/ifoam-logo.png') }}" alt="IFOAM" style="height: 50px;">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pied de page -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <img src="{{ asset('images/logo.png') }}" alt="Nat-Bi Logo" height="40" class="mb-3">
            <p class="mb-0">Coopérative Agricole Biologique - Sénégal</p>
        </div>
    </footer>

    <!-- Scripts Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
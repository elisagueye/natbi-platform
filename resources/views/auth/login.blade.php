<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Nat-Bi</title>
    <!-- Liens Bootstrap obligatoires -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --natbi-primary: #2a7f3a;
        }
        
        body {
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            min-height: 100vh;
        }
        
        .natbi-modal {
            max-width: 500px;
            margin: 0 auto;
            width: 100%;
        }
        
        .natbi-modal .modal-content {
            border-radius: 10px;
            border: none;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        .natbi-modal .modal-header {
            background-color: var(--natbi-primary);
            color: white;
            border-radius: 10px 10px 0 0;
            padding: 1.5rem;
        }
        
        .natbi-modal .modal-body {
            padding: 2rem;
        }
        
        .natbi-modal .modal-footer {
            background-color: #f8f9fa;
            border-top: none;
            padding: 1.5rem;
            justify-content: center;
        }
        
        .btn-success {
            background-color: var(--natbi-primary);
            border-color: var(--natbi-primary);
            padding: 0.5rem 1rem;
        }
        
        .btn-success:hover {
            background-color: #1e6b2d;
            border-color: #1e6b2d;
        }
        
        .error-message {
            color: #dc3545;
            font-size: 0.875em;
            margin-top: 0.25rem;
        }
        
        .form-control {
            padding: 0.5rem 0.75rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 natbi-modal">
                <div class="modal-content">
                    <!-- En-tête identique au modal -->
                    <div class="modal-header">
                        <h5 class="modal-title">Connexion à votre compte</h5>
                    </div>
                    
                    <!-- Corps du formulaire -->
                    <div class="modal-body">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <!-- Champ Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Adresse Email</label>
                                <input id="email" type="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" 
                                       required autocomplete="email" autofocus
                                       placeholder="votre@email.com">
                                @error('email')
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Champ Mot de passe -->
                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input id="password" type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       name="password" required 
                                       autocomplete="current-password"
                                       placeholder="••••••••">
                                @error('password')
                                    <div class="error-message">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Case à cocher -->
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">Se souvenir de moi</label>
                            </div>

                            <!-- Bouton de connexion -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Pied de page -->
                    <div class="modal-footer">
                        <p class="mb-0">Pas encore membre ? 
                            <a href="{{ route('register') }}" class="text-success fw-bold">S'inscrire</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
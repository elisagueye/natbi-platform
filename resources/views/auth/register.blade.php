<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Nat-Bi</title>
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
            max-width: 600px;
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
        
        .form-control:focus, .form-select:focus {
            border-color: var(--natbi-primary);
            box-shadow: 0 0 0 0.25rem rgba(42, 127, 58, 0.25);
        }
        
        .form-text {
            font-size: 0.8rem;
            color: #6c757d;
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
                        <h5 class="modal-title">Créer un compte</h5>
                    </div>
                    
                    <!-- Corps du formulaire -->
                    <div class="modal-body">
                        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" id="registerForm">
                            @csrf

                            <div class="row g-3">
                                <!-- Nom complet -->
                                <div class="col-12">
                                    <label for="name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Email -->
                                <div class="col-12">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Rôle -->
                                <div class="col-12">
                                    <label for="role" class="form-label">Rôle <span class="text-danger">*</span></label>
                                    <select class="form-select @error('role') is-invalid @enderror" 
                                            id="role" name="role" required>
                                        <option value="">-- Choisir un rôle --</option>
                                        <option value="client" {{ old('role') == 'client' ? 'selected' : '' }}>Client</option>
                                        <option value="membre" {{ old('role') == 'membre' ? 'selected' : '' }}>Membre</option>
                                        <option value="investisseur" {{ old('role') == 'investisseur' ? 'selected' : '' }}>Investisseur</option>
                                    </select>
                                    @error('role')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Sous-rôle (conditionnel) -->
                                <div class="col-12" id="sousRoleField" style="display: none;">
                                    <label for="sous_role" class="form-label">Fonction <span class="text-danger">*</span></label>
                                    <select class="form-select @error('sous_role') is-invalid @enderror" 
                                            id="sous_role" name="sous_role">
                                        <option value="">-- Sélectionner --</option>
                                        <option value="producteur" {{ old('sous_role') == 'producteur' ? 'selected' : '' }}>Producteur</option>
                                        <option value="transformateur" {{ old('sous_role') == 'transformateur' ? 'selected' : '' }}>Transformateur</option>
                                        <option value="vendeur" {{ old('sous_role') == 'vendeur' ? 'selected' : '' }}>Vendeur</option>
                                        <option value="fournisseur" {{ old('sous_role') == 'fournisseur' ? 'selected' : '' }}>Fournisseur d'intrants</option>
                                    </select>
                                    @error('sous_role')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Justificatif (conditionnel) -->
                                <div class="col-12" id="justificatifField" style="display: none;">
                                    <label for="justificatif" class="form-label">Justificatif <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control @error('justificatif') is-invalid @enderror" 
                                           id="justificatif" name="justificatif" accept=".pdf,.jpg,.jpeg,.png">
                                    <div class="form-text">Fichiers acceptés : PDF, JPG, PNG (max 2MB)</div>
                                    @error('justificatif')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Mot de passe -->
                                <div class="col-md-6">
                                    <label for="password" class="form-label">Mot de passe <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                           id="password" name="password" required>
                                    @error('password')
                                        <div class="error-message">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <!-- Confirmation mot de passe -->
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">Confirmation <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" 
                                           id="password_confirmation" name="password_confirmation" required>
                                </div>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-person-plus me-2"></i>S'inscrire
                                </button>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Pied de page -->
                    <div class="modal-footer">
                        <p class="mb-0">Déjà membre ? 
                            <a href="{{ route('login') }}" class="text-success fw-bold">Se connecter</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const roleSelect = document.getElementById('role');
            const sousRoleField = document.getElementById('sousRoleField');
            const justificatifField = document.getElementById('justificatifField');
            
            function toggleRoleFields() {
                const role = roleSelect.value;
                
                // Affichage des champs conditionnels
                sousRoleField.style.display = role === 'membre' ? 'block' : 'none';
                justificatifField.style.display = (role === 'membre' || role === 'investisseur') ? 'block' : 'none';
                
                // Gestion des champs requis
                document.getElementById('sous_role').required = role === 'membre';
                document.getElementById('justificatif').required = (role === 'membre' || role === 'investisseur');
            }

            // Écouteur pour le changement de rôle
            roleSelect.addEventListener('change', toggleRoleFields);
            
            // Initialisation au chargement
            toggleRoleFields();

            // Gestion de la soumission du formulaire
            document.getElementById('registerForm').addEventListener('submit', function(e) {
                const role = document.getElementById('role').value;
                let isValid = true;

                // Validation des champs conditionnels
                if(role === 'membre' && !document.getElementById('sous_role').value) {
                    document.querySelector('#sous_role + .error-message').textContent = 'Veuillez sélectionner une fonction';
                    isValid = false;
                }

                if((role === 'membre' || role === 'investisseur') && !document.getElementById('justificatif').files.length) {
                    document.querySelector('#justificatif + .error-message').textContent = 'Veuillez fournir un justificatif';
                    isValid = false;
                }

                if(!isValid) {
                    e.preventDefault();
                }
            });
        });
    </script>
</body>
</html>
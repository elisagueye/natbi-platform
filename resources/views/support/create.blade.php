@extends('layouts.app')

@section('title', 'Contactez le support Nat-Bi')

@section('content')
<!-- CSS supplémentaire pour le support -->
<style>
    .support-container {
        max-width: 800px;
        margin: 0 auto;
    }
    .support-header {
        background: linear-gradient(135deg, #2a7f3a 0%, #1e6b2d 100%);
        border-radius: 10px 10px 0 0;
    }
    .support-icon {
        width: 50px;
        height: 50px;
        background-color: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .file-upload-area {
        border: 2px dashed #dee2e6;
        transition: all 0.3s;
    }
    .file-upload-area:hover {
        border-color: #2a7f3a;
        background-color: rgba(42, 127, 58, 0.05);
    }
    .file-preview {
        max-width: 100px;
        max-height: 100px;
        margin-right: 10px;
        border-radius: 5px;
    }
    .priority-badge {
        font-size: 0.75rem;
        padding: 3px 8px;
        border-radius: 10px;
    }
    .chat-icon {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 60px;
        height: 60px;
        background-color: #2a7f3a;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(42, 127, 58, 0.3);
        z-index: 1000;
        cursor: pointer;
        transition: all 0.3s;
    }
    .chat-icon:hover {
        transform: scale(1.1);
        background-color: #1e6b2d;
    }
</style>

<div class="container py-5 support-container">
    <div class="card shadow-lg border-0 overflow-hidden">
        <!-- En-tête amélioré -->
        <div class="support-header text-white p-4">
            <div class="d-flex align-items-center">
                <div class="support-icon me-3">
                    <i class="bi bi-headset fs-4 text-white"></i>
                </div>
                <div>
                    <h1 class="h4 mb-1">Support Nat-Bi</h1>
                    <p class="small mb-0 opacity-75">
                        <i class="bi bi-clock-history me-1"></i> Réponse garantie sous 24h
                        <span class="mx-2">•</span>
                        <i class="bi bi-shield-check me-1"></i> Sécurisé et confidentiel
                    </p>
                </div>
            </div>
        </div>

        <div class="card-body p-4 p-md-5">
            @if(session('success'))
            <div class="alert alert-success d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                <div>
                    <h5 class="mb-1">Message envoyé avec succès !</h5>
                    <p class="mb-0 small">Notre équipe vous répondra bientôt. Numéro de suivi: #{{ session('ticket_id') }}</p>
                </div>
            </div>
            @endif

            <!-- Onglets -->
            <ul class="nav nav-tabs mb-4" id="supportTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="form-tab" data-bs-toggle="tab" data-bs-target="#form-tab-pane" type="button">
                        <i class="bi bi-envelope me-2"></i>Formulaire
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="faq-tab" data-bs-toggle="tab" data-bs-target="#faq-tab-pane" type="button">
                        <i class="bi bi-question-circle me-2"></i>FAQ
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="supportTabsContent">
                <!-- Formulaire de contact -->
                <div class="tab-pane fade show active" id="form-tab-pane" role="tabpanel">
                    <form method="POST" action="{{ route('support.store') }}" enctype="multipart/form-data" id="supportForm">
                        @csrf

                        <div class="row">
                            <!-- Sujet et Priorité -->
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Sujet *</label>
                                <select class="form-select @error('subject') is-invalid @enderror" name="subject" required>
                                    <option value="" disabled selected>Choisissez un sujet</option>
                                    <option value="Problème technique">Problème technique</option>
                                    <option value="Question sur une commande">Question sur une commande</option>
                                    <option value="Facturation">Facturation</option>
                                    <option value="Partenariat">Partenariat</option>
                                    <option value="Autre">Autre</option>
                                </select>
                                @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold">Priorité</label>
                                <select class="form-select" name="priority">
                                    <option value="normal" selected>Normale</option>
                                    <option value="high">Élevée</option>
                                    <option value="urgent">Urgente</option>
                                </select>
                                <small class="text-muted">Choisissez "Urgente" seulement pour les problèmes critiques</small>
                            </div>
                        </div>

                        <!-- Message détaillé -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Description détaillée *</label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      name="message" 
                                      rows="6"
                                      required
                                      placeholder="Décrivez votre demande en détail...">{{ old('message') }}</textarea>
                            @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-lightbulb"></i> Plus votre description est précise, plus nous pourrons vous aider rapidement.
                            </div>
                        </div>

                        <!-- Pièces jointes améliorées -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pièces jointes</label>
                            <div class="file-upload-area p-4 text-center rounded-2 mb-2" id="fileDropArea">
                                <input type="file" class="d-none" id="fileInput" name="attachments[]" multiple>
                                <label for="fileInput" class="btn btn-outline-success mb-2">
                                    <i class="bi bi-cloud-arrow-up me-2"></i>Sélectionner des fichiers
                                </label>
                                <p class="small text-muted mb-1">ou glissez-déposez vos fichiers ici</p>
                                <p class="small text-muted">
                                    Formats: JPG, PNG, PDF, DOC (max 5MB par fichier)
                                </p>
                            </div>
                            <div id="filePreview" class="d-flex flex-wrap gap-2 mb-2"></div>
                            @error('attachments.*')
                            <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Informations de contact -->
                        <div class="bg-light p-3 rounded-2 mb-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-person-lines-fill me-2"></i>Vos coordonnées</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom *</label>
                                    <input type="text" class="form-control" name="name" value="{{ auth()->user() ? auth()->user()->name : old('name') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email *</label>
                                    <input type="email" class="form-control" name="email" value="{{ auth()->user() ? auth()->user()->email : old('email') }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Numéro de téléphone</label>
                                <input type="tel" class="form-control" name="phone" value="{{ old('phone') }}" placeholder="Facultatif mais recommandé">
                            </div>
                        </div>

                        <!-- Bouton d'envoi -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg py-3">
                                <i class="bi bi-send-fill me-2"></i> Envoyer la demande
                                <span id="submitSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- FAQ -->
                <div class="tab-pane fade" id="faq-tab-pane" role="tabpanel">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border-0 mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    <i class="bi bi-question-circle text-success me-2"></i>
                                    Comment suivre ma demande ?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Vous recevrez un email avec un numéro de ticket. Vous pouvez répondre à cet email pour ajouter des informations complémentaires.</p>
                                    <p>Pour consulter l'état de votre demande, connectez-vous à votre compte.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0 mb-2">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    <i class="bi bi-clock-history text-success me-2"></i>
                                    Quel est le délai de réponse ?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Nous nous engageons à répondre à toutes les demandes dans un délai maximum de 24 heures ouvrées.</p>
                                    <p>Les demandes urgentes sont traitées en priorité avec un délai moyen de 4 heures.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border-0">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    <i class="bi bi-shield-check text-success me-2"></i>
                                    Mes informations sont-elles sécurisées ?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Toutes vos informations sont cryptées et protégées conformément au RGPD. Nous ne partageons jamais vos données avec des tiers.</p>
                                    <p>Pour plus d'informations, consultez notre <a href="#">politique de confidentialité</a>.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded-2">
                        <h5 class="fw-bold"><i class="bi bi-telephone text-success me-2"></i>Contact téléphonique</h5>
                        <p>Pour les urgences, vous pouvez nous appeler au :</p>
                        <a href="tel:+221339514206" class="btn btn-outline-success">
                            <i class="bi bi-telephone-outbound-fill me-2"></i>+221 33 951 42 06
                        </a>
                        <p class="small mt-2 mb-0">Service disponible du lundi au vendredi, de 8h à 18h.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bouton de chat en direct -->
<div class="chat-icon" data-bs-toggle="tooltip" data-bs-placement="left" title="Chat en direct">
    <i class="bi bi-chat-dots-fill text-white fs-4"></i>
</div>

<!-- Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des fichiers
    const fileInput = document.getElementById('fileInput');
    const fileDropArea = document.getElementById('fileDropArea');
    const filePreview = document.getElementById('filePreview');
    const form = document.getElementById('supportForm');
    const submitSpinner = document.getElementById('submitSpinner');

    // Glisser-déposer
    fileDropArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        fileDropArea.style.borderColor = '#2a7f3a';
        fileDropArea.style.backgroundColor = 'rgba(42, 127, 58, 0.05)';
    });

    fileDropArea.addEventListener('dragleave', () => {
        fileDropArea.style.borderColor = '#dee2e6';
        fileDropArea.style.backgroundColor = '';
    });

    fileDropArea.addEventListener('drop', (e) => {
        e.preventDefault();
        fileDropArea.style.borderColor = '#dee2e6';
        fileDropArea.style.backgroundColor = '';
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            updateFilePreview();
        }
    });

    fileInput.addEventListener('change', updateFilePreview);

    function updateFilePreview() {
        filePreview.innerHTML = '';
        const files = fileInput.files;
        
        if (files.length > 0) {
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const fileElement = document.createElement('div');
                fileElement.className = 'd-flex align-items-center bg-white p-2 rounded-2 shadow-sm';
                fileElement.style.maxWidth = '100%';
                
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        fileElement.innerHTML = `
                            <img src="${e.target.result}" class="file-preview" alt="Preview">
                            <div class="flex-grow-1 text-truncate">
                                <div class="fw-bold small text-truncate">${file.name}</div>
                                <div class="small text-muted">${(file.size / 1024).toFixed(1)} KB</div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-file" data-index="${i}">
                                <i class="bi bi-trash"></i>
                            </button>
                        `;
                    };
                    reader.readAsDataURL(file);
                } else {
                    fileElement.innerHTML = `
                        <div class="bg-light p-2 rounded me-2">
                            <i class="bi bi-file-earmark-text fs-4 text-muted"></i>
                        </div>
                        <div class="flex-grow-1 text-truncate">
                            <div class="fw-bold small text-truncate">${file.name}</div>
                            <div class="small text-muted">${(file.size / 1024).toFixed(1)} KB</div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-file" data-index="${i}">
                            <i class="bi bi-trash"></i>
                        </button>
                    `;
                }
                
                filePreview.appendChild(fileElement);
            }
        }
    }

    // Suppression de fichiers
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-file') || e.target.closest('.remove-file')) {
            const button = e.target.classList.contains('remove-file') ? e.target : e.target.closest('.remove-file');
            const index = button.getAttribute('data-index');
            
            // Créer un nouveau DataTransfer et supprimer le fichier
            const newFiles = new DataTransfer();
            for (let i = 0; i < fileInput.files.length; i++) {
                if (i != index) {
                    newFiles.items.add(fileInput.files[i]);
                }
            }
            
            fileInput.files = newFiles.files;
            updateFilePreview();
        }
    });

    // Soumission du formulaire
    form.addEventListener('submit', function() {
        submitSpinner.classList.remove('d-none');
    });

    // Initialiser les tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
</script>
@endsection
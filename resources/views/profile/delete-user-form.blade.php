<div class="card shadow-sm">
    <div class="card-header bg-light">
        <h5 class="mb-0">
            <i class="bi bi-trash me-2"></i>Supprimer le compte
        </h5>
    </div>
    <div class="card-body">
        <p class="text-muted">
            Une fois votre compte supprimé, toutes ses ressources et données seront effacées définitivement.
            Avant de supprimer votre compte, veuillez télécharger toutes les données que vous souhaitez conserver.
        </p>

        <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmDeleteModal">
            <i class="bi bi-trash me-1"></i>Supprimer le compte
        </button>

        <!-- Modal de confirmation -->
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">Confirmer la suppression</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible.</p>
                        
                        <form method="post" action="{{ route('profile.destroy') }}" id="deleteForm">
                            @csrf
                            @method('delete')

                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe actuel</label>
                                <input type="password" class="form-control" name="password" required>
                                @error('password', 'userDeletion')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" form="deleteForm" class="btn btn-danger">
                            <i class="bi bi-trash me-1"></i>Supprimer définitivement
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
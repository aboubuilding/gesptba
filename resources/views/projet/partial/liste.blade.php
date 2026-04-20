<div class="container">

    <!-- TITRE + BOUTON AJOUT -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Mes Projets</h3>

        <!-- Bouton d’ouverture du modal -->
        <button class="btn btn-primary" data-bs-toggle="modal" id="lancerProjet">
            <i class="ti ti-plus"></i> Nouveau projet
        </button>
    </div>

    <!-- LISTE DES PROJETS -->
    <div class="row">
        @forelse ($projets as $projet)

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">

                        <h5 class="card-title">{{ $projet->libelle }}</h5>

                        <p class="card-text">
                            {{ Str::limit($projet->description, 120) }}
                        </p>

                        <span class="badge bg-primary">
                            Statut : {{ $projet->etat == 1 ? 'Actif' : 'Inactif' }}
                        </span>

                        <div class="mt-3 text-end">
                            <a href="{{ url('/projets/show/'.$projet->id) }}" class="btn btn-sm btn-outline-primary">
                                Voir détails
                            </a>
                        </div>

                    </div>
                </div>
            </div>

        @empty
            <p class="text-muted">Aucun projet trouvé.</p>
        @endforelse
    </div>

</div>


<!-- ===================== -->
<!-- MODAL AJOUT PROJET    -->
<!-- ===================== -->
<div class="modal fade" id="addProjet" tabindex="-1" aria-labelledby="modalProjetLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">

            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalProjetLabel">Créer un nouveau projet</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form action="" method="POST" id="form-projet">
                @csrf

                <div class="modal-body">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Libellé du projet <span class="text-danger">*</span></label>
                        <input type="text" name="libelle" class="form-control rounded-3" required
                               placeholder="Ex : Projet Agriculture 2025">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control rounded-3" rows="4"
                                  placeholder="Décrire brièvement le projet..."></textarea>
                    </div>

                    <input type="hidden" name="etat" value="1">
                </div>

                <!-- Boutons joliment espacés -->
                <div class="modal-footer d-flex justify-content-between">

                    <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal">
                        <i class="ti ti-x"></i> Fermer
                    </button>

                    <button type="submit" class="btn btn-primary px-4 py-2" id="btn-ajouter">
                        <i class="ti ti-check"></i> Enregistrer
                    </button>

                </div>
            </form>

        </div>
    </div>
</div>

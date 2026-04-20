<?php

namespace App\Repositories;

use App\Models\Projet;
use App\Repositories\Interfaces\ProjetRepositoryInterface;
use App\Types\TypeStatus;
use Illuminate\Database\Eloquent\Collection;

class ProjetRepository extends BaseRepository implements ProjetRepositoryInterface
{
    public function __construct(Projet $projet)
    {
        $this->model = $projet;
    }

    /**
     * Retourne les projets d'un utilisateur donné.
     *
     * @param int $utilisateurId
     * @return Collection
     */
    public function getProjetsByUtilisateur(int $utilisateurId): Collection
    {
        return $this->model
            ->select('projets.*')
            ->join('user_projets', 'projets.id', '=', 'user_projets.projet_id')
            ->where('user_projets.utilisateur_id', $utilisateurId)
            ->where('user_projets.etat', TypeStatus::ACTIF)
            ->orderBy('projets.created_at', 'desc')
            ->get();
    }
}

<?php

namespace App\Repositories\Interfaces;
use App\Repositories\Interfaces\BaseRepositoryInterface;

interface ProjetRepositoryInterface extends BaseRepositoryInterface
{

    public function getProjetsByUtilisateur(int $utilisateurId);


}

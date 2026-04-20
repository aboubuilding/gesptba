<?php
namespace App\Repositories;

use App\Models\UserProjet;
use App\Repositories\Interfaces\UserProjetRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use App\Types\TypeStatus;

class UserProjetRepository extends BaseRepository implements UserProjetRepositoryInterface
{
    public function __construct(UserProjet $userProjet)
    {
        $this->model = $userProjet;
    }






}

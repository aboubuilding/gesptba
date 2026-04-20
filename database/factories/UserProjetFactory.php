<?php

namespace Database\Factories;

use App\Models\UserProjet;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserProjetFactory extends Factory
{
    protected $model = UserProjet::class;

    public function definition()
    {
        return [
            'utilisateur_id' => $this->faker->numberBetween(1, 50), // Ajuster selon le nombre d'utilisateurs
            'projet_id' => $this->faker->numberBetween(1, 50),      // Ajuster selon le nombre de projets
            'statut' => $this->faker->randomElement([0, 1]),        // 0 ou 1
            'etat' => $this->faker->randomElement([0, 1]),          // 0 ou 1
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}

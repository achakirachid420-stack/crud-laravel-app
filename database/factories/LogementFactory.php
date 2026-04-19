<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class LogementFactory extends Factory
{
    public function definition(): array
    {
        $villes = ['Casablanca', 'Rabat', 'Marrakech', 'Tanger', 'Fès', 'Agadir', 'Meknès', 'Oujda'];
        $categories = ['Appartement', 'Villa', 'Studio', 'Riad', 'Duplex'];

        return [
            'ville'     => $this->faker->randomElement($villes),
            'categorie' => $this->faker->randomElement($categories),
            'prix'      => $this->faker->numberBetween(200, 3000),
        ];
    }
}
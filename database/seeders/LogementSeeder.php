<?php

namespace Database\Seeders;

use App\Models\Logement;
use Illuminate\Database\Seeder;

class LogementSeeder extends Seeder
{
    public function run(): void
    {
        // Wipe existing data first (useful during development)
        Logement::truncate();

        // Create 20 random logements using the factory
        Logement::factory(20)->create();

        // Plus a few fixed ones you can rely on for testing
        Logement::create(['ville' => 'Casablanca', 'categorie' => 'Appartement', 'prix' => 450]);
        Logement::create(['ville' => 'Rabat',      'categorie' => 'Villa',        'prix' => 1200]);
        Logement::create(['ville' => 'Marrakech',  'categorie' => 'Riad',         'prix' => 850]);
    }
}
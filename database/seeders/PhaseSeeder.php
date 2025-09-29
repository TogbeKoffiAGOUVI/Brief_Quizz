<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Phase;

class PhaseSeeder extends Seeder
{
   public function run()
{
    $phases = [
        ['title' => 'Débutant - Algorithmique', 'points' => 5],
        ['title' => 'Intermédiaire - Programmation procédurale', 'points' => 10],
        ['title' => 'Avancé - POO', 'points' => 15],
    ];

    foreach ($phases as $data) {
        Phase::firstOrCreate(['title' => $data['title']], ['points' => $data['points']]);
    }
}

}
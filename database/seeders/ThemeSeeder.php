<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Theme;

class ThemeSeeder extends Seeder
{
    public function run()
    {
        Theme::create(['title' => 'Les systèmes de numération', 'phase_id' => 1]);
        Theme::create(['title' => 'Les boucles', 'phase_id' => 2]);
        Theme::create(['title' => 'Les conditions', 'phase_id' => 2]);
        Theme::create(['title' => 'Les classes et objets', 'phase_id' => 3]);
    }
}
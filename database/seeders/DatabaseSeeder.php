<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Settings
        Setting::set('speelsoort_periode', 'Bandstoten – Periode 1');
        Setting::set('seizoen', 'Seizoen 2025–2026');
        Setting::set('turns_per_match', '20'); // Aantal beurten
        Setting::set('max_matches', '15');

        // Dummy 20 spelers
        for ($i=1; $i<=20; $i++) {
            Player::create([
                'name'       => $i<=16 ? "Speler $i" : "vrij $i",
                'start_moy'  => $i<=16 ? 1.250 + ($i/1000) : 0,
                'tm_override'=> null,
                'is_free'    => $i>16,
            ]);
        }

        $this->call([
            RegularRoundsSeeder::class,
        ]);

    }
}

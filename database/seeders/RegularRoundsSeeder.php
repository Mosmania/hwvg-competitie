<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CompetitionMatch;

class RegularRoundsSeeder extends Seeder
{
    public function run()
    {
        $rounds = [];

        for ($i = 1; $i <= 19; $i++) {
            $rounds[] = [
                'round_number'   => $i,
                'round_type'     => 'regular',
                'date_played'    => null,
                'status'       => 'open',
                'sr_row'       => null,
                'created_at'     => now(),
                'updated_at'     => now(),
            ];
        }

        CompetitionMatch::insert($rounds);
    }
}

<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class StandingsService
{
    /**
     * Bouwt de stand met alle regels:
     * - partij# per speler: regular (0) vóór extra (1), daarna op datum, daarna op competition_match_id
     * - uitsluiten boven max_matches
     * - totals: beurten, car, MP, HS
     * - gem. moy, %moy, %car
     * - sortering: MP desc, %moy desc, aantal_partijen asc, HS desc
     */
    public function standings(): array
    {
        $turns = (int) (Setting::get('turns_per_match', 20));
        $max   = (int) (Setting::get('max_matches', 15));

        // Window: partij_nr per speler
        // We label round_type regular=0, extra=1 voor ordering
        $ranked = DB::table('match_sides as ms')
            ->join('competition_matches as m', 'm.id','=','ms.competition_match_id')
            ->selectRaw("
                ms.id,
                ms.player_id,
                ms.car,
                ms.hs,
                COALESCE(ms.brt, ?) as brt,
                CASE WHEN m.round_type='regular' THEN 0 ELSE 1 END as rtype,
                m.date_played,
                m.id as mid,
                ROW_NUMBER() OVER (
                    PARTITION BY ms.player_id
                    ORDER BY
                      CASE WHEN m.round_type='regular' THEN 0 ELSE 1 END ASC,
                      (m.date_played IS NULL) ASC,
                      m.date_played ASC,
                      m.id ASC
                ) as partij_nr
            ", [$turns]);

        // Inclusiefregel: telt mee als car/brt aanwezig en partij_nr <= max, en speler is geen 'vrij'
        // (is_free beschermen doen we bij join met players)
        $incl = DB::query()->fromSub($ranked, 'r')
            ->join('players as p', 'p.id','=','r.player_id')
            ->where('p.is_free', false)
            ->whereNotNull('r.car')   // gespeeld
            ->where('r.brt','>',0)
            ->select([
                'r.player_id','r.car','r.hs','r.brt','r.partij_nr'
            ]);

        // Aggregatie per speler
        $agg = DB::query()->fromSub($incl, 'i')
            ->selectRaw("
                player_id,
                SUM(CASE WHEN partij_nr <= ? THEN 1 ELSE 0 END) as aantal_partijen,
                SUM(CASE WHEN partij_nr <= ? THEN brt ELSE 0 END) as totaal_beurten,
                SUM(CASE WHEN partij_nr <= ? THEN car ELSE 0 END) as totaal_car,
                MAX(COALESCE(hs,0)) as hs
            ", [$max,$max,$max])
            ->groupBy('player_id');

        // Join players en reken derived fields
        $rows = DB::query()->fromSub($agg, 'a')
            ->join('players as p','p.id','=','a.player_id')
            ->selectRaw("
                p.id,
                p.name,
                p.start_moy,
                p.tm_override,
                a.aantal_partijen,
                a.totaal_beurten,
                a.totaal_car,
                a.hs
            ")
            ->get();

        // Map + derived percentages
        $data = $rows->map(function($r) use ($turns, $max) {
            $tm = $r->tm_override ?? (int) round(((float)$r->start_moy) * $turns, 0);

            $avg_moy = ($r->totaal_beurten > 0)
                ? round($r->totaal_car / $r->totaal_beurten, 3)
                : 0.0;

            $perc_moy = ($r->start_moy > 0)
                ? round(($avg_moy / (float)$r->start_moy) * 100, 1)
                : 0.0;

            $perc_car = ($tm > 0 && $r->aantal_partijen > 0)
                ? round(($r->totaal_car / ($tm * $r->aantal_partijen)) * 100, 1)
                : 0.0;

            // MP: zelfde als Excel (twee kanten nodig). Hier vereenvoudigd: niet in deze service optellen;
            // In real-life voeg je een MP-aggregatie toe op basis van beide kanten per match.
            // Voor MVP: zet MP op 0 en breid later uit, of implementeer hieronder.
            $mp = $this->calcTotalMP($r->id);

            return [
                'player_id'       => $r->id,
                'name'            => $r->name,
                'start_moy'       => (float)$r->start_moy,
                'tm'              => $tm,
                'aantal_partijen' => (int)$r->aantal_partijen,
                'totaal_beurten'  => (int)$r->totaal_beurten,
                'totaal_car'      => (int)$r->totaal_car,
                'hs'              => (int)$r->hs,
                'avg_moy'         => $avg_moy,
                'perc_moy'        => $perc_moy,
                'perc_car'        => $perc_car,
                'mp'              => $mp,
            ];
        })->all();

        // Sortering: MP desc, %moy desc, aantal_partijen asc, HS desc
        usort($data, function($a,$b){
            return
                [$b['mp'], $b['perc_moy'], $a['aantal_partijen'], $b['hs']]
                <=>
                [$a['mp'], $a['perc_moy'], $b['aantal_partijen'], $a['hs']];
        });

        // Ranking
        $rank = 1; $prev = null; $ties = 0;
        foreach ($data as $i=>&$row) {
            $key = [$row['mp'],$row['perc_moy'],$row['aantal_partijen'],$row['hs']];
            if ($prev !== null && $key === $prev) {
                $row['ranking'] = $rank;
                $ties++;
            } else {
                $rank = $i+1;
                $row['ranking'] = $rank;
                $ties = 0;
            }
            $prev = $key;
        }

        return $data;
    }

    // TODO: implementeer MP-aggregatie exact volgens jouw Excel-regel.
    private function calcTotalMP(int $playerId): int
    {
        // Placeholder (0). Later uitbreiden: join beide kanten van elke match en pas jouw MP-regel toe.
        return 0;
    }
}

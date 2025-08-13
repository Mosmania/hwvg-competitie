<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MatchSide extends Model
{
    protected $fillable = ['competition_match_id','side','player_id','car','hs','brt'];

    public function competitionMatch() {
        return $this->belongsTo(CompetitionMatch::class);
    }

    public function player() {
        return $this->belongsTo(Player::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompetitionMatch extends Model
{
    protected $fillable = ['date_played','round_type','status','sr_row','note'];

    protected $casts = [
        'date_played' => 'date',
    ];

    public function sides() {
        return $this->hasMany(MatchSide::class);
    }
}

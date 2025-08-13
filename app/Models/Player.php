<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = ['name','start_moy','tm_override','is_free'];

    protected $casts = [
        'start_moy' => 'decimal:3',
        'is_free'   => 'boolean',
    ];

    public function sides() {
        return $this->hasMany(MatchSide::class);
    }

    // Te maken caramboles voor standings: override of afgerond(start_moy * turns)
    public function tm(int $turns): int {
        return $this->tm_override ?? (int) round($this->start_moy * $turns, 0);
    }
}

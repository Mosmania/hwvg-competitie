<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\StandingsService;

class StandingsController extends Controller
{
    public function __invoke(StandingsService $svc)
    {
        return response()->json($svc->standings());
    }
}

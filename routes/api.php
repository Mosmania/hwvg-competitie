<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\StandingsController;
use App\Http\Controllers\Api\SettingsController;

Route::get('/settings', [SettingsController::class, 'index']);
Route::get('/standings', StandingsController::class)->name('api.standings');

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('match_sides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_match_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('side'); // 1 of 2
            $table->foreignId('player_id')->constrained()->cascadeOnDelete();

            // Invoer
            $table->unsignedInteger('car')->nullable(); // gemaakte caramboles (G / S)
            $table->unsignedInteger('hs')->nullable();  // hoogste serie (H / T)
            $table->unsignedInteger('brt')->nullable(); // beurten (E / P) - doorgaans fixed instellingswaarde

            // Cachevelden kun je later toevoegen, voor nu rekenen we alles in service
            $table->timestamps();

            $table->unique(['competition_match_id','side']);
            $table->index(['player_id']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('match_sides');
    }
};

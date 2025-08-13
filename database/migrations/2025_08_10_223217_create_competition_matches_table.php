<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('competition_matches', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('round_number')->nullable();
            $table->date('date_played')->nullable(); // Kolom A in Speelrooster
            $table->string('round_type', 16)->default('regular'); // 'regular' of 'extra'
            $table->string('status', 16)->default('open'); // 'open' of 'gespeeld'
            $table->unsignedInteger('sr_row')->nullable(); // “Regel SR” (optioneel)
            $table->string('note')->nullable();
            $table->timestamps();
            $table->index(['round_type', 'date_played']);
        });
    }
    public function down(): void {
        Schema::dropIfExists('matches');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->decimal('start_moy', 6, 3)->default(0);   // C: start moyenne
            $table->unsignedInteger('tm_override')->nullable(); // D: afwijkend te maken car.
            $table->boolean('is_free')->default(false); // naam begint met 'vrij' => true (optioneel)
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('players');
    }
};

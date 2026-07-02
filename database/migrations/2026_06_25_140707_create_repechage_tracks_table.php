<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('repechage_tracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bracket_id')->constrained('brackets')->cascadeOnDelete();
            $table->foreignId('competidor_id')->constrained('competidores', 'id')->cascadeOnDelete();
            $table->foreignId('eliminado_por_id')->constrained('competidores', 'id')->cascadeOnDelete();
            $table->foreignId('combate_eliminacion_id')->constrained('combates', 'id')->cascadeOnDelete();
            $table->boolean('habilitado_repechage')->default(false); // TINYINT(1)
            $table->unsignedTinyInteger('posicion_repechage')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('repechage_tracks');
    }
};

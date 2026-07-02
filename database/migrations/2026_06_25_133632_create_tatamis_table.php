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
        Schema::create('tatamis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos', 'id')->cascadeOnDelete();
            $table->string('nombre', 100);           // 'Tatami 1', 'Área A'
            $table->unsignedTinyInteger('numero');   // 1, 2, 3...
            $table->enum('estado', ['activo','pausado','cerrado'])->default('activo');
            // Un número único por torneo
            $table->unique(['torneo_id', 'numero']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tatamis');
    }
};

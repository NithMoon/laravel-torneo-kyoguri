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
        Schema::create('torneo_instituciones', function (Blueprint $table) {
            $table->id();
            $table->string('token_invitacion', 64)->unique();
            $table->enum('estado_invitacion', ['pendiente', 'aceptada', 'rechazada'])
                    ->default('pendiente');
            $table->timestamp('invitado_at'); 
            $table->timestamp('respondio_at')->nullable();
            $table->foreignId('torneos_id')->constrained('torneos', 'id')->cascadeOnDelete();
            $table->foreignId('institucion_id')->constrained('instituciones', 'id')->cascadeOnDelete();  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('torneo_instituciones');
    }
};

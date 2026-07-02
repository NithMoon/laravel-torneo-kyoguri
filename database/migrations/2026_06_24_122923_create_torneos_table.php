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
        Schema::create('torneos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->date('fecha_torneo');
            $table->string('sede', 200);
            $table->string('ciudad', 100);
            $table->enum('estado', ['borrador', 'abierto', 'cerrado', 'finalizado'])
                    ->default('borrador');
            $table->integer('max_participantes')->nullable();
            $table->decimal('tarifa_por_competidor', 8,2);
            $table->integer('random_seed')->unsigned();
            $table->foreignId('creado por')->constrained('users', 'id')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('torneos');
    }
};

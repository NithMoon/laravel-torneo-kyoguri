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
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->decimal('monto_calculado', 10, 2);
            $table->decimal('monto_pagado', 10, 2)->nullable();
            $table->enum('estado', ['pendiente','parcial', 'pagado', 'rechazado'])
                    ->default('pendiente');
            $table->string('comprobante_path', 300)->nullable();
            $table->string('refe_bancaria', 100)->nullable();
            $table->foreignId('verificado_por')->nullable()
                    ->constrained('users', 'id')
                    ->nullOnDelete();
            //FK
            $table->foreignId('torneo_id')->constrained('torneos', 'id')
                    ->cascadeOnDelete();
            $table->foreignId('institucion_id')->constrained('instituciones', 'id')
                    ->cascadeOnDelete();
            $table->timestamp('verificado_at')->nullable();      
            $table->unique(['torneo_id', 'institucion_id']);
            
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};

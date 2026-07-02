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
        Schema::create('brackets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->unique()
                    ->constrained('categorias', 'id')
                    ->cascadeOnDelete();
            $table->foreignID('tatami_id')->nullable()
                    ->constrained('tatamis', 'id')
                    ->nullOnDelete();

            $table->enum('tipo', ['eliminacion', 'repechaje', 'round_robin'])
                    ->default('eliminacion');
            $table->unsignedsmallInteger('total_posiciones');
            $table->unsignedtinyInteger('total_rondas');
            $table->unsignedtinyInteger('total_byes')->default(0);
            $table->unsignedInteger('random_seed_usado')->nullable();
            $table->enum('estado', ['pendiente', 'en_progreso', 'finalizado', 'cancelado'])
                    ->default('pendiente');
            $table->timestamp('generado_at')->nullable();
            $table->foreignId('generado_por')->nullable()->constrained('users', 'id')
                    ->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brackets');
    }
};

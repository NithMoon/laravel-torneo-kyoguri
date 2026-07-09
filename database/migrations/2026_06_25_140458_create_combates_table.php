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
        Schema::create('combates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bracket_id')->constrained('brackets', 'id')->cascadeOnDelete();
            $table->foreignId('categoria_id')->constrained('categorias', 'id')->cascadeOnDelete();
            $table->foreignID('tatami_id')
                    ->nullable()
                    ->constrained('tatamis', 'id')->nullOnDelete();

            $table->unsignedTinyInteger('ronda');
            $table->unsignedSmallInteger('posicion');
            $table->enum('lado_bracket', ['izquierdo', 'derecho'])->default('izquierdo');
            
            // Competidores (Rojo / Azul)
            $table->foreignId('competidor_rojo_id')->nullable()->constrained('competidores', 'id')
                    ->nullOnDelete();
            $table->foreignId('competidor_azul_id')->nullable()->constrained('competidores', 'id')
                    ->nullOnDelete();
            
            $table->boolean('es_bye')->default(false); // TINYINT(1)
            // Llave foránea recursiva en la misma migración
            $table->foreignId('siguiente_combate_id')
                  ->nullable()
                  ->constrained('combates')
                  ->nullOnDelete();
            
            // Flujo del torneo
            $table->enum('lado_siguiente', ['rojo', 'azul'])->nullable();
            $table->foreignId('ganador_id')
                ->nullable()->constrained('competidores', 'id')->nullOnDelete();
            $table->foreignId('perdedor_id')
                ->nullable()->constrained('competidores', 'id')->nullOnDelete();
            $table->enum('estado', [
                'pendiente','en_llamado','en_progreso','finalizado','suspendido'
            ])->default('pendiente');
            $table->enum('motivo_cierre', [
                'puntos','punto_de_oro','superioridad',
                'descalificacion','lesion','abandono','no_presentado'
            ])->nullable();
            $table->unsignedTinyInteger('puntos_rojo')->default(0);
            $table->unsignedTinyInteger('puntos_azul')->default(0);
            $table->unsignedTinyInteger('penalizaciones_rojo')->default(0);
            $table->unsignedTinyInteger('penalizaciones_azul')->default(0);

            
            // Auditoría de tiempo
            $table->boolean('es_combate_activo')->default(false);
            $table->timestamp('iniciado_at')->nullable();
            $table->timestamp('cerrado_at')->nullable();
            $table->timestamps();
            $table->index(['tatami_id', 'es_combate_activo']); // consultas en tiempo real
            $table->index(['bracket_id', 'ronda']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('combates');
    }
};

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
                
                // Se elimina ->unique() para permitir múltiples gráficas por división
                $table->foreignId('categoria_id')
                        ->constrained('categorias', 'id')
                        ->cascadeOnDelete();
                        
                $table->foreignId('tatami_id')->nullable()
                        ->constrained('tatamis', 'id')
                        ->nullOnDelete();

                // Identificador del bloque (Ej: 'A', 'B', 'C' o '1', '2')
                $table->string('codigo_grupo', 10)->default('A');

                $table->enum('tipo', ['eliminacion', 'repechaje', 'round_robin'])
                        ->default('eliminacion');
                $table->unsignedSmallInteger('total_posiciones');
                $table->unsignedTinyInteger('total_rondas');
                $table->unsignedTinyInteger('total_byes')->default(0);
                $table->unsignedInteger('random_seed_usado')->nullable();
                
                $table->enum('estado', ['pendiente', 'en_progreso', 'finalizado', 'cancelado'])
                        ->default('pendiente');
                $table->timestamp('generado_at')->nullable();
                $table->foreignId('generado_por')->nullable()->constrained('users', 'id')
                        ->nullOnDelete();
                $table->timestamps();

                // Opcional: Clave compuesta para asegurar que no se repita el mismo grupo en la misma categoría
                $table->unique(['categoria_id', 'codigo_grupo']);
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

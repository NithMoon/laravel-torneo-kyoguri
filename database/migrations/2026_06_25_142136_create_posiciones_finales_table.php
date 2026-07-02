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
        Schema::create('posiciones_finales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
            $table->foreignId('competidor_id')->constrained('competidores')->cascadeOnDelete();
            $table->unsignedTinyInteger('posicion');
            $table->enum('medalla', ['oro', 'plata', 'bronce', 'ninguna'])->default('ninguna');
            $table->timestamp('registrado_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posiciones_finales');
    }
};

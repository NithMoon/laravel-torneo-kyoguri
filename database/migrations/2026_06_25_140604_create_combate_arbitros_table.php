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
        Schema::create('combate_arbitros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('combate_id')->constrained('combates', 'id')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('rol_arbitro', ['central', 'juez_1', 'juez_2', 'juez_3', 'mesa_tecnica']);
            $table->timestamp('asignado_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('combate_arbitros');
    }
};

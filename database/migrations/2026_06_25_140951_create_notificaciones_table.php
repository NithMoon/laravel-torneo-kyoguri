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
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos', 'id')->cascadeOnDelete();
            $table->foreignId('destinatario_id')->constrained('users')->cascadeOnDelete();
            $table->enum('tipo', ['llamado_combate', 'alerta_pesaje', 'resultado', 'cambio_horario', 'informativa']);
            $table->string('titulo', 200);
            $table->text('mensaje');
            $table->boolean('leida')->default(false); // TINYINT(1)
            $table->timestamp('enviada_at')->nullable();
            $table->timestamp('leida_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
    }
};

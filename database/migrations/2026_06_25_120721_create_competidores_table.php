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
        Schema::create('competidores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')->constrained('torneos', 'id')->cascadeOnDelete();
            $table->foreignId('institucion_id')->constrained('instituciones', 'id')->cascadeOnDelete();
            $table->foreignId('categoria_id')->constrained('categorias', 'id')->cascadeOnDelete();
            $table->string('nombres', 100);
            $table->string('ap_pat', 100);
            $table->string('ap_mat', 100);
            $table->date('fecha_nacimiento');
            $table->enum('sexo', ['M', 'F']);
            $table->decimal('peso_registrado', 5, 2);
            $table->string('nivel_grado', 50);
            $table->uuid('qr_uuid')->unique();          // RB: QR único global
            $table->string('qr_imagen_path')->nullable();
            $table->boolean('checked_in')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            $table->decimal('peso_oficial', 5, 2)->nullable();
            $table->enum('estado', ['inscrito','confirmado','descalificado','retirado'])
                 ->default('inscrito');
            $table->boolean('historial_campeon')->default(false);
            $table->tinyInteger('posicion_siembra')->unsigned()->nullable();
            $table->timestamps();

            // RB-1.2: un competidor solo en una categoría por torneo
             $table->unique(['torneo_id', 'categoria_id', 'qr_uuid']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competidores');
    }
};

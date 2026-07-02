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
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 150);
            $table->enum('sexo', ['M', 'F']);
            $table->unsignedInteger('edad_min');
            $table->unsignedInteger('edad_max');
            $table->decimal('peso_min', 5, 2);
            $table->decimal('peso_max', 5, 2);
            $table->string('nivel_grado', 50);
            $table->enum('tipo_bracket', ['round_robin', 'eliminacion', 'repechaje'])
                    ->default('eliminacion');

            $table->unsignedTinyInteger('min_participantes')->default(2); 
            $table->boolean('fusionada')->default(false);

            $table->foreignId('torneo_id')->nullable()
                ->constrained('torneos', 'id')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};

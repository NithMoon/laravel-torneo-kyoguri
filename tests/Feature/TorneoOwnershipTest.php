<?php

use App\Models\Torneo;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('persists torneo ownership using the actual database column name', function () {
    $user = User::factory()->create(['rol' => 'organizador']);

    $torneo = Torneo::create([
        'nombre' => 'Torneo de prueba',
        'fecha_torneo' => now()->addWeek()->toDateString(),
        'sede' => 'Sede Central',
        'ciudad' => 'Ciudad',
        'estado' => 'borrador',
        'max_participantes' => 16,
        'tarifa_por_competidor' => 100,
        'creado_por' => $user->id,
    ]);

    expect($torneo->creado_por)->toBe($user->id)
        ->and($torneo->getAttribute('creado por'))->toBe($user->id);

    $this->assertDatabaseHas('torneos', [
        'nombre' => 'Torneo de prueba',
        'creado por' => $user->id,
    ]);
});

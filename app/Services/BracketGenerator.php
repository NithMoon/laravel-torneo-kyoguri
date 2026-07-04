<?php

namespace App\Services;

use App\Exceptions\BracketYaGeneradoException;
use App\Models\Bracket;
use App\Models\Combate;
use App\Models\Competidor;
use App\Models\PosicionFinal;
use App\Models\RepechajeTrack;
use App\Models\Notificacion;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BracketGenerator
{
    public function generar(Bracket $bracket): void
    {
        if ($bracket->combates()->exists()) {
            throw new BracketYaGeneradoException();
        }

        $competidores = Competidor::query()
            ->where('categoria_id', $bracket->categoria_id)
            ->where('checked_in', true)
            ->get();

        $n = $competidores->count();
        if ($n < 2) {
            return;
        }

        $tipo = $this->resolverTipoBracket($bracket, $n);
        $totalPosiciones = $this->calcularTotalPosiciones($n);
        $totalByes = max(0, $totalPosiciones - $n);
        $totalRondas = (int) ceil(log($totalPosiciones, 2));

        $bracket->update([
            'tipo' => $tipo,
            'total_posiciones' => $totalPosiciones,
            'total_rondas' => $totalRondas,
            'total_byes' => $totalByes,
            'random_seed_usado' => $bracket->categoria->torneo->random_seed + $bracket->categoria_id,
            'estado' => 'en_progreso',
            'generado_at' => now(),
            'generado_por' => Auth::id(),
        ]);

        if ($tipo === 'round_robin') {
            $this->generarRoundRobin($bracket, $competidores);

            return;
        }

        $this->generarEliminacion($bracket, $competidores);
    }

    public function revisarRepechaje(Combate $combate): void
    {
        if ($combate->bracket->tipo !== 'repechaje') {
            return;
        }

        if ($combate->ronda === 2) {
            RepechajeTrack::create([
                'bracket_id' => $combate->bracket_id,
                'competidor_id' => $combate->perdedor_id,
                'eliminado_por_id' => $combate->ganador_id,
                'combate_eliminacion_id' => $combate->id,
                'habilitado_repechage' => false,
            ]);
        }

        if ($combate->ronda === 3) {
            $tracks = RepechajeTrack::where('bracket_id', $combate->bracket_id)->get();
            foreach ($tracks as $track) {
                $track->update(['habilitado_repechage' => true, 'posicion_repechage' => 1]);
            }
        }
    }

    public function revisarCierreBracket(Bracket $bracket): void
    {
        if ($bracket->combates()->where('estado', '!=', 'finalizado')->exists()) {
            return;
        }

        $this->cerrarBracket($bracket);
    }

    public function cerrarBracket(Bracket $bracket): void
    {
        $final = $bracket->combates()->where('ronda', $bracket->combates()->max('ronda'))->first();
        if (! $final) {
            return;
        }

        $oro = $final->ganador_id;
        $plata = $final->perdedor_id;

        DB::transaction(function () use ($bracket, $oro, $plata): void {
            if ($oro) {
                PosicionFinal::updateOrCreate(
                    ['categoria_id' => $bracket->categoria_id, 'competidor_id' => $oro],
                    ['posicion' => 1, 'medalla' => 'oro']
                );
            }
            if ($plata) {
                PosicionFinal::updateOrCreate(
                    ['categoria_id' => $bracket->categoria_id, 'competidor_id' => $plata],
                    ['posicion' => 2, 'medalla' => 'plata']
                );
            }

            $bracket->update(['estado' => 'finalizado']);
        });

        $coaches = Competidor::where('categoria_id', $bracket->categoria_id)->distinct('institucion_id')->pluck('institucion_id');
        foreach ($coaches as $institucionId) {
            $competidor = Competidor::where('categoria_id', $bracket->categoria_id)->where('institucion_id', $institucionId)->first();
            if ($competidor) {
                Notificacion::create([
                    'torneo_id' => $bracket->categoria->torneo_id,
                    'destinatario_id' => 1,
                    'tipo' => 'resultado',
                    'titulo' => 'Bracket finalizado',
                    'mensaje' => 'Se cerró el bracket de la categoría '.$bracket->categoria->nombre,
                    'leida' => false,
                    'enviada_at' => now(),
                ]);
            }
        }
    }

    private function generarRoundRobin(Bracket $bracket, Collection $competidores): void
    {
        $positions = $competidores->shuffle();
        $index = 0;
        foreach ($positions as $competidor) {
            $index++;
            $this->crearCombate($bracket, 1, $index, $competidor, null);
        }
        $bracket->refresh();
    }

    private function generarEliminacion(Bracket $bracket, Collection $competidores): void
    {
        $totalPosiciones = $bracket->total_posiciones;
        $totalRondas = $bracket->total_rondas;
        $seeded = $competidores->filter(fn ($c) => (bool) $c->historial_campeon || ! is_null($c->posicion_siembra))->values();
        $rest = $competidores->filter(fn ($c) => ! ((bool) $c->historial_campeon || ! is_null($c->posicion_siembra)))->values();

        $posiciones = [];
        $seededPositions = [1, (int) ($totalPosiciones / 2) + 1];
        foreach ($seeded as $index => $competidor) {
            $posiciones[$seededPositions[$index % 2]] = $competidor;
        }

        $rest = $rest->shuffle();
        $i = 1;
        foreach ($rest as $competidor) {
            while (isset($posiciones[$i])) {
                $i++;
            }
            $posiciones[$i] = $competidor;
            $i++;
        }

        $slots = array_fill(0, $totalPosiciones, null);
        foreach ($posiciones as $index => $competidor) {
            $slots[$index - 1] = $competidor;
        }

        for ($i = 0; $i < $totalPosiciones; $i += 2) {
            $rojo = $slots[$i] ?? null;
            $azul = $slots[$i + 1] ?? null;
            $this->crearCombate($bracket, 1, ($i / 2) + 1, $rojo, $azul);
        }
        $bracket->refresh();
    }

    private function crearCombate(Bracket $bracket, int $ronda, int $posicion, ?Competidor $competidor, ?Competidor $oponente = null): void
    {
        $siguiente = null;
        $lado = null;
        if ($ronda === 1) {
            $siguiente = null;
            $lado = null;
        }

        Combate::create([
            'bracket_id' => $bracket->id,
            'categoria_id' => $bracket->categoria_id,
            'tatami_id' => null,
            'ronda' => $ronda,
            'posicion' => $posicion,
            'lado_bracket' => $posicion % 2 === 0 ? 'derecho' : 'izquierdo',
            'competidor_rojo_id' => $competidor?->id,
            'competidor_azul_id' => $oponente?->id,
            'es_bye' => $competidor !== null && $oponente === null,
            'siguiente_combate_id' => $siguiente,
            'lado_siguiente' => $lado,
            'estado' => 'pendiente',
        ]);
    }

    private function resolverTipoBracket(Bracket $bracket, int $n): string
    {
        $tipoConfigurado = $bracket->categoria->tipo_bracket ?? null;
        if (in_array($tipoConfigurado, ['round_robin', 'eliminacion', 'repechaje'], true)) {
            return $tipoConfigurado;
        }

        if ($n <= 3) {
            return 'round_robin';
        }

        if ($n >= 9) {
            return 'repechaje';
        }

        return 'eliminacion';
    }

    private function calcularTotalPosiciones(int $n): int
    {
        if ($n <= 1) {
            return 1;
        }

        return (int) pow(2, (int) ceil(log($n, 2)));
    }
}

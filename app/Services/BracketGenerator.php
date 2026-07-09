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

        // OPTIMIZACIÓN: Se eliminó la consulta N+1. Traemos los IDs únicos de un solo golpe.
        $institucionesIds = Competidor::where('categoria_id', $bracket->categoria_id)
            ->whereNotNull('institucion_id')
            ->distinct()
            ->pluck('institucion_id');

        foreach ($institucionesIds as $institucionId) {
            Notificacion::create([
                'torneo_id' => $bracket->categoria->torneo_id,
                'destinatario_id' => 1, // Cambiar por el ID real del coach asociado a la institución si es necesario
                'tipo' => 'resultado',
                'titulo' => 'Bracket finalizado',
                'mensaje' => 'Se cerró el bracket de la categoría '.$bracket->categoria->nombre,
                'leida' => false,
                'enviada_at' => now(),
            ]);
        }
    }

    private function generarRoundRobin(Bracket $bracket, Collection $competidores): void
    {
        // NUEVO: En lugar de usar shuffle() puro, ordenamos y separamos instituciones
        // para que en las primeras rondas no se enfrenten compañeros de equipo.
        $competidoresOrdenados = $this->ordenarPorPesoYGrado($competidores);
        $arreglo = $this->intercalarInstituciones($competidoresOrdenados)->values();
        
        $n = $arreglo->count();
        $posicion = 1;

        // CORRECCIÓN: Cruce real de Todos contra Todos (Algoritmo de combinaciones únicas)
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                Combate::create([
                    'bracket_id' => $bracket->id,
                    'categoria_id' => $bracket->categoria_id,
                    'ronda' => 1,
                    'posicion' => $posicion,
                    'lado_bracket' => $posicion % 2 === 0 ? 'derecho' : 'izquierdo',
                    'competidor_rojo_id' => $arreglo[$i]->id,
                    'competidor_azul_id' => $arreglo[$j]->id,
                    'es_bye' => false,
                    'estado' => 'pendiente',
                ]);
                $posicion++;
            }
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
            if (isset($seededPositions[$index % 2])) {
                $posiciones[$seededPositions[$index % 2]] = $competidor;
            }
        }

        // NUEVO: Algoritmo de ordenamiento e intercalado en lugar de un simple shuffle()
        // 1. Ordenar por peso y grado
        $restOrdenado = $this->ordenarPorPesoYGrado($rest);
        // 2. Intercalar para separar instituciones
        $rest = $this->intercalarInstituciones($restOrdenado);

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

        // Mapeo temporal para almacenar y conectar las rondas secuencialmente
        $combatesPorRonda = [];

        // CORRECCIÓN: Generación física de la Ronda 1
        for ($i = 0; $i < $totalPosiciones; $i += 2) {
            $rojo = $slots[$i] ?? null;
            $azul = $slots[$i + 1] ?? null;
            $pos = ($i / 2) + 1;

            $combatesPorRonda[1][] = Combate::create([
                'bracket_id' => $bracket->id,
                'categoria_id' => $bracket->categoria_id,
                'ronda' => 1,
                'posicion' => $pos,
                'lado_bracket' => $pos % 2 === 0 ? 'derecho' : 'izquierdo',
                'competidor_rojo_id' => $rojo?->id,
                'competidor_azul_id' => $azul?->id,
                'es_bye' => $rojo !== null && $azul === null,
                'estado' => $rojo !== null && $azul === null ? 'finalizado' : 'pendiente',
                'ganador_id' => $rojo !== null && $azul === null ? $rojo->id : null, // El bye promueve automáticamente
            ]);
        }

        // CORRECCIÓN: Generación y enlace del árbol completo (Ronda 2 hasta la Final)
        for ($r = 2; $r <= $totalRondas; $r++) {
            $combatesRondaAnterior = $combatesPorRonda[$r - 1];
            $totalCombatesEstaRonda = count($combatesRondaAnterior) / 2;

            for ($pos = 1; $pos <= $totalCombatesEstaRonda; $pos++) {
                $combateNuevo = Combate::create([
                    'bracket_id' => $bracket->id,
                    'categoria_id' => $bracket->categoria_id,
                    'ronda' => $r,
                    'posicion' => $pos,
                    'lado_bracket' => $pos % 2 === 0 ? 'derecho' : 'izquierdo',
                    'estado' => 'pendiente',
                ]);

                $combatesPorRonda[$r][] = $combateNuevo;

                // Enlazar los dos combates de origen de la ronda anterior
                $idx1 = ($pos - 1) * 2;
                $idx2 = $idx1 + 1;

                $combatesRondaAnterior[$idx1]->update([
                    'siguiente_combate_id' => $combateNuevo->id,
                    'lado_siguiente' => 'rojo',
                ]);

                $combatesRondaAnterior[$idx2]->update([
                    'siguiente_combate_id' => $combateNuevo->id,
                    'lado_siguiente' => 'azul',
                ]);

                // LÓGICA DE TRANSPORTE AUTOMÁTICO DE BYES
                if ($combatesRondaAnterior[$idx1]->estado === 'finalizado') {
                    $combateNuevo->update(['competidor_rojo_id' => $combatesRondaAnterior[$idx1]->ganador_id]);
                }
                if ($combatesRondaAnterior[$idx2]->estado === 'finalizado') {
                    $combateNuevo->update(['competidor_azul_id' => $combatesRondaAnterior[$idx2]->ganador_id]);
                }
                
                // Si ambos lados resultan ser Byes concurrentes
                if ($combateNuevo->competidor_rojo_id && !$combateNuevo->competidor_azul_id && $r < $totalRondas) {
                     // Podría marcarse como bye si tu flujo de avance lo requiere
                }
            }
        }

        $bracket->refresh();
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

    // =========================================================================
    // NUEVOS MÉTODOS DE ORDENAMIENTO (PESO, CINTA, INSTITUCIÓN)
    // =========================================================================

    private function ordenarPorPesoYGrado(Collection $competidores): Collection
    {
        return $competidores->sort(function ($a, $b) {
            // 1. Cercanía por peso (prioridad máxima)
            if ($a->peso != $b->peso) {
                return $a->peso <=> $b->peso;
            }
            
            // 2. Cercanía por grado/cinta
            $gradoA = $this->obtenerValorGrado($a->grado ?? '');
            $gradoB = $this->obtenerValorGrado($b->grado ?? '');
            if ($gradoA != $gradoB) {
                return $gradoA <=> $gradoB;
            }

            // 3. Fallback a institución para agruparlos temporalmente
            return ($a->institucion_id ?? 0) <=> ($b->institucion_id ?? 0);
        })->values();
    }

    private function intercalarInstituciones(Collection $competidores): Collection
    {
        // Agrupamos por institucion_id (si un competidor no tiene, se aísla con su propio ID)
        $agrupados = $competidores->groupBy(function ($c) {
            return $c->institucion_id ?? ('independiente_' . $c->id);
        });

        $resultado = collect();
        $maximoDeCompetidoresEnUnaInstitucion = $agrupados->map->count()->max();

        // Extraemos uno a uno de cada grupo (método serpentín)
        // Esto separa físicamente en el array a los miembros de un mismo equipo
        for ($i = 0; $i < $maximoDeCompetidoresEnUnaInstitucion; $i++) {
            foreach ($agrupados as $grupo) {
                if (isset($grupo[$i])) {
                    $resultado->push($grupo[$i]);
                }
            }
        }

        return $resultado;
    }

    private function obtenerValorGrado(string $grado): int
    {
        $gradoNormalizado = strtolower(trim($grado));
        
        // Mapeo básico de cintas (puedes ajustar los nombres según los que uses en tu BD)
        $mapeo = [
            'blanca' => 1, 'blanco' => 1,
            'amarilla' => 2, 'amarillo' => 2,
            'naranja' => 3, 
            'verde' => 4,
            'azul' => 5,
            'roja' => 6, 'rojo' => 6,
            'rojinegra' => 7,
            'negra' => 8, 'negro' => 8,
        ];

        return $mapeo[$gradoNormalizado] ?? 0; // 0 para grados no identificados
    }
    public function avanzarGanador(Combate $combate): void
{
    // 1. Validar que el combate realmente esté finalizado y tenga un ganador
    if ($combate->estado !== 'finalizado' || !$combate->ganador_id) {
        return;
    }

    // 2. Si no tiene un siguiente combate, significa que era la final de la categoría
    if (!$combate->siguiente_combate_id) {
        return; 
    }

    // 3. Buscar el combate de la siguiente ronda
    $siguienteCombate = Combate::find($combate->siguiente_combate_id);

    if ($siguienteCombate) {
        // 4. Dependiendo de lo que guardó el generador, lo asignamos al lado correspondiente
        if ($combate->lado_siguiente === 'rojo') {
            $siguienteCombate->update([
                'competidor_rojo_id' => $combate->ganador_id
            ]);
        } elseif ($combate->lado_siguiente === 'azul') {
            $siguienteCombate->update([
                'competidor_azul_id' => $combate->ganador_id
            ]);
        }
    }
}
public function revisarCierreBracket(Bracket $bracket)
{
    // 1. Verificar si quedan combates pendientes en este bracket
    $tieneCombatesPendientes = $bracket->combates()
        ->whereIn('estado', ['pendiente', 'en_progreso', 'en_llamado'])
        ->exists();
    
    if ($tieneCombatesPendientes) {
        return; // Aún quedan peleas por resolver
    }

    // 2. Si ya no hay pendientes, cerramos el estado del bracket
    $bracket->update(['estado' => 'finalizado']);

    // Evitamos duplicar registros en posiciones_finales si ya se habían calculado antes
    if (\App\Models\PosicionFinal::where('categoria_id', $bracket->categoria_id)->exists()) {
        return;
    }

    // 3. Obtener el combate de la Gran Final (la ronda más alta, posición 1)
    $granFinal = $bracket->combates()->orderBy('ronda', 'desc')->orderBy('posicion', 'asc')->first();

    if ($granFinal && $granFinal->ganador_id) {
        // 1° Lugar (Oro)
        \App\Models\PosicionFinal::create([
            'categoria_id'  => $bracket->categoria_id,
            'competidor_id' => $granFinal->ganador_id,
            'posicion'      => 1,
            'medalla'       => 'oro',
            'registrado_at' => now()
        ]);

        // 2° Lugar (Plata)
        \App\Models\PosicionFinal::create([
            'categoria_id'  => $bracket->categoria_id,
            'competidor_id' => $granFinal->perdedor_id,
            'posicion'      => 2,
            'medalla'       => 'plata',
            'registrado_at' => now()
        ]);

        // 3° Lugar(es) (Bronce) - Perdedores de la Semifinal (Ronda Final - 1)
        $rondaSemifinal = $granFinal->ronda - 1;
        $perdedoresSemifinal = $bracket->combates()
            ->where('ronda', $rondaSemifinal)
            ->whereNotNull('perdedor_id')
            ->pluck('perdedor_id');

        foreach ($perdedoresSemifinal as $competidorId) {
            \App\Models\PosicionFinal::create([
                'categoria_id'  => $bracket->categoria_id,
                'competidor_id' => $competidorId,
                'posicion'      => 3,
                'medalla'       => 'bronce',
                'registrado_at' => now()
            ]);
        }
    }
}
}
<?php

namespace App\Imports;

use App\Models\Categoria;
use App\Models\Competidor;
use App\Models\Institucion;
use App\Models\Torneo;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CompetidoresImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    public int $importados = 0;
    public int $omitidos = 0;

    public function __construct(protected int $torneoId, protected int $institucionId)
    {
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $fila = is_array($row) ? $row : $row->toArray();

            // Mapeo ultra directo usando las llaves exactas de Laravel Excel
            $nombre            = isset($fila['nombre']) ? trim((string) $fila['nombre']) : '';
            $apPat             = isset($fila['apellido_paterno']) ? trim((string) $fila['apellido_paterno']) : '';
            $apMat             = isset($fila['apellido_materno']) ? trim((string) $fila['apellido_materno']) : '';
            $edad              = $fila['edad'] ?? null;
            $peso              = $fila['peso_kg'] ?? $fila['peso'] ?? null;
            $grado             = isset($fila['grado']) ? trim((string) $fila['grado']) : 'No especificado';
            $institucionNombre = isset($fila['institucion']) ? trim((string) $fila['institucion']) : '';
            $categoriaNombre   = isset($fila['categoria']) ? trim((string) $fila['categoria']) : '';
            $sexoRaw           = $fila['sexo'] ?? 'M';

            // Saltar filas vacías
            if ($nombre === '') {
                continue;
            }

            // Validar campos críticos (excepto fecha por ahora)
            if ($nombre === '' || $apPat === '' || $peso === null || $edad === null) {
                $this->omitidos++;
                continue;
            }

            if (! is_numeric($peso)) {
                $this->omitidos++;
                continue;
            }

            // SOLUClÓN REZAGADA: Calcular la fecha de nacimiento directo aquí sin fallas
            $edadAnos = (int) $edad;
            if ($edadAnos > 0) {
                // Si el torneo tiene fecha la usamos, si no, el año actual en curso (2026)
                $torneo = Torneo::find($this->torneoId);
                $base = $torneo?->fecha_torneo ?? now();
                $fechaNacimiento = Carbon::parse($base)->subYears($edadAnos)->toDateString();
            } else {
                $this->omitidos++;
                continue;
            }

            // USAR LA INSTITUCIÓN DEL FORMULARIO WEB
            // Asignamos directamente el ID que seleccionaste en el menú desplegable "Institución avalada"
            // Esto liga a todos los atletas del Excel a esa institución con sus datos correctos ya llenados.
            $institucionIdParaAtleta = $this->institucionId;

            // Buscar Categoría con Parche de seguridad
            $categoria = $this->buscarCategoria($categoriaNombre);
            if ($categoria === null) {
                $categoria = Categoria::where('torneo_id', $this->torneoId)->first();
            }

            if ($categoria === null) {
                $this->omitidos++;
                continue;
            }

            // Guardar usando Eloquent nativo para detonar los QR vectoriales (.svg)
            $competidor = Competidor::firstOrCreate(
                [
                    'torneo_id' => $this->torneoId,
                    'categoria_id' => $categoria->id,
                    'institucion_id' => $institucionIdParaAtleta,
                    'nombres' => $nombre,
                    'ap_pat' => $apPat,
                    'ap_mat' => $apMat,
                    'fecha_nacimiento' => $fechaNacimiento,
                ],
                [
                    'torneo_id' => $this->torneoId,
                    'institucion_id' => $institucionIdParaAtleta,
                    'categoria_id' => $categoria->id,
                    'nombres' => $nombre,
                    'ap_pat' => $apPat,
                    'ap_mat' => $apMat,
                    'fecha_nacimiento' => $fechaNacimiento,
                    'sexo' => $this->normalizarSexo($sexoRaw),
                    'peso_registrado' => (float) $peso,
                    'nivel_grado' => $grado !== '' ? $grado : 'No especificado',
                    'estado' => 'inscrito',
                ]
            );

            if ($competidor->wasRecentlyCreated) {
                $this->importados++;
            } else {
                $this->omitidos++;
            }
        }
    }

    public function chunkSize(): int
    {
        return 100;
    }

    private function normalizarFila(array $row): array
    {
        $normalizada = [];
        foreach ($row as $key => $value) {
            $normalizada[(string) $key] = $value;
        }

        return $normalizada;
    }

    private function obtenerValor(array $row, array $aliases): mixed
    {
        foreach ($aliases as $alias) {
            $slug = Str::slug((string) $alias);
            foreach ($row as $key => $value) {
                if (Str::slug((string) $key) === $slug) {
                    return $value;
                }
            }
        }

        return null;
    }

    private function resolverFechaNacimiento(mixed $edad, array $row): ?string
    {
        $fecha = $this->obtenerValor($row, ['fecha_de_nacimiento', 'fecha_nacimiento', 'fecha nacimiento']);
        if ($fecha !== null && $fecha !== '') {
            return Carbon::parse((string) $fecha)->toDateString();
        }

        if (is_numeric($edad)) {
            $torneo = Torneo::find($this->torneoId);
            $base = $torneo?->fecha_torneo ?? Carbon::now();

            return Carbon::parse($base)->subYears((int) $edad)->toDateString();
        }

        return null;
    }

    private function buscarCategoria(string $categoriaNombre): ?Categoria
    {
        $query = Categoria::query()->where('torneo_id', $this->torneoId);

        if ($categoriaNombre !== '') {
            $query->where('nombre', 'like', '%'.$categoriaNombre.'%');
        }

        return $query->first();
    }

    private function normalizarSexo(mixed $valor): ?string
    {
        if ($valor === null) {
            return 'M';
        }

        $valor = Str::lower(trim((string) $valor));

        return match ($valor) {
            'masculino', 'm', 'male', 'hombre', 'varon', 'varón' => 'M',
            'femenino', 'f', 'female', 'mujer' => 'F',
            default => 'M',
        };
    }
}
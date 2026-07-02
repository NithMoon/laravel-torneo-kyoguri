<?php

namespace App\Imports;

use App\Models\Categoria;
use App\Models\Competidor;
use App\Models\Institucion;
use App\Models\Torneo;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CompetidoresImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    public int $importados = 0;

    public int $omitidos = 0;

    public function __construct(protected int $torneoId, protected int $institucionId)
    {
    }

    public function model(array $row): ?Competidor
    {
        $fila = $this->normalizarFila($row);
        $nombre = trim((string) $this->obtenerValor($fila, ['nombre', 'nombres', 'nombre completo']));
        $apPat = trim((string) $this->obtenerValor($fila, ['apellido_paterno', 'apellido paterno', 'ap_pat']));
        $apMat = trim((string) $this->obtenerValor($fila, ['apellido_materno', 'apellido materno', 'ap_mat']));
        $peso = $this->obtenerValor($fila, ['peso', 'peso_registrado', 'peso oficial']);
        $edad = $this->obtenerValor($fila, ['edad', 'edad_torneo', 'age']);
        $grado = trim((string) $this->obtenerValor($fila, ['grado', 'nivel_grado', 'nivel']));
        $institucionNombre = trim((string) $this->obtenerValor($fila, ['institucion', 'institución', 'institucion_nombre', 'institución_nombre']));
        $categoriaNombre = trim((string) $this->obtenerValor($fila, ['categoria', 'categoría', 'categoria_id', 'categoria_id']));

        if ($nombre === '' || $apPat === '' || $peso === null || $edad === null) {
            $this->omitidos++;

            return null;
        }

        if (! is_numeric($peso)) {
            $this->omitidos++;

            return null;
        }

        $fechaNacimiento = $this->resolverFechaNacimiento($edad, $fila);
        if ($fechaNacimiento === null) {
            $this->omitidos++;

            return null;
        }

        $institucionId = $this->institucionId;
        if ($institucionNombre !== '') {
            $institucion = Institucion::firstOrCreate(
                ['nombre' => $institucionNombre],
                ['responsable' => 'Importado', 'email_contacto' => null, 'telefono' => null, 'ciudad' => null]
            );
            $institucionId = $institucion->id;
        }

        $categoria = $this->buscarCategoria($categoriaNombre);
        if ($categoria === null) {
            $this->omitidos++;

            return null;
        }

        $competidor = Competidor::firstOrCreate(
            [
                'torneo_id' => $this->torneoId,
                'categoria_id' => $categoria->id,
                'institucion_id' => $institucionId,
                'nombres' => $nombre,
                'ap_pat' => $apPat,
                'ap_mat' => $apMat,
                'fecha_nacimiento' => $fechaNacimiento,
            ],
            [
                'torneo_id' => $this->torneoId,
                'institucion_id' => $institucionId,
                'categoria_id' => $categoria->id,
                'nombres' => $nombre,
                'ap_pat' => $apPat,
                'ap_mat' => $apMat,
                'fecha_nacimiento' => $fechaNacimiento,
                'sexo' => $this->normalizarSexo($this->obtenerValor($fila, ['sexo', 'genero', 'sex'])),
                'peso_registrado' => (float) $peso,
                'nivel_grado' => $grado !== '' ? $grado : 'No especificado',
                'estado' => 'inscrito',
            ]
        );

        $this->importados++;

        return $competidor;
    }

    public function batchSize(): int
    {
        return 100;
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

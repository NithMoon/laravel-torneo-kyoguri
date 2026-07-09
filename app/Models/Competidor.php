<?php

namespace App\Models;

use App\Exceptions\PagoInstitcionPendienteException;
use App\Exceptions\PesoFueraDeCategoriaException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Competidor extends Model
{
    use HasFactory;

    protected $table = 'competidores';

    protected $fillable = [
        'torneo_id', 'institucion_id', 'categoria_id', 'nombres', 'ap_pat', 'ap_mat',
        'fecha_nacimiento', 'sexo', 'peso_registrado', 'nivel_grado', 'qr_uuid',
        'qr_imagen_path', 'checked_in', 'checked_in_at', 'peso_oficial', 'estado',
        'historial_campeon', 'posicion_siembra',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'checked_in' => 'boolean',
        'historial_campeon' => 'boolean',
        'checked_in_at' => 'datetime',
        'peso_oficial' => 'decimal:2',
        'peso_registrado' => 'decimal:2',
    ];

    // Accessor moderno
    protected function nombreCompleto(): Attribute
    {
        return Attribute::make(
            get: fn () => trim("{$this->nombres} {$this->ap_pat} {$this->ap_mat}")
        );
    }

    // Accessor moderno
    protected function edadEnTorneo(): Attribute
    {
        return Attribute::make(
            get: function () {
                $fechaBase = $this->torneo?->fecha_torneo 
                    ? Carbon::parse($this->torneo->fecha_torneo) 
                    : now();
                return Carbon::parse($this->fecha_nacimiento)->diffInYears($fechaBase);
            }
        );
    }

    public function realizarCheckIn(float $pesoOficial): void
    {
        DB::transaction(function () use ($pesoOficial): void {
            $pago = Pago::where('torneo_id', $this->torneo_id)
                ->where('institucion_id', $this->institucion_id)
                ->first();

            if (! $pago || $pago->estado !== 'pagado') {
                throw new PagoInstitcionPendienteException('El pago de la institución aún no está verificado.');
            }

            if ($pesoOficial < ($this->categoria->peso_min - 0.1) || $pesoOficial > ($this->categoria->peso_max + 0.1)) {
                throw new PesoFueraDeCategoriaException('El peso oficial está fuera del rango permitido.');
            }

            $this->update([
                'checked_in' => true,
                'checked_in_at' => now(),
                'peso_oficial' => $pesoOficial,
                'estado' => 'confirmado',
            ]);
        });
    }

    public function institucion(): BelongsTo { return $this->belongsTo(Institucion::class); }
    public function torneo(): BelongsTo { return $this->belongsTo(Torneo::class); }
    public function categoria(): BelongsTo { return $this->belongsTo(Categoria::class); }
}
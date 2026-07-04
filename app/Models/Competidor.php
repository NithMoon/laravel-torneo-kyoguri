<?php

namespace App\Models;

use App\Exceptions\PagoInstitcionPendienteException;
use App\Exceptions\PesoFueraDeCategoriaException;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Competidor extends Model
{
    use HasFactory;
    
    protected $table = 'competidores';

    protected $fillable = [
        'torneo_id',
        'institucion_id',
        'categoria_id',
        'nombres',
        'ap_pat',
        'ap_mat',
        'fecha_nacimiento',
        'sexo',
        'peso_registrado',
        'nivel_grado',
        'qr_uuid',
        'qr_imagen_path',
        'checked_in',
        'checked_in_at',
        'peso_oficial',
        'estado',
        'historial_campeon',
        'posicion_siembra',
    ];

    protected $casts = [
        'fecha_nacimiento' => 'date',
        'checked_in' => 'boolean',
        'historial_campeon' => 'boolean',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $competidor): void {
            if (empty($competidor->qr_uuid)) {
                $competidor->qr_uuid = (string) Str::uuid();
            }
        });

        static::created(function (self $competidor): void {
            $path = 'qr/'.$competidor->qr_uuid.'.png';
            $image = QrCode::format('png')->size(300)->generate($competidor->qr_uuid);
            Storage::disk('public')->put($path, $image);
            $competidor->updateQuietly(['qr_imagen_path' => $path]);
        });
    }

    public function getEdadEnTorneoAttribute(): int
    {
        if (! $this->torneo || ! $this->torneo->fecha_torneo) {
            return Carbon::parse($this->fecha_nacimiento)->age;
        }

        return Carbon::parse($this->fecha_nacimiento)->diffInYears($this->torneo->fecha_torneo);
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim($this->nombres.' '.$this->ap_pat.' '.$this->ap_mat);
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

            if ($pesoOficial < $this->categoria->peso_min - 0.1 || $pesoOficial > $this->categoria->peso_max + 0.1) {
                throw new PesoFueraDeCategoriaException('El peso oficial está fuera del rango permitido para la categoría.');
            }

            $this->update([
                'checked_in' => true,
                'checked_in_at' => now(),
                'peso_oficial' => $pesoOficial,
                'estado' => 'confirmado',
            ]);
        });
    }

    public function institucion(): BelongsTo
    {
        return $this->belongsTo(Institucion::class);
    }

    public function torneo(): BelongsTo
    {
        return $this->belongsTo(Torneo::class);
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }
}

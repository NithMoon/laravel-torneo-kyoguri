<?php

namespace App\Observers;

use App\Models\Competidor;
use App\Models\Pago;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CompetidorObserver
{
    public function creating(Competidor $competidor): void
    {
        $competidor->qr_uuid = $competidor->qr_uuid ?? (string) Str::uuid();
    }

    public function created(Competidor $competidor): void
    {
        $path = 'qr/'.$competidor->qr_uuid.'.svg';
        $image = QrCode::format('svg')->size(300)->margin(1)->generate($competidor->qr_uuid);
        Storage::disk('public')->put($path, $image);
        
        $competidor->updateQuietly(['qr_imagen_path' => $path]);
        
        Pago::recalcularPago($competidor->torneo_id, $competidor->institucion_id);
    }

    public function updated(Competidor $competidor): void
    {
        Pago::recalcularPago($competidor->torneo_id, $competidor->institucion_id);
        
        if ($competidor->isDirty(['institucion_id', 'torneo_id'])) {
            Pago::recalcularPago($competidor->getOriginal('torneo_id'), $competidor->getOriginal('institucion_id'));
        }
    }

    public function deleted(Competidor $competidor): void
    {
        Pago::recalcularPago($competidor->torneo_id, $competidor->institucion_id);
    }
}
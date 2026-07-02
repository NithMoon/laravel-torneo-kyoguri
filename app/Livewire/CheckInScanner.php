<?php

namespace App\Livewire;

use App\Exceptions\PagoInstitcionPendienteException;
use App\Exceptions\PesoFueraDeCategoriaException;
use App\Models\Competidor;
use Livewire\Attributes\Locked;
use Livewire\Component;

class CheckInScanner extends Component
{
    public int $torneoId;
    public string $qrInput = '';
    public string $pesoInput = '';
    public ?string $resultado = null;
    public string $tipoResultado = '';

    public function updatedQrInput($value): void
    {
        if (strlen($value) === 36) {
            $this->procesarCheckIn();
        }
    }

    public function procesarCheckIn(): void
    {
        $competidor = Competidor::where('qr_uuid', $this->qrInput)->where('torneo_id', $this->torneoId)->first();
        if (! $competidor) {
            $this->resultado = 'No se encontró el competidor.';
            $this->tipoResultado = 'no_encontrado';
            return;
        }

        try {
            $competidor->realizarCheckIn((float) $this->pesoInput);
            $this->resultado = 'Check-in registrado correctamente.';
            $this->tipoResultado = 'exito';
            $this->dispatch('checkin-success');
            $this->reset(['qrInput', 'resultado']);
        } catch (PagoInstitcionPendienteException $e) {
            $this->resultado = $e->getMessage();
            $this->tipoResultado = 'pago_pendiente';
        } catch (PesoFueraDeCategoriaException $e) {
            $this->resultado = $e->getMessage();
            $this->tipoResultado = 'peso_invalido';
        }
    }

    public function render()
    {
        return view('livewire.check-in-scanner');
    }
}

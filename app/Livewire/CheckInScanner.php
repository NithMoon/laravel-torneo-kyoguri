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

    public function mount(int $torneoId): void
    {
        $this->torneoId = $torneoId;
    }

    public function updatedQrInput($value): void
    {
        // Limpiamos espacios o saltos de línea sucios del lector
        $limpio = trim($value);

        if (strlen($limpio) === 36) {
            $this->qrInput = $limpio;
            $this->procesarCheckIn();
        }
    }

    public function procesarCheckIn(): void
    {
        // Forzamos el trim también aquí por seguridad
        $this->qrInput = trim($this->qrInput);

        $competidor = Competidor::where('qr_uuid', $this->qrInput)
            ->where('torneo_id', $this->torneoId)
            ->first();

        if (! $competidor) {
            $this->resultado = 'No se encontró el competidor en este torneo.';
            $this->tipoResultado = 'no_encontrado';
            return;
        }

        try {
            $competidor->realizarCheckIn((float) $this->pesoInput);
            
            $this->resultado = "¡Check-in registrado correctamente para {$competidor->nombre}!";
            $this->tipoResultado = 'exito';
            
            $this->dispatch('checkin-success');
            
            // OJO: Quitamos 'resultado' de aquí para que NO se borre el mensaje verde
            $this->reset(['qrInput']); 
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

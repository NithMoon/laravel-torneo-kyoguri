<?php

namespace App\Livewire;

use App\Http\Requests\CerrarCombateRequest;
use App\Models\Combate;
use App\Models\Tatami;
use Livewire\Attributes\Poll;
use Livewire\Component;

class MarcadorTatami extends Component
{
    public int $tatamiId;
    public ?Combate $combateActual = null;
    public bool $mostrarModal = false;

    #[Poll(2000)]
    public function mount(): void
    {
        $this->combateActual = Tatami::find($this->tatamiId)->combates()->where('es_combate_activo', true)->first();
    }

    public function agregarPuntoRojo(): void
    {
        if ($this->combateActual) {
            $this->combateActual->increment('puntos_rojo');
        }
    }

    public function agregarPuntoAzul(): void
    {
        if ($this->combateActual) {
            $this->combateActual->increment('puntos_azul');
        }
    }

    public function agregarGamjeomRojo(): void
    {
        if ($this->combateActual) {
            $this->combateActual->increment('penalizaciones_rojo');
        }
    }

    public function agregarGamjeomAzul(): void
    {
        if ($this->combateActual) {
            $this->combateActual->increment('penalizaciones_azul');
        }
    }

    public function abrirModalCierre(): void
    {
        $this->mostrarModal = true;
    }

    public function confirmarCierre(string $ganador, string $motivo): void
    {
        if ($this->combateActual) {
            $this->combateActual->cerrar($ganador === 'rojo' ? 1 : 2, $motivo, (int) $this->combateActual->puntos_rojo, (int) $this->combateActual->puntos_azul, (int) $this->combateActual->penalizaciones_rojo, (int) $this->combateActual->penalizaciones_azul);
        }
    }

    public function render()
    {
        return view('livewire.marcador-tatami');
    }
}

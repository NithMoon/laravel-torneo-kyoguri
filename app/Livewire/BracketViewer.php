<?php

namespace App\Livewire;

use App\Models\Bracket;
use Livewire\Attributes\Poll;
use Livewire\Component;

class BracketViewer extends Component
{
    // Cambiado a ?int para evitar el error "Cannot assign null to property... of type int"
    public ?int $bracketId = null;
    public ?int $tatamiId = null;

    /**
     * Sincroniza el ID inicial al cargar el componente de forma segura.
     */
    public function mount($bracketId = null): void
    {
        $this->bracketId = $bracketId ? (int) $bracketId : null;
    }

    #[Poll(3000)]
    public function render()
    {
        // Traemos el bracket base con su categoría
        $bracket = Bracket::with(['categoria'])->findOrFail($this->bracketId);

        // Cargamos los combates filtrados e incluimos eager loading para los competidores
        // evitando problemas de N+1 al renderizar sus nombres completos en la vista
        $combates = $bracket->combates()
            ->with(['competidorRojo', 'competidorAzul']) 
            ->when($this->tatamiId, fn ($q) => $q->where('tatami_id', $this->tatamiId))
            ->orderBy('ronda')
            ->orderBy('posicion')
            ->get();

        $agrupados = $combates->groupBy('ronda');

        return view('livewire.bracket-viewer', compact('bracket', 'agrupados'));
    }
}

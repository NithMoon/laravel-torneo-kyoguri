<?php

namespace App\Livewire;

use App\Models\Bracket;
use Livewire\Attributes\Poll;
use Livewire\Component;

class BracketViewer extends Component
{
    public int $bracketId;
    public ?int $tatamiId = null;

    #[Poll(3000)]
    public function render()
    {
        $bracket = Bracket::with(['combates' => function ($query) {
            $query->orderBy('ronda')->orderBy('posicion');
        }, 'categoria'])->findOrFail($this->bracketId);

        $combates = $bracket->combates()->when($this->tatamiId, fn ($q) => $q->where('tatami_id', $this->tatamiId))->orderBy('ronda')->orderBy('posicion')->get();
        $agrupados = $combates->groupBy('ronda');

        return view('livewire.bracket-viewer', compact('bracket', 'agrupados'));
    }
}

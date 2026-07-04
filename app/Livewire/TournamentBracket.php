<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout; // 1. Importamos el atributo de Layout
use App\Models\Bracket;

// 2. Le decimos a Livewire 3 que use este layout para todo el componente
#[Layout('layouts.guest')]
class TournamentBracket extends Component
{
    // 3. Tipamos la variable como 'int' (entero)
    public int $categoria_id;

    // 4. Tipamos el parámetro del mount como 'int'
    public function mount(int $categoria_id)
    {
        $this->categoria_id = $categoria_id;
    }

    public function render()
    {
        // Traemos el bracket con sus combates y atletas en una sola consulta
        $bracket = Bracket::with(['combates.competidorRojo', 'combates.competidorAzul', 'combates.ganador', 'categoria'])
                          ->where('categoria_id', $this->categoria_id)
                          ->firstOrFail();

        // 5. Devolvemos la vista limpia, sin encadenar métodos
        return view('livewire.tournament.tournament-bracket', [
            'bracket' => $bracket
        ]); 
    }
}
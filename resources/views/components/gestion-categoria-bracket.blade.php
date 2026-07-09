<?php

namespace App\Livewire;

use App\Models\Categoria;
use App\Models\Bracket;
use App\Models\Combate;
use App\Models\PosicionFinal; // Importamos el modelo para el podio
use Livewire\Component;
use Livewire\Attributes\On; 

class GestionCategoriaBracket extends Component
{
    public Categoria $categoria;
    public ?int $bracketActivoId = null;

    protected $listeners = ['combate-actualizado' => 'actualizarMarcadores']; 

    public function mount(Categoria $categoria)
    {
        $this->categoria = $categoria;
        
        if ($this->categoria->brackets()->exists()) {
            $this->bracketActivoId = $this->categoria->brackets()->first()->id;
        }
    }

    #[On('combate-actualizado')]
    public function actualizarMarcadores()
    {
        $this->categoria->unsetRelation('brackets');
        $this->categoria->refresh(); 
    }

    public function generarBracket()
    {
        $competidores = $this->categoria->competidores()->where('check_in', true)->get();
        
        if ($competidores->count() < 2) {
            $this->dispatch('notificacion', tipo: 'error', mensaje: 'No hay suficientes competidores con check-in.');
            return;
        }

        $bracket = Bracket::create([
            'categoria_id' => $this->categoria->id,
            'codigo_grupo' => 'A',
            'tipo' => 'eliminacion',
            'total_posiciones' => 8, 
            'total_rondas' => 3,     
            'estado' => 'pendiente',
        ]);

        $this->bracketActivoId = $bracket->id;
        $this->categoria->refresh();
        
        $this->dispatch('notificacion', tipo: 'exito', mensaje: 'Gráfica generada correctamente.');
    }

    public function setBracketActivo($id)
    {
        $this->bracketActivoId = $id;
    }

    public function render()
    {
        $bracketSeleccionado = null;
        $posicionesFinales = collect();
        $bracketFinalizado = false;

        if ($this->bracketActivoId) {
            $bracketSeleccionado = Bracket::with(['combates' => function($q) {
                $q->with(['competidorRojo', 'competidorAzul'])->orderBy('id', 'asc');
            }])->find($this->bracketActivoId);

            // Si el bracket existe y su estado en BD cambió a finalizado
            if ($bracketSeleccionado && $bracketSeleccionado->estado === 'finalizado') {
                $bracketFinalizado = true;

                // Recuperamos las posiciones finales registradas de esta categoría
                $posicionesFinales = PosicionFinal::where('categoria_id', $this->categoria->id)
                    ->with('competidor')
                    ->orderBy('posicion', 'asc')
                    ->get();
            }
        }

        return view('livewire.gestion-categoria-bracket', [
            'brackets' => Bracket::where('categoria_id', $this->categoria->id)->get(),
            'bracketSeleccionado' => $bracketSeleccionado,
            'posicionesFinales' => $posicionesFinales, // Enviado a la vista
            'bracketFinalizado' => $bracketFinalizado, // Bandera para bloquear el botón
            
            'combatesActivos' => Combate::where('categoria_id', $this->categoria->id)
                                        ->where('estado', 'en_progreso')
                                        ->with(['competidorRojo', 'competidorAzul', 'tatami'])
                                        ->get(),
            'proximosCombates' => Combate::where('categoria_id', $this->categoria->id)
                                         ->whereIn('estado', ['pendiente', 'en_llamado'])
                                         ->with(['competidorRojo', 'competidorAzul'])
                                         ->orderBy('ronda', 'asc')
                                         ->limit(10)
                                         ->get(),
        ])->layout('layouts.app'); 
    }
}
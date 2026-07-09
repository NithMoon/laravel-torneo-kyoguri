<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On; 
use App\Models\Combate;
use App\Services\BracketGenerator; // IMPORTANTE: Importamos tu servicio de brackets

class EditarCombateModal extends Component
{
    public $isOpen = false;
    public $combateId;
    public $combate; 
    
    // Campos del formulario
    public $puntos_azul;
    public $puntos_rojo;
    public $ganador_id;
    public $estado;
    public $tatami_id;

    protected $listeners = ['editar-combate' => 'abrirModal'];

    #[On('editar-combate')]
    public function abrirModal($id)
    {
        $this->combateId = $id;
        $this->combate = Combate::with(['competidorAzul', 'competidorRojo'])->findOrFail($id);
        
        $this->puntos_azul = $this->combate->puntos_azul ?? 0;
        $this->puntos_rojo = $this->combate->puntos_rojo ?? 0;
        $this->ganador_id = $this->combate->ganador_id;
        $this->estado = $this->combate->estado;
        $this->tatami_id = $this->combate->tatami_id;

        $this->isOpen = true;
    }

    public function cerrarModal()
    {
        $this->isOpen = false;
        $this->reset(['combateId', 'combate', 'puntos_azul', 'puntos_rojo', 'ganador_id', 'estado', 'tatami_id']);
    }

    public function guardar()
    {
        $this->validate([
            'puntos_azul' => 'required|integer|min:0',
            'puntos_rojo' => 'required|integer|min:0',
            'estado' => 'required|in:pendiente,en_progreso,finalizado',
            'ganador_id' => 'nullable|integer',
            'tatami_id' => 'nullable|integer'
        ]);

        // 1. Buscamos el combate a gestionar
        $combateActualizar = Combate::findOrFail($this->combateId);

        // 2. Si el estado es finalizado, ejecutamos el método cerrar() de tu modelo
        if ($this->estado === 'finalizado') {
            
            // Determinamos el ganador relativo que espera tu método cerrar() (1 = Rojo, 2 = Azul)
            // Primero validamos si el usuario seleccionó uno explícitamente en el modal
            $ganadorIdParam = 1; // Por defecto Rojo
            
            if (!empty($this->ganador_id)) {
                $ganadorIdParam = ($this->ganador_id == $combateActualizar->competidor_rojo_id) ? 1 : 2;
            } else {
                // Si no se seleccionó, desempatamos automáticamente por puntos
                $ganadorIdParam = ($this->puntos_rojo > $this->puntos_azul) ? 1 : 2;
            }

            // Definimos un motivo por defecto o puedes mapearlo si tienes un input para ello
            $motivo = ($this->puntos_rojo === $this->puntos_azul) ? 'superioridad' : 'puntos';

            // Invocamos el método de tu modelo con todos sus parámetros necesarios
            $combateActualizar->cerrar(
                $ganadorIdParam,
                $motivo,
                $this->puntos_rojo,
                $this->puntos_azul,
                $combateActualizar->penalizaciones_rojo ?? 0, // Mantenemos los existentes o añade inputs si los necesitas
                $combateActualizar->penalizaciones_azul ?? 0
            );

            // Si se actualizó el tatami desde el modal, lo guardamos también
            if ($this->tatami_id !== $combateActualizar->tatami_id) {
                $combateActualizar->update(['tatami_id' => $this->tatami_id]);
            }

        } else {
            // 3. Si sólo se cambió a "en_progreso" o se editó el tatami sin finalizar el combate
            $combateActualizar->update([
                'puntos_azul' => $this->puntos_azul,
                'puntos_rojo' => $this->puntos_rojo,
                'estado' => $this->estado,
                'tatami_id' => $this->tatami_id,
            ]);
        }

        // Emitimos el evento global para actualizar la cuadrícula (Frontend) al instante
        $this->dispatch('combate-actualizado'); 

        $this->cerrarModal();
    }

    public function render()
    {
        return view('livewire.editar-combate-modal');
    }
}
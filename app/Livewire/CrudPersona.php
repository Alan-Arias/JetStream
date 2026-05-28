<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Persona;
use Illuminate\Validation\Rule;

class CrudPersona extends Component
{
    public $isOpen = false;      // ← ESTA ES LA QUE FALTABA
    public $persona_id = null;
    public $nombre = '';
    public $apellido = '';
    public $email = '';
    public $personas = [];

    // Carga la lista de personas
    public function mount()
    {
        $this->personas = Persona::all();
    }

    // Editar
    public function edit($id)
    {
        return redirect()->route('personas.edit', $id);
    }

    // Eliminar
    public function delete($id)
    {
        Persona::findOrFail($id)->delete();
        session()->flash('message', 'Persona eliminada correctamente.');
        $this->personas = Persona::all();
    }

    public function render()
    {
        return view('livewire.crud-persona');
    }
}
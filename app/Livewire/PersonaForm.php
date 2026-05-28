<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Persona;
use Illuminate\Validation\Rule;

class PersonaForm extends Component
{
    public $persona;

    public function mount($id = null)
    {
        $this->persona = $id ? Persona::findOrFail($id) : new Persona();
    }

    public function store()
    {
        $this->validate([
            'persona.nombre'   => 'required|string|max:255',
            'persona.apellido' => 'required|string|max:255',
            'persona.email'    => ['required', 'email', Rule::unique('personas', 'email')->ignore($this->persona->id)],
        ]);

        $this->persona->save();

        return redirect()->route('personas.index')
            ->with('message', $this->persona->wasRecentlyCreated 
                ? 'Persona creada correctamente.' 
                : 'Persona actualizada correctamente.');
    }

    public function render()
    {
        return view('personas.form');
    }
}
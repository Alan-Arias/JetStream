<?php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::all();
        return view('personas.index', compact('personas'));
    }
    public function edit($id)
    {
        $persona = Persona::findOrFail($id);
        return view('personas.form', compact('persona'));
    }

    public function create()
    {
        $persona = new \App\Models\Persona(); // ← ESTO ES OBLIGATORIO
        return view('personas.form', compact('persona'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:personas,email',
        ]);

        Persona::create($request->all());

        return redirect()->route('personas.index')->with('message', 'Creado correctamente');
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:personas,email,'.$id,
        ]);

        Persona::findOrFail($id)->update($request->all());

        return redirect()->route('personas.index')->with('message', 'Actualizado correctamente');
    }

    public function destroy($id)
    {
        Persona::findOrFail($id)->delete();
        return back()->with('message', 'Eliminado correctamente');
    }
}
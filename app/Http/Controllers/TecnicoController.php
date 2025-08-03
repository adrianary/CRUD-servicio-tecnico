<?php

namespace App\Http\Controllers;

use App\Models\Tecnico;
use Illuminate\Http\Request;

class TecnicoController extends Controller
{
    public function index()
    {
        $tecnicos = Tecnico::latest()->paginate(10);
        return view('tecnicos.index', compact('tecnicos'));
    }

    public function create()
    {
        return view('tecnicos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'especialidad' => 'required|string|max:255',
            'telefono' => 'required|string|max:255',     
            'email' => 'nullable|email|max:255',
            'foto' => 'nullable|string|max:255',
        ]);

        Tecnico::create($data);

        return redirect()->route('tecnicos.index')->with('success', 'Técnico creado correctamente.');
    }

    public function show(Tecnico $tecnico)
    {
        return view('tecnicos.show', compact('tecnico'));
    }

    public function edit(Tecnico $tecnico)
    {
        return view('tecnicos.edit', compact('tecnico'));
    }

    public function update(Request $request, Tecnico $tecnico)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'especialidad' => 'required|string|max:255', 
            'telefono' => 'required|string|max:255',     
            'email' => 'nullable|email|max:255',
        ]);

        $tecnico->update($data);

        return redirect()->route('tecnicos.index')->with('success', 'Técnico actualizado correctamente.');
    }

    public function destroy(Tecnico $tecnico)
    {
        $tecnico->delete();
        return redirect()->route('tecnicos.index')->with('success', 'Técnico eliminado correctamente.');
    }
}


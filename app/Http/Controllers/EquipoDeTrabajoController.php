<?php

namespace App\Http\Controllers;

use App\Models\EquipoDeTrabajo;
use App\Models\EquipoTecnico;
use App\Models\Tecnico;
use App\Models\Vehiculo;
use Illuminate\Http\Request;

class EquipoDeTrabajoController extends Controller
{
public function index()
{
    $equipos = \App\Models\EquipoDeTrabajo::with('tecnicos', 'vehiculo')->get();
    return view('equipos.index', compact('equipos'));
}


    public function create()
    {
        $tecnicos = Tecnico::all();
        $vehiculos = Vehiculo::all();

        return view('equipos.create', compact('tecnicos', 'vehiculos'));
    }

    public function store(Request $request)
{
    $request->validate([
        'equipo' => 'required|string|max:100',
        'tecnicos' => 'required|array|min:1',
        'tecnicos.*' => 'exists:tecnicos,id',
        'vehiculo_id' => 'nullable|exists:vehiculos,id',
    ]);

    
    $equipo = EquipoDeTrabajo::create([
        'equipo' => $request->equipo,
        'vehiculo_id' => $request->vehiculo_id,
    ]);

    
    $equipo->tecnicos()->attach($request->tecnicos);

    return redirect()->route('equipos.index')->with('success', 'Equipo de trabajo creado correctamente.');
}



    public function edit(EquipoDeTrabajo $equipo)
{
    $tecnicos = \App\Models\Tecnico::all();
    $vehiculos = \App\Models\Vehiculo::all();
    $tecnicosSeleccionados = $equipo->tecnicos->pluck('id')->toArray();
    $vehiculoAsignado = optional($equipo->vehiculo)->id;

    return view('equipos.edit', compact('equipo', 'tecnicos', 'vehiculos', 'tecnicosSeleccionados', 'vehiculoAsignado'));
}

public function update(Request $request, EquipoDeTrabajo $equipo)
{
    $request->validate([
        'equipo' => 'required|string|max:100',
        'tecnicos' => 'required|array|min:1',
        'tecnicos.*' => 'exists:tecnicos,id',
        'vehiculo_id' => 'nullable|exists:vehiculos,id',
    ]);

    
    $equipo->update([
        'equipo' => $request->equipo,
        'vehiculo_id' => $request->vehiculo_id,
    ]);

    $equipo->tecnicos()->sync($request->tecnicos);

    return redirect()->route('equipos.index')->with('success', 'Equipo actualizado correctamente.');
}



 public function show($id)
{
    $equipo = \App\Models\EquipoDeTrabajo::with('tecnicos', 'vehiculo')->findOrFail($id);
    return view('equipos.show', compact('equipo'));
}
    public function destroy(EquipoDeTrabajo $equipo)
    {
        $equipo->delete();
        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado.');
    }
}


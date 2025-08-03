<?php

namespace App\Http\Controllers;

use App\Models\OrdenTrabajo;
use App\Models\Cliente;
use App\Models\EquipoDeTrabajo;
use Illuminate\Http\Request;

class OrdenTrabajoController extends Controller
{
    public function index()
    {
        $ordenes = OrdenTrabajo::with('cliente', 'equipoDeTrabajo.tecnicos', 'equipoDeTrabajo.vehiculo')->latest()->paginate(10);
        return view('ordenes.index', compact('ordenes'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        $equipos = EquipoDeTrabajo::with(['tecnicos', 'vehiculo'])->get();
        return view('ordenes.create', compact('clientes', 'equipos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'estado' => 'required|string',
            'fecha_creacion' => 'required|date',
            'cliente_id' => 'required|exists:clientes,id',
            'equipo_de_trabajo_id' => 'nullable|exists:equipo_de_trabajos,id',
            'tarea_realizar' => 'nullable|string|max:1000',
        ]);

        OrdenTrabajo::create($data);

        return redirect()->route('ordenes.index')->with('success', 'Orden de trabajo creada correctamente.');
    }

public function show($id)
{
    $orden = \App\Models\OrdenTrabajo::with([
        'cliente',
        'equipoDeTrabajo.tecnicos',
        'equipoDeTrabajo.vehiculo'
    ])->findOrFail($id);

    return view('ordenes.show', compact('orden'));
}


    public function edit(OrdenTrabajo $orden)
    {
        $clientes = Cliente::all();
        $equipos = EquipoDeTrabajo::with(['tecnicos', 'vehiculo'])->get();
        return view('ordenes.edit', compact('orden', 'clientes', 'equipos'));
    }

    public function update(Request $request, OrdenTrabajo $orden)
    {
        $data = $request->validate([
            'estado' => 'required|string',
            'fecha_creacion' => 'required|date',
            'cliente_id' => 'required|exists:clientes,id',
            'equipo_de_trabajo_id' => 'nullable|exists:equipo_de_trabajos,id',
            'tarea_realizar' => 'nullable|string|max:1000',
        ]);

        $orden->update($data);

        return redirect()->route('ordenes.index')->with('success', 'Orden de trabajo actualizada correctamente.');
    }
public function destroy(OrdenTrabajo $orden)
{
    try {
        $orden->delete();
        return redirect()->route('ordenes.index')->with('success', 'Orden de trabajo eliminada correctamente.');
    } catch (\Throwable $e) {
        return redirect()->route('ordenes.index')->with('error', 'No se pudo eliminar la orden: ' . $e->getMessage());
    }
}
    
}

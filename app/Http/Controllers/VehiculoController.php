<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; 
use Illuminate\Validation\Rule;
use Illuminate\Support\Str; 

class VehiculoController extends Controller
{
    public function index()
    {
        $vehiculos = Vehiculo::paginate(10);
        return view('vehiculos.index', compact('vehiculos'));
    }

    public function create()
    {
        return view('vehiculos.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'patente' => 'nullable|string|max:20|unique:vehiculos,patente',
            'anio' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'imagen_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', 
            'imagen_url' => 'nullable|url|max:255', 
        ]);

        $imagePath = null;

        
        if ($request->hasFile('imagen_file')) {
            $imagePath = $request->file('imagen_file')->store('public/vehiculos');
            $imagePath = Str::replaceFirst('public/', '', $imagePath); 
        } elseif (!empty($validatedData['imagen_url'])) {
            $imagePath = $validatedData['imagen_url'];
        }

        Vehiculo::create([
            'marca' => $validatedData['marca'],
            'modelo' => $validatedData['modelo'],
            'patente' => $validatedData['patente'],
            'anio' => $validatedData['anio'],
            'imagen' => $imagePath,
        ]);

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo creado correctamente.');
    }

    public function show(Vehiculo $vehiculo)
    {
        return view('vehiculos.show', compact('vehiculo'));
    }

    public function edit(Vehiculo $vehiculo)
    {
        return view('vehiculos.edit', compact('vehiculo'));
    }

    public function update(Request $request, Vehiculo $vehiculo)
    {
        $validatedData = $request->validate([
            'marca' => 'required|string|max:255',
            'modelo' => 'required|string|max:255',
            'patente' => ['nullable', 'string', 'max:20', Rule::unique('vehiculos')->ignore($vehiculo->id)],
            'anio' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'imagen_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'imagen_url' => 'nullable|url|max:255',
            'eliminar_imagen_actual' => 'boolean', 
        ]);

        $imagePath = $vehiculo->imagen; 

        if ($request->hasFile('imagen_file')) {
            
            if ($vehiculo->imagen && !Str::startsWith($vehiculo->imagen, 'http://') && !Str::startsWith($vehiculo->imagen, 'https://')) {
                Storage::delete('public/' . $vehiculo->imagen);
            }
            $imagePath = $request->file('imagen_file')->store('public/vehiculos');
            $imagePath = Str::replaceFirst('public/', '', $imagePath);
        } elseif (!empty($validatedData['imagen_url'])) {
           
            if ($vehiculo->imagen && !Str::startsWith($vehiculo->imagen, 'http://') && !Str::startsWith($vehiculo->imagen, 'https://')) {
                Storage::delete('public/' . $vehiculo->imagen);
            }
            $imagePath = $validatedData['imagen_url'];
        } elseif ($request->boolean('eliminar_imagen_actual')) {
             if ($vehiculo->imagen && !Str::startsWith($vehiculo->imagen, 'http://') && !Str::startsWith($vehiculo->imagen, 'https://')) {
                Storage::delete('public/' . $vehiculo->imagen);
            }
            $imagePath = null;
        }


        $vehiculo->update([
            'marca' => $validatedData['marca'],
            'modelo' => $validatedData['modelo'],
            'patente' => $validatedData['patente'],
            'anio' => $validatedData['anio'],
            'imagen' => $imagePath,
        ]);

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado correctamente.');
    }

    public function destroy(Vehiculo $vehiculo)
    {
       
        if ($vehiculo->imagen && !Str::startsWith($vehiculo->imagen, 'http://') && !Str::startsWith($vehiculo->imagen, 'https://')) {
            Storage::delete('public/' . $vehiculo->imagen);
        }
        $vehiculo->delete();
        return redirect()->route('vehiculos.index')->with('success', 'Vehículo eliminado correctamente.');
    }
}

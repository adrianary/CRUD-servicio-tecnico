@extends('layouts.app')

@section('title', 'Vehículos')

@section('content')

@include('partials.back-to-dashboard')


    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Vehículos</h2>
        <a href="{{ route('vehiculos.create') }}" class="btn btn-primary">Nuevo Vehículo</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($vehiculos->count())
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Marca</th>
                    <th>Modelo</th>
                    <th>Patente</th>
                    <th>Año</th>
                    <th>Imagen</th> <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vehiculos as $vehiculo)
                    <tr>
                        <td>{{ $vehiculo->id }}</td>
                        <td>{{ $vehiculo->marca ?? 'N/D' }}</td>
                        <td>{{ $vehiculo->modelo }}</td>
                        <td>{{ $vehiculo->patente ?? 'N/D' }}</td>
                        <td>{{ $vehiculo->anio ?? 'N/D' }}</td>
                        <td>
                            @if($vehiculo->imagen)
                                @php
                                    $imageUrl = $vehiculo->imagen;
                                    // Comprobación: si la cadena NO empieza con 'http' o 'https',
                                    // asumimos que es una ruta local y la convertimos a URL pública.
                                    if (!Str::startsWith($imageUrl, 'http://') && !Str::startsWith($imageUrl, 'https://')) {
                                        $imageUrl = asset('storage/' . $vehiculo->imagen);
                                    }
                                @endphp
                                <img src="{{ $imageUrl }}" alt="Imagen del Vehículo" style="max-width: 80px; height: auto;">
                            @else
                                <span class="text-muted">Sin imagen</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('vehiculos.show', $vehiculo) }}" class="btn btn-sm btn-info">Ver</a>
                            <a href="{{ route('vehiculos.edit', $vehiculo) }}" class="btn btn-sm btn-warning">Editar</a>
                            <form action="{{ route('vehiculos.destroy', $vehiculo) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar vehículo?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Borrar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $vehiculos->links() }}
    @else
        <p>No hay vehículos cargados.</p>
    @endif
@endsection

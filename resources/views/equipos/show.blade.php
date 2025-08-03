@extends('layouts.app')

@section('title', 'Detalle de Equipo de Trabajo')

@section('content')

@include('partials.back-to-index')

<h2>Detalle del Equipo de Trabajo</h2>

<div class="card mb-4">
    <div class="card-header">
        Equipo: {{ $equipo->equipo }}
    </div>
    <div class="card-body">
        <h5 class="mb-2">Técnicos asignados:</h5>
        @if ($equipo->tecnicos && $equipo->tecnicos->count())
            <ul>
                @foreach ($equipo->tecnicos as $tecnico)
                    <li>{{ $tecnico->nombre }} ({{ $tecnico->especialidad }})</li>
                @endforeach
            </ul>
        @else
            <p class="text-muted">No hay técnicos asignados a este equipo.</p>
        @endif

        <hr>

        <h5 class="mb-2">Vehículo asignado:</h5>
        @if ($equipo->vehiculo)
            <p><strong>Marca:</strong> {{ $equipo->vehiculo->marca }}</p>
            <p><strong>Modelo:</strong> {{ $equipo->vehiculo->modelo }}</p>
            <p><strong>Patente:</strong> {{ $equipo->vehiculo->patente }}</p>
            <p><strong>Año:</strong> {{ $equipo->vehiculo->anio }}</p>
            @if ($equipo->vehiculo->imagen)
                <p><strong>Imagen:</strong><br>
                    <img src="{{ Str::startsWith($equipo->vehiculo->imagen, 'http') ? $equipo->vehiculo->imagen : asset('storage/' . $equipo->vehiculo->imagen) }}"
                         alt="Imagen del vehículo" width="200">
                </p>
            @endif
        @else
            <p class="text-muted">No hay vehículo asignado a este equipo.</p>
        @endif
    </div>
</div>

@endsection

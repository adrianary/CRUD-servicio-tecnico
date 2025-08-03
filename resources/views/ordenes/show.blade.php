@extends('layouts.app')

@section('title', 'Detalle de Orden de Trabajo')

@section('content')

@include('partials.back-to-index')

<h2>Detalle de Orden de Trabajo</h2>

<div class="card mb-4">
    <div class="card-header">
        Orden N° {{ $orden->numero_de_orden ?? $orden->id }}
    </div>
    <div class="card-body">
        <p><strong>Estado:</strong> {{ $orden->estado }}</p>

        <p><strong>Fecha de creación:</strong> {{ \Carbon\Carbon::parse($orden->fecha_creacion)->format('d/m/Y') }}</p>

        <p><strong>Cliente:</strong>
            @if($orden->cliente)
                {{ $orden->cliente->nombre }} {{ $orden->cliente->apellido }}
            @else
                <em>No asignado</em>
            @endif
        </p>

        <p><strong>Tarea a realizar:</strong> {{ $orden->tarea_realizar ?? '-' }}</p>
    </div>
</div>

@if ($orden->equipoDeTrabajo)
    <div class="card mb-4">
        <div class="card-header">
            Equipo de Trabajo: {{ $orden->equipoDeTrabajo->equipo }}
        </div>
        <div class="card-body">
            <h5 class="mb-2">Técnicos asignados:</h5>
            @php
                $tecnicos = $orden->equipoDeTrabajo->tecnicos;
            @endphp
            @if($tecnicos && $tecnicos->count())
                <ul>
                    @foreach($tecnicos as $tecnico)
                        <li>{{ $tecnico->nombre }} ({{ $tecnico->especialidad }})</li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">No hay técnicos asignados a este equipo.</p>
            @endif

            <hr>

            <h5 class="mb-2">Vehículo asignado:</h5>
            @php
                $vehiculo = $orden->equipoDeTrabajo->vehiculo;
            @endphp

            @if ($vehiculo)
                <p><strong>Marca:</strong> {{ $vehiculo->marca }}</p>
                <p><strong>Modelo:</strong> {{ $vehiculo->modelo }}</p>
                <p><strong>Patente:</strong> {{ $vehiculo->patente }}</p>
                <p><strong>Año:</strong> {{ $vehiculo->anio }}</p>
                @if ($vehiculo->imagen)
                    <p><strong>Imagen:</strong><br>
                        <img src="{{ Str::startsWith($vehiculo->imagen, 'http') ? $vehiculo->imagen : asset('storage/' . $vehiculo->imagen) }}" alt="Vehículo" width="200">
                    </p>
                @endif
            @else
                <p class="text-muted">No hay vehículo asignado al equipo.</p>
            @endif
        </div>
    </div>
@else
    <div class="alert alert-warning">No hay equipo de trabajo asignado a esta orden.</div>
@endif

@endsection

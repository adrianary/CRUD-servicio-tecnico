@extends('layouts.app')

@section('title', 'Órdenes de Trabajo')

@section('content')
@include('partials.back-to-dashboard')

<h2>Órdenes de Trabajo</h2>

<a href="{{ route('ordenes.create') }}" class="btn btn-primary mb-3">Nueva Orden</a>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($ordenes->isEmpty())
    <p>No hay órdenes de trabajo cargadas.</p>
@else
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Equipo de Trabajo</th>
                <th>Técnicos Asignados</th>
                <th>Estado</th>
                <th>Fecha de Creación</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ordenes as $orden)
                <tr>
                    <td>{{ $orden->id }}</td>
                    <td>
                        @if($orden->cliente)
                            {{ $orden->cliente->nombre }} {{ $orden->cliente->apellido }}
                        @else
                            <em>No asignado</em>
                        @endif
                    </td>
                    <td>
                        @if($orden->equipoDeTrabajo)
                            {{ $orden->equipoDeTrabajo->equipo }}
                        @else
                            <em>No asignado</em>
                        @endif
                    </td>
                    <td>
                        @if ($orden->equipoDeTrabajo && $orden->equipoDeTrabajo->tecnicos->count())
                            <ul class="mb-0">
                                @foreach ($orden->equipoDeTrabajo->tecnicos as $tecnico)
                                    <li>{{ $tecnico->nombre }}</li>
                                @endforeach
                            </ul>
                        @else
                            <em>No asignados</em>
                        @endif
                    </td>
                    <td>{{ $orden->estado }}</td>
                    <td>{{ \Carbon\Carbon::parse($orden->fecha_creacion)->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('ordenes.show', $orden) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('ordenes.edit', $orden) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('ordenes.destroy', $orden) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Estás seguro de que deseas borrar esta orden?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

@endsection

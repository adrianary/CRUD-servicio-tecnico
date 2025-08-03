@extends('layouts.app')

@section('title', 'Equipos de Trabajo')

@section('content')

@include('partials.back-to-dashboard')

<h2>Listado de Equipos de Trabajo</h2>

<a href="{{ route('equipos.create') }}" class="btn btn-primary mb-3">Crear nuevo equipo</a>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($equipos->isEmpty())
    <p>No hay equipos de trabajo cargados.</p>
@else
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Equipo</th>
                <th>Técnicos Asignados</th>
                <th>Vehículo Asignado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($equipos as $equipo)
                <tr>
                    <td>{{ $equipo->id }}</td>
                    <td>{{ $equipo->equipo }}</td>
                    <td>
                        @if ($equipo->tecnicos && $equipo->tecnicos->count())
                            <ul class="mb-0">
                                @foreach ($equipo->tecnicos as $tecnico)
                                    <li>{{ $tecnico->nombre }} ({{ $tecnico->especialidad }})</li>
                                @endforeach
                            </ul>
                        @else
                            <em>No asignados</em>
                        @endif
                    </td>
                    <td>
                        @if ($equipo->vehiculo)
                            {{ $equipo->vehiculo->marca }} {{ $equipo->vehiculo->modelo }} ({{ $equipo->vehiculo->patente }})
                        @else
                            <em>No asignado</em>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('equipos.show', $equipo) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('equipos.edit', $equipo) }}" class="btn btn-warning btn-sm">Editar</a>
                        <form action="{{ route('equipos.destroy', $equipo) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('¿Estás seguro de que deseas borrar este equipo?');">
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

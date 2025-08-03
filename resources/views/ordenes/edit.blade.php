@extends('layouts.app')

@section('title', 'Editar Orden de Trabajo')

@section('content')

<h2>Editar Orden</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('ordenes.update', $orden) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Estado</label>
        <select name="estado" class="form-select" required>
            @foreach (['Creado', 'En proceso', 'Completado', 'Cancelado'] as $estado)
                <option value="{{ $estado }}" {{ $orden->estado === $estado ? 'selected' : '' }}>{{ $estado }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Fecha de creación</label>
        <input type="date" name="fecha_creacion" class="form-control" value="{{ $orden->fecha_creacion }}" required>
    </div>

    <div class="mb-3">
        <label>Cliente</label>
        <select name="cliente_id" class="form-select" required>
            @foreach ($clientes as $cliente)
                <option value="{{ $cliente->id }}" {{ $orden->cliente_id == $cliente->id ? 'selected' : '' }}>
                    {{ $cliente->nombre }} {{ $cliente->apellido }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Equipo de Trabajo</label>
        <select name="equipo_de_trabajo_id" class="form-select">
            <option value="">-- Seleccionar equipo --</option>
            @foreach ($equipos as $equipo)
                <option value="{{ $equipo->id }}" {{ $orden->equipo_de_trabajo_id == $equipo->id ? 'selected' : '' }}>
                    {{ $equipo->equipo }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Tarea a realizar</label>
        <textarea name="tarea_realizar" class="form-control" rows="3">{{ $orden->tarea_realizar }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Actualizar Orden</button>
     <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection

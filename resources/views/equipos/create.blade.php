@extends('layouts.app')

@section('title', 'Crear Equipo de Trabajo')

@section('content')

<h2>Crear Equipo de Trabajo</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('equipos.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="equipo" class="form-label">Nombre del Equipo</label>
        <input type="text" name="equipo" id="equipo" class="form-control" required>
    </div>

    <div class="mb-3">
        <label for="tecnicos" class="form-label">Técnicos</label>
        <select name="tecnicos[]" id="tecnicos" class="form-select" multiple required>
            @foreach ($tecnicos as $tecnico)
                <option value="{{ $tecnico->id }}">{{ $tecnico->nombre }} ({{ $tecnico->especialidad }})</option>
            @endforeach
        </select>
        <small>Usá Ctrl o Shift para seleccionar varios.</small>
    </div>

    <div class="mb-3">
        <label for="vehiculo_id" class="form-label">Vehículo</label>
      <select name="vehiculo_id" class="form-select">
    <option value="">-- Seleccionar vehículo --</option>
    @foreach ($vehiculos as $vehiculo)
        <option value="{{ $vehiculo->id }}"
            {{ old('vehiculo_id', $equipo->vehiculo_id ?? '') == $vehiculo->id ? 'selected' : '' }}>
            {{ $vehiculo->marca }} {{ $vehiculo->modelo }} ({{ $vehiculo->patente }})
        </option>
    @endforeach
</select>
    </div>

    <button type="submit" class="btn btn-primary">Guardar Equipo</button>
     <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection



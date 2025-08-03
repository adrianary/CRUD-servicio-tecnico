@extends('layouts.app')

@section('title', 'Editar Equipo de Trabajo')

@section('content')

<h2>Editar Equipo de Trabajo</h2>

<form action="{{ route('equipos.update', $equipo) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="equipo" class="form-label">Nombre del Equipo</label>
        <input type="text" name="equipo" id="equipo" class="form-control" value="{{ old('equipo', $equipo->equipo) }}" required>
    </div>

    <div class="mb-3">
        <label for="tecnicos" class="form-label">Técnicos</label>
        <select name="tecnicos[]" id="tecnicos" class="form-select" multiple required>
            @foreach ($tecnicos as $tecnico)
                <option value="{{ $tecnico->id }}"
                    {{ in_array($tecnico->id, $tecnicosSeleccionados) ? 'selected' : '' }}>
                    {{ $tecnico->nombre }} ({{ $tecnico->especialidad }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="vehiculo_id" class="form-label">Vehículo</label>
        <select name="vehiculo_id" id="vehiculo_id" class="form-select">
            <option value="">-- Sin vehículo --</option>
            @foreach ($vehiculos as $vehiculo)
                <option value="{{ $vehiculo->id }}"
                    {{ $vehiculo->id == $vehiculoAsignado ? 'selected' : '' }}>
                    {{ $vehiculo->marca }} {{ $vehiculo->modelo }} ({{ $vehiculo->patente }})
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">Guardar cambios</button>
    <a href="{{ route('equipos.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection


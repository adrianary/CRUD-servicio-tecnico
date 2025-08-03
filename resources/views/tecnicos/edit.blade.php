@extends('layouts.app')

@section('title', 'Editar Técnico')

@section('content')

    <h2>Editar Técnico</h2>

    <form action="{{ route('tecnicos.update', $tecnico) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre', $tecnico->nombre) }}" required>
            @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="especialidad" class="form-label">Especialidad</label>
            <input type="text" name="especialidad" id="especialidad" class="form-control" value="{{ old('especialidad', $tecnico->especialidad) }}">
            @error('especialidad') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" name="telefono" id="telefono" class="form-control" value="{{ old('telefono', $tecnico->telefono) }}">
            @error('telefono') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $tecnico->email) }}">
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>


        <button type="submit" class="btn btn-primary">Actualizar Técnico</button>
        <a href="{{ route('tecnicos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection

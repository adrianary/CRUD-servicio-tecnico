@extends('layouts.app')

@section('title', 'Nuevo Técnico')

@section('content')

    <h2>Registrar Nuevo Técnico</h2>

    <form action="{{ route('tecnicos.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label> {{-- Agregué for y class --}}
            <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required> {{-- Añadí id y old() --}}
            @error('nombre') <div class="text-danger">{{ $message }}</div> @enderror {{-- Para mostrar errores de validación --}}
        </div>

        <div class="mb-3">
            <label for="especialidad" class="form-label">Especialidad</label>
            <input type="text" name="especialidad" id="especialidad" class="form-control" value="{{ old('especialidad') }}">
            @error('especialidad') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="text" name="telefono" id="telefono" class="form-control" value="{{ old('telefono') }}">
            @error('telefono') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}">
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-success">Guardar Técnico</button> {{-- Agregué type="submit" --}}
        <a href="{{ route('tecnicos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection

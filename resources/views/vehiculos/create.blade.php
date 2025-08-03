@extends('layouts.app')

@section('title', 'Crear Nuevo Vehículo')

@section('content')
    <h2>Crear Nuevo Vehículo</h2>

    <form action="{{ route('vehiculos.store') }}" method="POST" enctype="multipart/form-data"> {{-- Volvemos a añadir enctype --}}
        @csrf

        <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" name="marca" id="marca" class="form-control @error('marca') is-invalid @enderror" value="{{ old('marca') }}">
            @error('marca') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="modelo" class="form-label">Modelo</label>
            <input type="text" name="modelo" id="modelo" class="form-control @error('modelo') is-invalid @enderror" value="{{ old('modelo') }}" required>
            @error('modelo') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="patente" class="form-label">Patente</label>
            <input type="text" name="patente" id="patente" class="form-control @error('patente') is-invalid @enderror" value="{{ old('patente') }}">
            @error('patente') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="anio" class="form-label">Año</label>
            <input type="number" name="anio" id="anio" class="form-control @error('anio') is-invalid @enderror" value="{{ old('anio') }}">
            @error('anio') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        {{-- Sección para Imagen --}}
        <div class="mb-3">
            <label for="imagen_file" class="form-label">Subir Imagen (Opcional)</label>
            <input type="file" name="imagen_file" id="imagen_file" class="form-control @error('imagen_file') is-invalid @enderror">
            @error('imagen_file') <div class="text-danger">{{ $message }}</div> @enderror
            <small class="form-text text-muted">Formatos permitidos: JPEG, PNG, JPG, GIF. Máx 2MB.</small>
        </div>

        <div class="mb-3">
            <label for="imagen_url" class="form-label">O Pegar URL de Imagen Externa (Opcional)</label>
            <input type="url" name="imagen_url" id="imagen_url" class="form-control @error('imagen_url') is-invalid @enderror" value="{{ old('imagen_url') }}">
            @error('imagen_url') <div class="text-danger">{{ $message }}</div> @enderror
            <small class="form-text text-muted">Si se sube un archivo, esta URL será ignorada.</small>
        </div>

        <button type="submit" class="btn btn-primary">Crear Vehículo</button>
        <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
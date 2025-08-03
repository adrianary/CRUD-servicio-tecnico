@extends('layouts.app')

@section('title', 'Editar Vehículo')

@section('content')

    <h2>Editar Vehículo: {{ $vehiculo->marca }} {{ $vehiculo->modelo }}</h2>

    <form action="{{ route('vehiculos.update', $vehiculo) }}" method="POST" enctype="multipart/form-data"> {{-- Volvemos a añadir enctype --}}
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" name="marca" id="marca" class="form-control @error('marca') is-invalid @enderror" value="{{ old('marca', $vehiculo->marca) }}">
            @error('marca') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="modelo" class="form-label">Modelo</label>
            <input type="text" name="modelo" id="modelo" class="form-control @error('modelo') is-invalid @enderror" value="{{ old('modelo', $vehiculo->modelo) }}" required>
            @error('modelo') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="patente" class="form-label">Patente</label>
            <input type="text" name="patente" id="patente" class="form-control @error('patente') is-invalid @enderror" value="{{ old('patente', $vehiculo->patente) }}">
            @error('patente') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="anio" class="form-label">Año</label>
            <input type="number" name="anio" id="anio" class="form-control @error('anio') is-invalid @enderror" value="{{ old('anio', $vehiculo->anio) }}">
            @error('anio') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        {{-- Sección para Imagen actual --}}
        <div class="mb-3">
            <label class="form-label">Imagen actual:</label>
            @if($vehiculo->imagen)
                @php
                    $imageUrl = $vehiculo->imagen;
                    if (!Str::startsWith($imageUrl, 'http://') && !Str::startsWith($imageUrl, 'https://')) {
                        $imageUrl = asset('storage/' . $vehiculo->imagen);
                    }
                @endphp
                <div class="mt-2">
                    <img src="{{ $imageUrl }}" alt="Imagen actual del vehículo" style="max-width: 150px; height: auto;">
                </div>
            @else
                <div class="mt-2">
                    <p class="text-muted">Sin imagen</p>
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="imagen_file" class="form-label">Subir Nueva Imagen (dejar en blanco para mantener la actual)</label>
            <input type="file" name="imagen_file" id="imagen_file" class="form-control @error('imagen_file') is-invalid @enderror">
            @error('imagen_file') <div class="text-danger">{{ $message }}</div> @enderror
            <small class="form-text text-muted">Formatos permitidos: JPEG, PNG, JPG, GIF. Máx 2MB. Si se sube, ignora la URL.</small>
        </div>

        <div class="mb-3">
            <label for="imagen_url" class="form-label">O Pegar Nueva URL de Imagen Externa</label>
            <input type="url" name="imagen_url" id="imagen_url" class="form-control @error('imagen_url') is-invalid @enderror" value="{{ old('imagen_url', (!Str::startsWith($vehiculo->imagen, 'http://') && !Str::startsWith($vehiculo->imagen, 'https://')) ? '' : $vehiculo->imagen) }}">
            @error('imagen_url') <div class="text-danger">{{ $message }}</div> @enderror
            <small class="form-text text-muted">Si se pega una URL y no se sube un archivo, esta será la nueva imagen.</small>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="eliminar_imagen_actual" name="eliminar_imagen_actual" value="1">
            <label class="form-check-label" for="eliminar_imagen_actual">Eliminar imagen actual</label>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Vehículo</button>
        <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection
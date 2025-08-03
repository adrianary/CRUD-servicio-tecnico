@extends('layouts.app')

@section('title', 'Detalles del Vehículo')

@section('content')
@include('partials.back-to-index')
    <h2>Detalles del Vehículo</h2>

    <div class="card">
        <div class="card-header">
            Vehículo #{{ $vehiculo->id }}
        </div>
        <div class="card-body">
            <p><strong>Marca:</strong> {{ $vehiculo->marca ?? 'N/D' }}</p>
            <p><strong>Modelo:</strong> {{ $vehiculo->modelo }}</p>
            <p><strong>Patente:</strong> {{ $vehiculo->patente ?? 'N/D' }}</p>
            <p><strong>Año:</strong> {{ $vehiculo->anio ?? 'N/D' }}</p>

            {{-- Sección para Imagen --}}
            @if($vehiculo->imagen)
                @php
                    $imageUrl = $vehiculo->imagen;
                    if (!Str::startsWith($imageUrl, 'http://') && !Str::startsWith($imageUrl, 'https://')) {
                        $imageUrl = asset('storage/' . $vehiculo->imagen);
                    }
                @endphp
                <p><strong>Imagen:</strong><br><img src="{{ $imageUrl }}" alt="Imagen del Vehículo" style="max-width: 200px; height: auto;"></p>
            @else
                <p><strong>Imagen:</strong> <span class="text-muted">Sin imagen</span></p>
            @endif

        </div>
        <div class="card-footer">
            <a href="{{ route('vehiculos.edit', $vehiculo) }}" class="btn btn-warning">Editar</a>
         
        </div>
    </div>
@endsection
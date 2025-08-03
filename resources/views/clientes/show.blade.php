@extends('layouts.app')

@section('title', 'Detalle del Cliente')

@section('content')
@include('partials.back-to-index')

    <h2>Detalle del Cliente #{{ $cliente->id }}</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $cliente->nombre }}</p>
            <p><strong>Apellido:</strong> {{ $cliente->apellido }}</p>
            <p><strong>Contacto:</strong> {{ $cliente->contacto ?? 'No especificado' }}</p>
            <p><strong>Direccion:</strong> {{ $cliente->direccion ?? 'No especificado' }}</p>
        </div>
    </div>

    <a href="{{ route('clientes.edit', $cliente) }}" class="btn btn-warning mt-3">Editar</a>
 
@endsection

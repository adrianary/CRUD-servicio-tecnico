@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')

    <h2>Editar Cliente</h2>

    <form action="{{ route('clientes.update', $cliente) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $cliente->nombre }}" required>
        </div>

        <div class="mb-3">
            <label>Apellido</label>
            <input type="text" name="apellido" class="form-control" value="{{ $cliente->apellido }}" required>
        </div>

        <div class="mb-3">
            <label>Contacto</label>
            <input type="text" name="contacto" class="form-control" value="{{ $cliente->contacto }}">
        </div>

        <div class="mb-3">
            <label>Direccion</label>
            <input type="direccion" name="direccion" class="form-control" value="{{ $cliente->direccion }}">
        </div>

        <button class="btn btn-primary">Actualizar Cliente</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection

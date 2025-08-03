@extends('layouts.app')

@section('title', 'Nuevo Cliente')

@section('content')

    <h2>Registrar Nuevo Cliente</h2>

    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Apellido</label>
            <input type="text" name="apellido" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Contacto</label>
            <input type="text" name="contacto" class="form-control">
        </div>

        <div class="mb-3">
            <label>Dirección</label>
            <input type="direccion" name="direccion" class="form-control">
        </div>

        <button class="btn btn-success">Guardar Cliente</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
@endsection

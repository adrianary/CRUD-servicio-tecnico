@extends('layouts.app')

@section('title', 'Técnicos')

@section('content')

@include('partials.back-to-dashboard')


    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Técnicos</h2>
        <a href="{{ route('tecnicos.create') }}" class="btn btn-primary">Nuevo Técnico</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

   @if($tecnicos->count())
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Especialidad</th>
                <th>Teléfono</th>
                <th>Email</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tecnicos as $tecnico)
                <tr>
                    <td>{{ $tecnico->id }}</td>
                    <td>{{ $tecnico->nombre }}</td>
                    <td>{{ $tecnico->especialidad ?? 'N/D' }}</td> 
                    <td>{{ $tecnico->telefono ?? 'N/D' }}</td>    
                    <td>{{ $tecnico->email ?? 'N/D' }}</td> 
                    <td>
                        <a href="{{ route('tecnicos.show', $tecnico) }}" class="btn btn-sm btn-info">Ver</a>
                        <a href="{{ route('tecnicos.edit', $tecnico) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('tecnicos.destroy', $tecnico) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar técnico?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Borrar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $tecnicos->links() }}
@else
    <p>No hay técnicos cargados.</p>
@endif
@endsection

@extends('layouts.app')

@section('title', 'Detalle del Técnico')

@section('content')
@include('partials.back-to-index')

    <h2>Detalle del Técnico #{{ $tecnico->id }}</h2>

    <div class="card">
        <div class="card-body">
            <p><strong>Nombre:</strong> {{ $tecnico->nombre }}</p>
            {{-- CORREGIDO: Quitados los ?? dobles --}}
            <p><strong>Especialidad:</strong> {{ $tecnico->especialidad ?? 'N/D' }}</p>
            <p><strong>Teléfono:</strong> {{ $tecnico->telefono ?? 'N/D' }}</p>
            <p><strong>Email:</strong> {{ $tecnico->email ?? 'N/D' }}</p>

        </div>
    </div>

    <a href="{{ route('tecnicos.edit', $tecnico) }}" class="btn btn-warning mt-3">Editar</a>
 
@endsection
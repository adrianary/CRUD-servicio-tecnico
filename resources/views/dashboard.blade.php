@extends('layouts.app')

@section('title', 'Panel Principal')

@section('content')
<div class="container py-5">
    <h2 class="text-center fw-bold mb-5 display-6">Bienvenido al Panel de Administración</h2>

    <div class="row g-4 justify-content-center">
        {{-- Clientes --}}
        <div class="col-sm-6 col-lg-4">
            <a href="{{ route('clientes.index') }}" class="text-decoration-none">
                <div class="card dashboard-card shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="bi bi-people-fill icon-color fs-1 mb-3"></i>
                        <h5 class="card-title fw-semibold">Clientes</h5>
                        <p class="text-muted small">Gestioná tus clientes de forma rápida y sencilla.</p>
                    </div>
                </div>
            </a>
        </div>

        {{-- Técnicos --}}
        <div class="col-sm-6 col-lg-4">
            <a href="{{ route('tecnicos.index') }}" class="text-decoration-none">
                <div class="card dashboard-card shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="bi bi-person-gear icon-color fs-1 mb-3"></i>
                        <h5 class="card-title fw-semibold">Técnicos</h5>
                        <p class="text-muted small">Administrá el personal técnico de tu equipo.</p>
                    </div>
                </div>
            </a>
        </div>

        {{-- Vehículos --}}
        <div class="col-sm-6 col-lg-4">
            <a href="{{ route('vehiculos.index') }}" class="text-decoration-none">
                <div class="card dashboard-card shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="bi bi-truck-front icon-color fs-1 mb-3"></i>
                        <h5 class="card-title fw-semibold">Vehículos</h5>
                        <p class="text-muted small">Revisá y actualizá los vehículos asignados.</p>
                    </div>
                </div>
            </a>
        </div>

        {{-- Equipos --}}
        <div class="col-sm-6 col-lg-4">
            <a href="{{ route('equipos.index') }}" class="text-decoration-none">
                <div class="card dashboard-card shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="bi bi-diagram-3 icon-color fs-1 mb-3"></i>
                        <h5 class="card-title fw-semibold">Equipos</h5>
                        <p class="text-muted small">Organizá técnicos y vehículos por equipos.</p>
                    </div>
                </div>
            </a>
        </div>

        {{-- Órdenes --}}
        <div class="col-sm-6 col-lg-4">
            <a href="{{ route('ordenes.index') }}" class="text-decoration-none">
                <div class="card dashboard-card shadow-sm border-0">
                    <div class="card-body text-center">
                        <i class="bi bi-clipboard-check icon-color fs-1 mb-3"></i>
                        <h5 class="card-title fw-semibold">Órdenes</h5>
                        <p class="text-muted small">Controlá y gestioná las órdenes activas.</p>
                    </div>
                </div>
            </a>
        </div>
    </div>
</div>

<style>
    body {
        background: #f8f9fa !important;
    }

    .dashboard-card {
        background-color: #ffffff;
        border-radius: 1rem;
        transition: transform 0.2s ease-in-out;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.08);
    }

    .icon-color {
        color: #0d6efd; /* Azul Bootstrap */
    }

    h2 {
        color: #212529;
    }
</style>
@endsection

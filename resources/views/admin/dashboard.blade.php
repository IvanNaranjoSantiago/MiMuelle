@extends('layouts.app')

@section('title', 'Panel de Administración')

@section('content')
<h2 class="mb-4"><i class="bi bi-speedometer2"></i> Panel de Administración</h2>

<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="card text-white bg-primary shadow-sm text-center p-3">
            <i class="bi bi-people-fill" style="font-size: 2rem;"></i>
            <h3 class="mt-2">{{ $stats['colaboradores'] }}</h3>
            <p class="mb-0">Colaboradores de Muelle</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success shadow-sm text-center p-3">
            <i class="bi bi-shop" style="font-size: 2rem;"></i>
            <h3 class="mt-2">{{ $stats['trabajadores'] }}</h3>
            <p class="mb-0">Trabajadores de Tienda</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning text-dark shadow-sm text-center p-3">
            <i class="bi bi-truck" style="font-size: 2rem;"></i>
            <h3 class="mt-2">{{ $stats['cargasHoy'] }}</h3>
            <p class="mb-0">Cargas Hoy</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger shadow-sm text-center p-3">
            <i class="bi bi-exclamation-octagon" style="font-size: 2rem;"></i>
            <h3 class="mt-2">{{ $stats['incidenciasAbiertas'] }}</h3>
            <p class="mb-0">Incidencias Abiertas</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-header fw-bold">Accesos rápidos</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('pizarra.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-kanban"></i> Ver Pizarra del Turno
                </a>
                <a href="{{ route('cargas.dia') }}" class="btn btn-outline-warning">
                    <i class="bi bi-truck"></i> Cargas del día
                </a>
                <a href="{{ route('admin.incidencias') }}" class="btn btn-outline-danger">
                    <i class="bi bi-exclamation-triangle"></i> Ver todas las incidencias
                </a>
                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-people"></i> Gestionar usuarios
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

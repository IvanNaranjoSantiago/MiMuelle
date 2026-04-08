@extends('layouts.app')

@section('title', 'Incidencias de Cargas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>
        <i class="bi bi-exclamation-triangle-fill text-warning"></i>
        Incidencias activas
    </h2>
    <span class="badge bg-danger fs-6">
        {{ $incidencias->where('estado', 'abierta')->count() }} abiertas
    </span>
</div>

<div class="alert alert-info small mb-4">
    <i class="bi bi-info-circle"></i>
    Aquí puedes ver las incidencias reportadas por las tiendas sobre las cargas.
    Revísalas para corregir posibles errores en futuras preparaciones.
    Las incidencias <strong>resueltas</strong> no aparecen en esta vista.
</div>

@if($incidencias->isEmpty())
    <div class="alert alert-success text-center py-5">
        <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
        <p class="mt-2 mb-0">¡No hay incidencias activas! Todo en orden.</p>
    </div>
@else
<div class="table-responsive">
    <table class="table table-hover bg-white shadow-sm rounded">
        <thead class="table-dark">
            <tr>
                <th><i class="bi bi-shop"></i> Tienda</th>
                <th><i class="bi bi-truck"></i> Carga</th>
                <th><i class="bi bi-clock"></i> Hora</th>
                <th><i class="bi bi-tag"></i> Tipo</th>
                <th><i class="bi bi-chat-text"></i> Descripción</th>
                <th><i class="bi bi-flag"></i> Estado</th>
                <th><i class="bi bi-calendar3"></i> Reportada</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incidencias as $inc)
            <tr class="{{ $inc->estado === 'abierta' ? 'table-danger' : 'table-warning' }}">
                <td><strong>{{ $inc->carga->tienda->nombre }}</strong></td>
                <td>Carga #{{ $inc->carga->id }}</td>
                <td>{{ \Carbon\Carbon::parse($inc->carga->hora_necesaria)->format('H:i') }}h</td>
                <td>
                    @php
                        $tipos = [
                            'carga_mal'     => ['texto' => 'Carga mal hecha',  'color' => 'warning text-dark'],
                            'carga_volcada' => ['texto' => 'Carga volcada',    'color' => 'danger'],
                            'falta_algo'    => ['texto' => 'Falta algo',       'color' => 'info text-dark'],
                            'otro'          => ['texto' => 'Otro',             'color' => 'secondary'],
                        ];
                        $tipo = $tipos[$inc->tipo] ?? ['texto' => $inc->tipo, 'color' => 'secondary'];
                    @endphp
                    <span class="badge bg-{{ $tipo['color'] }}">{{ $tipo['texto'] }}</span>
                </td>
                <td class="small">{{ $inc->descripcion ?: '—' }}</td>
                <td>
                    @if($inc->estado === 'abierta')
                        <span class="badge bg-danger">🔴 Abierta</span>
                    @else
                        <span class="badge bg-warning text-dark">🟡 Revisada</span>
                    @endif
                </td>
                <td class="small text-muted">
                    {{ $inc->created_at->format('d/m/Y H:i') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
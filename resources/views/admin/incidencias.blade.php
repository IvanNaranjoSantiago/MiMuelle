@extends('layouts.app')

@section('title', 'Incidencias')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-exclamation-triangle-fill text-warning"></i> Gestión de Incidencias</h2>
    <span class="badge bg-danger fs-6">
        {{ $incidencias->where('estado', 'abierta')->count() }} abiertas
    </span>
</div>

@if($incidencias->isEmpty())
<div class="alert alert-success text-center py-5">
    <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
    <p class="mt-2 mb-0">¡No hay incidencias registradas!</p>
</div>
@else
<div class="table-responsive">
    <table class="table table-hover bg-white shadow-sm rounded">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th><i class="bi bi-shop"></i> Tienda</th>
                <th><i class="bi bi-truck"></i> Carga</th>
                <th><i class="bi bi-person"></i> Reportado por</th>
                <th><i class="bi bi-tag"></i> Tipo</th>
                <th><i class="bi bi-chat-text"></i> Descripción</th>
                <th><i class="bi bi-flag"></i> Estado</th>
                <th><i class="bi bi-calendar3"></i> Fecha</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            @foreach($incidencias as $inc)
            <tr class="{{ $inc->estado === 'abierta' ? 'table-danger' : '' }}">
                <td>{{ $inc->id }}</td>
                <td><strong>{{ $inc->carga->tienda->nombre }}</strong></td>
                <td>
                    Carga #{{ $inc->carga->id }}<br>
                    <small class="text-muted">
                        {{ \Carbon\Carbon::parse($inc->carga->hora_necesaria)->format('H:i') }}h
                    </small>
                </td>
                <td>{{ $inc->user->name }}</td>
                <td>
                    @php
                        $tipos = [
                            'carga_mal'    => ['texto' => 'Carga mal hecha',  'color' => 'warning'],
                            'carga_volcada'=> ['texto' => 'Carga volcada',    'color' => 'danger'],
                            'falta_algo'   => ['texto' => 'Falta algo',       'color' => 'info'],
                            'otro'         => ['texto' => 'Otro',             'color' => 'secondary'],
                        ];
                        $tipo = $tipos[$inc->tipo] ?? ['texto' => $inc->tipo, 'color' => 'secondary'];
                    @endphp
                    <span class="badge bg-{{ $tipo['color'] }} text-dark">
                        {{ $tipo['texto'] }}
                    </span>
                </td>
                <td class="small">{{ Str::limit($inc->descripcion, 60) }}</td>
                <td>
                    <form action="{{ route('admin.incidencias.estado', $inc) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="estado" class="form-select form-select-sm"
                            onchange="this.form.submit()">
                            <option value="abierta"  {{ $inc->estado === 'abierta'   ? 'selected' : '' }}>Abierta</option>
                            <option value="revisada" {{ $inc->estado === 'revisada'  ? 'selected' : '' }}>Revisada</option>
                            <option value="resuelta" {{ $inc->estado === 'resuelta'  ? 'selected' : '' }}>Resuelta</option>
                        </select>
                    </form>
                </td>
                <td class="small text-muted">
                    {{ $inc->created_at->format('d/m/Y H:i') }}
                </td>
                <td>
                    <form action="{{ route('admin.incidencias.destroy', $inc) }}" method="POST"
                        onsubmit="return confirm('¿Eliminar esta incidencia?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
@extends('layouts.app')

@section('title', 'Cargas del Día')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-truck"></i> Cargas del día — {{ \Carbon\Carbon::parse($hoy)->format('d/m/Y') }}</h2>
    </div>

    @if($cargas->isEmpty())
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-inbox" style="font-size: 2rem;"></i>
            <p class="mt-2 mb-0">No hay cargas solicitadas para hoy.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-hover bg-white shadow-sm rounded">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th><i class="bi bi-shop"></i> Tienda</th>
                        <th><i class="bi bi-clock"></i> Hora solicitada</th>
                        <th><i class="bi bi-tag"></i> Tipo de pedido</th>
                        <th><i class="bi bi-flag"></i> Estado</th>
                        <th><i class="bi bi-chat-text"></i> Observaciones</th>
                        <th><i class="bi bi-exclamation-triangle"></i> Incidencias</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cargas as $carga)
                        <tr>
                            <td>{{ $carga->id }}</td>
                            <td><strong>{{ $carga->tienda->nombre }}</strong></td>
                            <td>{{ \Carbon\Carbon::parse($carga->hora_necesaria)->format('H:i') }}</td>
                            <td>
                                <span class="badge {{ $carga->tipo_pedido === 'pedido_p' ? 'bg-danger' : 'bg-primary' }}">
                                    {{ $carga->tipo_pedido === 'pedido_p' ? 'Pedido P' : 'Pedido Normal' }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('cargas.estado', $carga) }}">
                                    @csrf
                                    @method('PATCH')
                                    <select
                                        name="estado"
                                        class="form-select form-select-sm w-auto {{ match($carga->estado) {
                                            'pendiente'  => 'border-secondary text-secondary',
                                            'en_curso'   => 'border-warning text-warning',
                                            'completada' => 'border-success text-success',
                                            default      => ''
                                        } }}"
                                        onchange="this.form.submit()"
                                    >
                                        <option value="pendiente"  {{ $carga->estado === 'pendiente'  ? 'selected' : '' }}>⏳ Pendiente</option>
                                        <option value="en_curso"   {{ $carga->estado === 'en_curso'   ? 'selected' : '' }}>🔄 En curso</option>
                                        <option value="completada" {{ $carga->estado === 'completada' ? 'selected' : '' }}>✅ Completada</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-muted small">{{ $carga->observaciones ?: '—' }}</td>
                            <td>
                                @if($carga->incidencias->count() > 0)
                                    <span class="badge bg-danger">{{ $carga->incidencias->count() }} incidencia(s)</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

@endsection
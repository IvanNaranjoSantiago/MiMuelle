@extends('layouts.app')

@section('title', 'Reportar Incidencia')

@section('content')
<h2 class="mb-4"><i class="bi bi-exclamation-triangle-fill text-warning"></i> Reportar Incidencia</h2>

@if($cargas->isEmpty())
    <div class="alert alert-warning text-center py-4">
        <i class="bi bi-exclamation-circle" style="font-size: 2rem;"></i>
        <p class="mt-2 mb-0">No se encontraron cargas para tu tienda: <strong>{{ Auth::user()->tienda }}</strong></p>
        <small class="text-muted">Comprueba que tu tienda esté correctamente asignada en el sistema.</small>
    </div>
@else
<div class="row">
    <div class="col-md-7">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0"><i class="bi bi-plus"></i> Nueva incidencia</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('incidencias.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Carga afectada</label>
                        <select name="carga_id" class="form-select" required>
                            <option value="">— Selecciona la carga —</option>
                            @foreach($cargas as $carga)
                            <option value="{{ $carga->id }}">
                                {{ $carga->tienda->nombre }} — {{ \Carbon\Carbon::parse($carga->fecha)->format('d/m/Y') }} a las {{ \Carbon\Carbon::parse($carga->hora_necesaria)->format('H:i') }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipo de incidencia</label>
                        <select name="tipo" class="form-select" required>
                            <option value="">— Selecciona el tipo —</option>
                            <option value="carga_mal">Carga mal hecha</option>
                            <option value="carga_volcada">Carga volcada</option>
                            <option value="falta_algo">Falta algo en la carga</option>
                            <option value="otro">Otro</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Descripción detallada</label>
                        <textarea name="descripcion" class="form-control" rows="4"
                            placeholder="Describe la incidencia con el mayor detalle posible..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-send"></i> Enviar incidencia al administrador
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm border-0 rounded-3">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0"><i class="bi bi-list-check"></i> Incidencias previas</h5>
            </div>
            <div class="card-body p-0">
                @foreach($cargas as $carga)
                    @foreach($carga->incidencias as $inc)
                    <div class="p-3 border-bottom">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $carga->tienda->nombre }}</strong>
                            <span class="badge {{ $inc->estado === 'resuelta' ? 'bg-success' : ($inc->estado === 'revisada' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ ucfirst($inc->estado) }}
                            </span>
                        </div>
                        <small class="text-muted">{{ $inc->descripcion }}</small>
                    </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@extends('layouts.app')

@section('title', 'Crear Carga')

@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Solicitar nueva carga</h4>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('cargas.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-shop"></i> Tienda
                </label>
                <select name="tienda_id" class="form-select @error('tienda_id') is-invalid @enderror" required>
                    <option value="">— Selecciona tu tienda —</option>
                    @foreach($tiendas as $tienda)
                    <option value="{{ $tienda->id }}" {{ old('tienda_id') == $tienda->id ? 'selected' : '' }}>
                        {{ $tienda->nombre }}
                    </option>
                    @endforeach
                </select>
                @error('tienda_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-clock"></i> Hora a la que lo necesitas
                </label>
                <input type="time" name="hora_necesaria"
                    class="form-control @error('hora_necesaria') is-invalid @enderror"
                    value="{{ old('hora_necesaria') }}" required>
                @error('hora_necesaria')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="bi bi-tag"></i> Tipo de pedido
                </label>
                <div class="d-flex gap-3">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipo_pedido"
                            id="pedido_normal" value="pedido_normal"
                            {{ old('tipo_pedido', 'pedido_normal') === 'pedido_normal' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pedido_normal">
                            <span class="badge bg-primary">Pedido Normal</span>
                        </label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="tipo_pedido"
                            id="pedido_p" value="pedido_p"
                            {{ old('tipo_pedido') === 'pedido_p' ? 'checked' : '' }}>
                        <label class="form-check-label" for="pedido_p">
                            <span class="badge bg-danger">Pedido P</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    <i class="bi bi-chat-text"></i> Observaciones (opcional)
                </label>
                <textarea name="observaciones" class="form-control" rows="3"
                    placeholder="Añade detalles adicionales si es necesario...">{{ old('observaciones') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-send"></i> Enviar solicitud de carga
            </button>
        </form>
    </div>
</div>
</div>
</div>
@endsection

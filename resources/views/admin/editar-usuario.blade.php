@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Editar usuario — {{ $user->name }}</h4>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.usuarios.update', $user) }}">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nombre completo</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Correo electrónico</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email) }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Nueva contraseña <span class="text-muted fw-normal">(déjalo vacío para no cambiarla)</span>
                </label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                    placeholder="Mínimo 8 caracteres">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tipo de usuario</label>
                <select name="role" id="role" class="form-select" required onchange="toggleTienda()">
                    <option value="colaborador_muelle" {{ old('role', $user->role) === 'colaborador_muelle' ? 'selected' : '' }}>
                        Colaborador de Muelle
                    </option>
                    <option value="trabajador_tienda" {{ old('role', $user->role) === 'trabajador_tienda' ? 'selected' : '' }}>
                        Trabajador de Tienda
                    </option>
                </select>
            </div>

            <div class="mb-3" id="campo-tienda">
                <label class="form-label fw-semibold">Tienda asignada</label>
                <select name="tienda" class="form-select">
                    <option value="">— Sin tienda —</option>
                    @foreach($tiendas as $tienda)
                    <option value="{{ $tienda->nombre }}"
                        {{ old('tienda', $user->tienda) === $tienda->nombre ? 'selected' : '' }}>
                        {{ $tienda->nombre }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Estado</label>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="activo" value="1"
                        {{ old('activo', $user->activo) ? 'checked' : '' }}>
                    <label class="form-check-label">Usuario activo</label>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Guardar cambios
                </button>
                <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection

@push('scripts')
<script>
function toggleTienda() {
    const role = document.getElementById('role').value;
    const campo = document.getElementById('campo-tienda');
    campo.style.display = role === 'trabajador_tienda' ? 'block' : 'none';
}
toggleTienda();
</script>
@endpush
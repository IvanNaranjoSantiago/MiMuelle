@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card shadow-sm border-0 rounded-3">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0"><i class="bi bi-person-plus"></i> Crear nuevo usuario</h4>
    </div>
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.usuarios.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nombre completo</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name') }}" placeholder="Ej: Carlos Martínez López" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Correo electrónico</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="usuario@mimuelle.com" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Contraseña</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                    placeholder="Mínimo 8 caracteres" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Repetir contraseña</label>
                <input type="password" name="password_confirmation" class="form-control"
                    placeholder="Repite la contraseña" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tipo de usuario</label>
                <select name="role" id="role" class="form-select @error('role') is-invalid @enderror"
                    required onchange="toggleTienda()">
                    <option value="">— Selecciona el rol —</option>
                    <option value="colaborador_muelle" {{ old('role') === 'colaborador_muelle' ? 'selected' : '' }}>
                        Colaborador de Muelle
                    </option>
                    <option value="trabajador_tienda" {{ old('role') === 'trabajador_tienda' ? 'selected' : '' }}>
                        Trabajador de Tienda
                    </option>
                </select>
                @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-4" id="campo-tienda" style="display: none;">
                <label class="form-label fw-semibold">Tienda asignada</label>
                <select name="tienda" class="form-select @error('tienda') is-invalid @enderror">
                    <option value="">— Selecciona la tienda —</option>
                    @foreach($tiendas as $tienda)
                    <option value="{{ $tienda->nombre }}" {{ old('tienda') === $tienda->nombre ? 'selected' : '' }}>
                        {{ $tienda->nombre }}
                    </option>
                    @endforeach
                </select>
                @error('tienda')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Crear usuario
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
// Por si hay old() values al volver con errores
toggleTienda();
</script>
@endpush
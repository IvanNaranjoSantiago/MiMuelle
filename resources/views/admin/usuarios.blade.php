@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-people"></i> Gestión de Usuarios</h2>
    <a href="{{ route('admin.usuarios.create') }}" class="btn btn-success">
        <i class="bi bi-plus-circle"></i> Nuevo usuario
    </a>
</div>

<!-- Colaboradores de Muelle -->
<h4 class="mt-4 mb-3"><i class="bi bi-person-workspace"></i> Colaboradores de Muelle</h4>
<div class="table-responsive">
<table class="table table-hover bg-white shadow-sm rounded">
    <thead class="table-dark">
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($colaboradores as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <span class="badge {{ $user->activo ? 'bg-success' : 'bg-secondary' }}">
                    {{ $user->activo ? 'Activo' : 'Inactivo' }}
                </span>
            </td>
            <td>
                <a href="{{ route('admin.usuarios.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('admin.usuarios.destroy', $user) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('¿Eliminar a {{ $user->name }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center text-muted">No hay colaboradores registrados.</td></tr>
        @endforelse
    </tbody>
</table>
</div>

<!-- Trabajadores de Tienda -->
<h4 class="mt-5 mb-3"><i class="bi bi-shop"></i> Trabajadores de Tienda</h4>
<div class="table-responsive">
<table class="table table-hover bg-white shadow-sm rounded">
    <thead class="table-dark">
        <tr>
            <th>Nombre</th>
            <th>Email</th>
            <th>Tienda</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @forelse($trabajadores as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td><span class="badge bg-info text-dark">{{ $user->tienda ?? '—' }}</span></td>
            <td>
                <span class="badge {{ $user->activo ? 'bg-success' : 'bg-secondary' }}">
                    {{ $user->activo ? 'Activo' : 'Inactivo' }}
                </span>
            </td>
            <td>
                <a href="{{ route('admin.usuarios.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil"></i>
                </a>
                <form action="{{ route('admin.usuarios.destroy', $user) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('¿Eliminar a {{ $user->name }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-muted">No hay trabajadores registrados.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection

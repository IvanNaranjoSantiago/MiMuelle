<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiMuelle - @yield('title', 'Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --color-muelle: #1a3a5c;
            --color-accent: #f0a500;
        }
        body { background: #f4f6f9; }
        .navbar-muelle { background: var(--color-muelle) !important; }
        .navbar-muelle .navbar-brand, .navbar-muelle .nav-link { color: #fff !important; }
        .sidebar { min-height: calc(100vh - 56px); background: #fff; border-right: 1px solid #dee2e6; }
        .badge-turno { font-size: 0.9rem; padding: 0.4em 0.8em; }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-muelle">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-box-seam"></i> MiMuelle
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="bi bi-person-circle"></i>
                    {{ Auth::user()->name }}
                    <span class="badge bg-warning text-dark ms-1">{{ Auth::user()->role }}</span>
                </span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Salir
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-3">
                <ul class="nav flex-column">
                    @if(Auth::user()->role === 'colaborador_muelle' || Auth::user()->role === 'admin')
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('pizarra.index') ? 'active' : '' }}"
        href="{{ route('pizarra.index') }}">
            <i class="bi bi-kanban"></i> Pizarra
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('cargas.dia') ? 'active' : '' }}"
        href="{{ route('cargas.dia') }}">
            <i class="bi bi-truck"></i> Cargas del día
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ request()->routeIs('incidencias.colaborador') ? 'active' : '' }}"
        href="{{ route('incidencias.colaborador') }}">
            <i class="bi bi-exclamation-triangle"></i> Incidencias
        </a>
    </li>
@endif

                    @if(Auth::user()->isTrabajadorTienda() || Auth::user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cargas.create') ? 'fw-bold text-primary' : 'text-dark' }}"
                            href="{{ route('cargas.create') }}">
                            <i class="bi bi-plus-circle"></i> Crear Carga
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('incidencias*') ? 'fw-bold text-primary' : 'text-dark' }}"
                            href="{{ route('incidencias.index') }}">
                            <i class="bi bi-exclamation-triangle"></i> Incidencias
                        </a>
                    </li>
                    @endif

                    @if(Auth::user()->isAdmin())
                    <hr>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'fw-bold text-primary' : 'text-dark' }}"
                            href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> Dashboard Admin
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.usuarios*') ? 'fw-bold text-primary' : 'text-dark' }}"
                            href="{{ route('admin.usuarios.index') }}">
                            <i class="bi bi-people"></i> Gestionar Usuarios
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.pizarra*') ? 'fw-bold text-primary' : 'text-dark' }}"
                            href="{{ route('admin.pizarra.gestor') }}">
                            <i class="bi bi-kanban-fill"></i> Gestionar Pizarra
                        </a>
                    </li>
                    @endif
                </ul>
            </div>

            <!-- Contenido principal -->
            <main class="col-md-10 p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-x-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

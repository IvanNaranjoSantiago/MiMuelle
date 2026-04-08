@extends('layouts.app')

@section('title', 'Gestionar Pizarra')

@push('styles')
<style>
    .tabla-gestor th, .tabla-gestor td {
        vertical-align: middle;
        font-size: 0.78rem;
        padding: 3px 4px;
    }
    .tabla-gestor select { font-size: 0.72rem; padding: 1px 3px; min-width: 100px; }
    .franja-hora  { background:#1a3a5c; color:#fff; font-weight:bold; text-align:center; white-space:nowrap; }
    .media-header { background:#2d5986; color:#cce; font-size:0.65rem; text-align:center; }
    .badge-pausa        { background:#28a745;color:#fff; }
    .badge-devoluciones { background:#6c757d;color:#fff; }
    .badge-transito     { background:#17a2b8;color:#fff; }
    .badge-lanzadera    { background:#007bff;color:#fff; }
    .badge-taller       { background:#6f42c1;color:#fff; }
    .badge-piezas       { background:#fd7e14;color:#fff; }
    .badge-n20          { background:#20c997;color:#fff; }
    .badge-ofi          { background:#dc3545;color:#fff; }
    .badge-tienda       { background:#ffc107;color:#212529; }
    #sugerencias-colaborador .list-group-item:hover { background:#f0f4ff; cursor:pointer; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-kanban-fill"></i> Gestionar Pizarra</h2>
</div>

{{-- Selector de fecha y turno --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('admin.pizarra.gestor') }}" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label mb-1 small fw-semibold">
                    <i class="bi bi-calendar3"></i> Fecha
                </label>
                <input type="date" name="fecha" class="form-control form-control-sm" value="{{ $fecha }}">
            </div>
            <div class="col-auto">
                <label class="form-label mb-1 small fw-semibold">
                    <i class="bi bi-clock"></i> Turno
                </label>
                <select name="turno" class="form-select form-select-sm">
                    <option value="manana" {{ $turno === 'manana' ? 'selected' : '' }}>🌅 Mañana (06:00–14:00)</option>
                    <option value="tarde"  {{ $turno === 'tarde'  ? 'selected' : '' }}>🌙 Tarde (14:00–22:00)</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-search"></i> Ver
                </button>
            </div>
        </form>
    </div>
</div>

@php
    $hIni    = $turno === 'manana' ? 6 : 14;
    $hFin    = $turno === 'manana' ? 14 : 22;
    $franjas = [];
    for ($h = $hIni; $h < $hFin; $h++) {
        $franjas[] = sprintf('%02d:00', $h);
        $franjas[] = sprintf('%02d:30', $h);
    }

    $tareasProcesos = ['Devoluciones','Transito','Lanzadera','Taller','Piezas','N20','Ofi','Pausa'];
    $tiendasOpts    = ['Leganés','Xanadú','Collado','Alcorcón','Alcobendas','San Sebastián de los Reyes','Granada','La Zenia','Huercal','Vícar'];

    // Mapa normalizado [colaborador_id][franja] => tarea
    $mapa = [];
    foreach ($asignaciones as $a) {
        $ini = \Carbon\Carbon::parse($a->hora_inicio)->format('H:i');
        $fin = \Carbon\Carbon::parse($a->hora_fin)->format('H:i');
        foreach ($franjas as $f) {
            if ($ini <= $f && $fin > $f) {
                $mapa[$a->colaborador_id][$f] = $a->tarea;
            }
        }
    }

    // Mapa de IDs de asignación por franja para poder eliminar bloque a bloque
    $mapaIds = [];
    foreach ($asignaciones as $a) {
        $ini = \Carbon\Carbon::parse($a->hora_inicio)->format('H:i');
        $fin = \Carbon\Carbon::parse($a->hora_fin)->format('H:i');
        foreach ($franjas as $f) {
            if ($ini <= $f && $fin > $f) {
                $mapaIds[$a->colaborador_id][$f] = $a->id;
            }
        }
    }

    // Sin selección por defecto — solo si viene explícito en el GET
    $colSeleccionadoId = request('colaborador_id') ?: null;
@endphp

{{-- Buscador de colaborador --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('admin.pizarra.gestor') }}" id="form-buscador">
            <input type="hidden" name="fecha" value="{{ $fecha }}">
            <input type="hidden" name="turno" value="{{ $turno }}">
            <div class="row g-2 align-items-end">
                <div class="col-auto" style="position:relative;">
                    <label class="form-label mb-1 small fw-semibold">
                        <i class="bi bi-search"></i> Buscar colaborador por nombre
                    </label>
                    <input
                        type="text"
                        id="buscador-colaborador"
                        class="form-control form-control-sm"
                        placeholder="Escribe el nombre..."
                        style="min-width:260px;"
                        autocomplete="off">
                    <div id="sugerencias-colaborador"
                        class="list-group shadow"
                        style="display:none; position:absolute; z-index:999;
                                min-width:260px; max-height:220px; overflow-y:auto;
                                top:100%; left:0;">
                    </div>
                </div>
                <div class="col-auto">
                    <label class="form-label mb-1 small fw-semibold">Colaborador seleccionado</label>
                    <select name="colaborador_id" id="select-colaborador"
                            class="form-select form-select-sm" style="min-width:260px;">
                        <option value="">— Ninguno seleccionado —</option>
                        @foreach($colaboradores as $col)
                            <option value="{{ $col->id }}"
                                {{ $col->id == $colSeleccionadoId ? 'selected' : '' }}
                                data-nombre="{{ strtolower($col->name) }}">
                                {{ $col->name }}{{ isset($mapa[$col->id]) ? ' ✏️' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-secondary btn-sm">
                        <i class="bi bi-pencil"></i> Editar colaborador
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Tabla de edición del colaborador seleccionado --}}
@if($colSeleccionadoId)
@php $colActual = $colaboradores->firstWhere('id', $colSeleccionadoId); @endphp
@if($colActual)

{{-- Aviso si no tiene pausa --}}
@php $tienePausa = collect($mapa[$colSeleccionadoId] ?? [])->contains('Pausa'); @endphp
@if(!$tienePausa && count($mapa[$colSeleccionadoId] ?? []) > 0)
<div class="alert alert-warning py-2 small mb-2">
    <i class="bi bi-exclamation-triangle"></i>
    <strong>{{ $colActual->name }}</strong> no tiene pausa asignada en este turno.
</div>
@endif

<div class="card shadow-sm border-0 mb-3">
    <div class="card-header bg-dark text-white">
        <h5 class="mb-0">
            <i class="bi bi-pencil-square"></i>
            {{ $colActual->name }} —
            {{ $turno === 'manana' ? '🌅 Mañana' : '🌙 Tarde' }} —
            {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
        </h5>
    </div>
    <div class="card-body p-2">

        {{-- Tabla con selects y botones eliminar --}}
        <div class="table-responsive mb-2">
            <table class="table table-bordered tabla-gestor mb-0">
                <thead>
                    <tr>
                        @foreach($franjas as $franja)
                            <th class="{{ str_ends_with($franja,':00') ? 'franja-hora' : 'media-header' }}">
                                {{ $franja }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    {{-- Fila de selects vinculados al form de guardar mediante form="..." --}}
                    <tr>
                        @foreach($franjas as $franja)
                        @php $tareaActual = $mapa[$colSeleccionadoId][$franja] ?? ''; @endphp
                        <td>
                            <select name="tareas[{{ $colSeleccionadoId }}][{{ $franja }}]"
                                    form="form-guardar-turno"
                                    class="form-select form-select-sm">
                                <option value="">—</option>
                                <optgroup label="Procesos">
                                    @foreach($tareasProcesos as $t)
                                    <option value="{{ $t }}" {{ $tareaActual === $t ? 'selected':'' }}>
                                        {{ $t }}
                                    </option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Tiendas">
                                    @foreach($tiendasOpts as $t)
                                    <option value="{{ $t }}" {{ $tareaActual === $t ? 'selected':'' }}>
                                        {{ $t }}
                                    </option>
                                    @endforeach
                                </optgroup>
                            </select>
                        </td>
                        @endforeach
                    </tr>
                    {{-- Fila de botones eliminar — cada uno es su propio form independiente --}}
                    <tr class="table-light">
                        @foreach($franjas as $franja)
                        @php $asigId = $mapaIds[$colSeleccionadoId][$franja] ?? null; @endphp
                        <td class="text-center" style="padding:2px;">
                            @if($asigId)
                            <form action="{{ route('admin.pizarra.destroy', $asigId) }}"
                                method="POST"
                                onsubmit="return confirm('¿Limpiar franja {{ $franja }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm py-0 px-1"
                                        title="Eliminar bloque de {{ $franja }}"
                                        style="font-size:0.65rem;">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                            @else
                            <span class="text-muted" style="font-size:0.65rem;">—</span>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Form de guardar FUERA de la tabla, los selects se vinculan con form="form-guardar-turno" --}}
        <form id="form-guardar-turno"
            method="POST"
            action="{{ route('admin.pizarra.guardar') }}">
            @csrf
            <input type="hidden" name="fecha" value="{{ $fecha }}">
            <input type="hidden" name="turno" value="{{ $turno }}">
            <input type="hidden" name="colaborador_unico" value="{{ $colSeleccionadoId }}">
        </form>

        <button type="submit"
                form="form-guardar-turno"
                class="btn btn-success btn-sm mt-1">
            <i class="bi bi-save"></i> Guardar turno
        </button>
        <small class="text-muted ms-2">El resto de colaboradores no se modifica.</small>

    </div>
</div>

{{-- Resumen de bloques guardados del colaborador actual --}}
@php
    $bloquesCol = $asignaciones
        ->where('colaborador_id', $colSeleccionadoId)
        ->sortBy('hora_inicio');
@endphp
@if($bloquesCol->count() > 0)
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header bg-secondary text-white py-2">
        <h6 class="mb-0">
            <i class="bi bi-list-check"></i>
            Bloques guardados de {{ $colActual->name }}
        </h6>
    </div>
    <div class="card-body p-0">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Tarea</th>
                    <th>Duración</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($bloquesCol as $asig)
                @php
                    $ini  = \Carbon\Carbon::parse($asig->hora_inicio);
                    $fin  = \Carbon\Carbon::parse($asig->hora_fin);
                    $mins = $ini->diffInMinutes($fin);
                    $dur  = $mins >= 60
                        ? floor($mins/60).'h'.($mins%60>0?' '.($mins%60).'min':'')
                        : $mins.'min';
                    $badgeClass = match(strtolower($asig->tarea)) {
                        'pausa'        => 'badge-pausa',
                        'devoluciones' => 'badge-devoluciones',
                        'transito'     => 'badge-transito',
                        'lanzadera'    => 'badge-lanzadera',
                        'taller'       => 'badge-taller',
                        'piezas'       => 'badge-piezas',
                        'n20'          => 'badge-n20',
                        'ofi'          => 'badge-ofi',
                        default        => 'badge-tienda'
                    };
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $ini->format('H:i') }}</td>
                    <td class="text-muted">{{ $fin->format('H:i') }}</td>
                    <td><span class="badge {{ $badgeClass }}">{{ $asig->tarea }}</span></td>
                    <td class="text-muted small">{{ $dur }}</td>
                    <td>
                        <form action="{{ route('admin.pizarra.destroy', $asig) }}"
                            method="POST"
                            onsubmit="return confirm('¿Eliminar este bloque?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger py-0 px-1">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endif
@else
{{-- Estado vacío: ningún colaborador seleccionado --}}
<div class="alert alert-secondary text-center py-5 mb-3">
    <i class="bi bi-person-badge" style="font-size:2rem;"></i>
    <p class="mt-2 mb-0">Busca y selecciona un colaborador para editar su turno.</p>
</div>
@endif

@endsection

@push('scripts')
<script>
(function() {
    const input    = document.getElementById('buscador-colaborador');
    const select   = document.getElementById('select-colaborador');
    const lista    = document.getElementById('sugerencias-colaborador');
    const opciones = Array.from(select.options).filter(o => o.value !== '');

    // Si ya hay uno seleccionado (viene del GET), mostrar su nombre en el input
    const seleccionada = select.options[select.selectedIndex];
    if (seleccionada && seleccionada.value !== '') {
        input.value = seleccionada.text.replace(' ✏️','').trim();
    }

    input.addEventListener('input', function() {
        const texto = this.value.toLowerCase().trim();
        lista.innerHTML = '';
        if (!texto) { lista.style.display = 'none'; return; }

        const filtradas = opciones.filter(o => o.dataset.nombre.includes(texto));
        if (!filtradas.length) { lista.style.display = 'none'; return; }

        filtradas.forEach(opcion => {
            const nombreLimpio = opcion.text.replace(' ✏️','').trim();
            const tieneAsig    = opcion.text.includes('✏️');
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'list-group-item list-group-item-action py-1 px-3 small';
            item.innerHTML = nombreLimpio + (tieneAsig ? ' <span class="text-warning">✏️</span>' : '');
            item.addEventListener('click', function() {
                select.value = opcion.value;
                input.value  = nombreLimpio;
                lista.style.display = 'none';
            });
            lista.appendChild(item);
        });
        lista.style.display = 'block';
    });

    document.addEventListener('click', function(e) {
        if (!input.contains(e.target) && !lista.contains(e.target)) {
            lista.style.display = 'none';
        }
    });
})();
</script>
@endpush
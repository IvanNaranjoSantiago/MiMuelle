@extends('layouts.app')

@section('title', 'Pizarra del Turno')

@push('styles')
<style>
    .pizarra-table { border-collapse: collapse; font-size: 0.75rem; }
    .pizarra-table th, .pizarra-table td {
        border: 1px solid #dee2e6;
        padding: 4px 6px;
        white-space: nowrap;
        text-align: center;
        min-width: 52px;
    }
    .pizarra-table th { background: #1a3a5c; color: #fff; font-size: 0.7rem; }
    .pizarra-table td.col-nombre {
        text-align: left; font-weight: 600;
        background: #f8f9fa; min-width: 140px;
        position: sticky; left: 0; z-index: 2;
    }
    .pizarra-table td.col-turno {
        background: #e9ecef; font-weight: 600;
        min-width: 32px;
    }
    .tarea-pausa        { background: #28a745 !important; color: #fff !important; font-weight: bold; }
    .tarea-devoluciones { background: #6c757d !important; color: #fff !important; }
    .tarea-transito     { background: #17a2b8 !important; color: #fff !important; }
    .tarea-lanzadera    { background: #007bff !important; color: #fff !important; }
    .tarea-taller       { background: #6f42c1 !important; color: #fff !important; }
    .tarea-piezas       { background: #fd7e14 !important; color: #fff !important; }
    .tarea-n20          { background: #20c997 !important; color: #fff !important; }
    .tarea-ofi          { background: #dc3545 !important; color: #fff !important; }
    .tarea-tienda       { background: #ffc107 !important; color: #212529 !important; font-weight: bold; }
    .tarea-vacia        { background: #f8f9fa !important; color: #ccc !important; }
    .hora-header        { background: #1a3a5c !important; color: #fff !important; font-weight: bold; border-right: 2px solid #fff !important; }
    .media-header       { background: #2d5986 !important; color: #cce !important; font-size: 0.65rem; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">
        <i class="bi bi-kanban"></i> Pizarra —
        <span class="badge bg-{{ $turno === 'manana' ? 'warning text-dark' : 'dark' }}">
            {{ $turno === 'manana' ? '🌅 Mañana (06:00–14:00)' : '🌙 Tarde (14:00–22:00)' }}
        </span>
    </h2>
    <div class="text-muted small">
        <i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
    </div>
</div>

{{-- Selector de fecha y turno --}}
<div class="card shadow-sm border-0 mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('pizarra.index') }}" class="row g-2 align-items-end">
            <div class="col-auto">
                <label class="form-label mb-1 small fw-semibold">Fecha</label>
                <input type="date" name="fecha" class="form-control form-control-sm" value="{{ $fecha }}">
            </div>
            <div class="col-auto">
                <label class="form-label mb-1 small fw-semibold">Turno</label>
                <select name="turno" class="form-select form-select-sm">
                    <option value="manana" {{ $turno === 'manana' ? 'selected' : '' }}>🌅 Mañana</option>
                    <option value="tarde"  {{ $turno === 'tarde'  ? 'selected' : '' }}>🌙 Tarde</option>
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

{{-- Leyenda de colores --}}
<div class="d-flex flex-wrap gap-2 mb-3">
    @foreach([
        ['tarea-pausa','Pausa'],['tarea-devoluciones','Devoluciones'],
        ['tarea-transito','Tránsito'],['tarea-lanzadera','Lanzadera'],
        ['tarea-taller','Taller'],['tarea-piezas','Piezas'],
        ['tarea-n20','N20'],['tarea-ofi','Ofi'],['tarea-tienda','Tienda']
    ] as [$clase, $nombre])
    <span class="badge {{ $clase }}" style="font-size:0.75rem;">{{ $nombre }}</span>
    @endforeach
</div>

@if($pizarraAgrupada->isEmpty())
    <div class="alert alert-info text-center py-5">
        <i class="bi bi-info-circle" style="font-size: 2rem;"></i>
        <p class="mt-2 mb-0">No hay asignaciones para este turno y fecha.</p>
    </div>
@else
@php
    $tiendas = ['Leganés','Xanadú','Collado','Alcorcón','Alcobendas',
                'San Sebastián de los Reyes','Granada','La Zenia','Huercal','Vícar'];

    $horaInicio = $turno === 'manana' ? 6 : 14;
    $horaFin    = $turno === 'manana' ? 14 : 22;

    $franjas = [];
    for ($h = $horaInicio; $h < $horaFin; $h++) {
        $franjas[] = sprintf('%02d:00', $h);
        $franjas[] = sprintf('%02d:30', $h);
    }

    // Mapa directo: cada fila en BD es ya una franja de 30 min
    $mapa = [];
    foreach ($pizarraAgrupada as $colaboradorId => $asignaciones) {
        foreach ($asignaciones as $a) {
            $ini = Carbon\Carbon::parse($a->hora_inicio)->format('H:i');
            $mapa[$colaboradorId][$ini] = $a->tarea;
        }
    }

    function getClaseTarea($tarea, $tiendas) {
        if (!$tarea) return 'tarea-vacia';
        $t = strtolower($tarea);
        if ($t === 'pausa')        return 'tarea-pausa';
        if ($t === 'devoluciones') return 'tarea-devoluciones';
        if ($t === 'transito')     return 'tarea-transito';
        if ($t === 'lanzadera')    return 'tarea-lanzadera';
        if ($t === 'taller')       return 'tarea-taller';
        if ($t === 'piezas')       return 'tarea-piezas';
        if ($t === 'n20')          return 'tarea-n20';
        if ($t === 'ofi')          return 'tarea-ofi';
        if (in_array($tarea, $tiendas)) return 'tarea-tienda';
        return 'tarea-vacia';
    }
@endphp

<div class="table-responsive shadow-sm rounded">
<table class="pizarra-table w-100">
    <thead>
                <tr>
            <th style="min-width:140px; position:sticky; left:0; z-index:3;">
                <i class="bi bi-person"></i> Colaborador
            </th>
            <th style="min-width:30px;">E</th>
            <th style="min-width:30px;">S</th>
            @for($h = $horaInicio; $h < $horaFin; $h++)
                <th colspan="2" class="hora-header">{{ sprintf('%02d:00', $h) }}</th>
            @endfor
        </tr>
    </thead>
    <tbody>
        @foreach($pizarraAgrupada as $colaboradorId => $asignaciones)
        @php
            $colaborador  = $asignaciones->first()->colaborador;
            $entradaReal  = \Carbon\Carbon::parse($asignaciones->min('hora_inicio'))->format('H');
            $salidaReal   = \Carbon\Carbon::parse($asignaciones->max('hora_fin'))->format('H');
        @endphp
        <tr>
            <td class="col-nombre">
                <i class="bi bi-person-badge text-muted"></i>
                {{ $colaborador->name }}
            </td>
            <td class="col-turno text-primary">{{ $entradaReal }}</td>
            <td class="col-turno text-danger">{{ $salidaReal }}</td>

            @foreach($franjas as $franja)
            @php
                $tarea = $mapa[$colaboradorId][$franja] ?? '';
                $abrev = match(strtolower($tarea)) {
                    'devoluciones' => 'DEV',
                    'transito'     => 'TRA',
                    'lanzadera'    => 'LAN',
                    'taller'       => 'TAL',
                    'piezas'       => 'PIE',
                    'pausa'        => 'PAU',
                    'ofi'          => 'OFI',
                    'n20'          => 'N20',
                    default        => $tarea ? mb_strtoupper(mb_substr($tarea, 0, 6)) : ''
                };
                $clase = getClaseTarea($tarea, $tiendas);
            @endphp
            <td class="{{ $clase }}" title="{{ $tarea }}">
                {{ $abrev ?: '·' }}
            </td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>
</div>
@endif
@endsection

@push('scripts')
<script>
(function() {
    const TURNO_ACTUAL = '{{ $turno }}';
    const FECHA_ACTUAL = '{{ $fecha }}';
    const hoy = new Date().toISOString().split('T')[0];

    if (FECHA_ACTUAL === hoy) {
        function checkTurno() {
            const hora = new Date().getHours();
            const turnoCalculado = (hora >= 6 && hora < 14) ? 'manana' : 'tarde';
            if (turnoCalculado !== TURNO_ACTUAL) window.location.reload();
        }
        setInterval(checkTurno, 60000);
        setInterval(() => window.location.reload(), 300000);
    }
})();
</script>
@endpush
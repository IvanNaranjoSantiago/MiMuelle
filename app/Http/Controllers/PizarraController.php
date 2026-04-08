<?php
namespace App\Http\Controllers;

use App\Models\Pizarra;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PizarraController extends Controller {

    private function getTurnoActual(): string {
        $hora = (int) Carbon::now()->format('H');
        return ($hora >= 6 && $hora < 14) ? 'manana' : 'tarde';
    }

    private function siguienteFranja(string $franja, int $hFin): string {
        [$h, $m] = explode(':', $franja);
        $h = (int)$h;
        $m = (int)$m;
        if ($m === 0) {
            return sprintf('%02d:30', $h);
        } else {
            $hSig = $h + 1;
            return $hSig <= $hFin
                ? sprintf('%02d:00', $hSig)
                : sprintf('%02d:00', $hFin);
        }
    }

    public function index(Request $request) {
        $fecha = $request->get('fecha', Carbon::today()->toDateString());
        $turno = $request->get('turno', $this->getTurnoActual());

        $asignaciones = Pizarra::with('colaborador')
            ->where('fecha', $fecha)
            ->where('turno', $turno)
            ->orderBy('colaborador_id')
            ->orderBy('hora_inicio')
            ->get();

        $pizarraAgrupada = $asignaciones->groupBy('colaborador_id');

        $turnoInfo = [
            'nombre'      => $turno === 'manana' ? 'Mañana' : 'Tarde',
            'hora_inicio' => $turno === 'manana' ? '06:00' : '14:00',
            'hora_fin'    => $turno === 'manana' ? '14:00' : '22:00',
        ];

        return view('colaborador.pizarra', compact('pizarraAgrupada', 'turnoInfo', 'fecha', 'turno'));
    }

    public function gestor(Request $request) {
        $fecha = $request->get('fecha', Carbon::today()->toDateString());
        $turno = $request->get('turno', $this->getTurnoActual());

        $colaboradores = User::where('role', 'colaborador_muelle')
            ->where('activo', 1)
            ->orderBy('name')
            ->get();

        $asignaciones = Pizarra::with('colaborador')
            ->where('fecha', $fecha)
            ->where('turno', $turno)
            ->orderBy('colaborador_id')
            ->orderBy('hora_inicio')
            ->get();

        $tareas = [
            'Devoluciones','Transito','Lanzadera','Taller',
            'Piezas','N20','Ofi','Pausa',
            'Leganés','Xanadú','Collado','Alcorcón','Alcobendas',
            'San Sebastián de los Reyes','Granada','La Zenia','Huercal','Vícar'
        ];

        return view('admin.pizarra-gestor', compact(
            'colaboradores', 'asignaciones', 'tareas', 'fecha', 'turno'
        ));
    }

    public function gestorDestroy(Pizarra $pizarra) {
        $pizarra->delete();
        return back()->with('success', 'Franja eliminada correctamente.');
    }

    public function gestorGuardar(Request $request) {
        $fecha            = $request->fecha;
        $turno            = $request->turno;
        $tareas           = $request->input('tareas', []);
        $colaboradorUnico = $request->input('colaborador_unico');

        $hIni = $turno === 'manana' ? 6 : 14;
        $hFin = $turno === 'manana' ? 14 : 22;

        $todasFranjas = [];
        for ($h = $hIni; $h < $hFin; $h++) {
            $todasFranjas[] = sprintf('%02d:00', $h);
            $todasFranjas[] = sprintf('%02d:30', $h);
        }

        // Borrar solo las franjas del colaborador seleccionado
        if ($colaboradorUnico) {
            Pizarra::where('fecha', $fecha)
                ->where('turno', $turno)
                ->where('colaborador_id', $colaboradorUnico)
                ->delete();
        } else {
            Pizarra::where('fecha', $fecha)->where('turno', $turno)->delete();
        }

        // Guardar UNA FILA POR MEDIA HORA — así eliminar una franja no afecta a las demás
        foreach ($tareas as $colaboradorId => $franjasTarea) {
            foreach ($todasFranjas as $franja) {
                $tarea = $franjasTarea[$franja] ?? '';
                if ($tarea === '') continue; // no guardar franjas vacías

                Pizarra::create([
                    'colaborador_id' => $colaboradorId,
                    'fecha'          => $fecha,
                    'turno'          => $turno,
                    'hora_inicio'    => $franja,
                    'hora_fin'       => $this->siguienteFranja($franja, $hFin),
                    'tarea'          => $tarea,
                ]);
            }
        }

        return back()->with('success', '✅ Pizarra guardada correctamente.');
    }
}
<?php
namespace App\Http\Controllers;

use App\Models\Carga;
use App\Models\Tienda;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CargaController extends Controller {

    // Para trabajadores de tienda: formulario de nueva carga
    public function create() {
        $tiendas = Tienda::where('activa', 1)->orderBy('nombre')->get();
        return view('tienda.crear-carga', compact('tiendas'));
    }
    

    public function store(Request $request) {
        $request->validate([
            'tienda_id'     => 'required|exists:tiendas,id',
            'hora_necesaria' => 'required|date_format:H:i',
            'tipo_pedido'   => 'required|in:pedido_p,pedido_normal',
            'observaciones' => 'nullable|string|max:500',
        ]);

        Carga::create([
            'tienda_id'     => $request->tienda_id,
            'user_id'       => Auth::id(),
            'hora_necesaria' => $request->hora_necesaria,
            'tipo_pedido'   => $request->tipo_pedido,
            'estado'        => 'pendiente',
            'fecha'         => Carbon::today(),
            'observaciones' => $request->observaciones,
        ]);

        return back()->with('success', '¡Carga solicitada correctamente!');
    }

    // Para colaboradores de muelle: ver cargas del día
    public function cargasDelDia() {
        $hoy = Carbon::today()->toDateString();
        $cargas = Carga::with(['tienda', 'user', 'incidencias'])
            ->where('fecha', $hoy)
            ->orderBy('hora_necesaria')
            ->get();

        return view('colaborador.cargas', compact('cargas', 'hoy'));
    }

    public function cambiarEstado(Request $request, Carga $carga) {
        $request->validate([
            'estado' => 'required|in:pendiente,en_curso,completada',
        ]);

        $carga->update(['estado' => $request->estado]);

        return redirect()->route('cargas.dia')->with('success', 'Estado actualizado correctamente.');
    }
}

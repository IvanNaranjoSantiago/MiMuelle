<?php
namespace App\Http\Controllers;

use App\Models\Incidencia;
use App\Models\Carga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncidenciaController extends Controller {

    // Vista para TRABAJADOR DE TIENDA — crear incidencias
    public function index() {
        $user = Auth::user();

        $cargas = Carga::with(['tienda', 'incidencias'])
            ->whereHas('tienda', function($q) use ($user) {
                $q->where('nombre', 'LIKE', $user->tienda);
            })
            ->orderByDesc('fecha')
            ->orderBy('hora_necesaria')
            ->get();

        return view('tienda.incidencias', compact('cargas'));
    }

    // Guardar nueva incidencia
    public function store(Request $request) {
        $request->validate([
            'carga_id'    => 'required|exists:cargas,id',
            'tipo'        => 'required|in:carga_mal,carga_volcada,falta_algo,otro',
            'descripcion' => 'nullable|string|max:500',
        ]);

        Incidencia::create([
            'carga_id'    => $request->carga_id,
            'user_id'     => Auth::id(),
            'tipo'        => $request->tipo,
            'descripcion' => $request->descripcion,
            'estado'      => 'abierta',
        ]);

        return back()->with('success', 'Incidencia reportada correctamente.');
    }

    // Vista para COLABORADOR DE MUELLE — solo lectura
    public function vistaColaborador() {
        $incidencias = Incidencia::with(['carga.tienda', 'user'])
            ->whereIn('estado', ['abierta', 'revisada'])
            ->orderByRaw("FIELD(estado, 'abierta', 'revisada')")
            ->orderByDesc('created_at')
            ->get();

        return view('colaborador.incidencias', compact('incidencias'));
    }

    // Vista para ADMIN — gestión completa
    public function adminView() {
        $incidencias = Incidencia::with(['carga.tienda', 'user'])
            ->orderByRaw("FIELD(estado, 'abierta', 'revisada', 'resuelta')")
            ->orderByDesc('created_at')
            ->get();

        return view('admin.incidencias', compact('incidencias'));
    }

    // Admin cambia el estado
    public function updateEstado(Request $request, Incidencia $incidencia) {
        $request->validate([
            'estado' => 'required|in:abierta,revisada,resuelta'
        ]);
        $incidencia->update(['estado' => $request->estado]);
        return back()->with('success', 'Estado actualizado correctamente.');
    }

    // Admin elimina incidencia
    public function destroy(Incidencia $incidencia) {
        $incidencia->delete();
        return back()->with('success', 'Incidencia eliminada.');
    }
}
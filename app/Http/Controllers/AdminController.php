<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Carga;
use App\Models\Incidencia;
use App\Models\Tienda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller {

    public function dashboard() {
        $stats = [
            'colaboradores'   => User::where('role', 'colaborador_muelle')->count(),
            'trabajadores'    => User::where('role', 'trabajador_tienda')->count(),
            'cargasHoy'       => Carga::whereDate('fecha', today())->count(),
            'incidenciasAbiertas' => Incidencia::where('estado', 'abierta')->count(),
        ];
        return view('admin.dashboard', compact('stats'));
    }

    // CRUD de usuarios
    public function index() {
        $colaboradores = User::where('role', 'colaborador_muelle')->orderBy('name')->get();
        $trabajadores  = User::where('role', 'trabajador_tienda')->orderBy('name')->get();
        return view('admin.usuarios', compact('colaboradores', 'trabajadores'));
    }

    public function create() {
        $tiendas = Tienda::where('activa', 1)->orderBy('nombre')->get();
        return view('admin.crear-usuario', compact('tiendas'));
    }

    public function store(Request $request) {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:colaborador_muelle,trabajador_tienda',
            'tienda'   => 'nullable|string|required_if:role,trabajador_tienda',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'tienda'   => $request->tienda,
            'activo'   => true,
        ]);

        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $user) {
        $tiendas = Tienda::where('activa', 1)->orderBy('nombre')->get();
        return view('admin.editar-usuario', compact('user', 'tiendas'));
    }

    public function update(Request $request, User $user) {
    $request->validate([
        'name'   => 'required|string|max:100',
        'email'  => 'required|email|unique:users,email,'.$user->id,
        'role'   => 'required|in:colaborador_muelle,trabajador_tienda',
        'tienda' => 'nullable|string',
    ]);

    $data = [
        'name'   => $request->name,
        'email'  => $request->email,
        'role'   => $request->role,
        'tienda' => $request->tienda,
        'activo' => $request->has('activo') ? 1 : 0,
    ];

    if ($request->filled('password')) {
        $data['password'] = Hash::make($request->password);
    }

    $user->update($data);

    return redirect()->route('admin.usuarios.index')
        ->with('success', 'Usuario actualizado correctamente.');
}

    public function destroy(User $user) {
        if ($user->isAdmin()) {
            return back()->with('error', 'No puedes eliminar al administrador.');
        }
        $user->delete();
        return redirect()->route('admin.usuarios.index')
            ->with('success', 'Usuario eliminado.');
    }
}

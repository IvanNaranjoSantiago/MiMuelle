<?php
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PizarraController;
use App\Http\Controllers\CargaController;
use App\Http\Controllers\IncidenciaController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Ruta raíz → login
Route::get('/', fn() => redirect()->route('login'));

// ===== AUTENTICACIÓN =====
Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout',[LoginController::class, 'logout'])->name('logout');

// ===== COLABORADOR DE MUELLE =====
Route::middleware(['auth', 'role:colaborador_muelle,admin'])->group(function () {
    Route::get('/pizarra',            [PizarraController::class,  'index'])->name('pizarra.index');
    Route::get('/cargas-del-dia',     [CargaController::class,    'cargasDelDia'])->name('cargas.dia');
    Route::get('/incidencias-muelle', [IncidenciaController::class,'vistaColaborador'])->name('incidencias.colaborador');

    // 👇 NUEVA: cambiar estado de una carga
    Route::patch('/cargas/{carga}/estado', [CargaController::class, 'cambiarEstado'])->name('cargas.estado');
});

// ===== TRABAJADOR DE TIENDA =====
Route::middleware(['auth', 'role:trabajador_tienda,admin'])->group(function () {
    Route::get('/crear-carga',  [CargaController::class,    'create'])->name('cargas.create');
    Route::post('/crear-carga', [CargaController::class,    'store'])->name('cargas.store');
    Route::get('/incidencias',  [IncidenciaController::class,'index'])->name('incidencias.index');
    Route::post('/incidencias', [IncidenciaController::class,'store'])->name('incidencias.store');
});

// ===== ADMINISTRADOR =====
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // CRUD Usuarios
    Route::get('/usuarios',               [AdminController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/crear',         [AdminController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios',              [AdminController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{user}/editar', [AdminController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{user}',        [AdminController::class, 'update'])->name('usuarios.update');
    Route::delete('/usuarios/{user}',     [AdminController::class, 'destroy'])->name('usuarios.destroy');

    // Pizarra admin
    Route::get('/pizarra-admin',               [PizarraController::class, 'index'])->name('pizarra');
    Route::get('/pizarra-gestor',              [PizarraController::class, 'gestor'])->name('pizarra.gestor');
    Route::post('/pizarra-gestor',             [PizarraController::class, 'gestorStore'])->name('pizarra.store');
    Route::delete('/pizarra-gestor/{pizarra}', [PizarraController::class, 'gestorDestroy'])->name('pizarra.destroy');
    Route::post('/pizarra-guardar',            [PizarraController::class, 'gestorGuardar'])->name('pizarra.guardar');

    // Incidencias admin
    Route::get('/incidencias-admin',                 [IncidenciaController::class, 'adminView'])->name('incidencias');
    Route::patch('/incidencias/{incidencia}/estado', [IncidenciaController::class, 'updateEstado'])->name('incidencias.estado');
    Route::delete('/incidencias/{incidencia}',       [IncidenciaController::class, 'destroy'])->name('incidencias.destroy');
});
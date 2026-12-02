<?php

/**
 * Rutas web del sistema de boda.
 *
 * El modulo principal es "bodas". El listado y el detalle estan abiertos a
 * cualquier usuario autenticado; las rutas de creacion y eliminacion llevan
 * el middleware can para que un usuario normal reciba 403 antes de llegar al
 * controlador. La edicion se protege con can:update y la Policy decide si es
 * el duenio o el administrador.
 *
 * Se declaran las rutas una por una (en lugar de Route::resource) porque asi
 * queda visible que permiso exige cada una. Esa es la defensa perimetral que
 * complementa el authorize() del controlador y los @can de las vistas.
 */

use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\BodaController;
use App\Http\Controllers\ProfileController;
use App\Models\Boda;
use Illuminate\Support\Facades\Route;

// La raiz redirige al panel. Si no hay sesion, el middleware auth se encarga
// de enviar al login automaticamente.
Route::redirect('/', '/dashboard');

/*
 * El dashboard de Breeze ahora es solo un puente hacia el listado de bodas.
 * Se mantiene el nombre de ruta "dashboard" porque Breeze lo usa despues del
 * login y en varias redirecciones internas.
 */
Route::get('/dashboard', function () {
    return redirect()->route('bodas.index');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    /*
     * Listado de todas las bodas: cualquier autenticado puede verlo.
     */
    Route::get('bodas', [BodaController::class, 'index'])
        ->middleware('can:viewAny,'.Boda::class)
        ->name('bodas.index');

    /*
     * Crear y guardar: solo administrador (lo decide BodaPolicy::create).
     * "bodas/create" debe declararse antes de "bodas/{boda}" para que Laravel
     * no interprete "create" como el id de una boda.
     */
    Route::get('bodas/create', [BodaController::class, 'create'])
        ->middleware('can:create,'.Boda::class)
        ->name('bodas.create');

    Route::post('bodas', [BodaController::class, 'store'])
        ->middleware('can:create,'.Boda::class)
        ->name('bodas.store');

    /*
     * Detalle: visible para todos.
     */
    Route::get('bodas/{boda}', [BodaController::class, 'show'])
        ->middleware('can:view,boda')
        ->name('bodas.show');

    /*
     * Edicion: el middleware recibe el parametro {boda} ya resuelto por Route
     * Model Binding, y la Policy compara su user_id con el usuario actual.
     */
    Route::get('bodas/{boda}/edit', [BodaController::class, 'edit'])
        ->middleware('can:update,boda')
        ->name('bodas.edit');

    Route::put('bodas/{boda}', [BodaController::class, 'update'])
        ->middleware('can:update,boda')
        ->name('bodas.update');

    /*
     * Eliminar: solo administrador.
     */
    Route::delete('bodas/{boda}', [BodaController::class, 'destroy'])
        ->middleware('can:delete,boda')
        ->name('bodas.destroy');

    /*
     * Panel de usuarios: solo el administrador. El Gate manage-users se
     * evalua antes de entrar a cualquier ruta del grupo, y el controlador lo
     * vuelve a comprobar con authorize().
     */
    Route::middleware('can:manage-users')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('users', AdminUserController::class)
                ->parameters(['users' => 'user']);
        });

    /*
     * Perfil del usuario: datos personales y cambio de contrasena.
     */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';

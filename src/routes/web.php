<?php

/**
 * Rutas web del sistema de boda.
 *
 * Aqui se define el mapa principal de la aplicacion: la redireccion de inicio,
 * el panel autenticado y las rutas de perfil. Las rutas de autenticacion
 * (login, logout, recuperacion) viven en auth.php para mantener este archivo
 * ordenado.
 *
 * En las siguientes fases se agregaran el recurso de bodas y el panel de
 * usuarios del administrador. Todas las rutas internas van dentro del grupo
 * con middleware auth: un visitante sin sesion siempre termina en /login.
 */

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// La raiz redirige al panel. Si no hay sesion, el middleware auth se encarga
// de enviar al login automaticamente.
Route::redirect('/', '/dashboard');

/*
 * Panel autenticado. Se quito el middleware "verified" de Breeze porque este
 * sistema no exige confirmar el correo: las cuentas las crea el administrador
 * y deben poder entrar de inmediato.
 */
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

/*
 * Perfil del usuario: ver datos, actualizar nombre/correo y cambiar contrasena.
 * No se expone la eliminacion de cuenta porque los usuarios los administra el
 * admin desde su panel.
 */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';

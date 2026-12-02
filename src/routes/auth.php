<?php

/**
 * Rutas de autenticacion publicadas por Laravel Breeze.
 *
 * Este archivo concentra el ciclo de sesion: login, logout, recuperacion de
 * contrasena y confirmacion. Se mantiene separado de web.php para que las
 * rutas del sistema (bodas y usuarios) queden faciles de leer.
 *
 * Decision de negocio: se eliminaron las rutas de registro publico. En un
 * sistema de bodas los datos de las parejas son privados, por lo que las
 * cuentas las crea unicamente el administrador desde su panel. El usuario
 * final solo inicia sesion y administra su perfil.
 */

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

/*
 * Rutas para visitantes sin sesion. Solo se conservan login y recuperacion
 * de contrasena; el registro publico fue retirado a proposito.
 */
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

/*
 * Rutas para usuarios autenticados. Incluyen el cierre de sesion, el cambio
 * de contrasena desde el perfil y la verificacion de correo.
 */
Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    // El logout es POST a proposito: evita que un enlace GET cierre la sesion
    // por accidente y obliga a enviar el token CSRF.
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

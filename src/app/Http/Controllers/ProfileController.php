<?php

/**
 * ProfileController: permite que cada persona edite sus propios datos.
 *
 * Es el controlador que trae Breeze, adaptado al alcance del sistema. Solo
 * conserva dos acciones: mostrar el formulario de perfil y actualizar nombre y
 * correo. El cambio de contrasena se resuelve con el controlador de Breeze
 * (password.update), que exige la clave actual.
 *
 * Se elimino la accion destroy(): en este sistema las cuentas las administra
 * el admin desde /admin/usuarios, y borrar una cuenta desde el perfil dejaria
 * la boda huerfana o eliminaria datos sin control. Si el correo cambia, se
 * marca como no verificado, igual que en el flujo original.
 */

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Muestra el formulario de perfil del usuario autenticado.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Actualiza nombre y correo del usuario autenticado.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        // Si el correo cambio, se invalida la verificacion anterior.
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
}

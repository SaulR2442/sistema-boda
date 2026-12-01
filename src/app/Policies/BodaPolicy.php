<?php

/**
 * Policy BodaPolicy: decide quien puede ver, crear, editar y eliminar bodas.
 *
 * Es el centro de la regla de negocio del sistema:
 *   - El administrador puede hacer todo (lo resuelve before()).
 *   - Cualquier usuario autenticado puede ver todas las bodas.
 *   - Un usuario normal solo puede editar la boda cuyo user_id coincide con
 *     su propio id; no puede crear ni eliminar.
 *
 * Se aplica en tres capas para que no dependa de una sola verificacion: rutas
 * con middleware can, controlador con authorize() y vistas con @can. Si una
 * capa fallara, las otras siguen protegiendo el recurso.
 */

namespace App\Policies;

use App\Models\Boda;
use App\Models\User;

class BodaPolicy
{
    /**
     * Atajo de autorizacion para el administrador.
     *
     * Si retorna true, Laravel omite el resto de metodos y concede cualquier
     * accion. Si retorna null, continua con la evaluacion normal. Es
     * importante devolver null (no false) para los demas roles, de lo
     * contrario se bloquearia todo.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Ver el listado completo de bodas.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Ver el detalle de una boda concreta.
     */
    public function view(User $user, Boda $boda): bool
    {
        return true;
    }

    /**
     * Crear una boda. Solo el administrador asigna bodas a los usuarios.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Editar una boda existente: el duenio o el administrador (por before()).
     *
     * Se comparan enteros con === para evitar que una conversion implicita de
     * tipos deje pasar a otro usuario.
     */
    public function update(User $user, Boda $boda): bool
    {
        return (int) $boda->user_id === (int) $user->id;
    }

    /**
     * Eliminar una boda. El administrador pasa por before(); un usuario normal
     * nunca puede borrar, ni siquiera la suya.
     */
    public function delete(User $user, Boda $boda): bool
    {
        return false;
    }
}

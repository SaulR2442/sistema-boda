<?php

/**
 * Form Request para que el administrador edite una cuenta existente.
 *
 * El correo se valida como unico pero ignorando el usuario actual; de lo
 * contrario, guardar sin cambiar el correo se rechazaria a si mismo. La
 * contrasena es opcional: si se deja vacia se conserva la actual, y si se
 * escribe debe tener al menos 8 caracteres y coincidir con su confirmacion.
 *
 * La autorizacion usa el Gate "manage-users". El controlador ademas impide
 * que el admin se quite a si mismo el rol, para no dejar el sistema sin
 * administradores por error.
 */

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Confirma que quien edita la cuenta es administrador.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage-users') ?? false;
    }

    /**
     * Reglas de edicion de usuario.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // El route model binding entrega la instancia {user} de la ruta.
        $id = $this->route('user')?->id;

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'email',
                'max:150',
                // Ignora el correo actual para que guardar sin cambios funcione.
                Rule::unique('users', 'email')->ignore($id),
            ],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    /**
     * Mensajes personalizados en espanol.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo no tiene un formato valido.',
            'email.unique' => 'Ya existe una cuenta con ese correo.',
            'role.required' => 'El rol es obligatorio.',
            'role.in' => 'El rol debe ser admin o user.',
            'password.min' => 'La contrasena debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmacion de la contrasena no coincide.',
        ];
    }
}

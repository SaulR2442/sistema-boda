<?php

/**
 * Form Request para que el administrador cree una cuenta.
 *
 * Solo un usuario con el Gate "manage-users" puede ejecutar esta accion. El
 * correo debe ser unico porque la tabla users lo exige; el rol solo admite los
 * dos valores del sistema (admin o user) y la contrasena se pide confirmada
 * para evitar errores de digitacion al entregar la cuenta.
 *
 * Los mensajes estan en espanol y las longitudes coinciden con las columnas
 * de la migracion de usuarios. La contrasena se guarda hasheada en el
 * controlador, nunca en texto plano.
 */

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    /**
     * Confirma que quien crea la cuenta es administrador.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage-users') ?? false;
    }

    /**
     * Reglas del alta de usuario.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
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
            'password.required' => 'La contrasena es obligatoria.',
            'password.min' => 'La contrasena debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmacion de la contrasena no coincide.',
        ];
    }
}

<?php

/**
 * Form Request para crear una boda.
 *
 * Centraliza la validacion y la autorizacion fuera del controlador. Solo el
 * administrador puede llegar aqui (la Policy lo confirma), y debe elegir un
 * usuario que todavia no tenga boda: de ahi las reglas exists y unique sobre
 * user_id. La base de datos refuerza la misma regla con un indice unico.
 *
 * Los mensajes estan en espanol para que los errores del formulario sean
 * comprensibles. Las longitudes maximas coinciden con las columnas de la
 * migracion, evitando errores de SQL por datos demasiado largos.
 */

namespace App\Http\Requests;

use App\Models\Boda;
use Illuminate\Foundation\Http\FormRequest;

class StoreBodaRequest extends FormRequest
{
    /**
     * Solo el administrador puede crear bodas.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('create', Boda::class) ?? false;
    }

    /**
     * Reglas de validacion para el alta.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
                // Una sola boda por usuario: se valida antes de tocar la BD.
                'unique:bodas,user_id',
            ],
            'nombre_pareja' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date'],
            'hora' => ['nullable', 'date_format:H:i'],
            'lugar_ceremonia' => ['required', 'string', 'max:150'],
            'lugar_recepcion' => ['nullable', 'string', 'max:150'],
            'num_invitados' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'notas' => ['nullable', 'string', 'max:2000'],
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
            'user_id.required' => 'Debes seleccionar el usuario duenio de la boda.',
            'user_id.exists' => 'El usuario seleccionado no existe.',
            'user_id.unique' => 'Ese usuario ya tiene una boda registrada.',
            'nombre_pareja.required' => 'El nombre de la pareja es obligatorio.',
            'fecha.required' => 'La fecha de la boda es obligatoria.',
            'fecha.date' => 'La fecha no tiene un formato valido.',
            'hora.date_format' => 'La hora debe tener el formato HH:MM.',
            'lugar_ceremonia.required' => 'El lugar de la ceremonia es obligatorio.',
            'num_invitados.integer' => 'El numero de invitados debe ser un entero.',
            'num_invitados.min' => 'El numero de invitados no puede ser negativo.',
        ];
    }
}

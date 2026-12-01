<?php

/**
 * Form Request para actualizar una boda existente.
 *
 * A diferencia del alta, aqui no se permite cambiar el duenio: el user_id se
 * fija al crear el registro y no forma parte de las reglas de edicion. Asi se
 * evita que el admin reasigne una boda por accidente y que un usuario pueda
 * "apropiarse" de otra cambiando un campo oculto del formulario.
 *
 * La autorizacion delega en BodaPolicy: el administrador pasa por before() y
 * el usuario solo pasa si es el duenio. Las reglas de fecha, lugares y notas
 * son las mismas del alta para mantener consistencia.
 */

namespace App\Http\Requests;

use App\Models\Boda;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBodaRequest extends FormRequest
{
    /**
     * Autoriza solo si el usuario puede editar esta boda concreta.
     */
    public function authorize(): bool
    {
        $boda = $this->route('boda');

        return $boda instanceof Boda
            && ($this->user()?->can('update', $boda) ?? false);
    }

    /**
     * Reglas de validacion para la edicion.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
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

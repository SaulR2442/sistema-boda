<?php

/**
 * Modelo Boda: los detalles de la celebracion de un usuario.
 *
 * Cada boda pertenece a una sola cuenta (user_id unico en la base de datos).
 * El modelo expone los campos editables mediante $fillable, lo que protege
 * contra asignacion masiva: aunque un formulario enviara un user_id falso en
 * la edicion, la request de actualizacion no lo valida y el modelo no lo
 * permite actualizar.
 *
 * El cast de "fecha" a date permite mostrar la fecha con format() en Blade.
 * "num_invitados" se convierte a entero para que las comparaciones y sumas en
 * PHP sean predecibles. La relacion boda->user se usa para mostrar el duenio
 * en el listado y en el detalle.
 */

namespace App\Models;

use Database\Factories\BodaFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Boda extends Model
{
    /** @use HasFactory<BodaFactory> */
    use HasFactory;

    /**
     * Nombre explicito de la tabla (Laravel lo inferiria igual, pero asi el
     * codigo deja clara la convencion).
     */
    protected $table = 'bodas';

    /**
     * Campos que se pueden asignar de forma masiva.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'nombre_pareja',
        'fecha',
        'hora',
        'lugar_ceremonia',
        'lugar_recepcion',
        'num_invitados',
        'notas',
    ];

    /**
     * Conversiones automaticas de atributos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'num_invitados' => 'integer',
        ];
    }

    /**
     * Usuario duenio de la boda.
     *
     * La Policy usa esta relacion (a traves de user_id) para decidir si el
     * usuario autenticado puede editar el registro.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

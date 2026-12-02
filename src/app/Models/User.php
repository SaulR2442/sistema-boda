<?php

/**
 * Modelo User: representa a las personas que inician sesion en el sistema.
 *
 * Laravel Breeze ya trae la autenticacion base (nombre, correo, contrasena y
 * recuperacion). A este modelo le agregamos el rol "admin" o "user", que es
 * la pieza que permite diferenciar los dos niveles de uso del sistema de boda:
 * el administrador gestiona todo y el usuario solo puede editar su propia
 * boda.
 *
 * Los metodos isAdmin() e isUser() existen para que el resto del codigo no
 * compare cadenas sueltas ("admin", "user") por todos lados. Si manana cambia
 * la forma de representar el rol, solo se ajusta este archivo. Tambien se
 * declara la relacion con Boda para poder pedir "la boda de este usuario" de
 * forma expresiva.
 */

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Campos que se pueden asignar de forma masiva.
     *
     * "role" debe estar aqui para que el panel de administracion pueda
     * actualizarlo con User::create() o $user->update().
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Campos que nunca se exponen al serializar el modelo.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Conversiones automaticas de atributos.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Indica si el usuario es administrador del sistema.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Indica si el usuario es un usuario normal (nivel de solo lectura sobre
     * las bodas ajenas).
     */
    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    /**
     * Una persona puede tener una sola boda registrada en el sistema.
     *
     * La restriccion real vive en la base de datos (user_id unico en bodas);
     * esta relacion solo facilita el acceso desde PHP: $user->boda.
     */
    public function boda(): HasOne
    {
        return $this->hasOne(Boda::class);
    }
}

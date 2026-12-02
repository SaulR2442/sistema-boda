<?php

/**
 * Seeder UserSeeder: crea las cuentas base para probar el sistema.
 *
 * El sistema no permite registro publico, asi que estas cuentas son la puerta
 * de entrada para revisar los dos niveles de uso. El administrador puede
 * entrar al panel de usuarios y editar cualquier cuenta; el usuario normal
 * solo vera el listado de bodas y podra editar la suya.
 *
 * Se usa updateOrCreate() en lugar de create() para que el seeder sea
 * idempotente: si se ejecuta varias veces no duplica correos ni lanza el
 * error de la restriccion unique. Las contrasenas se guardan con Hash::make(),
 * nunca en texto plano.
 *
 * Credenciales de demostracion:
 *   admin@sena.edu.co   / Admin#2025  (rol admin)
 *   usuario@sena.edu.co / User#2025   (rol user)
 *   maria@sena.edu.co   / User#2025   (rol user)
 */

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Inserta o actualiza las cuentas de demostracion.
     */
    public function run(): void
    {
        // El administrador puede gestionar bodas y usuarios.
        User::updateOrCreate(
            ['email' => 'admin@sena.edu.co'],
            [
                'name' => 'Administrador SENA',
                'password' => Hash::make('Admin#2025'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Usuarios normales: ven todas las bodas, pero solo editan la suya.
        User::updateOrCreate(
            ['email' => 'usuario@sena.edu.co'],
            [
                'name' => 'Carlos Perez',
                'password' => Hash::make('User#2025'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'maria@sena.edu.co'],
            [
                'name' => 'Maria Gomez',
                'password' => Hash::make('User#2025'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );
    }
}

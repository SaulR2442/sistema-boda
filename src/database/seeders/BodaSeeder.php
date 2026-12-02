<?php

/**
 * Seeder BodaSeeder: asigna una boda de ejemplo a cada usuario normal.
 *
 * El administrador no recibe boda porque su funcion es gestionar el sistema,
 * no participar como pareja. Los usuarios normales si necesitan un registro
 * para poder probar la edicion de "su propia boda".
 *
 * Se usa updateOrCreate() con user_id como clave para que el seeder sea
 * idempotente: al ejecutarlo de nuevo actualiza los datos en lugar de fallar
 * por el indice unico de la tabla. Las fechas quedan en el futuro para que el
 * sistema se vea como una agenda real.
 */

namespace Database\Seeders;

use App\Models\Boda;
use App\Models\User;
use Illuminate\Database\Seeder;

class BodaSeeder extends Seeder
{
    /**
     * Crea una boda para cada usuario con rol "user".
     */
    public function run(): void
    {
        $usuario = User::where('email', 'usuario@sena.edu.co')->first();

        if ($usuario) {
            Boda::updateOrCreate(
                ['user_id' => $usuario->id],
                [
                    'nombre_pareja' => 'Carlos & Ana',
                    'fecha' => '2027-04-18',
                    'hora' => '16:30',
                    'lugar_ceremonia' => 'Parroquia San Jose, Medellin',
                    'lugar_recepcion' => 'Hacienda El Encanto, Envigado',
                    'num_invitados' => 120,
                    'notas' => 'Ceremonia al aire libre; plan de lluvia en el salon principal.',
                ]
            );
        }

        $maria = User::where('email', 'maria@sena.edu.co')->first();

        if ($maria) {
            Boda::updateOrCreate(
                ['user_id' => $maria->id],
                [
                    'nombre_pareja' => 'Maria & Jose',
                    'fecha' => '2027-09-05',
                    'hora' => '18:00',
                    'lugar_ceremonia' => 'Catedral Metropolitana, Medellin',
                    'lugar_recepcion' => 'Club Campestre, Medellin',
                    'num_invitados' => 200,
                    'notas' => 'Recepcion con cena servida y musica en vivo.',
                ]
            );
        }
    }
}

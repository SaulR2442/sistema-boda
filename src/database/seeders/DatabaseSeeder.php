<?php

/**
 * DatabaseSeeder: punto de entrada de la poblacion de la base de datos.
 *
 * Laravel ejecuta este seeder con "php artisan db:seed" o con
 * "php artisan migrate:fresh --seed". Aqui se decide el orden en que corren
 * los seeders del sistema; el orden importa porque las bodas necesitan que
 * primero existan sus usuarios duenios.
 *
 * El orden es obligatorio: primero UserSeeder (cuentas) y despues BodaSeeder,
 * porque cada boda necesita un user_id valido. Si se invirtiera, las bodas no
 * encontrarian duenio y el seeder fallaria.
 */

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Ejecuta los seeders en el orden correcto.
     */
    public function run(): void
    {
        $this->call([
            // Primero las cuentas: las bodas dependen de un user_id valido.
            UserSeeder::class,
            // Despues las bodas de los usuarios normales.
            BodaSeeder::class,
        ]);
    }
}

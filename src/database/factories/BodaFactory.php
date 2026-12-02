<?php

/**
 * Factory de bodas para pruebas y datos de ejemplo.
 *
 * Genera una boda realista y, si no se le pasa un user_id, crea tambien un
 * usuario duenio. Esa comodidad es util en las pruebas de autorizacion, donde
 * se necesita una boda concreta sin preocuparse por construir toda la
 * jerarquia a mano.
 *
 * Las fechas se generan en el futuro cercano y los lugares usan la ciudad de
 * Faker para que los datos de demostracion se vean coherentes. El locale
 * es_CO se configura en .env mediante APP_FAKER_LOCALE.
 */

namespace Database\Factories;

use App\Models\Boda;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Boda>
 */
class BodaFactory extends Factory
{
    /**
     * Define los valores por defecto de una boda.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Si no se indica duenio, se crea un usuario nuevo para la boda.
            'user_id' => User::factory(),
            'nombre_pareja' => $this->faker->firstName().' & '.$this->faker->firstName(),
            'fecha' => $this->faker->dateTimeBetween('+1 month', '+1 year')->format('Y-m-d'),
            'hora' => $this->faker->time('H:i'),
            'lugar_ceremonia' => 'Iglesia '.$this->faker->city(),
            'lugar_recepcion' => 'Salon '.$this->faker->company(),
            'num_invitados' => $this->faker->numberBetween(40, 300),
            'notas' => $this->faker->optional()->sentence(),
        ];
    }
}

<?php

/**
 * Prueba base de navegacion.
 *
 * La raiz del sistema ya no muestra una pagina de bienvenida: redirige al
 * panel autenticado. Por eso la prueba espera un 302 hacia /dashboard y no un
 * 200, que es el comportamiento por defecto del esqueleto de Laravel.
 *
 * Esta prueba sirve como verificacion rapida de que las rutas web se cargan
 * correctamente despues de cada cambio en routes/web.php.
 */

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_application_redirects_to_the_dashboard(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/dashboard');
    }
}

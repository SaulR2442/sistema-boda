<?php

/**
 * Controlador base de la aplicacion.
 *
 * Laravel 11/12 dejo esta clase vacia por defecto: ya no incluye los traits de
 * autorizacion y validacion que antes traia. Como el sistema usa Policies para
 * bodas y usuarios, aqui se agrega AuthorizesRequests una sola vez para que
 * todos los controladores puedan llamar a $this->authorize().
 *
 * La validacion se maneja con Form Requests, por lo que no es necesario
 * incluir ValidatesRequests. Mantener la clase minima evita cargar funciones
 * que no se usan.
 */

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller
{
    use AuthorizesRequests;
}

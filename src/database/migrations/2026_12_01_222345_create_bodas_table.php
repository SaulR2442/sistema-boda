<?php

/**
 * Migracion: crea la tabla "bodas", el corazon del sistema.
 *
 * Cada fila representa la boda de un usuario. La columna user_id es unica,
 * lo que aplica a nivel de base de datos la regla de negocio "una boda por
 * usuario": aunque dos peticiones intentaran registrar dos bodas al mismo
 * tiempo, MariaDB rechazaria la segunda. La llave foranea se elimina en
 * cascada para que, si el administrador borra una cuenta, no queden bodas
 * huerfanas.
 *
 * Los campos elegidos cubren los detalles basicos de una boda: pareja, fecha,
 * hora, ceremonia, recepcion, numero de invitados y notas. Los datos
 * opcionales se marcan como nullable para no obligar a completar todo desde
 * el primer momento.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla bodas con su relacion hacia users.
     */
    public function up(): void
    {
        Schema::create('bodas', function (Blueprint $table) {
            $table->id();

            // unique() es la regla "una boda por usuario" a nivel de BD.
            // cascadeOnDelete evita registros huerfanos si se borra el dueno.
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('nombre_pareja', 150);
            $table->date('fecha');
            $table->time('hora')->nullable();
            $table->string('lugar_ceremonia', 150);
            $table->string('lugar_recepcion', 150)->nullable();
            $table->unsignedInteger('num_invitados')->nullable();
            $table->text('notas')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Elimina la tabla si se revierte la migracion.
     */
    public function down(): void
    {
        Schema::dropIfExists('bodas');
    }
};

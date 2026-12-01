<?php

/**
 * Migracion: agrega la columna "role" a la tabla users.
 *
 * El sistema de boda tiene dos niveles de uso: administrador y usuario. En
 * lugar de crear una tabla pivot de permisos (compleja para un alcance
 * basico), guardamos el rol como una cadena dentro del mismo usuario. Asi el
 * control de acceso se resuelve con una comparacion simple en el modelo y en
 * la Policy de las bodas.
 *
 * El valor por defecto es "user": cualquier cuenta nueva nace con el menor
 * privilegio posible. Solo un administrador podra cambiarlo desde el modulo
 * de gestion de usuarios. Esto sigue el principio de privilegio minimo que
 * se trabaja en la Semana 6 del curso.
 *
 * La migracion es reversible: el metodo down elimina la columna, pero antes
 * comprueba que exista para evitar errores si se ejecuta dos veces o si la
 * tabla fue modificada manualmente.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega el rol con valor por defecto "user".
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Se ubica despues de email para que sea facil de leer en la BD.
            $table->string('role', 20)
                ->default('user')
                ->after('email');
        });
    }

    /**
     * Revierte la migracion eliminando la columna.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Se valida la existencia antes de borrar: hace el rollback seguro
            // incluso si la columna ya no esta presente.
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
        });
    }
};

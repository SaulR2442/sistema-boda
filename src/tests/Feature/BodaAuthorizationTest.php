<?php

/**
 * Pruebas de autorizacion del modulo de bodas.
 *
 * Comprueban la regla central del sistema: el administrador puede ver, crear,
 * editar y eliminar cualquier boda; el usuario normal ve todas pero solo
 * puede editar la suya. Tambien verifican que un visitante sin sesion sea
 * enviado al login.
 *
 * Cada prueba crea sus propios datos con las factories dentro de una base
 * limpia (RefreshDatabase). Asi no dependen de los seeders de desarrollo y
 * pueden ejecutarse en cualquier orden.
 */

namespace Tests\Feature;

use App\Models\Boda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BodaAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Datos validos reutilizados por las pruebas de creacion y edicion.
     *
     * @return array<string, mixed>
     */
    private function datosBoda(array $overrides = []): array
    {
        return array_merge([
            'nombre_pareja' => 'Ana & Luis',
            'fecha' => '2027-05-20',
            'hora' => '16:00',
            'lugar_ceremonia' => 'Iglesia Central',
            'lugar_recepcion' => 'Salon Principal',
            'num_invitados' => 100,
            'notas' => 'Boda de prueba',
        ], $overrides);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/bodas')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_see_all_weddings(): void
    {
        $duenioUno = User::factory()->create(['role' => 'user']);
        $duenioDos = User::factory()->create(['role' => 'user']);
        $visitante = User::factory()->create(['role' => 'user']);

        Boda::factory()->create([
            'user_id' => $duenioUno->id,
            'nombre_pareja' => 'Ana & Luis',
        ]);

        Boda::factory()->create([
            'user_id' => $duenioDos->id,
            'nombre_pareja' => 'Maria & Jose',
        ]);

        $this->actingAs($visitante)
            ->get('/bodas')
            ->assertOk()
            ->assertSee('Ana & Luis')
            ->assertSee('Maria & Jose');
    }

    public function test_authenticated_user_can_see_wedding_detail(): void
    {
        $duenio = User::factory()->create(['role' => 'user']);
        $visitante = User::factory()->create(['role' => 'user']);
        $boda = Boda::factory()->create([
            'user_id' => $duenio->id,
            'nombre_pareja' => 'Ana & Luis',
        ]);

        $this->actingAs($visitante)
            ->get(route('bodas.show', $boda))
            ->assertOk()
            ->assertSee('Ana & Luis')
            ->assertSee($duenio->email);
    }

    public function test_owner_can_edit_own_wedding(): void
    {
        $duenio = User::factory()->create(['role' => 'user']);
        $boda = Boda::factory()->create(['user_id' => $duenio->id]);

        $this->actingAs($duenio)
            ->get(route('bodas.edit', $boda))
            ->assertOk();

        $this->actingAs($duenio)
            ->put(route('bodas.update', $boda), $this->datosBoda([
                'nombre_pareja' => 'Ana & Luis Actualizado',
            ]))
            ->assertRedirect(route('bodas.index'));

        $this->assertDatabaseHas('bodas', [
            'id' => $boda->id,
            'nombre_pareja' => 'Ana & Luis Actualizado',
        ]);
    }

    public function test_user_cannot_edit_another_users_wedding(): void
    {
        $duenio = User::factory()->create(['role' => 'user']);
        $otro = User::factory()->create(['role' => 'user']);
        $boda = Boda::factory()->create([
            'user_id' => $duenio->id,
            'nombre_pareja' => 'Ana & Luis',
        ]);

        $this->actingAs($otro)
            ->get(route('bodas.edit', $boda))
            ->assertForbidden();

        $this->actingAs($otro)
            ->put(route('bodas.update', $boda), $this->datosBoda([
                'nombre_pareja' => 'Intento ajeno',
            ]))
            ->assertForbidden();

        // La boda conserva el nombre original: el intento no se aplico.
        $this->assertDatabaseHas('bodas', [
            'id' => $boda->id,
            'nombre_pareja' => 'Ana & Luis',
        ]);

        $this->assertDatabaseMissing('bodas', [
            'id' => $boda->id,
            'nombre_pareja' => 'Intento ajeno',
        ]);
    }

    public function test_admin_can_edit_any_wedding(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $duenio = User::factory()->create(['role' => 'user']);
        $boda = Boda::factory()->create(['user_id' => $duenio->id]);

        $this->actingAs($admin)
            ->get(route('bodas.edit', $boda))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('bodas.update', $boda), $this->datosBoda([
                'nombre_pareja' => 'Editada por admin',
            ]))
            ->assertRedirect(route('bodas.index'));

        $this->assertDatabaseHas('bodas', [
            'id' => $boda->id,
            'nombre_pareja' => 'Editada por admin',
        ]);
    }

    public function test_user_cannot_create_or_delete_weddings(): void
    {
        $usuario = User::factory()->create(['role' => 'user']);
        $boda = Boda::factory()->create();

        $this->actingAs($usuario)
            ->get(route('bodas.create'))
            ->assertForbidden();

        $this->actingAs($usuario)
            ->post(route('bodas.store'), $this->datosBoda([
                'user_id' => $usuario->id,
            ]))
            ->assertForbidden();

        $this->actingAs($usuario)
            ->delete(route('bodas.destroy', $boda))
            ->assertForbidden();
    }

    public function test_admin_can_create_and_delete_weddings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $duenio = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->get(route('bodas.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('bodas.store'), $this->datosBoda([
                'user_id' => $duenio->id,
            ]))
            ->assertRedirect(route('bodas.index'));

        $this->assertDatabaseHas('bodas', [
            'user_id' => $duenio->id,
            'nombre_pareja' => 'Ana & Luis',
        ]);

        $boda = Boda::where('user_id', $duenio->id)->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('bodas.destroy', $boda))
            ->assertRedirect(route('bodas.index'));

        $this->assertDatabaseMissing('bodas', ['id' => $boda->id]);
    }
}

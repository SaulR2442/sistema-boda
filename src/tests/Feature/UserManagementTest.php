<?php

/**
 * Pruebas del panel de administracion de usuarios.
 *
 * Verifican que el Gate manage-users realmente bloquee a los usuarios normales
 * y que el administrador pueda crear, editar y eliminar cuentas. Tambien
 * cubren dos protecciones importantes: el admin no puede quitarse su propio
 * rol ni borrar su propia cuenta.
 *
 * Se comprueba ademas que al eliminar un usuario su boda desaparezca por la
 * llave foranea en cascada, evitando registros huerfanos.
 */

namespace Tests\Feature;

use App\Models\Boda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_access_user_management(): void
    {
        $usuario = User::factory()->create(['role' => 'user']);
        $otro = User::factory()->create(['role' => 'user']);

        $this->actingAs($usuario)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($usuario)->get(route('admin.users.create'))->assertForbidden();
        $this->actingAs($usuario)->get(route('admin.users.edit', $otro))->assertForbidden();
    }

    public function test_admin_can_see_the_user_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $usuario = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee($admin->email)
            ->assertSee($usuario->email);
    }

    public function test_admin_can_create_a_user_with_hashed_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'name' => 'Nuevo Usuario',
                'email' => 'nuevo@example.com',
                'role' => 'user',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
            ])
            ->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'nuevo@example.com')->firstOrFail();

        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('Password123!', $user->password));
    }

    public function test_admin_can_update_a_user_without_changing_password(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $usuario = User::factory()->create(['role' => 'user']);
        $hashOriginal = $usuario->password;

        $this->actingAs($admin)
            ->put(route('admin.users.update', $usuario), [
                'name' => 'Usuario Editado',
                'email' => 'editado@example.com',
                'role' => 'admin',
            ])
            ->assertRedirect(route('admin.users.index'));

        $usuario->refresh();

        $this->assertSame('Usuario Editado', $usuario->name);
        $this->assertSame('editado@example.com', $usuario->email);
        $this->assertSame('admin', $usuario->role);
        // Sin campo password, el hash original no debe cambiar.
        $this->assertSame($hashOriginal, $usuario->password);
    }

    public function test_admin_cannot_remove_own_admin_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.users.edit', $admin))
            ->put(route('admin.users.update', $admin), [
                'name' => $admin->name,
                'email' => $admin->email,
                'role' => 'user',
            ])
            ->assertRedirect(route('admin.users.edit', $admin))
            ->assertSessionHas('error');

        $this->assertSame('admin', $admin->refresh()->role);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.users.index'))
            ->delete(route('admin.users.destroy', $admin))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_deleting_a_user_also_deletes_their_wedding(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $usuario = User::factory()->create(['role' => 'user']);
        $boda = Boda::factory()->create(['user_id' => $usuario->id]);

        $this->actingAs($admin)
            ->delete(route('admin.users.destroy', $usuario))
            ->assertRedirect(route('admin.users.index'));

        $this->assertDatabaseMissing('users', ['id' => $usuario->id]);
        $this->assertDatabaseMissing('bodas', ['id' => $boda->id]);
    }
}

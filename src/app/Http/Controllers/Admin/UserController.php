<?php

/**
 * Admin\UserController: gestion de cuentas para el administrador.
 *
 * Vive en el subespacio Admin porque no forma parte del area del usuario
 * normal. Todas sus acciones estan protegidas por el Gate "manage-users" en
 * las rutas y se vuelven a validar con authorize() en cada metodo.
 *
 * Permite listar, buscar, crear, editar y eliminar usuarios. Al eliminar una
 * cuenta, la llave foranea de bodas esta configurada en cascada, de modo que
 * su boda tambien se elimina y no quedan registros huerfanos. El controlador
 * impide que el admin se elimine a si mismo o se quite su propio rol.
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Roles disponibles en el sistema.
     *
     * @var list<string>
     */
    private array $roles = ['admin', 'user'];

    /**
     * Listado paginado de cuentas con busqueda y filtro por rol.
     */
    public function index(Request $request)
    {
        $this->authorize('manage-users');

        $q = trim((string) $request->query('q', ''));
        $role = (string) $request->query('role', '');

        $users = User::query()
            // with('boda') muestra si la cuenta ya tiene boda sin consultas N+1.
            ->with('boda')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when(in_array($role, $this->roles, true), function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'q' => $q,
            'role' => $role,
            'roles' => $this->roles,
        ]);
    }

    /**
     * Formulario de creacion de cuenta.
     */
    public function create()
    {
        $this->authorize('manage-users');

        // Se pasa un modelo vacio para reutilizar el mismo parcial _form que
        // usa la edicion y detectar el modo con $user->exists.
        $user = new User();

        return view('admin.users.create', [
            'user' => $user,
            'roles' => $this->roles,
        ]);
    }

    /**
     * Crea la cuenta con la contrasena hasheada.
     */
    public function store(StoreUserRequest $request)
    {
        $this->authorize('manage-users');

        $data = $request->validated();

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            // Hash::make evita guardar la clave en texto plano.
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('ok', "Usuario creado: {$user->email}");
    }

    /**
     * No hay pantalla de detalle separada: se va directo a editar.
     */
    public function show(User $user)
    {
        $this->authorize('manage-users');

        return redirect()->route('admin.users.edit', $user);
    }

    /**
     * Formulario de edicion de una cuenta.
     */
    public function edit(User $user)
    {
        $this->authorize('manage-users');

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $this->roles,
        ]);
    }

    /**
     * Actualiza datos, rol y, opcionalmente, contrasena.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('manage-users');

        $data = $request->validated();

        // Proteccion contra auto-bloqueo: el admin no puede degradarse.
        if ($user->id === $request->user()->id && $data['role'] !== 'admin') {
            return back()
                ->withInput()
                ->with('error', 'No puedes quitarte a ti mismo el rol de administrador.');
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        // Solo se cambia la clave si el campo vino diligenciado.
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('ok', 'Usuario actualizado correctamente.');
    }

    /**
     * Elimina una cuenta (y su boda por cascada), sin permitir auto-borrado.
     */
    public function destroy(Request $request, User $user)
    {
        $this->authorize('manage-users');

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'No puedes eliminar tu propio usuario.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('ok', 'Usuario eliminado correctamente.');
    }
}

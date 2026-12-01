<?php

/**
 * BodaController: gestiona el ciclo completo de las bodas.
 *
 * El listado y el detalle estan disponibles para cualquier usuario
 * autenticado. La creacion y la eliminacion son exclusivas del administrador;
 * la edicion la puede hacer el admin o el duenio de la boda. Esa regla no se
 * escribe aqui: se delega en BodaPolicy mediante authorize(), de modo que la
 * logica de permisos viva en un solo lugar.
 *
 * El listado carga la relacion user con eager loading para evitar el problema
 * N+1 (una consulta por cada boda al mostrar el duenio). Tambien admite un
 * filtro opcional por pareja o lugar y conserva la busqueda al paginar.
 */

namespace App\Http\Controllers;

use App\Http\Requests\StoreBodaRequest;
use App\Http\Requests\UpdateBodaRequest;
use App\Models\Boda;
use App\Models\User;
use Illuminate\Http\Request;

class BodaController extends Controller
{
    /**
     * Listado paginado de todas las bodas con busqueda opcional.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Boda::class);

        $q = trim((string) $request->query('q', ''));

        $bodas = Boda::query()
            // with('user') evita consultas extra al pintar el duenio.
            ->with('user')
            ->when($q !== '', function ($query) use ($q) {
                // Se agrupa el OR entre parentesis para que un futuro filtro
                // adicional no se mezcle con estas condiciones.
                $query->where(function ($sub) use ($q) {
                    $sub->where('nombre_pareja', 'like', "%{$q}%")
                        ->orWhere('lugar_ceremonia', 'like', "%{$q}%")
                        ->orWhere('lugar_recepcion', 'like', "%{$q}%");
                });
            })
            ->orderBy('fecha')
            ->paginate(10)
            ->withQueryString();

        return view('bodas.index', compact('bodas', 'q'));
    }

    /**
     * Formulario para que el administrador registre una boda.
     */
    public function create()
    {
        $this->authorize('create', Boda::class);

        // Solo se ofrecen usuarios que aun no tienen boda, porque la relacion
        // es uno a uno y la BD rechazaria un segundo registro.
        $usuarios = User::doesntHave('boda')->orderBy('name')->get();

        $boda = new Boda();

        return view('bodas.create', compact('boda', 'usuarios'));
    }

    /**
     * Guarda una boda nueva usando los datos ya validados.
     */
    public function store(StoreBodaRequest $request)
    {
        $this->authorize('create', Boda::class);

        Boda::create($request->validated());

        return redirect()
            ->route('bodas.index')
            ->with('ok', 'Boda creada correctamente.');
    }

    /**
     * Detalle de una boda.
     */
    public function show(Boda $boda)
    {
        $this->authorize('view', $boda);

        $boda->load('user');

        return view('bodas.show', compact('boda'));
    }

    /**
     * Formulario de edicion (admin o duenio).
     */
    public function edit(Boda $boda)
    {
        $this->authorize('update', $boda);

        return view('bodas.edit', compact('boda'));
    }

    /**
     * Actualiza los detalles de la boda.
     */
    public function update(UpdateBodaRequest $request, Boda $boda)
    {
        $this->authorize('update', $boda);

        $boda->update($request->validated());

        return redirect()
            ->route('bodas.index')
            ->with('ok', 'Boda actualizada correctamente.');
    }

    /**
     * Elimina una boda. Solo el administrador supera la Policy.
     */
    public function destroy(Boda $boda)
    {
        $this->authorize('delete', $boda);

        $boda->delete();

        return redirect()
            ->route('bodas.index')
            ->with('ok', 'Boda eliminada correctamente.');
    }
}

{{--
    Parcial compartido por crear y editar boda (principio DRY).

    Recibe $boda (un modelo nuevo o existente) y, solo en el alta, la coleccion
    $usuarios disponibles. La variable $esEdicion decide dos cosas: si se
    muestra el selector de duenio y si se envia un user_id al servidor.

    Los campos usan old() para recuperar lo escrito cuando la validacion falla
    y, si no hay error, toman el valor actual del modelo. Todos los inputs
    tienen un name que coincide exactamente con las reglas de los Form Request.
--}}
@php
    $esEdicion = $boda->exists;
    $sinUsuarios = ! $esEdicion && isset($usuarios) && $usuarios->isEmpty();
@endphp

{{-- Errores generales de validacion devueltos por el Form Request. --}}
@if ($errors->any())
    <div class="rounded-md bg-red-50 p-4 text-sm text-red-800">
        <p class="font-semibold">Revisa los siguientes campos:</p>
        <ul class="mt-2 list-disc ps-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- En el alta se elige el duenio; en edicion se muestra solo como dato. --}}
@if (! $esEdicion)
    <div>
        <x-input-label for="user_id" :value="__('Usuario duenio')" />
        <select id="user_id" name="user_id"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                required>
            <option value="">Selecciona un usuario...</option>
            @foreach ($usuarios as $usuario)
                <option value="{{ $usuario->id }}" @selected(old('user_id') == $usuario->id)>
                    {{ $usuario->name }} ({{ $usuario->email }})
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('user_id')" class="mt-2" />

        @if ($sinUsuarios)
            <p class="mt-2 text-sm text-amber-700">
                Todos los usuarios ya tienen una boda registrada. Crea un usuario nuevo
                o edita la boda existente.
            </p>
        @endif
    </div>
@else
    <div>
        <x-input-label :value="__('Usuario duenio')" />
        <p class="mt-1 rounded-md bg-gray-50 px-3 py-2 text-sm text-gray-700">
            {{ $boda->user->name }} ({{ $boda->user->email }})
        </p>
        <p class="mt-1 text-xs text-gray-500">
            El duenio se define al crear la boda y no se puede cambiar desde la edicion.
        </p>
    </div>
@endif

<div>
    <x-input-label for="nombre_pareja" :value="__('Nombre de la pareja')" />
    <x-text-input id="nombre_pareja" name="nombre_pareja" type="text" class="mt-1 block w-full"
                  :value="old('nombre_pareja', $boda->nombre_pareja)" required />
    <x-input-error :messages="$errors->get('nombre_pareja')" class="mt-2" />
</div>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    <div>
        <x-input-label for="fecha" :value="__('Fecha de la boda')" />
        <x-text-input id="fecha" name="fecha" type="date" class="mt-1 block w-full"
                      :value="old('fecha', $boda->fecha?->format('Y-m-d'))" required />
        <x-input-error :messages="$errors->get('fecha')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="hora" :value="__('Hora (opcional)')" />
        <x-text-input id="hora" name="hora" type="time" class="mt-1 block w-full"
                      :value="old('hora', $boda->hora ? substr($boda->hora, 0, 5) : '')" />
        <x-input-error :messages="$errors->get('hora')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="lugar_ceremonia" :value="__('Lugar de la ceremonia')" />
    <x-text-input id="lugar_ceremonia" name="lugar_ceremonia" type="text" class="mt-1 block w-full"
                  :value="old('lugar_ceremonia', $boda->lugar_ceremonia)" required />
    <x-input-error :messages="$errors->get('lugar_ceremonia')" class="mt-2" />
</div>

<div>
    <x-input-label for="lugar_recepcion" :value="__('Lugar de la recepcion (opcional)')" />
    <x-text-input id="lugar_recepcion" name="lugar_recepcion" type="text" class="mt-1 block w-full"
                  :value="old('lugar_recepcion', $boda->lugar_recepcion)" />
    <x-input-error :messages="$errors->get('lugar_recepcion')" class="mt-2" />
</div>

<div>
    <x-input-label for="num_invitados" :value="__('Numero de invitados (opcional)')" />
    <x-text-input id="num_invitados" name="num_invitados" type="number" min="0" class="mt-1 block w-full"
                  :value="old('num_invitados', $boda->num_invitados)" />
    <x-input-error :messages="$errors->get('num_invitados')" class="mt-2" />
</div>

<div>
    <x-input-label for="notas" :value="__('Notas (opcional)')" />
    <textarea id="notas" name="notas" rows="4"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('notas', $boda->notas) }}</textarea>
    <x-input-error :messages="$errors->get('notas')" class="mt-2" />
</div>

@if ($sinUsuarios)
    {{-- El boton de crear boda vive fuera del parcial; aqui solo se informa
         que no hay usuarios disponibles. --}}
    <p class="text-sm text-amber-700">
        No hay usuarios disponibles para asignar una nueva boda.
    </p>
@endif

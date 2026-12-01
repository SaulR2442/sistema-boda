{{--
    Parcial compartido para crear y editar usuarios.

    Detecta el modo con $user->exists. En el alta pide contrasena obligatoria y
    confirmacion; en la edicion la deja opcional para conservar la actual. Los
    valores se recuperan con old() cuando falla la validacion y, si no, del
    modelo.

    Si el administrador se edita a si mismo, el selector de rol se deshabilita
    y se envia un campo oculto con "admin". El controlador tambien bloquea la
    auto-degradacion como segunda capa de proteccion.
--}}
@php
    $esEdicion = $user->exists;
    $editaPropio = $esEdicion && $user->id === auth()->id();
@endphp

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

<div>
    <x-input-label for="name" :value="__('Nombre completo')" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                  :value="old('name', $user->name)" required autocomplete="name" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div>
    <x-input-label for="email" :value="__('Correo electronico')" />
    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                  :value="old('email', $user->email)" required autocomplete="email" />
    <x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>

<div>
    <x-input-label for="role" :value="__('Rol')" />
    <select id="role" name="role"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            @disabled($editaPropio)>
        @foreach ($roles as $rol)
            <option value="{{ $rol }}" @selected(old('role', $user->role ?: 'user') === $rol)>
                {{ ucfirst($rol) }}
            </option>
        @endforeach
    </select>

    {{-- Un select deshabilitado no se envia; este hidden conserva el rol admin
         cuando el administrador se edita a si mismo. --}}
    @if ($editaPropio)
        <input type="hidden" name="role" value="admin">
        <p class="mt-1 text-xs text-gray-500">
            No puedes quitarte tu propio rol de administrador.
        </p>
    @endif

    <x-input-error :messages="$errors->get('role')" class="mt-2" />
</div>

<div>
    <x-input-label for="password"
                   :value="$esEdicion ? __('Nueva contrasena (opcional)') : __('Contrasena')" />
    <x-text-input id="password" name="password" type="password" class="mt-1 block w-full"
                  autocomplete="new-password" @required(! $esEdicion) />
    <x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>

<div>
    <x-input-label for="password_confirmation" :value="__('Confirmar contrasena')" />
    <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                  class="mt-1 block w-full" autocomplete="new-password" @required(! $esEdicion) />
</div>

<p class="text-xs text-gray-500">
    {{ $esEdicion
        ? 'Deja la contrasena en blanco para conservar la actual. Si la cambias, debe tener al menos 8 caracteres.'
        : 'La contrasena debe tener al menos 8 caracteres y se guarda cifrada.' }}
</p>

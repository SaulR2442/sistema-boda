# Recopilacion tecnica: semanas 1 a 7 de Laravel

Este documento consolida los siete PDF del curso de Laravel (programa ADSO) y
explica como cada tema se aplico al Sistema Boda. No sustituye a las
presentaciones originales, que quedan en la carpeta local `documentos/`; sirve
como mapa de estudio y como evidencia de las decisiones tomadas en el
proyecto.

La idea central del curso es construir un CRUD incremental: primero el entorno,
despues rutas y vistas, luego persistencia con Eloquent, validacion con Form
Requests, autenticacion con Breeze y finalmente autorizacion por roles con
Policies y Gates. El Sistema Boda sigue exactamente esa progresion, cambiando
el dominio "aprendices" por "bodas" y reduciendo los roles a dos: `admin` y
`user`.

Cada seccion resume los conceptos, muestra los comandos o fragmentos clave y
termina con la forma en que se implemento en este repositorio. Las versiones
reales del entorno son PHP 8.2.4, Laravel 12.75.0, Breeze 2.4.2, Composer
2.10.3, MariaDB 10.4.28, Node.js 24.18.0 y npm 11.16.0.

---

## Semana 1 - Instalacion y primer arranque

### Objetivo

Dejar un entorno reproducible con XAMPP/LAMPP, PHP, Composer, Laravel, Git y
VS Code. Crear el proyecto, configurar `.env`, conectar la base de datos y
ejecutar las primeras migraciones.

### Conceptos clave

- XAMPP/LAMPP integra Apache, MariaDB, PHP y phpMyAdmin.
- PHP debe estar en el `PATH` para que Composer y Artisan usen la misma
  version.
- Las extensiones necesarias son `openssl`, `pdo_mysql`, `mbstring`,
  `fileinfo` y `zip`.
- `php.ini` controla las extensiones; una linea con `;` esta comentada.
- `.env` guarda la configuracion del entorno y no se versiona.
- `APP_KEY` se genera con Artisan y es obligatoria para sesiones y cifrado.
- `php artisan migrate` crea las tablas de Laravel.

### Comandos de referencia

```bash
php -v
composer -V
git --version
code --version

composer create-project laravel/laravel gestor-adso
cd gestor-adso
php artisan --version

copy .env.example .env        # Windows
cp .env.example .env          # Linux/macOS
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan serve
```

### Aplicacion en el Sistema Boda

- El proyecto Laravel vive en `src/`, no en la raiz del repositorio.
- La base de datos se llama `sistema_boda` con `utf8mb4_unicode_ci`.
- Se uso MariaDB 10.4.28 en el puerto 3307 mediante una instancia local
  privada, para no depender de permisos de administrador. El README explica
  como usar tambien el MySQL de XAMPP/LAMPP en el puerto 3306.
- `APP_NAME` es "Sistema Boda", `APP_LOCALE=es` y
  `APP_FAKER_LOCALE=es_CO`.
- `.env.example` se versiona; `.env` esta ignorado por Git.
- La carpeta `documentos/` con los PDF se agrego a `.gitignore`.

---

## Semana 2 - Routing y controladores REST

### Objetivo

Entender el flujo MVC: una URL llega a una ruta, la ruta llama a un metodo del
controlador y el controlador devuelve una vista Blade.

### Conceptos clave

- Metodos HTTP: GET, POST, PUT/PATCH y DELETE.
- `Route::redirect()` y `Route::resource()`.
- Un Resource Controller genera las siete acciones: index, create, store,
  show, edit, update y destroy.
- Blade usa `@extends`, `@section`, `@yield`, `@include`, `@if` y `@csrf`.
- `route('nombre')` evita URLs escritas a mano.
- Todo formulario POST necesita `@csrf`.
- La validacion minima se hace con `$request->validate()`.

### Comandos de referencia

```bash
php artisan make:controller AprendizController --resource
php artisan route:list
php artisan route:clear
```

### Aplicacion en el Sistema Boda

El modulo principal es `BodaController`. En lugar de `Route::resource()` se
declararon las rutas una por una para dejar visible que permiso exige cada
accion:

```php
Route::get('bodas', [BodaController::class, 'index'])
    ->middleware('can:viewAny,'.Boda::class)
    ->name('bodas.index');

Route::get('bodas/create', [BodaController::class, 'create'])
    ->middleware('can:create,'.Boda::class)
    ->name('bodas.create');

Route::get('bodas/{boda}/edit', [BodaController::class, 'edit'])
    ->middleware('can:update,boda')
    ->name('bodas.edit');
```

Las vistas estan en `resources/views/bodas/` y comparten un parcial
`_form.blade.php`. El layout principal es `layouts/app.blade.php` y el de
visitantes es `layouts/guest.blade.php`.

---

## Semana 3 - Migraciones, modelos, seeders y Eloquent

### Objetivo

Pasar de datos simulados a persistencia real con Eloquent.

### Conceptos clave

- Migracion: versiona la estructura de la base de datos.
- Modelo: representa una tabla y permite operaciones CRUD con objetos.
- `$fillable` protege contra asignacion masiva.
- Factory: genera datos falsos realistas con Faker.
- Seeder: puebla la base con datos iniciales.
- `paginate()` divide resultados y genera enlaces.
- Tinker permite probar consultas en consola.

### Comandos de referencia

```bash
php artisan make:model Aprendiz -mfs
php artisan migrate
php artisan db:seed --class=AprendizSeeder
php artisan migrate:fresh --seed
php artisan tinker
```

### Aplicacion en el Sistema Boda

Se genero el modelo con migracion, factory y seeder:

```bash
php artisan make:model Boda -mfs
```

La migracion de `bodas` define la regla de negocio en la base de datos:

```php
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
```

`user_id` unico garantiza una boda por usuario. `cascadeOnDelete()` evita
bodas huerfanas cuando se elimina una cuenta. El modelo `Boda` declara
`$fillable`, convierte `fecha` a objeto Carbon y define `belongsTo(User)`. El
modelo `User` define `hasOne(Boda)`.

Los seeders `UserSeeder` y `BodaSeeder` crean las cuentas demo y sus bodas. Se
usa `updateOrCreate()` para que sean idempotentes.

---

## Semana 4 - CRUD completo y validacion con Form Request

### Objetivo

Completar crear, leer, actualizar y eliminar con validacion centralizada y
buena experiencia de usuario.

### Conceptos clave

- Form Request: clase dedicada con `authorize()`, `rules()` y `messages()`.
- Regla `unique` en actualizacion con `->ignore($id)`.
- Parcial `_form.blade.php` para no duplicar formularios.
- `@method('PUT')` y `@method('DELETE')` simulan esos verbos en HTML.
- `old()` conserva los valores cuando falla la validacion.
- `@error` y `$errors` muestran mensajes claros.
- Filtros con `when()`, paginacion con `withQueryString()`.
- Confirmacion JavaScript antes de eliminar.

### Comandos de referencia

```bash
php artisan make:request StoreUpdateAprendizRequest
```

### Aplicacion en el Sistema Boda

Se separaron dos Form Requests porque el alta y la edicion no validan lo mismo:

- `StoreBodaRequest`: exige `user_id` con `exists:users,id` y
  `unique:bodas,user_id`; solo el admin puede crear.
- `UpdateBodaRequest`: no permite cambiar el duenio y autoriza con
  `$this->user()->can('update', $boda)`.

El parcial `resources/views/bodas/_form.blade.php` muestra el selector de
duenio solo en el alta y, en edicion, lo presenta como dato de solo lectura.
El listado permite buscar por pareja o lugar:

```php
->when($q !== '', function ($query) use ($q) {
    $query->where(function ($sub) use ($q) {
        $sub->where('nombre_pareja', 'like', "%{$q}%")
            ->orWhere('lugar_ceremonia', 'like', "%{$q}%")
            ->orWhere('lugar_recepcion', 'like', "%{$q}%");
    });
})
->orderBy('fecha')
->paginate(10)
->withQueryString();
```

El borrado se hace con formulario POST + `@method('DELETE')` y confirmacion
JavaScript. En el Sistema Boda solo el admin ve ese boton.

---

## Semana 5 - Autenticacion, rutas protegidas y layout

### Objetivo

Agregar login, logout, registro y proteccion de rutas con Laravel Breeze.

### Conceptos clave

- Breeze publica vistas Blade, rutas y controladores de autenticacion.
- El middleware `auth` redirige a `/login` si no hay sesion.
- `@auth` y `@guest` muestran contenido segun el estado de sesion.
- El logout debe ser POST con `@csrf`, nunca un enlace GET.
- El layout muestra el nombre del usuario y las opciones de sesion.
- Vite compila CSS y JavaScript; Node.js es requisito.

### Comandos de referencia

```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
npm run build
php artisan migrate
```

### Aplicacion en el Sistema Boda

Breeze se instalo con el stack Blade y Tailwind. Se hicieron tres ajustes:

1. **Se desactivo el registro publico.** En un sistema de bodas los datos son
   privados y las cuentas las crea el administrador. Se eliminaron las rutas,
   la vista y el controlador de registro.
2. **Se tradujeron las pantallas principales** (login, layout, perfil y
   navegacion).
3. **Se elimino la opcion de borrar la cuenta desde el perfil**, porque la
   gestion de cuentas corresponde al admin.

Todas las rutas internas estan dentro de `Route::middleware('auth')`. El
logout se mantiene como formulario POST con `@csrf` en
`layouts/navigation.blade.php`.

---

## Semana 6 - Autorizacion: roles, Policies y middleware can

### Objetivo

Controlar que acciones puede hacer cada perfil, no solo si esta autenticado.

### Conceptos clave

- Rol: atributo del usuario que habilita permisos.
- Gate: autorizacion simple sin modelo.
- Policy: autorizacion organizada por modelo.
- `before()`: atajo que concede todo al administrador.
- `$this->authorize()` en el controlador.
- Middleware `can` en las rutas.
- Directivas `@can` y `@cannot` en Blade.
- Defensa en capas: ruta, controlador y vista.

### Aplicacion en el Sistema Boda

La columna `role` se agrego con una migracion y valor por defecto `user`. El
modelo `User` expone `isAdmin()` e `isUser()`.

`BodaPolicy` implementa la regla central:

```php
public function before(User $user, string $ability): ?bool
{
    if ($user->isAdmin()) {
        return true;
    }

    return null; // No devolver false: permitiria que otros metodos evaluen.
}

public function viewAny(User $user): bool
{
    return true;
}

public function create(User $user): bool
{
    return false;
}

public function update(User $user, Boda $boda): bool
{
    return (int) $boda->user_id === (int) $user->id;
}

public function delete(User $user, Boda $boda): bool
{
    return false;
}
```

La Policy se registra explicitamente en `AppServiceProvider`:

```php
Gate::policy(Boda::class, BodaPolicy::class);
```

Las tres capas quedan asi:

- **Ruta:** `->middleware('can:update,boda')`.
- **Controlador:** `$this->authorize('update', $boda)`.
- **Vista:** `@can('update', $boda)`.

---

## Semana 7 - Administracion de usuarios y RBAC

### Objetivo

Permitir que el administrador cree cuentas, asigne roles y que cada usuario
pueda cambiar su propia contrasena.

### Conceptos clave

- RBAC (Role-Based Access Control): permisos segun el rol.
- Gate `manage-users` para restringir todo el panel administrativo.
- CRUD de usuarios con validacion de correo unico.
- Contrasenas hasheadas con `Hash::make()` o el cast `hashed`.
- Proteccion contra auto-eliminacion y auto-degradacion.
- Breeze ya incluye el cambio de contrasena en el perfil.

### Aplicacion en el Sistema Boda

Se definio el Gate en `AppServiceProvider`:

```php
Gate::define('manage-users', fn (User $user) => $user->isAdmin());
```

Las rutas administrativas viven bajo prefijo y nombre `admin.`:

```php
Route::middleware('can:manage-users')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', AdminUserController::class)
            ->parameters(['users' => 'user']);
    });
```

`Admin\UserController` implementa listado con busqueda y filtro por rol,
creacion, edicion y eliminacion. `StoreUserRequest` y `UpdateUserRequest`
validan nombre, correo unico, rol (`admin` o `user`) y contrasena. En la
edicion, la contrasena es opcional y el correo se ignora a si mismo con
`Rule::unique('users', 'email')->ignore($id)`.

Dos protecciones importantes:

- El admin no puede eliminarse a si mismo (`destroy`).
- El admin no puede quitarse su propio rol (`update`); ademas la vista
  deshabilita el selector cuando se edita a si mismo.

Al eliminar un usuario, su boda se borra por la llave foranea en cascada.

---

## Sintesis: arquitectura final

```
Navegador
   |
   v
routes/web.php  (middleware auth + can)
   |
   v
BodaController / Admin\UserController
   |
   +--> Form Requests (validacion + autorizacion)
   |
   +--> BodaPolicy / Gate manage-users
   |
   v
Modelos Eloquent (Boda, User)
   |
   v
MariaDB (users, bodas)
   |
   v
Vistas Blade + Tailwind (layouts/app, bodas/*, admin/users/*)
```

## Matriz de permisos

| Accion | Administrador | Usuario |
|---|---|---|
| Ver listado de bodas | Si | Si |
| Ver detalle de cualquier boda | Si | Si |
| Crear boda | Si | No |
| Editar cualquier boda | Si | No |
| Editar su propia boda | Si | Si |
| Eliminar boda | Si | No |
| Acceder a `/admin/users` | Si | No |
| Crear/editar/eliminar usuarios | Si | No |
| Editar su perfil y contrasena | Si | Si |

## Mapa de rutas

| Metodo | URI | Nombre | Permiso |
|---|---|---|---|
| GET | `/` | - | Publico (redirige) |
| GET | `/login` | `login` | Invitado |
| POST | `/login` | - | Invitado |
| POST | `/logout` | `logout` | Autenticado |
| GET | `/dashboard` | `dashboard` | Autenticado |
| GET | `/bodas` | `bodas.index` | Autenticado |
| GET | `/bodas/create` | `bodas.create` | Admin |
| POST | `/bodas` | `bodas.store` | Admin |
| GET | `/bodas/{boda}` | `bodas.show` | Autenticado |
| GET | `/bodas/{boda}/edit` | `bodas.edit` | Admin o duenio |
| PUT | `/bodas/{boda}` | `bodas.update` | Admin o duenio |
| DELETE | `/bodas/{boda}` | `bodas.destroy` | Admin |
| GET | `/admin/users` | `admin.users.index` | Admin |
| POST | `/admin/users` | `admin.users.store` | Admin |
| GET | `/admin/users/{user}/edit` | `admin.users.edit` | Admin |
| PUT | `/admin/users/{user}` | `admin.users.update` | Admin |
| DELETE | `/admin/users/{user}` | `admin.users.destroy` | Admin |
| GET | `/profile` | `profile.edit` | Autenticado |
| PATCH | `/profile` | `profile.update` | Autenticado |

## Modelo de datos

```
users
├── id
├── name
├── email (unique)
├── password
├── role (admin | user)
└── timestamps

bodas
├── id
├── user_id (unique, FK -> users.id, cascade delete)
├── nombre_pareja
├── fecha
├── hora (nullable)
├── lugar_ceremonia
├── lugar_recepcion (nullable)
├── num_invitados (nullable)
├── notas (nullable)
└── timestamps
```

Relaciones:

- `User hasOne Boda`
- `Boda belongsTo User`

## Decisiones tecnicas y justificacion

- **Dos roles en una columna string, no tabla pivot.** El alcance es basico y
  los roles son fijos; una tabla de permisos agregaria complejidad sin
  beneficio. La columna se valida con `Rule::in(['admin', 'user'])`.
- **Una boda por usuario con `unique`.** La regla se aplica en la base de
  datos, no solo en la interfaz, para que no pueda violarse con dos peticiones
  simultaneas.
- **El duenio no se cambia al editar.** Se define al crear la boda; asi el
  admin no reasigna por accidente y el usuario no puede apropiarse de otra.
- **Registro publico desactivado.** Evita que cualquier persona vea nombres,
  fechas y lugares de las bodas. El admin crea las cuentas.
- **Tres capas de autorizacion.** Ruta, controlador y vista repiten la
  verificacion; si una falla, las otras siguen protegiendo.
- **Eliminacion en cascada.** Borrar una cuenta elimina su boda y evita
  registros huerfanos.
- **Comentarios en el codigo.** Cada archivo propio tiene un encabezado de dos
  a tres parrafos y las partes no obvias estan comentadas en espanol.

## Evidencias sugeridas para la entrega

1. `php artisan route:list --except-vendor`.
2. `php artisan migrate:status`.
3. `php artisan test` con las 36 pruebas en verde.
4. Login con `admin@sena.edu.co` mostrando el enlace "Usuarios".
5. Listado de bodas como admin con botones Nueva/Editar/Eliminar.
6. Login con `usuario@sena.edu.co` mostrando solo "Ver" y "Editar" en su boda.
7. Intento de editar la boda de otro usuario con respuesta 403.
8. Panel de usuarios con busqueda y filtro por rol.
9. Formulario de perfil con cambio de contrasena.
10. `git log --oneline --graph --all` mostrando el gitflow.

## Comandos de referencia rapida

```bash
# Entorno
php artisan --version
php artisan about
php artisan optimize:clear

# Base de datos
php artisan migrate
php artisan migrate:fresh --seed
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=BodaSeeder

# Rutas y pruebas
php artisan route:list --except-vendor
php artisan test

# Servidor y assets
npm run build
php artisan serve

# Git
git log --oneline --graph --all
git status
```

## Gitflow y convencion de comentarios

El historial se construyo desde `develop` con ramas cortas por funcionalidad:
`feature/01-base-laravel`, `feature/02-auth-breeze`,
`feature/03-bodas-policy`, `feature/04-admin-usuarios` y
`feature/05-docs-pruebas`. Cada una se integro con `git merge --no-ff`. La
version 1.0.0 se publico en `main` y en GitHub con el tag `v1.0.0`. La version
2 (rediseno visual) se trabaja en `develop` y permanece local hasta su
revision.

Cada archivo creado o modificado incluye un encabezado explicativo de dos o
tres parrafos, y las secciones delicadas (Policy, reglas `unique`, filtros,
permisos, cascadas y validaciones) tienen comentarios en linea. Los archivos
generados por Laravel, Composer, npm o Breeze que no se modificaron se dejan
como vienen para no ensuciar el codigo de terceros.

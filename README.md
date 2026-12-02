# Sistema Boda

Sistema basico de gestion de bodas construido con Laravel 12 y Laravel Breeze.
Tiene dos niveles de uso: un **administrador** que puede crear, editar y
eliminar cualquier boda y administrar las cuentas, y un **usuario** que puede
ver todas las bodas pero solo editar la suya.

El proyecto nace como ejercicio integrador de las siete semanas de Laravel del
programa ADSO. La carpeta `documentos/` contiene los PDF originales y esta
ignorada por Git; el resumen tecnico consolidado vive en
[`docs/recopilacion-semanas-1-7.md`](docs/recopilacion-semanas-1-7.md).

> Estado: version **1.0.0** implementada, probada y publicada en GitHub.
> Repositorio: <https://github.com/SaulR2442/sistema-boda>
> La version 2 (rediseno visual) se trabaja en `develop` y permanece local
> hasta su revision.

## Funcionalidades

- Login y logout con Laravel Breeze (registro publico desactivado).
- Perfil propio: nombre, correo y cambio de contrasena.
- Listado de todas las bodas con busqueda por pareja o lugar y paginacion.
- Detalle de cada boda con sus datos y el usuario duenio.
- El usuario duenio puede editar su boda; el administrador puede editar
  cualquiera.
- El administrador crea y elimina bodas.
- Panel `/admin/users`: listar, buscar, filtrar por rol, crear, editar y
  eliminar cuentas.
- El administrador no puede eliminarse a si mismo ni quitarse su rol.
- Al eliminar un usuario, su boda se elimina en cascada.

## Stack real del entorno

| Herramienta | Version comprobada |
|---|---|
| PHP | 8.2.4 (LAMPP) |
| Laravel | 12.75.0 |
| Laravel Breeze | 2.4.2 |
| Composer | 2.10.3 |
| MariaDB | 10.4.28 |
| Node.js | 24.18.0 |
| npm | 11.16.0 |

## Estructura del repositorio

```
sistema-boda/
├── documentos/                 # PDF del curso (ignorado por Git)
├── docs/
│   └── recopilacion-semanas-1-7.md
├── src/                        # Proyecto Laravel
│   ├── app/
│   ├── database/
│   ├── resources/views/
│   ├── routes/
│   ├── tests/
│   └── .env.example
├── .gitignore
└── README.md
```

---

## Puesta en marcha

### 1. Entrar al proyecto e instalar dependencias

```bash
cd src
composer install
npm install
```

### 2. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

Revisa en `.env` los valores de conexion. Por defecto apuntan a MariaDB en el
puerto **3307** con la base `sistema_boda` y el usuario `root` sin contrasena
(entorno local).

### 3. Base de datos

#### Opcion A: MySQL/MariaDB de XAMPP o LAMPP (puerto 3306)

```bash
sudo /opt/lampp/lampp startmysql
/opt/lampp/bin/mariadb -h 127.0.0.1 -P 3306 -u root -e \
  "CREATE DATABASE IF NOT EXISTS sistema_boda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Ajusta `DB_PORT=3306` en `.env` si usas esta opcion.

#### Opcion B: instancia privada del proyecto (puerto 3307, sin `sudo`)

Es la opcion que se uso durante el desarrollo. Los datos viven fuera del
repositorio, en `~/.local/share/sistema-boda/`.

Inicializar una sola vez:

```bash
mkdir -p "$HOME/.local/share/sistema-boda/mariadb" "$HOME/.local/share/sistema-boda/log"
/opt/lampp/bin/mariadb-install-db --defaults-file=/dev/null \
  --datadir="$HOME/.local/share/sistema-boda/mariadb" \
  --basedir=/opt/lampp --auth-root-authentication-method=normal --skip-test-db
```

Arrancar:

```bash
nohup /opt/lampp/sbin/mariadbd --defaults-file=/dev/null --basedir=/opt/lampp \
  --datadir="$HOME/.local/share/sistema-boda/mariadb" \
  --port=3307 --bind-address=127.0.0.1 \
  --socket="$HOME/.local/share/sistema-boda/mysql.sock" \
  --pid-file="$HOME/.local/share/sistema-boda/mysqld.pid" \
  > "$HOME/.local/share/sistema-boda/log/mariadb.log" 2>&1 &
```

Crear la base:

```bash
/opt/lampp/bin/mariadb --protocol=tcp -h 127.0.0.1 -P 3307 -u root -e \
  "CREATE DATABASE IF NOT EXISTS sistema_boda CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Detener:

```bash
/opt/lampp/bin/mariadb-admin --protocol=tcp -h 127.0.0.1 -P 3307 -u root shutdown
```

### 4. Migraciones y datos demo

```bash
php artisan migrate --seed
```

Esto crea las tablas y ejecuta `UserSeeder` y `BodaSeeder`.

### 5. Compilar assets y levantar el servidor

```bash
npm run build
php artisan serve
```

Abre <http://127.0.0.1:8000>.

---

## Credenciales de demostracion

| Rol | Correo | Contrasena |
|---|---|---|
| Administrador | `admin@sena.edu.co` | `Admin#2025` |
| Usuario (con boda) | `usuario@sena.edu.co` | `User#2025` |
| Usuario (con boda) | `maria@sena.edu.co` | `User#2025` |

## Matriz de permisos

| Accion | Administrador | Usuario |
|---|---|---|
| Ver el listado de todas las bodas | Si | Si |
| Ver el detalle de cualquier boda | Si | Si |
| Crear bodas | Si | No |
| Editar cualquier boda | Si | No |
| Editar su propia boda | Si | Si |
| Eliminar bodas | Si | No |
| Ver y administrar `/admin/users` | Si | No |
| Editar su perfil y contrasena | Si | Si |

La regla se aplica en tres capas: middleware `can` en las rutas,
`$this->authorize()` en los controladores y directivas `@can` en las vistas.

## Rutas principales

| Metodo | Ruta | Acceso |
|---|---|---|
| GET | `/` | Redirige a `/dashboard` |
| GET | `/dashboard` | Autenticado; redirige a `/bodas` |
| GET | `/bodas` | Autenticado |
| GET | `/bodas/{boda}` | Autenticado |
| GET | `/bodas/create` | Solo admin |
| POST | `/bodas` | Solo admin |
| GET | `/bodas/{boda}/edit` | Admin o duenio |
| PUT | `/bodas/{boda}` | Admin o duenio |
| DELETE | `/bodas/{boda}` | Solo admin |
| GET | `/admin/users` | Solo admin |
| GET | `/admin/users/create` | Solo admin |
| GET | `/admin/users/{user}/edit` | Solo admin |
| PUT | `/admin/users/{user}` | Solo admin |
| DELETE | `/admin/users/{user}` | Solo admin |
| GET | `/profile` | Autenticado |
| PATCH | `/profile` | Autenticado |

## Modelo de datos

- `users`: id, name, email, password, `role` (`admin` o `user`), timestamps.
- `bodas`: id, `user_id` (unico), nombre_pareja, fecha, hora, lugar_ceremonia,
  lugar_recepcion, num_invitados, notas, timestamps.

`user_id` es unico: la base de datos garantiza **una boda por usuario**. La
llave foranea usa `cascadeOnDelete`, por lo que al borrar una cuenta se borra
su boda.

## Pruebas

```bash
cd src
php artisan test
```

Cobertura actual: 36 pruebas y 106 aserciones. Incluyen autenticacion, perfil,
autorizacion de bodas por rol y gestion de usuarios.

Comandos utiles de verificacion:

```bash
php artisan route:list --except-vendor
php artisan migrate:status
```

## Gitflow utilizado

```
main
 └── develop
      ├── feature/01-base-laravel
      ├── feature/02-auth-breeze
      ├── feature/03-bodas-policy
      ├── feature/04-admin-usuarios
      └── feature/05-docs-pruebas
```

Cada feature se integro a `develop` con `git merge --no-ff`. La version 1.0.0
se publico en `main` y en GitHub con el tag `v1.0.0`. La version 2 (rediseno
visual) se trabaja en `develop` y no se publica hasta su revision. Para ver el
historial:

```bash
git log --oneline --graph --all
```

## Documentacion

- [`docs/recopilacion-semanas-1-7.md`](docs/recopilacion-semanas-1-7.md):
  resumen de los siete PDF y como se aplico cada tema al sistema.
- `documentos/`: PDF originales, solo en local (ignorados por Git).

## Notas

- El registro publico esta desactivado: las cuentas las crea el administrador.
- El correo de recuperacion de contrasena usa la configuracion `MAIL_*` de
  `.env`; en local no hay SMTP configurado.
- Los comentarios del codigo explican el proposito de cada archivo y las
  decisiones no obvias (Policies, reglas `unique`, filtros y permisos).

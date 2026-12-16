# CupoLibre

Sistema de gestión de talleres e inscripciones para el centro cultural CupoLibre.
Práctico de Laravel con sitio público, ABM interno y API REST.

## Integrantes

- **Santiago Garabaya**
- **Luca Dirrocco**

**Centro cultural:** CupoLibre

## Funcionalidades

- **Sitio público:** portada con hero y carousel de imágenes, listado de
  talleres con filtro por categoría, detalle con foto, cupos y formulario de
  inscripción, y contacto con mapa embebido.
- **Inscripciones:** alta desde el detalle del taller, validación de cupo y de
  email repetido, listado de inscriptos y cancelación.
- **Gestión de talleres:** alta, edición y baja con carga opcional de imagen,
  búsqueda por nombre y ordenamiento por columnas en el listado.
- **API REST:** los mismos talleres, inscripciones y reglas de negocio en
  `/api`, sin autenticación.
- **Datos de demostración:** docentes, talleres e inscripciones generados con
  factories y seeders.

## Stack

| Componente   | Versión                                          |
| ------------ | ------------------------------------------------ |
| Laravel      | 13.46.0 (`composer.json`: `^13.17`)              |
| PHP          | 8.5.13                                           |
| MariaDB      | 11.4.14                                          |
| PHPUnit      | 12.5.48                                          |
| Servidor web | nginx (`nginx:alpine`)                           |
| Frontend     | Blade, CSS propio sin build y JavaScript vanilla |

Las tipografías se sirven localmente desde `public/fonts`; no se usan CDNs ni
frameworks de JavaScript.

## Requisitos

- Docker Engine con Docker Compose v2.
- Puertos libres: `8000` para la aplicación y, opcionalmente, `3307` para
  MariaDB desde el host.
- No hace falta PHP, Composer ni MariaDB instalados en el host.

## Puesta en marcha

```bash
cp .env.example .env
docker compose build
docker compose up -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate:fresh --seed
```

La aplicación queda disponible en
[http://localhost:8000](http://localhost:8000).

> Si tu usuario del host no tiene UID/GID `1000`, compilá con
> `DOCKER_UID=$(id -u) DOCKER_GID=$(id -g) docker compose build` para evitar
> problemas de permisos sobre los archivos montados.

Comandos útiles:

```bash
docker compose ps
docker compose logs -f
docker compose exec app bash
docker compose down
docker compose down -v   # elimina también el volumen de MariaDB
```

### Ejecución local sin Docker

Requisitos: PHP 8.3 o superior con las extensiones de Laravel, Composer y una
instancia local de MariaDB/MySQL.

```bash
composer install
cp .env.example .env
# En .env: DB_HOST=127.0.0.1, DB_PORT=3306 y las credenciales de tu base local.
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

La aplicación queda disponible en [http://localhost:8000](http://localhost:8000).
Si usás la base del entorno Docker desde el host, configurá `DB_HOST=127.0.0.1`
y `DB_PORT=3307` en `.env`.

## Base de datos

La aplicación dentro de Docker se conecta a `db:3306`. MariaDB también se
publica en el host en el puerto `3307`:

| Dato       | Valor por defecto |
| ---------- | ----------------- |
| Host       | `127.0.0.1`       |
| Puerto     | `3307`            |
| Base       | `cupolibre`       |
| Usuario    | `cupolibre`       |
| Contraseña | `cupolibre_dev`   |

Los valores se pueden cambiar en `.env` (`DB_DATABASE`, `DB_USERNAME`,
`DB_PASSWORD`, `MARIADB_ROOT_PASSWORD`).

Para ejecutar la app en el host contra esa base, usá `DB_HOST=127.0.0.1` y
`DB_PORT=3307`. El contenedor `app` debe seguir usando `DB_HOST=db`.

## Tests y estilo

```bash
docker compose exec app php artisan test
docker compose exec app vendor/bin/pint --test
```

La suite usa SQLite `:memory:` (ver `phpunit.xml`), por lo que no usa la base
MariaDB ni requiere migraciones en ella. Para corregir el estilo
automáticamente:

```bash
docker compose exec app vendor/bin/pint --dirty
```

## Rutas web

Todos los controladores web están en `App\Http\Controllers`.

| Método    | URI                                         | Nombre                              | Controlador                      |
| --------- | ------------------------------------------- | ----------------------------------- | -------------------------------- |
| GET       | `/`                                         | `inicio`                            | `PaginaController@inicio`        |
| GET       | `/talleres`                                 | `talleres.index`                    | `PaginaController@talleres`      |
| GET       | `/talleres/{taller}`                        | `talleres.show`                     | `PaginaController@taller`        |
| POST      | `/talleres/{taller}/inscripciones`          | `talleres.inscripciones.store`      | `InscripcionController@store`    |
| GET       | `/contacto`                                 | `contacto`                          | `PaginaController@contacto`      |
| GET       | `/gestion/talleres`                         | `gestion.talleres.index`            | `TallerController@index`         |
| GET       | `/gestion/talleres/create`                  | `gestion.talleres.create`           | `TallerController@create`        |
| POST      | `/gestion/talleres`                         | `gestion.talleres.store`            | `TallerController@store`         |
| GET       | `/gestion/talleres/{taller}/edit`           | `gestion.talleres.edit`             | `TallerController@edit`          |
| PUT/PATCH | `/gestion/talleres/{taller}`                | `gestion.talleres.update`           | `TallerController@update`        |
| DELETE    | `/gestion/talleres/{taller}`                | `gestion.talleres.destroy`          | `TallerController@destroy`       |
| GET       | `/gestion/talleres/{taller}/inscripciones`  | `gestion.talleres.inscripciones.index` | `InscripcionController@index` |
| DELETE    | `/gestion/inscripciones/{inscripcion}`      | `gestion.inscripciones.destroy`     | `InscripcionController@destroy`  |

## API REST

Prefijo `/api`. Los requests deben enviar `Accept: application/json`; sin ese
header, los errores de validación responden `302` en lugar de `422`.

| Método    | URI                                    | Éxito | Errores                                                          |
| --------- | -------------------------------------- | ----- | ---------------------------------------------------------------- |
| GET       | `/api/talleres`                        | `200` | —                                                                |
| GET       | `/api/talleres/{taller}`               | `200` | `404`                                                            |
| POST      | `/api/talleres`                        | `201` | `422`                                                            |
| PUT/PATCH | `/api/talleres/{taller}`               | `200` | `404`, `422`                                                     |
| DELETE    | `/api/talleres/{taller}`               | `204` | `404`, `409` si tiene inscriptos                                 |
| POST      | `/api/talleres/{taller}/inscripciones` | `201` | `404`, `422` por datos inválidos, falta de cupo o email repetido |

### Ejemplos de request y respuesta

#### `GET /api/talleres/{taller}` → `200`

```http
GET /api/talleres/2
Accept: application/json
```

```json
{
  "data": {
    "id": 2,
    "docente_id": 2,
    "nombre": "Fotografía urbana con celular",
    "descripcion": "…",
    "categoria": "Fotografía",
    "dia_semana": "Martes",
    "hora_inicio": "14:00:00",
    "duracion_minutos": 90,
    "cupo": 8,
    "precio": "9000.00",
    "fecha_inicio": "2027-01-05T03:00:00.000000Z",
    "created_at": "2026-12-16T11:47:38.000000Z",
    "updated_at": "2026-12-16T11:47:38.000000Z",
    "inscripciones_count": 4,
    "cupos_disponibles": 4,
    "docente": {
      "id": 2,
      "nombre": "Bruno Ferrari",
      "email": "bruno.ferrari@cupolibre.test",
      "especialidad": "Fotografía",
      "created_at": "2026-12-16T11:47:38.000000Z",
      "updated_at": "2026-12-16T11:47:38.000000Z"
    }
  }
}
```

#### `POST /api/talleres` → `201`

```http
POST /api/talleres
Accept: application/json
Content-Type: application/json

{
  "nombre": "Taller de ejemplo",
  "descripcion": "Descripción de ejemplo para la documentación.",
  "categoria": "Cerámica",
  "docente_id": 1,
  "dia_semana": "Lunes",
  "hora_inicio": "10:00",
  "duracion_minutos": 90,
  "cupo": 10,
  "precio": 12000,
  "fecha_inicio": "2027-03-01"
}
```

```json
{
  "data": {
    "id": 16,
    "docente_id": 1,
    "nombre": "Taller de ejemplo",
    "descripcion": "Descripción de ejemplo para la documentación.",
    "categoria": "Cerámica",
    "dia_semana": "Lunes",
    "hora_inicio": "10:00",
    "duracion_minutos": 90,
    "cupo": 10,
    "precio": "12000.00",
    "fecha_inicio": "2027-03-01T03:00:00.000000Z",
    "created_at": "2026-12-16T11:50:21.000000Z",
    "updated_at": "2026-12-16T11:50:21.000000Z",
    "inscripciones_count": 0,
    "cupos_disponibles": 10,
    "docente": {
      "id": 1,
      "nombre": "Ana Martínez",
      "email": "ana.martinez@cupolibre.test",
      "especialidad": "Cerámica",
      "created_at": "2026-12-16T11:47:38.000000Z",
      "updated_at": "2026-12-16T11:47:38.000000Z"
    }
  }
}
```

#### `POST /api/talleres/{taller}/inscripciones` → `422` (email repetido)

```http
POST /api/talleres/2/inscripciones
Accept: application/json
Content-Type: application/json

{
  "nombre_alumno": "Alumno Repetido",
  "email": "alumno013@cupolibre.test",
  "telefono": "1145559999"
}
```

```json
{
  "message": "El valor de email ya está en uso.",
  "errors": {
    "email": [
      "El valor de email ya está en uso."
    ]
  }
}
```

Los timestamps y `fecha_inicio` de los ejemplos dependen del momento del seed.
La colección de Postman/Thunder Client y su environment están en
[`docs/api/`](docs/api/). La guía de importación, el contrato JSON y el orden de
ejecución están en [`docs/api/README.md`](docs/api/README.md).

## Datos de demostración

Después de `migrate:fresh --seed` la base queda con **6 docentes, 15 talleres y
60 inscripciones**, con IDs determinísticos:

| Taller | Estado                                                       |
| ------ | ------------------------------------------------------------ |
| `1`    | Completo: `12 / 12`                                          |
| `2`    | Con inscriptos: `4 / 8` (incluye `alumno013@cupolibre.test`) |
| `15`   | Sin inscriptos: `0 / 5`                                      |

`migrate:fresh --seed` **borra todos los datos actuales**. Volvé a ejecutarlo
después de una prueba destructiva de la API o del ABM.

## Diagrama entidad-relación

![Diagrama entidad-relación de CupoLibre](docs/der.png)

El diagrama muestra las tablas `docentes`, `talleres` e `inscripciones`, sus
claves primarias y foráneas, y el índice único `(taller_id, email)`. La fuente
editable en Mermaid está en [`docs/der.mmd`](docs/der.mmd) y la
descripción de las relaciones y cardinalidades en
[`docs/der.md`](docs/der.md).

## Documentación

- [`docs/SRS.md`](docs/SRS.md) — especificación de requisitos, reglas de
  negocio, diccionario de datos y endpoints.
- [`docs/der.md`](docs/der.md) — diagrama entidad-relación en
  Mermaid y cardinalidades.
- [`docs/der.png`](docs/der.png) — imagen exportada del
  diagrama.
- [`docs/api/README.md`](docs/api/README.md) — guía de la API y de la colección
  HTTP.
- [`docs/api/CupoLibre.postman_collection.json`](docs/api/CupoLibre.postman_collection.json)
  — colección lista para importar.
- [`docs/api/CupoLibre.local.postman_environment.json`](docs/api/CupoLibre.local.postman_environment.json)
  — environment local con las variables de los talleres sembrados.

## Capturas

Capturas del sitio y de la API tomadas sobre los datos del seed.

### Sitio público

| #  | Captura                                                                | Página                       | Descripción                                                            |
| -- | ---------------------------------------------------------------------- | ---------------------------- | ---------------------------------------------------------------------- |
| 01 | ![Inicio](docs/capturas/01-inicio-hero.png)                            | `/`                          | Página de inicio.                                                      |
| 02 | ![Talleres con filtro](docs/capturas/02-talleres-listado-filtro.png)   | `/talleres?categoria=Música` | Listado público de talleres con un filtro por categoría aplicado.      |
| 03 | ![Detalle del taller](docs/capturas/03-taller-detalle.png)             | `/talleres/2`                | Detalle de un taller con el formulario de inscripción.                 |
| 04 | ![Errores de validación](docs/capturas/04-taller-validacion.png)       | `/talleres/7`                | Formulario de inscripción con errores de validación.                   |
| 05 | ![Taller sin cupo libre](docs/capturas/05-taller-detalle-completo.png) | `/talleres/1`                | Aviso de taller completo, sin cupos disponibles.                       |

### Gestión de talleres e inscripciones

| #  | Captura                                                                            | Página                              | Descripción                                                            |
| -- | ---------------------------------------------------------------------------------- | ----------------------------------- | ---------------------------------------------------------------------- |
| 06 | ![Listado de gestión](docs/capturas/06-gestion-listado.png)                        | `/gestion/talleres`                 | Listado de gestión de talleres con inscriptos sobre cupo.              |
| 07 | ![Formulario de edición](docs/capturas/07-gestion-form.png)                        | `/gestion/talleres/7/edit`          | Formulario de edición de un taller.                                    |
| 08 | ![Eliminar taller con inscriptos](docs/capturas/08-eliminar-taller-inscriptos.png) | `/gestion/talleres`                 | Intento de eliminar un taller con inscriptos, con su mensaje de error. |
| 09 | ![Inscriptos del taller](docs/capturas/09-gestion-inscriptos.png)                  | `/gestion/talleres/7/inscripciones` | Listado de inscriptos de un taller.                                    |

### API

| #  | Captura                                                    | Petición                                | Descripción                                     |
| -- | ---------------------------------------------------------- | --------------------------------------- | ----------------------------------------------- |
| 10 | ![POST 201](docs/capturas/10-api-get-201.png)              | `POST api/talleres/{id}/inscripciones`  | Cliente HTTP con una respuesta `201` de la API. |
| 11 | ![Validación 422](docs/capturas/11-api-validacion-422.png) | `POST /api/talleres/{id}/inscripciones` | Cliente HTTP con una respuesta `422` de la API. |

### Tests

| #  | Captura                                            | Descripción                                                                                                       |
| -- | -------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------- |
| 12 | ![Suite de tests](docs/capturas/12-unit-tests.png) | Salida de `php artisan test` con todos los tests en verde. |

## Estructura

```text
app/Http/Controllers/       Controladores web y API
app/Http/Requests/          Validación de talleres e inscripciones
app/Models/                 Docente, Taller e Inscripcion
app/Services/               Reglas compartidas de inscripción
resources/views/            Vistas Blade del sitio y de gestión
routes/web.php              Rutas públicas y de gestión
routes/api.php              Rutas de la API REST
database/                   Migraciones, factories y seeders
public/img/hero/            Imágenes del carousel de la portada
public/img/talleres/        Fotos de portada y subidas del ABM
public/css/app.css          Estilos sin paso de build
docs/                       SRS, diagrama ER y documentación de la API
docs/capturas/              Capturas del sitio y de la API
```

## Alcance

No incluye autenticación, roles, ABM de docentes, listas de espera, pagos ni
envío de emails. La gestión y la API son públicas por consigna del trabajo
práctico.

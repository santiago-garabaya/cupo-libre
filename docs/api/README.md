# CupoLibre — API REST

Colección de Postman/Thunder Client para la API de talleres e inscripciones.

## Importar

1. Importá `CupoLibre.postman_collection.json`.
2. Importá `CupoLibre.local.postman_environment.json`.
3. En Postman elegí el environment **CupoLibre Local** en el selector de arriba a la derecha.

- **Thunder Client (VS Code):** `Collections → Import` para la colección y `Env → Import` para el environment.
- El environment pisa los defaults de la colección cuando ambos definen la misma variable.

## Preparar la base

La colección asume los datos de `migrate:fresh --seed` (IDs determinísticos):

```bash
docker compose exec app php artisan migrate:fresh --seed
```

Con ese seed:

| Variable | Valor | Uso |
| --- | --- | --- |
| `base_url` | `http://localhost:8000` | host de la app |
| `docente_id` | `1` | `docente_id` para crear/editar talleres |
| `taller_id` | `2` | taller con inscriptos (4/8): detalle, edición, RN-3 → 422 y `DELETE` → 409 |
| `taller_vacio_id` | `15` | taller sin inscriptos (0/5): `DELETE` → 204 |
| `taller_lleno_id` | `1` | taller completo (12/12): inscribir → 422 |
| `taller_disponible_id` | `2` | taller con cupo: inscribir → 201 |

Para elegir otro docente:

```bash
docker compose exec db mariadb -N -B -ucupolibre -pcupolibre_dev cupolibre \
  -e "select id, nombre from docentes order by id;"
```

Ajustá las variables en el environment **CupoLibre Local** (`Environments → CupoLibre Local`) si tu base cambió.

## Header obligatorio

Cada request envía `Accept: application/json`. Sin ese header, Laravel trata el pedido como formulario web y los errores de validación responden `302` (redirect con errores en sesión) en lugar de `422` JSON.

## Endpoints

| Método | URI | Éxito | Errores |
| --- | --- | --- | --- |
| GET | `/api/talleres` | 200 | — |
| GET | `/api/talleres/{taller}` | 200 | 404 |
| POST | `/api/talleres` | 201 | 422 |
| PUT/PATCH | `/api/talleres/{taller}` | 200 | 404, 422 (incluye RN-3) |
| DELETE | `/api/talleres/{taller}` | 204 | 404, 409 (tiene inscriptos) |
| POST | `/api/talleres/{taller}/inscripciones` | 201 | 404, 422 (inválido, completo o email repetido) |

## Contrato JSON

Ejemplo de la respuesta del taller `2` (los timestamps y `fecha_inicio` dependen del momento del seed):

```json
{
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
  "cupos_disponibles": 4,
  "docente": {
    "id": 2,
    "nombre": "Bruno Ferrari",
    "email": "bruno.ferrari@cupolibre.test",
    "especialidad": "Fotografía",
    "created_at": "2026-12-15T13:38:03.000000Z",
    "updated_at": "2026-12-15T13:38:03.000000Z"
  },
  "inscripciones_count": 4,
  "created_at": "2026-12-15T13:38:03.000000Z",
  "updated_at": "2026-12-15T13:38:03.000000Z"
}
```

- `precio` se serializa como string con dos decimales (cast `decimal:2`).
- `cupos_disponibles` e `inscripciones_count` acompañan al taller en listado, detalle, alta y edición.
- En MariaDB `hora_inicio` llega como `HH:MM:SS`.
- Las fechas se serializan en UTC: `2027-01-05` guardado con zona `America/Argentina/Buenos_Aires` sale como `2027-01-05T03:00:00.000000Z` (00:00 local = 03:00 UTC).
- El seed parte de `now()->addDays(14 + índice)` y ajusta la fecha al día de la semana del taller; la fecha del ejemplo corresponde a un seed del 15/12/2026 y cambia al volver a sembrar.
- La API no devuelve `imagen_archivo` ni `imagen`: la portada se administra solo desde el ABM web.

Inscripción (`data` del `POST`):

```json
{
  "id": 61,
  "taller_id": 2,
  "nombre_alumno": "Alumno Postman",
  "email": "postman+1234567890@example.com",
  "telefono": "1145559999",
  "created_at": "2026-12-15T18:30:00.000000Z"
}
```

La respuesta también incluye `taller` con el taller actualizado (`cupos_disponibles` ya descontado).

Error de validación:

```json
{
  "message": "El campo nombre es obligatorio. (and 8 more errors)",
  "errors": {
    "nombre": ["El campo nombre es obligatorio."]
  }
}
```

Recurso inexistente (`404`):

```json
{
  "message": "Recurso no encontrado."
}
```

## Variables dinámicas

El body de `POST inscribir alumno` usa un email fijo (`postman.nuevo@example.com`) para que la colección funcione igual en Postman y en Thunder Client. Si corrés la colección dos veces sin re-sembrar, ese request responde `422` por email repetido; cambiá el email en el body o reseedeá.

Cada herramienta tiene su propia sintaxis para generar valores únicos, y **no son intercambiables** (si la otra herramienta no la reconoce, envía el texto literal):

| Herramienta | Sintaxis | Ejemplo |
| --- | --- | --- |
| Postman | `{{$timestamp}}`, `{{$randomEmail}}` | `postman+{{$timestamp}}@example.com` |
| Thunder Client | `{{#date, 'X'}}`, `{{#email}}`, `{{#guid}}` | `postman+{{#date, 'X'}}@example.com` |

## Orden de ejecución

La colección está pensada para correr completa, en orden, contra una base recién sembrada:

1. Las lecturas y el alta inválida no modifican datos.
2. `PUT modificar taller` modifica el taller `2`.
3. `PUT bajar cupo por debajo de inscriptos` devuelve `422` (RN-3) y no modifica el taller.
4. `DELETE taller con inscripciones` devuelve 409 y no borra nada.
5. `DELETE taller sin inscripciones` borra el taller `15` (repetir la colección sin re-sembrar dará 404 en ese request).
6. `POST inscribir alumno` usa el email fijo `postman.nuevo@example.com`: si ya existe en el taller `2`, responde `422`. Cambialo o reseedeá antes de repetir.
7. El email repetido usa `alumno013@cupolibre.test`, que pertenece al taller `2` en el seed.

Después de una corrida destructiva, volvé a sembrar:

```bash
docker compose exec app php artisan migrate:fresh --seed
```

# Diagrama entidad-relación — CupoLibre

Modelo de datos del sistema: un docente dicta varios talleres y un taller recibe muchas inscripciones.

![Diagrama entidad-relación](der.png)

## Diagrama (Mermaid)

```mermaid
erDiagram
    DOCENTES {
        bigint id PK "BIGINT UNSIGNED, autoincremental"
        varchar nombre "VARCHAR(255), NOT NULL"
        varchar email UK "VARCHAR(255), NOT NULL, UNIQUE"
        varchar especialidad "VARCHAR(255), NOT NULL"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }

    TALLERES {
        bigint id PK "BIGINT UNSIGNED, autoincremental"
        bigint docente_id FK "BIGINT UNSIGNED, NOT NULL, FK docentes.id ON DELETE RESTRICT"
        varchar nombre "VARCHAR(255), NOT NULL"
        text descripcion "TEXT, NULL"
        varchar categoria "VARCHAR(255), NOT NULL"
        varchar dia_semana "VARCHAR(255), NOT NULL"
        time hora_inicio "TIME, NOT NULL"
        smallint duracion_minutos "SMALLINT UNSIGNED, NOT NULL, 30 a 240"
        tinyint cupo "TINYINT UNSIGNED, NOT NULL, 1 a 30"
        decimal precio "DECIMAL(10,2), NOT NULL, mayor o igual a 0"
        date fecha_inicio "DATE, NOT NULL"
        varchar imagen_archivo "VARCHAR(255), NULL, ruta relativa bajo public/img/talleres"
        timestamp created_at "NULL"
        timestamp updated_at "NULL"
    }

    INSCRIPCIONES {
        bigint id PK "BIGINT UNSIGNED, autoincremental"
        bigint taller_id FK "BIGINT UNSIGNED, NOT NULL, FK talleres.id ON DELETE RESTRICT"
        varchar nombre_alumno "VARCHAR(255), NOT NULL"
        varchar email "VARCHAR(255), NOT NULL, parte de UNIQUE(taller_id, email)"
        varchar telefono "VARCHAR(255), NULL"
        timestamp created_at "NULL, fecha de inscripcion"
        timestamp updated_at "NULL"
    }

    DOCENTES ||--o{ TALLERES : "dicta"
    TALLERES ||--o{ INSCRIPCIONES : "recibe"
```

## Cardinalidades

| Relación | Cardinalidad | Implementación |
| --- | --- | --- |
| `docentes` → `talleres` | Uno a muchos (`||--o{`): un docente dicta cero o más talleres. | `Docente::hasMany(Taller::class)` / `Taller::belongsTo(Docente::class)`. |
| `talleres` → `inscripciones` | Uno a muchos (`||--o{`): un taller recibe cero o más inscripciones. | `Taller::hasMany(Inscripcion::class)` / `Inscripcion::belongsTo(Taller::class)`. |

En ambos lados el extremo "muchos" es opcional porque un docente recién cargado puede no tener talleres y un taller recién creado puede no tener inscriptos (el seeder deja uno de cada caso).

## Restricciones de integridad

| Tabla | Restricción | Columnas | Efecto |
| --- | --- | --- | --- |
| `docentes` | PRIMARY KEY | `id` | Identifica cada docente. |
| `docentes` | UNIQUE | `email` | Un email no puede repetirse entre docentes. |
| `talleres` | PRIMARY KEY | `id` | Identifica cada taller. |
| `talleres` | FOREIGN KEY `ON DELETE RESTRICT` | `docente_id` → `docentes.id` | Impide borrar un docente con talleres. |
| `inscripciones` | PRIMARY KEY | `id` | Identifica cada inscripción. |
| `inscripciones` | FOREIGN KEY `ON DELETE RESTRICT` | `taller_id` → `talleres.id` | Respalda la regla 4: no se puede borrar un taller con inscripciones. |
| `inscripciones` | UNIQUE compuesto | (`taller_id`, `email`) | Respalda la regla 2: un email no puede repetirse dentro del mismo taller, pero sí en talleres distintos. |

Notas:

- `duracion_minutos` (30–240), `cupo` (1–30) y `precio` (≥ 0) acotan sus valores en los Form Requests; el esquema no define restricciones `CHECK`.
- El UNIQUE compuesto se dibuja como comentario en `email` en lugar de `UK` para no sugerir que la columna es única por sí sola.
- `created_at` y `updated_at` son `NULL` a nivel de columna; Eloquent los completa en cada alta y modificación.
- El diagrama cubre las tres tablas del dominio. Las tablas propias del framework (`users`, `cache`, `jobs`, `personal_access_tokens`) no forman parte del modelo de negocio.

## Atributos derivados

No son columnas; se calculan en el modelo `Taller`:

| Atributo | Cálculo |
| --- | --- |
| `cupos_disponibles` | `max(0, cupo − cantidad de inscripciones)`. |
| `horario` | `hora_inicio` + `duracion_minutos`, por ejemplo `10:00 a 11:30`. |
| `precio_formateado` | Precio en pesos, por ejemplo `$ 12.000`. |
| `imagen` | URL pública de la portada: imagen subida (`imagen_archivo`), foto sembrada según `id` o `default.svg`. |

## Regenerar la imagen

El código fuente está en `docs/der.mmd`. Con [mermaid-cli](https://github.com/mermaid-js/mermaid-cli) instalado:

```bash
mmdc -i docs/der.mmd -o docs/der.png -w 1800 -b white
```

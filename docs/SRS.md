# Especificación de Requisitos de Software (SRS) — CupoLibre

| Campo | Valor |
| --- | --- |
| Proyecto | CupoLibre — Sistema de inscripciones a talleres de un centro cultural |
| Versión | 1.2 |
| Fecha | 16/12/2026 |
| Tecnología | Laravel 13.46 · PHP 8.5 · MariaDB 11.4 |
| Alcance del documento | Parte web pública, gestión de talleres (ABM), inscripciones, API REST y datos de prueba |

## 1. Introducción

### 1.1 Propósito

CupoLibre administra la oferta de talleres de un centro cultural y las
inscripciones de los alumnos. El sistema pone el foco en la correcta aplicación
del patrón MVC de Laravel, en las reglas de negocio de cupo y duplicados, y en
demostrar su funcionamiento con tests automatizados y una colección HTTP.

### 1.2 Alcance del sistema

El alcance incluye:

- Página pública con portada hero y carousel de imágenes, listado de talleres
  con filtro por categoría, detalle de cada taller con formulario de inscripción
  y contacto/ubicación con mapa.
- Gestión interna de talleres: alta, listado con inscriptos sobre cupo, edición
  y baja.
- Inscripciones: alta desde el detalle del taller, listado de inscriptos por
  taller y cancelación.
- API REST pública (sin autenticación) con los mismos datos y reglas.
- Datos de demostración generados con factories y seeders.
- Suite de tests de feature ejecutable con `php artisan test`.

### 1.3 Definiciones y siglas

| Término | Definición |
| --- | --- |
| ABM | Alta, Baja y Modificación de registros. |
| Alumno | Persona que se inscribe en un taller; se identifica por su email y no crea una cuenta. |
| API REST | Interfaz HTTP con recursos identificados por URL y métodos estándar que devuelve JSON. |
| Blade | Motor de plantillas de Laravel usado para las vistas web. |
| CSRF | Mecanismo de protección contra falsificación de peticiones en formularios web. |
| Cupo | Cantidad máxima de inscriptos que admite un taller. |
| Cupo disponible | `max(0, cupo − cantidad de inscripciones)` del taller. |
| DER | Diagrama entidad-relación del modelo de datos. |
| Docente | Profesional a cargo de uno o más talleres. |
| Eager loading | Carga anticipada de relaciones Eloquent con `with()` o `load()` para evitar el problema N+1. |
| Factory | Clase de Laravel que genera registros de prueba con Faker. |
| Inscripción | Registro que vincula a un alumno con un taller. |
| JSON | Formato de intercambio de datos usado por la API. |
| MVC | Patrón Modelo-Vista-Controlador. |
| N+1 | Problema de rendimiento en el que se ejecuta una consulta por cada registro de una lista. |
| RF | Requisito funcional. |
| RN | Regla de negocio. |
| RNF | Requisito no funcional. |
| Route model binding | Resolución automática de un modelo Eloquent a partir de un parámetro de ruta. |
| Seeder | Clase que carga datos iniciales o de demostración en la base. |
| SRS | Software Requirements Specification (especificación de requisitos de software). |
| Taller | Actividad ofrecida por el centro cultural, con docente, horario, cupo y precio. |

## 2. Descripción general

### 2.1 Perspectiva del producto

CupoLibre es una aplicación web independiente desarrollada en Laravel. El sitio
público y la gestión se renderizan en el servidor con Blade; la API REST expone
los mismos datos en JSON. Ambos comparten modelos, Form Requests y el servicio
de inscripciones, de modo que las reglas de negocio se aplican en un único
lugar. La persistencia se realiza en una base relacional MariaDB en desarrollo
y en SQLite en memoria durante los tests. No integra autenticación, pasarelas de
pago ni envío de correos.

### 2.2 Tipos de usuario

| Tipo de usuario | Descripción | Necesidades principales |
| --- | --- | --- |
| Visitante | Persona que navega el sitio sin identificarse. | Conocer el centro, ver la oferta de talleres con sus horarios, precios y cupos. |
| Alumno | Visitante que completa el formulario de inscripción de un taller. | Inscribirse en un taller con cupo disponible y recibir confirmación en pantalla. |
| Administración del centro | Personal del centro que usa `/gestion` sin login (fuera de alcance la autenticación). | Crear, editar y eliminar talleres; consultar inscriptos; cancelar inscripciones. |
| Cliente de la API | Postman o Thunder Client usado para probar la API. | Ejecutar los endpoints y verificar códigos de estado y cuerpos JSON. |

### 2.3 Restricciones

- **Framework y lenguaje:** Laravel 13.46 sobre PHP 8.5 (Composer exige
  `^8.3`), con Eloquent y Blade.
- **Base de datos:** MariaDB 11.4 en desarrollo; migraciones en orden y con
  claves foráneas e índice único compuesto. Los tests usan SQLite `:memory:`.
- **Sin autenticación:** no hay login, registro, roles, tokens de API ni
  middleware de autorización; la gestión y la API son públicas por consigna.
- **Interfaz:** HTML renderizado en servidor, CSS propio sin paso de build,
  tipografías locales y JavaScript vanilla; sin frameworks de JavaScript.
- **Idioma y convenciones:** dominio, rutas, vistas y mensajes en castellano;
  modelos en singular y tablas en plural declaradas con `$table`.
- **Entorno:** Docker Compose (`app` PHP-FPM, `web` nginx, `db` MariaDB); el
  README documenta además la ejecución local con `php artisan serve`.
- **Alcance de la API:** no se expone la administración de imágenes ni ABM de
  docentes.

### 2.4 Supuestos

- La base se inicializa con `php artisan migrate:fresh --seed`; los docentes se
  cargan únicamente mediante el seeder.
- Cada taller tiene un solo docente y los talleres pueden tener cero o más
  inscripciones.
- Un alumno puede inscribirse en talleres distintos, pero no dos veces en el
  mismo taller con el mismo email.
- La gestión de talleres presupone que el personal del centro opera la interfaz
  de `/gestion` sin autenticación, según el alcance acordado.
- Los clientes HTTP envían `Accept: application/json`; el navegador utilizado
  es moderno y soporta HTML5.
- La zona horaria es `America/Argentina/Buenos_Aires` y los precios se expresan
  en pesos argentinos (ARS).
- Los datos de demostración se usan para capturas y pruebas; la suite de tests
  trabaja con una base aislada y no modifica la base de desarrollo.

### 2.5 Fuera de alcance

- Autenticación, registro, roles, tokens de API o middleware de autorización.
- ABM de docentes: se cargan únicamente mediante el seeder.
- Edición de inscripciones, listas de espera, pagos y envío de emails.
- Frontend con frameworks de JavaScript o consumo de la API desde las vistas
  Blade.
- Despliegue en un servidor de producción.

## 3. Requisitos funcionales

Cada requisito incluye descripción, entradas, resultado esperado y al menos un
criterio de aceptación verificable. Los tests citados están en `tests/Feature`.

### 3.1 Parte pública

| ID | Descripción | Entradas | Resultado esperado | Criterio de aceptación |
| --- | --- | --- | --- | --- |
| RF-01 | Mostrar una página de inicio con portada hero, carousel automático con las imágenes de `public/img/hero` y una selección de talleres. | `GET /` | `200` con layout común, portada, carousel y talleres destacados. | `GET /` responde `200` y muestra `Aprendé. Creá. Encontrate.`, `data-carousel` y `js/carousel.js` (`PublicTalleresTest::test_el_inicio_muestra_el_hero_con_su_carousel`). |
| RF-02 | Listar los talleres leídos desde la base mostrando imagen de portada, nombre, categoría, docente, día y horario, precio y cupos disponibles. | `GET /talleres` | `200` con una tarjeta por taller. | El listado muestra nombre, docente, categoría, día, horario y precio formateado (`test_el_listado_muestra_los_datos_del_taller`) y la foto del taller (`test_las_tarjetas_muestran_la_foto_del_taller`). |
| RF-03 | Permitir filtrar el listado por categoría mediante el parámetro `categoria`; una categoría desconocida se ignora. | `GET /talleres?categoria=<categoría>` | Listado filtrado o listado completo si la categoría es inválida. | Con `categoria=Cerámica` solo se ve el taller de cerámica y con una categoría inexistente se muestra el listado completo (`test_el_filtro_por_categoria_reduce_el_listado`, `test_una_categoria_invalida_se_ignora`). |
| RF-04 | Mostrar el detalle de un taller con toda su información y el formulario de inscripción; si está completo, mostrar el aviso en lugar del formulario; un id inexistente responde `404`. | `GET /talleres/{taller}` | `200` con detalle y formulario o aviso de completo; `404` si no existe. | El detalle muestra el formulario cuando hay cupo, el aviso `Este taller está completo` cuando no hay cupo (`test_el_detalle_muestra_completo_o_el_formulario_segun_los_cupos`) y un id inexistente devuelve `404` por route model binding. |
| RF-05 | Mostrar una página de contacto/ubicación con dirección, teléfono, email, horarios de atención y mapa embebido de Google Maps. | `GET /contacto` | `200` con los datos de contacto y el iframe del mapa. | La respuesta muestra dirección, teléfono, email, horarios y el mapa (`test_el_contacto_muestra_los_datos_los_horarios_y_el_mapa`). |
| RF-06 | Todas las páginas web deben compartir un layout Blade común con encabezado, navegación y pie. | Cualquier `GET` web | Vistas con el mismo layout y enlaces de navegación. | Las vistas extienden `layouts.app`; las cuatro páginas públicas responden `200` (`test_las_cuatro_paginas_publicas_responden_200`) y la navegación usa `route()`. |

### 3.2 Gestión de talleres (ABM)

| ID | Descripción | Entradas | Resultado esperado | Criterio de aceptación |
| --- | --- | --- | --- | --- |
| RF-07 | Listar todos los talleres en gestión con la cantidad de inscriptos sobre el cupo (por ejemplo `8 / 12`), buscar por nombre (`q`) y ordenar por columna en forma ascendente o descendente. | `GET /gestion/talleres?q=&orden=&direccion=` | `200` con tabla de talleres, buscador, orden y enlace a inscriptos. | El listado muestra `3 / 10`, búsqueda y orden (`test_el_listado_de_gestion_muestra_inscriptos_y_cupo`, `test_el_listado_busca_talleres_por_nombre`, `test_el_listado_ordena_por_columnas_y_direccion`) y conserva búsqueda y orden (`test_la_busqueda_y_el_orden_se_conservan_en_el_listado`). |
| RF-08 | Permitir dar de alta un taller con nombre, descripción, categoría, docente, día de la semana, hora de inicio, duración, cupo, precio, fecha de inicio e imagen opcional (JPG, PNG o WebP de hasta 2 MB). | `GET /gestion/talleres/create` y `POST /gestion/talleres` | Taller creado, imagen almacenada si se envió, redirección con mensaje de confirmación o errores de validación. | Un alta válida guarda el taller y redirige con `status` (`test_un_alta_valida_guarda_el_taller_y_redirige_con_status`); con imagen se guarda el archivo (`test_se_puede_crear_un_taller_con_imagen`) y se rechazan archivos que no son imagen (`test_rechaza_archivos_que_no_son_imagenes`). |
| RF-09 | Permitir editar un taller existente con los mismos campos del alta; si no se elige una imagen nueva se conserva la actual y, si se sube una, se reemplaza la anterior. | `GET /gestion/talleres/{taller}/edit` y `PUT/PATCH /gestion/talleres/{taller}` | Taller actualizado, imagen conservada o reemplazada, redirección con mensaje de confirmación o errores. | Una edición válida actualiza y redirige (`test_una_edicion_valida_actualiza_el_taller_y_redirige_con_status`); subir una imagen reemplaza la anterior (`test_actualizar_la_imagen_reemplaza_la_anterior`) y sin imagen se conserva (`test_actualizar_sin_imagen_conserva_la_actual`). |
| RF-10 | Permitir eliminar un taller y su imagen subida, salvo que tenga inscripciones (ver RN-04). | `DELETE /gestion/talleres/{taller}` | Taller eliminado con confirmación; si tiene inscripciones, redirección con error y el taller se conserva. | Se elimina un taller sin inscriptos y su imagen (`test_se_puede_eliminar_un_taller_sin_inscriptos`, `test_eliminar_un_taller_borra_su_imagen_subida`); con inscriptos redirige con `error` y no lo borra (`test_no_se_puede_eliminar_un_taller_con_inscriptos`). |
| RF-11 | Mostrar los errores de validación junto a cada campo del formulario y conservar los datos cargados tras un envío fallido. | Envío inválido de alta o edición | Formulario con mensajes en castellano y valores previos con `old()`. | Un alta inválida muestra errores y no guarda (`test_un_alta_invalida_muestra_errores_de_validacion_y_no_guarda`); el formulario conserva los datos (`test_el_formulario_conserva_los_datos_tras_un_error_de_validacion`). |
| RF-12 | Después de un alta, edición o baja exitosa en la parte web, redirigir con un mensaje flash de confirmación. | `POST`, `PUT/PATCH` o `DELETE` web exitosos | Redirección con `status` en sesión; en errores de baja, `error` en sesión. | Los tests de alta, edición y baja verifican `assertRedirect` y el mensaje flash correspondiente. |

### 3.3 Inscripciones web

| ID | Descripción | Entradas | Resultado esperado | Criterio de aceptación |
| --- | --- | --- | --- | --- |
| RF-13 | Permitir inscribir un alumno desde el detalle del taller con nombre, email y teléfono opcional, aplicando RN-01 y RN-02. | `POST /talleres/{taller}/inscripciones` con `nombre_alumno`, `email` y `telefono` | Inscripción creada y redirección al detalle con confirmación; errores de validación si no hay cupo, el email se repite o faltan datos. | Una inscripción válida guarda el registro y redirige (`test_una_inscripcion_valida_redirige_al_taller_y_guarda_el_registro`); un email repetido o un taller completo no insertan y devuelven errores (`test_un_email_repetido_en_el_mismo_taller_no_inserta`, `test_un_taller_completo_no_acepta_inscripciones`). |
| RF-14 | Mostrar los inscriptos de un taller ordenados por fecha de inscripción (`created_at`, con `id` como desempate). | `GET /gestion/talleres/{taller}/inscripciones` | `200` con la tabla de inscriptos y sus datos. | La tabla muestra los inscriptos en orden de fecha con nombre, email, teléfono y fecha (`test_el_listado_de_inscriptos_muestra_los_datos_ordenados_por_fecha`). |
| RF-15 | Permitir cancelar una inscripción desde el listado de inscriptos y redirigir con confirmación. | `DELETE /gestion/inscripciones/{inscripcion}` | Inscripción eliminada y redirección al listado del taller con `status`. | La inscripción desaparece de la base y se redirige al listado con mensaje (`test_cancelar_una_inscripcion_la_elimina_y_redirige_al_listado`). |

### 3.4 API REST

| ID | Descripción | Entradas | Resultado esperado | Criterio de aceptación |
| --- | --- | --- | --- | --- |
| RF-16 | Listar los talleres con su docente, su cantidad de inscriptos y sus cupos disponibles. | `GET /api/talleres` | `200` con `data` y un elemento por taller. | Responde `200` con la estructura de taller, docente y `cupos_disponibles` (`ApiTallerTest::test_el_listado_de_talleres_responde_200`) y sin N+1 (`test_el_listado_no_tiene_consultas_n_mas_uno`). |
| RF-17 | Devolver el detalle de un taller con su docente y sus cupos disponibles. | `GET /api/talleres/{taller}` | `200` con el taller; `404` si no existe. | Responde `200` con la misma estructura que el listado (`test_el_listado_y_el_detalle_comparten_la_misma_estructura`) y `404` para un id inexistente (`test_un_taller_inexistente_responde_404`). |
| RF-18 | Crear un taller validando los datos recibidos. | `POST /api/talleres` con JSON | `201` con el taller creado; `422` con errores de validación si los datos son inválidos. | Un alta válida responde `201` y guarda el registro (`test_un_alta_valida_responde_201`); un alta inválida responde `422` (`test_un_alta_invalida_responde_422`). |
| RF-19 | Modificar un taller validando los datos y RN-03. | `PUT/PATCH /api/talleres/{taller}` con JSON | `200` con el taller actualizado; `404` si no existe; `422` si la validación falla o el cupo queda por debajo de los inscriptos. | Una edición válida responde `200` (`test_una_edicion_valida_responde_200`); bajar el cupo por debajo de los inscriptos responde `422` (`test_no_se_puede_bajar_el_cupo_por_debajo_de_los_inscriptos`). |
| RF-20 | Eliminar un taller y responder `409` si tiene inscripciones. | `DELETE /api/talleres/{taller}` | `204` sin cuerpo si se elimina; `404` si no existe; `409` con `message` si tiene inscripciones. | Con inscripciones responde `409` y conserva el taller (`test_eliminar_un_taller_con_inscripciones_responde_409`); sin inscripciones responde `204` (`test_eliminar_un_taller_sin_inscripciones_responde_204`). |
| RF-21 | Inscribir un alumno en un taller aplicando RN-01 y RN-02. | `POST /api/talleres/{taller}/inscripciones` con JSON | `201` con la inscripción y el taller actualizado; `404` si el taller no existe; `422` por datos inválidos, sin cupo o email repetido. | Responde `201` (`ApiInscripcionTest::test_una_inscripcion_valida_responde_201`), `422` por email repetido, taller completo o datos inválidos, y `404` por taller inexistente. |
| RF-22 | Responder en JSON con códigos de estado coherentes y errores estructurados en toda la API. | Cualquier request a `/api/*` | JSON con `data` en éxitos, `204` sin cuerpo en bajas, y `message`/`errors` en errores con `200`, `201`, `204`, `404`, `409` y `422` según corresponda. | `ApiTallerTest` y `ApiInscripcionTest` verifican códigos de estado y estructuras JSON en todos los endpoints. |

### 3.5 Datos de demostración

| ID | Descripción | Entradas | Resultado esperado | Criterio de aceptación |
| --- | --- | --- | --- | --- |
| RF-23 | Dejar la base lista desde cero con `migrate:fresh --seed` con al menos 5 docentes, 15 talleres y 60 inscripciones. | `php artisan migrate:fresh --seed` | Base migrada y sembrada sin errores con las cantidades mínimas. | `DatosDePruebaTest::test_los_seeders_respetan_cupos_y_dejan_un_taller_lleno_y_uno_vacio` verifica `>= 5` docentes, `>= 15` talleres y `>= 60` inscripciones. |
| RF-24 | Incluir al menos un taller completo y al menos uno sin inscriptos, sin superar cupos ni repetir emails dentro de un mismo taller. | Salida del seeder de inscripciones | Un taller con `inscriptos = cupo`, uno con `0` inscriptos y ningún taller excedido ni email duplicado por taller. | El mismo test verifica taller lleno, taller vacío, ausencia de exceso de cupo y ausencia de `(taller_id, email)` duplicados. |

## 4. Reglas de negocio

Las cuatro reglas se aplican tanto en la parte web como en la API desde una
capa compartida y se respaldan con restricciones de base de datos.

| ID | Regla | RF en los que interviene | Implementación | Cobertura de pruebas |
| --- | --- | --- | --- | --- |
| RN-01 | No se puede inscribir a nadie en un taller sin cupo disponible. | RF-04 (aviso de taller completo), RF-13, RF-21, RF-24 | `InscripcionService::crear()` verifica `cupos_disponibles` dentro de una transacción con `lockForUpdate()`; el accessor `Taller::cuposDisponibles` calcula el cupo real. Web y API comparten el servicio. | `InscripcionWebTest`, `ApiInscripcionTest`, `DatosDePruebaTest` |
| RN-02 | Un mismo email no puede inscribirse dos veces en el mismo taller, pero sí en talleres distintos. | RF-13, RF-21, RF-24 | Validación `unique` por `taller_id` en `StoreInscripcionRequest`, verificación previa en `InscripcionService` y respaldo en la base con el índice único compuesto `unique(['taller_id', 'email'])`. | `InscripcionWebTest`, `ApiInscripcionTest`, `DatosDePruebaTest` |
| RN-03 | Al editar un taller, el cupo no puede quedar por debajo de la cantidad de inscriptos actuales. | RF-09, RF-19 | `UpdateTallerRequest::after()` compara el cupo enviado con el conteo de inscripciones y agrega un error en `cupo`; el mismo Form Request se usa en web y API. | `TallerAbmTest`, `ApiTallerTest` |
| RN-04 | No se puede eliminar un taller con inscripciones. | RF-10, RF-20 | El controlador web redirige con mensaje de error; la API responde `409`; la clave foránea `restrictOnDelete()` impide el borrado a nivel de base. | `TallerAbmTest`, `ApiTallerTest`, `ModelosTest` |

## 5. Requisitos no funcionales

| ID | Categoría | Requisito |
| --- | --- | --- |
| RNF-01 | Plataforma | Laravel 13.46 sobre PHP 8.5 (Composer exige `^8.3`), MariaDB 11.4 en desarrollo y SQLite `:memory:` en tests. |
| RNF-02 | Operación | El entorno principal se levanta con Docker Compose (`app` PHP-FPM, `web` nginx, `db` MariaDB) en `http://localhost:8000`; el README documenta también la ejecución local con `php artisan serve`. |
| RNF-03 | Localización | Idioma `es`, Faker `es_AR`, zona horaria `America/Argentina/Buenos_Aires`, moneda ARS y mensajes de validación en español. |
| RNF-04 | Interfaz | Vistas Blade renderizadas en servidor, CSS propio sin paso de build, tipografías locales y JavaScript propio para el carousel; diseño responsive y sin frameworks de JavaScript. |
| RNF-05 | Rendimiento | Listados con `with()` y `withCount()` sin N+1: el listado público usa una cantidad fija de consultas (talleres con docente y conteo, más categorías) y el listado de la API mantiene la misma cantidad al crecer la cantidad de talleres (`ApiTallerTest::test_el_listado_no_tiene_consultas_n_mas_uno`). |
| RNF-06 | Integridad | Transacciones con bloqueo pesimista en la inscripción, claves foráneas con `ON DELETE RESTRICT`, índice único compuesto y migraciones ejecutables en orden. |
| RNF-07 | Seguridad | Token CSRF en todos los formularios, asignación masiva con `validated()`, route model binding y escape de salida de Blade. Sin autenticación por alcance del trabajo. |
| RNF-08 | Pruebas | Suite de feature con `RefreshDatabase`, SQLite `:memory:` (aislada de la base de desarrollo), factories de los modelos y ejecución con `php artisan test`; 61 tests y 525 assertions en verde. |
| RNF-09 | Mantenibilidad | Estilo PSR-12 con Laravel Pint, dominio y nombres en castellano, Form Requests, servicio compartido para las reglas de inscripción, rutas con nombre y uso de `route()`. |
| RNF-10 | Accesibilidad | HTML semántico, `label` asociado a cada campo, `aria-label` en la navegación y en los controles del carousel, y mensajes de error visibles junto al campo. |
| RNF-11 | API JSON | Con `Accept: application/json`, las respuestas de `/api/*` son JSON: éxitos con `data` o `204` sin cuerpo; errores con `message` y `errors`; códigos `200`, `201`, `204`, `404`, `409` y `422`; `404` generado por route model binding. Sin ese header, un error de validación responde `302` en lugar de `422`. La colección envía `Accept: application/json` en todos los requests. |

## 6. Interfaz de la API

Prefijo `/api`, API pública sin autenticación. La tabla completa y ejemplos de
request y response están en la sección **API REST** de
[`README.md`](../README.md#api-rest). Resumen de endpoints:

| Método | URI | Nombre | Éxito | Errores |
| --- | --- | --- | --- | --- |
| GET | `/api/talleres` | `api.talleres.index` | `200` con `data[]` | — |
| GET | `/api/talleres/{taller}` | `api.talleres.show` | `200` con `data` | `404` si no existe |
| POST | `/api/talleres` | `api.talleres.store` | `201` con `data` | `422` validación |
| PUT/PATCH | `/api/talleres/{taller}` | `api.talleres.update` | `200` con `data` | `404`, `422` (incluye RN-03) |
| DELETE | `/api/talleres/{taller}` | `api.talleres.destroy` | `204` sin cuerpo | `404`, `409` si tiene inscripciones |
| POST | `/api/talleres/{taller}/inscripciones` | `api.talleres.inscripciones.store` | `201` con `data` y `taller` | `404`, `422` (datos inválidos, sin cupo o email repetido) |

Cuerpo aceptado para alta/edición de taller:

```json
{
  "nombre": "Taller de prueba",
  "descripcion": "Descripción opcional",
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

Cuerpo aceptado para inscribir:

```json
{
  "nombre_alumno": "Alumno de Prueba",
  "email": "alumno@example.com",
  "telefono": "1145559999"
}
```

Notas del contrato:

- `precio` se serializa como string con dos decimales (`"12000.00"`).
- `cupos_disponibles` e `inscripciones_count` acompañan al taller en listado,
  detalle, alta y edición.
- `fecha_inicio` se serializa en UTC (ISO 8601).
- La API no expone `imagen_archivo` ni la URL derivada `imagen`: la portada se
  administra únicamente desde el ABM web.
- La colección lista para importar está en
  `docs/api/CupoLibre.postman_collection.json`, con environment local en
  `docs/api/CupoLibre.local.postman_environment.json`.

## Apéndice A. Diccionario de datos

### A.1 `docentes`

| Columna | Tipo | Nulo | Clave / restricción | Descripción |
| --- | --- | --- | --- | --- |
| `id` | `BIGINT UNSIGNED` autoincremental | No | PK | Identificador del docente. |
| `nombre` | `VARCHAR(255)` | No | — | Nombre y apellido. |
| `email` | `VARCHAR(255)` | No | UNIQUE | Email de contacto; no se repite entre docentes. |
| `especialidad` | `VARCHAR(255)` | No | — | Disciplina principal. |
| `created_at` | `TIMESTAMP` | Sí | — | Alta. |
| `updated_at` | `TIMESTAMP` | Sí | — | Última modificación. |

### A.2 `talleres`

| Columna | Tipo | Nulo | Clave / restricción | Descripción |
| --- | --- | --- | --- | --- |
| `id` | `BIGINT UNSIGNED` autoincremental | No | PK | Identificador del taller. |
| `docente_id` | `BIGINT UNSIGNED` | No | FK → `docentes.id`, `ON DELETE RESTRICT` | Docente a cargo. |
| `nombre` | `VARCHAR(255)` | No | — | Nombre del taller. |
| `descripcion` | `TEXT` | Sí | — | Descripción libre. |
| `categoria` | `VARCHAR(255)` | No | — | Una de: Artes plásticas, Música, Fotografía, Artes escénicas, Cerámica, Literatura. |
| `dia_semana` | `VARCHAR(255)` | No | — | Lunes a Sábado. |
| `hora_inicio` | `TIME` | No | — | Hora de inicio (`HH:MM`). |
| `duracion_minutos` | `SMALLINT UNSIGNED` | No | 30–240 (validación) | Duración en minutos. |
| `cupo` | `TINYINT UNSIGNED` | No | 1–30 (validación) | Cupo máximo. |
| `precio` | `DECIMAL(10,2)` | No | ≥ 0 (validación) | Precio en pesos. |
| `fecha_inicio` | `DATE` | No | — | Fecha de inicio del dictado. |
| `imagen_archivo` | `VARCHAR(255)` | Sí | — | Ruta relativa (bajo `public/img/talleres/`) de la imagen subida desde el ABM; si es `NULL` se usa la foto sembrada según el `id` o `default.svg`. Oculta en el JSON de la API. |
| `created_at` | `TIMESTAMP` | Sí | — | Alta. |
| `updated_at` | `TIMESTAMP` | Sí | — | Última modificación. |

Atributos derivados del modelo (no son columnas):

| Atributo | Tipo | Descripción |
| --- | --- | --- |
| `cupos_disponibles` | `int` | `max(0, cupo − inscriptos)`. Se usa en vistas y API. |
| `horario` | `string` | Rango legible, por ejemplo `10:00 a 11:30`. |
| `precio_formateado` | `string` | Precio en formato `$ 12.000`. |
| `imagen` | `string` | URL pública de la portada: imagen subida, foto sembrada según `id` o `default.svg`. |

### A.3 `inscripciones`

| Columna | Tipo | Nulo | Clave / restricción | Descripción |
| --- | --- | --- | --- | --- |
| `id` | `BIGINT UNSIGNED` autoincremental | No | PK | Identificador de la inscripción. |
| `taller_id` | `BIGINT UNSIGNED` | No | FK → `talleres.id`, `ON DELETE RESTRICT` | Taller inscripto. |
| `nombre_alumno` | `VARCHAR(255)` | No | — | Nombre del alumno. |
| `email` | `VARCHAR(255)` | No | UNIQUE (`taller_id`, `email`) | Email del alumno. |
| `telefono` | `VARCHAR(255)` | Sí | — | Teléfono de contacto. |
| `created_at` | `TIMESTAMP` | Sí | — | Fecha de inscripción (usada para ordenar). |
| `updated_at` | `TIMESTAMP` | Sí | — | Última modificación. |

### A.4 Relaciones

```text
docentes 1 ──── * talleres 1 ──── * inscripciones
```

- `Docente` **tiene muchos** `Taller` (`hasMany`).
- `Taller` **pertenece a** un `Docente` (`belongsTo`) y **tiene muchas**
  `Inscripcion` (`hasMany`).
- `Inscripcion` **pertenece a** un `Taller` (`belongsTo`).

El diagrama entidad-relación completo, con tipos, claves y cardinalidades, está
en [`der.md`](der.md) y [`der.png`](der.png).

## Apéndice B. Interfaz web

| Método | URI | Nombre de ruta | Acción |
| --- | --- | --- | --- |
| GET | `/` | `inicio` | Inicio |
| GET | `/talleres` | `talleres.index` | Listado público con filtro |
| GET | `/talleres/{taller}` | `talleres.show` | Detalle + formulario |
| POST | `/talleres/{taller}/inscripciones` | `talleres.inscripciones.store` | Inscribir alumno |
| GET | `/contacto` | `contacto` | Contacto / ubicación |
| GET | `/gestion/talleres` | `gestion.talleres.index` | Listado de gestión con búsqueda y orden |
| GET | `/gestion/talleres/create` | `gestion.talleres.create` | Formulario de alta |
| POST | `/gestion/talleres` | `gestion.talleres.store` | Guardar alta |
| GET | `/gestion/talleres/{taller}/edit` | `gestion.talleres.edit` | Formulario de edición |
| PUT/PATCH | `/gestion/talleres/{taller}` | `gestion.talleres.update` | Guardar edición |
| DELETE | `/gestion/talleres/{taller}` | `gestion.talleres.destroy` | Eliminar taller |
| GET | `/gestion/talleres/{taller}/inscripciones` | `gestion.talleres.inscripciones.index` | Inscriptos del taller |
| DELETE | `/gestion/inscripciones/{inscripcion}` | `gestion.inscripciones.destroy` | Cancelar inscripción |

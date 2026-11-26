# Biblioteca — Prueba técnica Laravel

Aplicación web para gestionar una biblioteca de libros. Incluye una API JSON con operaciones CRUD y filtrado por categoría, además de una interfaz Blade para usar la aplicación de forma visual.

## Características

- Listado de libros con filtro por categoría.
- Creación, edición y eliminación de libros.
- Gestión de categorías con nombre único.
- Restricción de negocio: no se puede eliminar una categoría que tenga libros asociados.
- Validación mediante Form Requests.
- Respuestas HTTP coherentes: `201`, `204`, `404`, `409` y `422`.
- Migraciones, seeders y pruebas automatizadas.
- Interfaz responsive sin paso de compilación de assets.

## Stack

- PHP 8.2+
- Laravel 12
- Eloquent ORM
- SQLite por defecto (MySQL opcional)
- Blade + CSS propio
- PHPUnit

## Requisitos

- PHP >= 8.2 con las extensiones `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`, `ctype` y `tokenizer`.
- Composer 2.
- Git (opcional, para clonar el repositorio).

## Instalación

```bash
git clone https://github.com/boryslopez02/library-app-laravel.git
cd library-app-laravel
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

En **PowerShell** (Windows):

```powershell
git clone https://github.com/boryslopez02/library-app-laravel.git
Set-Location library-app-laravel
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item -ItemType File -Path database/database.sqlite -Force
php artisan migrate --seed
php artisan serve
```

La aplicación queda disponible en <http://127.0.0.1:8000> y redirige al catálogo en `/library`.

### Base de datos

Por defecto se usa **SQLite** (`DB_CONNECTION=sqlite`) y el archivo `database/database.sqlite`. No requiere configuración adicional.

Para usar **MySQL**, crea la base de datos y ajusta `.env`:

```sql
CREATE DATABASE library_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_app
DB_USERNAME=root
DB_PASSWORD=
```

Después ejecuta de nuevo `php artisan migrate --seed`.

### Datos de ejemplo

`php artisan migrate --seed` carga:

- 6 categorías: Novela, Ciencia Ficción, Historia, Tecnología, Poesía e Infantil.
- 13 libros distribuidos entre las categorías.

Los seeders son idempotentes, por lo que se pueden ejecutar varias veces sin duplicar registros.

## Interfaz web

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/` | Redirige a `/library` |
| GET | `/library?category={id}` | Catálogo de libros y filtro por categoría |
| GET | `/library/books/create` | Formulario de creación |
| POST | `/library/books` | Guardar un libro |
| GET | `/library/books/{id}/edit` | Formulario de edición |
| PUT | `/library/books/{id}` | Actualizar un libro |
| DELETE | `/library/books/{id}` | Eliminar un libro |
| GET | `/library/categories` | Gestión de categorías |

## API JSON

Los endpoints se registran sin el prefijo `/api` para respetar los paths solicitados en la prueba. Todas las respuestas de error de la API se devuelven en JSON.

| Método | Endpoint | Descripción | Códigos |
|---|---|---|---|
| GET | `/books` | Listar todos los libros | `200` |
| GET | `/books?category={id}` | Filtrar libros por categoría | `200`, `422` |
| GET | `/books/{id}` | Ver un libro | `200`, `404` |
| POST | `/books` | Crear un libro | `201`, `422` |
| PUT/PATCH | `/books/{id}` | Actualizar un libro | `200`, `404`, `422` |
| DELETE | `/books/{id}` | Eliminar un libro | `204`, `404` |
| GET | `/categories` | Listar categorías con número de libros | `200` |
| GET | `/categories/{id}` | Ver una categoría | `200`, `404` |
| POST | `/categories` | Crear una categoría | `201`, `422` |
| PUT/PATCH | `/categories/{id}` | Actualizar una categoría | `200`, `404`, `422` |
| DELETE | `/categories/{id}` | Eliminar una categoría sin libros | `204`, `404`, `409` |

### Ejemplos con curl

```bash
# Listar libros
curl -H "Accept: application/json" http://127.0.0.1:8000/books

# Filtrar por categoría
curl -H "Accept: application/json" "http://127.0.0.1:8000/books?category=1"

# Crear un libro
curl -X POST http://127.0.0.1:8000/books \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "title": "Dune",
    "author": "Frank Herbert",
    "description": "Una epopeya en el planeta desértico Arrakis.",
    "published_year": 1965,
    "category_id": 2
  }'

# Actualizar un libro
curl -X PUT http://127.0.0.1:8000/books/1 \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "title": "Dune (edición revisada)",
    "author": "Frank Herbert",
    "description": "Edición actualizada.",
    "published_year": 1965,
    "category_id": 2
  }'

# Eliminar un libro
curl -X DELETE http://127.0.0.1:8000/books/1 \
  -H "Accept: application/json"

# Crear una categoría
curl -X POST http://127.0.0.1:8000/categories \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"name": "Ensayo"}'
```

> En PowerShell, `curl` es un alias de `Invoke-WebRequest`. Usa `curl.exe` para los ejemplos anteriores o `Invoke-RestMethod`.

### Ejemplo de respuesta: `GET /books`

```json
{
  "data": [
    {
      "id": 1,
      "title": "Cien años de soledad",
      "author": "Gabriel García Márquez",
      "description": "La historia de la familia Buendía...",
      "published_year": 1967,
      "category_id": 1,
      "category": {
        "id": 1,
        "name": "Novela",
        "created_at": "2026-11-26T12:00:00.000000Z",
        "updated_at": "2026-11-26T12:00:00.000000Z"
      },
      "created_at": "2026-11-26T12:00:00.000000Z",
      "updated_at": "2026-11-26T12:00:00.000000Z"
    }
  ]
}
```

### Ejemplo de error `409 Conflict`

Al intentar eliminar una categoría con libros:

```json
{
  "message": "No se puede eliminar la categoría \"Novela\" porque tiene 3 libro(s) asociado(s)."
}
```

### Ejemplo de error de validación `422`

```json
{
  "message": "El título debe tener al menos 3 caracteres. (and 1 more error)",
  "errors": {
    "title": [
      "El título debe tener al menos 3 caracteres."
    ]
  }
}
```

## Validaciones

### Libros

| Campo | Reglas |
|---|---|
| `title` | Requerido, texto, mínimo 3 caracteres, máximo 255 |
| `author` | Requerido, texto, máximo 255 |
| `description` | Opcional, texto |
| `published_year` | Requerido, entero, entre 1000 y el año actual |
| `category_id` | Requerido, entero, debe existir en `categories` |

### Categorías

| Campo | Reglas |
|---|---|
| `name` | Requerido, texto, máximo 255, único (ignora la propia categoría al editar) |

### Filtro

- `category` debe ser un entero que exista en `categories`; de lo contrario se devuelve `422`.

## Reglas de negocio

- Antes de eliminar un libro se resuelve el modelo por ID; si no existe, se devuelve `404` con JSON en la API.
- Una categoría no se puede eliminar si tiene libros asociados: la API devuelve `409 Conflict` y la interfaz muestra un mensaje de error.
- La clave foránea `books.category_id` usa `restrictOnDelete` como protección adicional a nivel de base de datos.
- Los nombres de categoría son únicos tanto por validación como por índice único en la base de datos.

## Pruebas

```bash
php artisan test
```

Las pruebas usan SQLite en memoria (`phpunit.xml`) y cubren:

- Listado y filtrado de libros.
- Creación, actualización y eliminación de libros.
- Validaciones de campos y categorías inexistentes.
- Respuestas `404` y `409`.
- Nombre de categoría duplicado.
- Eliminación de categorías con y sin libros.
- Flujos principales de la interfaz web.

## Estructura relevante

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/            # Controladores JSON
│   │   └── Web/            # Controladores de la interfaz Blade
│   ├── Requests/           # Form Requests (validación)
│   └── Resources/          # Recursos JSON
├── Models/
│   ├── Book.php
│   └── Category.php
database/
├── migrations/             # Tablas categories y books
└── seeders/                # Categorías y libros de ejemplo
resources/views/
├── layouts/app.blade.php
├── books/                  # Listado, creación, edición y formulario
└── categories/             # Gestión de categorías
routes/
├── api.php                 # Endpoints /books y /categories
└── web.php                 # Interfaz /library
tests/Feature/              # Pruebas de API y web
```

## Decisiones técnicas

- **Rutas sin prefijo `/api`**: la prueba especifica `GET /books`, `POST /books`, etc. Se configuró `apiPrefix: ''` en `bootstrap/app.php` para exponer exactamente esos paths.
- **Form Requests compartidos**: los controladores web y API reutilizan las mismas reglas de validación.
- **API Resources**: las respuestas JSON tienen una estructura estable e incluyen la relación `category`.
- **Manejo de errores JSON**: las rutas de la API siempre responden JSON, incluso sin cabecera `Accept`, con mensajes en español para `404`.
- **SQLite por defecto**: permite clonar y ejecutar el proyecto sin configurar un servidor de base de datos.
- **Sin build de assets**: el CSS se sirve directamente desde `public/css/app.css`, evitando depender de `npm`.

## Licencia

Proyecto desarrollado como prueba técnica. Uso libre con fines educativos.

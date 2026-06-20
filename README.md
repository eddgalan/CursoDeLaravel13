# Foro Laravel

Aplicacion web tipo foro construida con Laravel, Livewire y Flux UI. Permite publicar preguntas por categoria, responder discusiones, comentar preguntas o respuestas y marcar contenido con corazones.

## Caracteristicas

- Listado publico de preguntas recientes.
- CRUD de preguntas para usuarios autenticados.
- Respuestas asociadas a preguntas.
- Comentarios polimorficos para preguntas y respuestas mediante Livewire.
- Corazones polimorficos para preguntas, respuestas y comentarios.
- Autenticacion, registro, verificacion de email, passkeys y 2FA con Laravel Fortify.
- Seeders con usuarios, categorias, preguntas, respuestas y comentarios de prueba.

## Stack

- PHP 8.3+
- Laravel 13
- Livewire 4
- Laravel Fortify
- Flux UI
- Tailwind CSS 4
- Vite
- SQLite por defecto

## Requisitos

- PHP 8.3 o superior
- Composer
- Node.js y npm
- SQLite habilitado en PHP

## Instalacion

Clona el repositorio e instala dependencias:

```bash
composer install
npm install
```

Crea el archivo de entorno y genera la llave de la aplicacion:

```bash
cp .env.example .env
php artisan key:generate
```

Crea la base de datos SQLite si no existe:

```bash
touch database/database.sqlite
```

Ejecuta migraciones y seeders:

```bash
php artisan migrate --seed
```

Compila los assets:

```bash
npm run build
```

## Desarrollo

Para levantar el entorno de desarrollo completo:

```bash
composer run dev
```

Este comando ejecuta en paralelo:

- Servidor de Laravel.
- Worker de colas.
- Logs con Pail.
- Vite en modo desarrollo.

Tambien puedes correr servidor y Vite por separado:

```bash
php artisan serve
npm run dev
```

## Usuario de prueba

El seeder crea un usuario de prueba:

```text
Email: test@example.com
Password: password
```

## Rutas principales

- `GET /` - Home del foro.
- `GET /questions` - Listado paginado de preguntas.
- `GET /questions/create` - Crear pregunta, requiere login.
- `POST /questions` - Guardar pregunta, requiere login.
- `GET /questions/{question}` - Ver pregunta con respuestas y comentarios.
- `GET /questions/{question}/edit` - Editar pregunta, requiere login.
- `PUT /questions/{question}` - Actualizar pregunta, requiere permisos.
- `DELETE /questions/{question}` - Eliminar pregunta, requiere permisos.
- `POST /answers/{question}` - Crear respuesta, requiere login.

## Modelo de datos

Entidades principales:

- `User`: autor de preguntas, respuestas y comentarios.
- `Category`: clasifica las preguntas.
- `Question`: publicacion principal del foro.
- `Answer`: respuesta asociada a una pregunta.
- `Comment`: comentario polimorfico para preguntas y respuestas.
- `Heart`: reaccion polimorfica para preguntas, respuestas y comentarios.

## Comandos utiles

Revisar formato con Pint:

```bash
composer run lint:check
```

Aplicar formato:

```bash
composer run lint
```

Limpiar cache de configuracion:

```bash
php artisan config:clear
```

## Notas

- La aplicacion usa SQLite por defecto, configurado en `.env.example`.
- Despues del login, Fortify redirige a la ruta principal del foro.
- Los datos de prueba se generan con factories y `DatabaseSeeder`.

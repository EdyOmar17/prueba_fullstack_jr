# Prueba Técnica Fullstack JR - Gestor de Tareas

Este proyecto implementa un sistema de gestión de tareas utilizando un backend en Laravel 11 y un frontend en Vue 3 con Inertia y Tailwind CSS.

## Estructura del Proyecto

El repositorio está dividido en dos carpetas principales:
- `backend`: Contiene la API REST desarrollada en Laravel, la cual utiliza JWT (Tymon JWT Auth) para la autenticación y una base de datos SQLite para facilidad de prueba.
- `frontend`: Contiene la Single Page Application (SPA) desarrollada con Vue 3, Inertia.js, Tailwind CSS y Pinia para la gestión del estado (JWT).

## Decisiones Técnicas

1. **JWT para Autenticación**: Se eligió JWT en lugar del clásico Laravel Sanctum porque la prueba requería explícitamente "Autenticación mediante JWT". Se implementó utilizando el paquete `tymon/jwt-auth`. Esto permite que la API sea completamente stateless.
2. **Vue 3 + Inertia**: Se utilizó el stack VUE de Laravel Breeze como base, lo cual agilizó la configuración inicial de Vite, Tailwind y Vue. Sin embargo, se limpiaron las rutas web predeterminadas de Breeze para utilizarlo como un consumidor SPA que se comunica directamente con la API en el backend, inyectando el token JWT en cada petición.
3. **Pinia**: Se incluyó Pinia para gestionar el estado de autenticación (guardando el JWT en localStorage) de forma limpia y reactiva.
4. **SQLite**: Para facilitar la instalación y evaluación de esta prueba, se configuró SQLite en ambos proyectos. De esta manera no se requiere levantar un servidor MySQL ni configurar variables de entorno complejas.
5. **Enums de PHP 8.1+**: Se utilizaron Enums para los estados (`pending`, `in_progress`, `done`) y prioridades (`low`, `medium`, `high`) de las tareas. Esto asegura la consistencia de los datos desde la definición del modelo.
6. **Form Requests**: Las reglas de negocio (ej. "Una tarea en estado 'done' no puede ser editada") se encapsularon dentro del método `authorize()` de `UpdateTaskRequest`, manteniendo los controladores limpios.

## Instrucciones de Instalación y Ejecución

Se recomienda abrir dos terminales, una para el backend y otra para el frontend.

### 1. Configuración del Backend

En tu terminal, navega a la carpeta `backend`:

```bash
cd backend
```

Si no tienes las dependencias instaladas:

```bash
composer install
```

Copia el archivo `.env.example` a `.env` (si no existe ya):

```bash
cp .env.example .env
```

Genera la clave de aplicación y la clave JWT:

```bash
php artisan key:generate
php artisan jwt:secret
```

Ejecuta las migraciones y seeders para popular la base de datos con un usuario de prueba y tareas:

```bash
php artisan migrate:fresh --seed
```

Levanta el servidor local del backend:

```bash
php artisan serve
```
*(El backend correrá en http://localhost:8000)*

### 2. Configuración del Frontend

En otra terminal, navega a la carpeta `frontend`:

```bash
cd frontend
```

Si no tienes las dependencias instaladas:

```bash
composer install
npm install
```

Copia el archivo `.env.example` a `.env` (si no existe ya):

```bash
cp .env.example .env
```

Genera la clave de aplicación:

```bash
php artisan key:generate
```

Levanta el entorno de Vite y el servidor de Laravel para el frontend:

```bash
npm run dev
php artisan serve --port=8001
```
*(El frontend correrá en http://localhost:8001)*

### 3. Prueba de la Aplicación

Con ambos servidores corriendo:
1. Entra en tu navegador a `http://localhost:8001`.
2. Como corriste los seeders, puedes ingresar con el usuario de prueba:
   - **Email:** prueba123@gmail.com
   - **Password:** prueba1234##
3. En el **Dashboard** podrás ver las métricas (pendientes, en progreso, completadas).
4. En **Tareas** podrás usar los filtros de búsqueda, estado y prioridad, y ver el listado de tareas simuladas.

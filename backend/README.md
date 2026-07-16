# Prueba Técnica - Backend (API REST)

Este proyecto corresponde a la parte **Backend** de la prueba técnica. Es una API REST construida con Laravel 11 que provee autenticación JWT y gestión de tareas.

## Requisitos
- PHP 8.2 o superior
- Composer
- Extensión SQLite de PHP habilitada

## Pasos de Instalación

1. Clona el repositorio y navega a la carpeta `backend`:
   ```bash
   cd backend
   ```
2. Instala las dependencias:
   ```bash
   composer install
   ```
3. Configura el entorno copiando el archivo de ejemplo:
   ```bash
   cp .env.example .env
   ```
4. Genera las claves de la aplicación y de JWT:
   ```bash
   php artisan key:generate
   php artisan jwt:secret
   ```
5. Ejecuta las migraciones y los seeders (esto creará la base de datos SQLite `database/database.sqlite` automáticamente y un usuario de prueba):
   ```bash
   php artisan migrate:fresh --seed
   ```

## Variables de Entorno Necesarias
Asegúrate de que en tu archivo `.env` existan las siguientes variables (creadas en los pasos anteriores):
- `DB_CONNECTION=sqlite`
- `JWT_SECRET=` (generada por `php artisan jwt:secret`)

## Cómo Ejecutar el Servicio

Para levantar el servidor local en el puerto 8000, ejecuta:
```bash
php artisan serve
```
La API estará disponible en `http://localhost:8000/api`.

---

## Decisiones Técnicas

1. **Autenticación con JWT (`tymon/jwt-auth`)**: Se descartó Laravel Sanctum (que suele usar autenticación basada en cookies/sesiones para SPAs) en favor de Tymon JWT Auth para cumplir estrictamente el requerimiento. Esto mantiene la API 100% *stateless*, permitiendo que el Frontend almacene y administre el token.
2. **Uso de SQLite**: Para garantizar que quien revise la prueba no tenga problemas levantando contenedores Docker o servidores MySQL locales, se configuró SQLite. Esto permite que el proyecto funcione de forma instantánea tras ejecutar las migraciones.
3. **Uso de Enums de PHP**: Se utilizaron enumeraciones de PHP 8.1+ (`TaskStatus`, `TaskPriority`) y se integraron en los *Casts* del modelo `Task`. Esto previene errores de "hardcoding" a lo largo de la aplicación y garantiza que solo se guarden estados válidos en la base de datos.
4. **Validación de Reglas de Negocio en Form Requests**: La regla *"Una tarea en estado 'done' no puede ser editada"* se encapsuló en el método `authorize()` del `UpdateTaskRequest`. De esta forma, el Controlador se mantiene limpio y centrado únicamente en devolver las respuestas HTTP.

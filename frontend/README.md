# Prueba Técnica - Frontend (SPA)

Este proyecto corresponde a la parte **Frontend** de la prueba técnica. Es una Single Page Application construida con Laravel 11 como andamiaje, Inertia.js, Vue 3, TailwindCSS y Pinia. Consume la API REST expuesta por el Backend.

## Requisitos
- Node.js (v18 o superior)
- NPM (v9 o superior)
- PHP y Composer (debido al andamiaje de Laravel)

## Pasos de Instalación

1. Navega a la carpeta `frontend`:
   ```bash
   cd frontend
   ```
2. Instala las dependencias de backend (necesarias para Inertia/Laravel):
   ```bash
   composer install
   ```
3. Instala las dependencias de frontend:
   ```bash
   npm install
   ```
4. Configura el entorno copiando el archivo de ejemplo:
   ```bash
   cp .env.example .env
   ```
5. Genera la clave de la aplicación:
   ```bash
   php artisan key:generate
   ```

## Variables de Entorno Necesarias
Asegúrate de tener un archivo `.env`. Las llamadas a la API se configuran directamente en `resources/js/api.js` apuntando por defecto a `http://localhost:8000/api`. Si levantas tu backend en otro puerto, deberás modificar dicha URL en `api.js`.

## Cómo Ejecutar el Servicio

Para levantar este proyecto, debes ejecutar dos procesos simultáneamente:

**1. Compilar los assets en tiempo real con Vite:**
```bash
npm run dev
```

**2. Levantar el servidor web de Laravel (en un puerto diferente al backend):**
```bash
php artisan serve --port=8001
```

La aplicación web estará disponible en `http://localhost:8001`.

*(Usuario de prueba: `prueba123@gmail.com` / Password: `prueba1234##`)*

---

## Decisiones Técnicas

1. **Desacople de Laravel Breeze (Web vs API)**: Se utilizó Laravel Breeze para el *scaffolding* rápido de Vite, Tailwind y Vue. Sin embargo, se eliminó la lógica de rutas protegidas tradicionales con cookies de sesión, forzando a la aplicación a consumir únicamente el backend independiente a través de peticiones HTTP con JWT.
2. **Gestión de Estado con Pinia**: Se instaló Pinia en lugar de usar variables reactivas simples o Vuex. Pinia guarda el estado del usuario (`authStore.user`) y el Token JWT (`authStore.token`), persistiendo este último en el `localStorage`.
3. **Instancia Centralizada de Axios**: Se creó un archivo `resources/js/api.js` que configura Axios con la *baseUrl* de la API y *Request Interceptors* para inyectar automáticamente el JWT de Pinia en las cabeceras `Authorization: Bearer <token>`. Además, posee un *Response Interceptor* que escucha los errores `401 Unauthorized` para cerrar la sesión localmente si el token expiró.
4. **Debounce en el Buscador**: En la vista de listado de tareas, se implementó un mecanismo de *debounce* de 300ms sobre el campo de texto de búsqueda, para prevenir el exceso de peticiones a la API mientras el usuario teclea.

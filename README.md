# Reels API (Symfony Backend)

Este proyecto es una API REST construida con Symfony para gestionar videos tipo "reels" institucionales.

## Funcionalidad

- **CRUD de videos:** Crear, listar, editar, eliminar y activar/desactivar reels.
- **Orden personalizado:** Los videos se ordenan por el campo `position`.
- **Campos principales:**  
  - `id`: Identificador único.
  - `title`: Título del video.
  - `src`: ID de YouTube del video.
  - `enabled`: Estado activo/inactivo.
  - `position`: Orden de aparición.
  - `createdAt`: Fecha de creación.

## Configuración de la Base de Datos

1. Abre el archivo `.env` en la raíz del proyecto.
2. Modifica la variable `DATABASE_URL` según el motor de base de datos que usarás:

   - **PostgreSQL (por defecto):**
     ```
     DATABASE_URL="postgresql://usuario:contraseña@127.0.0.1:5432/nombre_bd?serverVersion=16&charset=utf8"
     ```
   - **MySQL/MariaDB:**
     ```
     DATABASE_URL="mysql://usuario:contraseña@127.0.0.1:3306/nombre_bd?serverVersion=8.0.32&charset=utf8mb4"
     ```
   - **SQLite (desarrollo):**
     ```
     DATABASE_URL="sqlite:///%kernel.project_dir%/var/data_%kernel.environment%.db"
     ```

3. Crea la base de datos si no existe:
   ```bash
   php bin/console doctrine:database:create
   ```

4. Ejecuta las migraciones para crear las tablas:
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

## Instalación

1. Instala dependencias:
   ```bash
   composer install
   ```
2. Configura la base de datos como se indica arriba.
3. Inicia el servidor:
   ```bash
   symfony server:start
   ```
4. La API estará disponible en `http://localhost:8000/api/reels`.

## Endpoints principales

- `GET /api/reels`  
  Lista todos los videos ordenados por posición.

- `POST /api/reels`  
  Crea un nuevo video. Requiere `title`, `src`, `position`.

- `PATCH /api/reels/{id}`  
  Actualiza título, src, posición o estado de un video.

- `DELETE /api/reels/{id}`  
  Elimina un video.

## Estructura

- `src/Entity/ReelVideo.php`: Entidad principal.
- `src/Controller/ReelVideoApiController.php`: Controlador de la API.
- `src/Repository/ReelVideoRepository.php`: Acceso a datos.

## Requisitos

- PHP >= 8.1
- Symfony >= 6
- MySQL/MariaDB/PostgreSQL

---

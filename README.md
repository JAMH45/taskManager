# Prueba tecnica. Backend Gestion de Tareas

API REST desarrollado con Laravel para gestionar usuarios y tareas.

# Requisitios
  1. Laravel 
  2. Composer
  3. Mysql

# Instalación
NOTA: Los comandos se ejecutan en el bash.
  1. Clonar repositorio: "git clone <url-Repositorio"
  2. Ingresar a la carpeta del proyecto: "cd <nombre-Carpeta>"
  3. Instalar dependencias: "composer install"
  4. Configurar entorno: cp .env.example .env
  5. Generar clave de aplicacion: "php artisan key:generate" 
  6. Configurar las credenciales de la bd en el archivo '.env'
  7. Ejecutar migraciones: "php artisan migrate"
  8. Ejecutar Seeders: "php artisan db:seed"
  9. Correr servidor: "php artisan serve"

El servidor escucha ahora en: http://127.0.0.1:8000

# Endpoints

Crear Usuario
POST http://127.0.0.1:8000/api/users
Body:
 {"name": "Juan Perez", "email": "juan@test.com" }

Listar tareas 
GET http://127.0.0.1:8000/api/tasks?page=1

Crear Tarea
POST http://127.0.0.1:8000/api/tasks
Body:
  {"title": "Crear API4", "description": "Desarrollar endpoints del sistemafdfd", "status": "pending", "user_id": 1 } 

Cambiar estatus de tarea 
PUT http://127.0.0.1:8000/api/tasks/{id}/status
{ "status":"completed" } pending, in_progress, completed

Tareas por usuario
GET http://127.0.0.1:8000/api/users/{id}/tasks

Soft Deletes

Tasks
DELETE http://127.0.0.1:8000/api/tasks/{id}

Users
DELETE http://127.0.0.1:8000/api/users/{id}
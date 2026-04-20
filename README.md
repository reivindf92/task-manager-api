# Task Manager API

API desarrollada con Laravel para gestionar tareas con autenticación.

## 🚀 Funcionalidades

- Registro de usuario
- Login con token
- CRUD de tareas
- Relación usuario - tareas
- Protección de rutas con middleware

## 🛠️ Tecnologías

- Laravel
- Sanctum (autenticación)
- MySQL

## ⚙️ Instalación

1. Clonar repositorio

2. Instalar dependencias:
composer install

3. Copiar archivo de entorno:
cp .env.example .env

4. Configurar base de datos en `.env`

5. Generar clave:
php artisan key:generate

6. Ejecutar migraciones:
php artisan migrate

7. Iniciar servidor:
php artisan serve

## 🔐 Endpoints principales

### Auth
- POST /api/register
- POST /api/login

### Tasks (requieren token)
- GET /api/tasks
- POST /api/tasks
- PUT /api/tasks/{id}
- DELETE /api/tasks/{id}

## 🔑 Autenticación

Usa token tipo Bearer:

Authorization: Bearer TU_TOKEN
# Sistema de Gestión de Restaurante - Laravel

Este proyecto es una aplicación web desarrollada con Laravel que permite gestionar información básica de un restaurante.

El sistema implementa operaciones CRUD (Crear, Leer, Actualizar y Eliminar) para las entidades principales del sistema.

## Funcionalidades

- CRUD de categorías
- CRUD de platos
- Migraciones de base de datos
- Seeders y Factories para generación de datos de prueba
- Arquitectura MVC utilizando Laravel

## Tecnologías utilizadas

- PHP
- Laravel
- MySQL
- Blade (motor de plantillas)
- Bootstrap

## Instalación

1. Clonar el repositorio

git clone https://github.com/tu-usuario/sistema-restaurante-laravel.git

2. Instalar dependencias

composer install

3. Configurar el archivo de entorno

copiar .env.example a .env

4. Generar la clave de la aplicación

php artisan key:generate

5. Ejecutar migraciones

php artisan migrate

6. Insertar datos de prueba

php artisan db:seed

7. Iniciar el servidor

php artisan serve

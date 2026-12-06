# Bordados Mali

Sistema web para administrar los pedidos de un negocio de bordados. Los clientes registran pedidos con sus prendas y logos; la administradora los revisa, los marca como listos y el sistema avisa al cliente por correo.

Proyecto final de Programación para Internet. Autor: Hugo Nicolas Gonzalez

## Funciones

- Registro e inicio de sesión de usuarios (Laravel Breeze)
- Dos roles: `cliente` y `admin`
- Cliente: registra, consulta, edita (mientras esté pendiente) y ve el detalle de sus pedidos
- Admin: ve todos los pedidos, los marca como listos, los elimina (borrado lógico) y registra pedidos a nombre de un cliente nuevo o existente
- Cada pedido tiene varias prendas con cantidad (relación muchos a muchos) y varios logos con imagen (uno a muchos)
- Carga, reemplazo, visualización y descarga de imágenes de logos
- Correo personalizado al cliente cuando su pedido está listo
- Pruebas automáticas con PHPUnit

## Requisitos

- PHP 8.4 o superior
- Composer
- Node.js y npm
- SQLite (o la base de datos que configures en `.env`)

## Instalación

```bash
git clone https://github.com/nicoglex/bordados-mali.git
cd bordados-mali
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
```

Si usas Laravel Herd, deja la carpeta del proyecto en Herd y abre `http://bordados-mali.test`. Si no, corre `php artisan serve`.

## Usuarios de prueba

Todos usan la contraseña `password`.

| Rol | Correo |
|---|---|
| Administradora | admin@bordadosmali.test |
| Cliente | cliente@bordadosmali.test |

## Correo

Por defecto `MAIL_MAILER=log`: los correos no se envían, se guardan en `storage/logs/laravel.log`. Para ver el correo de "pedido listo", marca un pedido como listo desde el panel del admin y revisa ese archivo.

## Pruebas

```bash
php artisan test
```

## Tecnologías

Laravel, Blade, Tailwind CSS, Alpine.js, Eloquent, SQLite.
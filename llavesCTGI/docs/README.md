# Documentacion del proyecto

## Contexto rapido
- Proyecto: sistema para gestionar prestamo de llaves de salones/ambientes.
- Stack: Laravel 10 + Breeze; interfaz con Blade + Bootstrap cargado desde `public/css` y `public/js`.
- Sin Node/npm: se elimino `package.json`, lockfiles y `node_modules`; no se usa Vite/Tailwind.
- Servidor local: `php artisan serve` tras configurar `.env`.

## Estado actual de la interfaz
- Layout principal reemplaza la navbar de Breeze por un sidebar izquierdo (responsive) ancho (w-80) con opciones: Ambiente, Instructores, Prestamos, Reportes. Color principal #39a900; los botones tienen hover de ese color. Usa Bootstrap compilado en `public` (sin dependencia de `npm run dev`) y mantiene el slot/header de Breeze para contenido.

## Base de datos: prestamos
- Tabla: `prestamo` (registro del prestamo del ambiente por instructor).
- Campos: `id`, `instructor_id` (FK a `instructor.id`), `ambiente_id` (FK a `ambiente.id`), `observacion` (varchar 255), `estado` (tinyint), `fecha_prestamo` (datetime), `fecha_devolucion` (datetime), `created_at`, `updated_at`.
- Modelo: `app/Models/Prestamo.php`.
- Migracion: `database/migrations/2026_01_06_210000_create_prestamo_table.php`.

## Deploy / uso en cPanel (sin Node)
1) Sube el codigo PHP y asegúrate de incluir los assets de Bootstrap en `public/css` y `public/js` (ya están en el repo).
2) En el servidor ejecuta solo comandos PHP: `composer install --no-dev`, `php artisan key:generate` (si falta), `php artisan migrate --force` (cuando existan las migraciones) y `php artisan optimize`.
3) Configura `.env` con `APP_ENV=production` y `APP_DEBUG=false`.
4) Verifica que cargan `public/css/bootstrap.min.css` y `public/js/bootstrap.bundle.min.js` sin 404; no es necesario `npm run dev`.

## Puesta en marcha (local)
1) Copiar variables: `cp .env.example .env` y ajustar base de datos.
2) Instalar dependencias PHP: `composer install`.
3) Generar key: `php artisan key:generate`.
4) Correr migraciones/seed (cuando existan): `php artisan migrate --seed`.
5) Levantar servidor: `php artisan serve`. No se requiere `npm`.

## Como verificar que Bootstrap funciona
1) Revisa que tus layouts carguen `<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">` y `<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>`.
2) En el dashboard el sidebar y los botones deben mostrar el color #39a900 y el hover blanco/verde.
3) En formularios de login/registro deberias ver estilos de Bootstrap en inputs y alerts sin levantar Vite ni `npm run dev`.

## Notas rapidas
- Si quieres mantener Tailwind y Bootstrap, habilita solo los componentes que necesites para evitar peso extra en CSS.
- Vite usa hot module replacement; si ves estilos antiguos, recarga o reinicia `npm run dev`.

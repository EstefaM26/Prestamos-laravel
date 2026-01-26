# Requerimientos iniciales
Proyecto: sistema de gestion para prestamos de llaves de salones/ambientes (Laravel 10 + Breeze + Bootstrap compilado en `public`).

## Modulos y alcances
- Ambientes: catalogo de salones/ambientes (nombre, codigo, ubicacion, estado disponible/ocupado, observaciones).
- Instructores: registro basico (nombre, documento, contacto).
- Prestamos: solicitud/entrega/devolucion de llaves; registrar quien entrega, quien recibe, fecha/hora de salida y regreso, ambiente asociado y observaciones.
- Reportes: listado filtrable por fechas, ambiente e instructor; export simple (p. ej. CSV/Excel) en el futuro.


- Reportes: (pendiente de definir).

## Flujo esperado (alto nivel)
1) Listar ambientes y su disponibilidad.
2) Crear prestamo: seleccionar ambiente disponible e instructor; marcar llave como “prestada”.
3) Registrar devolucion: actualizar estado del ambiente a disponible y guardar fecha/hora de regreso.
4) Consultar historico en reportes (filtros por fecha, ambiente, instructor).

## Encarpetado propuesto (por seccion del menu)
Objetivo: separar cada modulo en capas claras (Controller, Request, Model, Service, View, Route).

```
app/
  Http/
    Controllers/
      Ambientes/
      Instructores/
      Prestamos/
      Reportes/
    Requests/
      Ambientes/
      Instructores/
      Prestamos/
      Reportes/
  Models/
    Ambiente.php
    Instructor.php
    Prestamo.php
  Services/
    Ambientes/
    Instructores/
    Prestamos/
    Reportes/

resources/
  views/
    ambientes/
    instructores/
    prestamos/
    reportes/
    layouts/
    components/
  js/
    validacione/

routes/
  web.php
  ambientes.php
  instructores.php
  prestamos.php
  reportes.php
```

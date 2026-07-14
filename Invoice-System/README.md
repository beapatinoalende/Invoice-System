# Invoice-System - Billing

Proyecto académico en PHP y MySQL para crear facturas, añadir productos y visualizar listados.

## Funcionalidades

- Crear facturas y añadir productos por factura.
- Listado de facturas con acceso al detalle.
- Cálculo de subtotales, IVA e importe total.

## Tecnologías

- PHP
- MySQL / MariaDB
- HTML + Bootstrap

## Estructura

```text
MF0492/
├── public/
│   └── index.php
├── src/
│   ├── arranque.php
│   ├── bd.php
│   └── ayudas.php
├── templates/
│   ├── index.php
│   ├── nueva_factura.php
│   ├── anadir_producto.php
│   ├── listado_facturas.php
│   └── ver_factura.php
├── config.php
├── .env.example
├── facturacion.sql
└── README.md
```

## Base de datos

- Archivo SQL incluido: `facturacion.sql`.
- Tablas principales: `facturas` y `detalle`.

## Ejecución local

1. Importa `facturacion.sql` en tu MySQL.
2. Configura variables de entorno (o crea un `.env` desde `.env.example`):

```bash
set DB_HOST=localhost
set DB_USER=root
set DB_PASSWORD=
set DB_NAME=facturacion
```

3. Ejecuta el servidor local desde la carpeta `MF0492`:

```bash
php -S localhost:8000 -t public
```

4. Abre en el navegador:

```text
http://localhost:8000
```

## Screenshots

- `screenshots/` (pendiente de añadir)

## Mejoras aplicadas

- Consultas SQL parametrizadas en operaciones con datos de usuario.
- Conexión centralizada y configurable mediante variables de entorno.
- Limpieza de duplicados.

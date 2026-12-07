<?php
/**
 * Fuente de datos de los proyectos de la galería.
 * Reemplaza estos datos por los tuyos, o conéctalo a una base de datos
 * (por ejemplo, leyendo desde una tabla `projects` de tu propia app Laravel).
 */

return [
    [
        'id'          => 'eventz',
        'titulo'      => 'Eventz — Plataforma de Eventos',
        'descripcion' => 'Plataforma completa de gestión de eventos: panel web para organizadores (Laravel), API REST con Sanctum, y dos apps móviles en Flutter (organizador y asistentes) con reserva de entradas, entrada digital con QR y escáner de check-in.',
        'categoria'   => 'webapp',
        'stack'       => ['Laravel', 'Sanctum', 'Flutter', 'SQLite', 'App iOS', 'App Android'],
        'imagen'      => 'assets/img/proyectos/eventz.svg',
        'demo'        => 'https://eventz.dangrares.cl',
        'repo'        => 'https://github.com/1101D/proyecto1',
        'estado'      => 'Demo completa',
        'demo_credenciales' => ['email' => 'demo@dangrares.cl', 'password' => 'demodemo123'],
    ],
    [
        'id'          => 'control-finanzas',
        'titulo'      => 'Control de Ingresos y Gastos',
        'descripcion' => 'Aplicación Laravel para gestión financiera: ingresos y gastos con categorías y subcategorías, gastos vinculados a su categoría de ingreso de origen, entradas de comisiones, e informes diarios, semanales, mensuales, anuales o por rango de fechas.',
        'categoria'   => 'webapp',
        'stack'       => ['Laravel', 'Breeze', 'Tailwind CSS', 'SQLite'],
        'imagen'      => 'assets/img/proyectos/control-finanzas.svg',
        'demo'        => 'https://finanzas.dangrares.cl',
        'repo'        => 'https://github.com/1101D/proyecto2',
        'estado'      => 'Demo completa',
        'demo_credenciales' => ['email' => 'demo@dangrares.cl', 'password' => 'demodemo123'],
    ],
    [
        'id'          => 'gestion-inventario',
        'titulo'      => 'Gestión de Inventario y Despachos',
        'descripcion' => 'Sistema Laravel para control de almacén: productos con stock por ubicación y kardex, pedidos internos con flujo de estados y picking list, despachos con vehículos, órdenes de compra a proveedores, roles de usuario (admin/almacenista/despachador/consultor) e informes exportables a Excel y PDF.',
        'categoria'   => 'webapp',
        'stack'       => ['Laravel', 'Alpine.js', 'Tailwind CSS', 'SQLite'],
        'imagen'      => 'assets/img/proyectos/gestion-inventario.svg',
        'demo'        => 'https://inventario.dangrares.cl',
        'repo'        => 'https://github.com/1101D/proyecto3',
        'estado'      => 'Demo completa',
        'demo_credenciales' => ['email' => 'admin@proyecto3.test', 'password' => 'admin12345'],
    ],
    [
        'id'          => 'conversor-documentos',
        'titulo'      => 'Conversor de Documentos',
        'descripcion' => 'Aplicación Laravel para importar tablas desde Excel, ODS, CSV o JSON, revisarlas en pantalla y descargarlas en Word, Excel, PDF, CSV o JSON con un clic. Lee las fechas de Excel con su formato, valida cada archivo y borra los datos subidos al cabo de una hora.',
        'categoria'   => 'webapp',
        'stack'       => ['Laravel', 'Laravel Excel', 'PhpWord', 'DomPDF', 'Tailwind CSS'],
        'imagen'      => 'assets/img/proyectos/conversor-documentos.svg',
        'demo'        => 'https://documentos.dangrares.cl',
        'repo'        => 'https://github.com/1101D/proyecto4',
        'estado'      => 'Demo completa',
    ],
    [
        'id'          => 'lector-boletas-ia',
        'titulo'      => 'Lector de Boletas con IA',
        'descripcion' => 'Aplicación Laravel integrada con la API de Claude: subes la foto o el PDF de una boleta o factura y la IA extrae la fecha, el comercio, la categoría y el total con salida estructurada. Las boletas quedan en una tabla exportable a Excel, PDF o CSV, con límite diario de lecturas para controlar costos.',
        'categoria'   => 'webapp',
        'stack'       => ['Laravel', 'API de Claude (IA)', 'Laravel Excel', 'DomPDF', 'Tailwind CSS'],
        'imagen'      => 'assets/img/proyectos/lector-boletas-ia.svg',
        'demo'        => 'https://boletas.dangrares.cl',
        'repo'        => 'https://github.com/1101D/proyecto5',
        'estado'      => 'Demo completa',
    ],
];

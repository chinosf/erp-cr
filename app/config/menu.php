<?php
/**
 * Configuración del Menú Principal - ERP-CR
 */

return [
    'dashboard' => [
        'id' => 'dashboard',
        'label' => 'Dashboard',
        'icon' => '📊',
        'url' => '?modulo=dashboard',
        'orden' => 1
    ],
    'usuario' => [
        'id' => 'usuario',
        'label' => 'Usuarios',
        'icon' => '👥',
        'url' => '?modulo=modulo_usuario',
        'orden' => 2,
        'submenu' => [
            ['label' => 'Gestionar Usuarios', 'url' => '?modulo=modulo_usuario&accion=listar'],
            ['label' => 'Roles y Permisos', 'url' => '?modulo=modulo_usuario&accion=roles'],
            ['label' => 'Auditoría', 'url' => '?modulo=modulo_usuario&accion=auditoria']
        ]
    ],
    'inventario' => [
        'id' => 'inventario',
        'label' => 'Inventario',
        'icon' => '📦',
        'url' => '?modulo=modulo_inventario',
        'orden' => 3,
        'submenu' => [
            ['label' => 'Productos', 'url' => '?modulo=modulo_inventario&accion=productos'],
            ['label' => 'Categorías', 'url' => '?modulo=modulo_inventario&accion=categorias'],
            ['label' => 'Bodegas', 'url' => '?modulo=modulo_inventario&accion=bodegas'],
            ['label' => 'Movimientos', 'url' => '?modulo=modulo_inventario&accion=movimientos'],
            ['label' => 'Inventario Físico', 'url' => '?modulo=modulo_inventario&accion=inventario_fisico']
        ]
    ],
    'ventas' => [
        'id' => 'ventas',
        'label' => 'Ventas',
        'icon' => '🛒',
        'url' => '?modulo=modulo_ventas',
        'orden' => 4,
        'submenu' => [
            ['label' => 'Nueva Venta', 'url' => '?modulo=modulo_ventas&accion=nueva'],
            ['label' => 'Listar Ventas', 'url' => '?modulo=modulo_ventas&accion=listar'],
            ['label' => 'Clientes', 'url' => '?modulo=modulo_ventas&accion=clientes'],
            ['label' => 'Cotizaciones', 'url' => '?modulo=modulo_ventas&accion=cotizaciones'],
            ['label' => 'Pedidos', 'url' => '?modulo=modulo_ventas&accion=pedidos']
        ]
    ],
    'compras' => [
        'id' => 'compras',
        'label' => 'Compras',
        'icon' => '📋',
        'url' => '?modulo=modulo_compras',
        'orden' => 5,
        'submenu' => [
            ['label' => 'Nueva Compra', 'url' => '?modulo=modulo_compras&accion=nueva'],
            ['label' => 'Listar Compras', 'url' => '?modulo=modulo_compras&accion=listar'],
            ['label' => 'Proveedores', 'url' => '?modulo=modulo_compras&accion=proveedores'],
            ['label' => 'Órdenes de Compra', 'url' => '?modulo=modulo_compras&accion=ordenes']
        ]
    ],
    'contabilidad' => [
        'id' => 'contabilidad',
        'label' => 'Contabilidad',
        'icon' => '📈',
        'url' => '?modulo=modulo_contabilidad',
        'orden' => 6,
        'submenu' => [
            ['label' => 'Plan de Cuentas', 'url' => '?modulo=modulo_contabilidad&accion=cuentas'],
            ['label' => 'Asientos Contables', 'url' => '?modulo=modulo_contabilidad&accion=asientos'],
            ['label' => 'Mayor General', 'url' => '?modulo=modulo_contabilidad&accion=mayor'],
            ['label' => 'Estados Financieros', 'url' => '?modulo=modulo_contabilidad&accion=estados'],
            ['label' => 'Impuestos', 'url' => '?modulo=modulo_contabilidad&accion=impuestos']
        ]
    ],
    'nomina' => [
        'id' => 'nomina',
        'label' => 'Nómina',
        'icon' => '💰',
        'url' => '?modulo=modulo_nomina',
        'orden' => 7,
        'submenu' => [
            ['label' => 'Empleados', 'url' => '?modulo=modulo_nomina&accion=empleados'],
            ['label' => 'Planillas', 'url' => '?modulo=modulo_nomina&accion=planillas'],
            ['label' => 'Deducciones', 'url' => '?modulo=modulo_nomina&accion=deducciones'],
            ['label' => 'Horas Extras', 'url' => '?modulo=modulo_nomina&accion=horas_extras']
        ]
    ],
    'reportes' => [
        'id' => 'reportes',
        'label' => 'Reportes',
        'icon' => '📉',
        'url' => '?modulo=modulo_reportes',
        'orden' => 8,
        'submenu' => [
            ['label' => 'Reportes de Ventas', 'url' => '?modulo=modulo_reportes&accion=ventas'],
            ['label' => 'Reportes de Inventario', 'url' => '?modulo=modulo_reportes&accion=inventario'],
            ['label' => 'Reportes Financieros', 'url' => '?modulo=modulo_reportes&accion=financieros'],
            ['label' => 'Reportes de Nómina', 'url' => '?modulo=modulo_reportes&accion=nomina']
        ]
    ],
    'configuracion' => [
        'id' => 'configuracion',
        'label' => 'Configuración',
        'icon' => '⚙️',
        'url' => '?modulo=modulo_configuracion',
        'orden' => 9,
        'submenu' => [
            ['label' => 'Generales', 'url' => '?modulo=modulo_configuracion&accion=generales'],
            ['label' => 'Empresa', 'url' => '?modulo=modulo_configuracion&accion=empresa'],
            ['label' => 'Monedas', 'url' => '?modulo=modulo_configuracion&accion=monedas'],
            ['label' => 'Backup', 'url' => '?modulo=modulo_configuracion&accion=backup']
        ]
    ]
];
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2017-11-28 13:52:37 --> 404 Page Not Found: Img/favicon_1.ico
ERROR - 2017-11-28 13:53:02 --> 404 Page Not Found: cms/Reportes/stock
ERROR - 2017-11-28 13:53:21 --> Severity: Notice --> Undefined variable: cals C:\xampp\htdocs\nutrilab\application\views\backend\reportes\pacientes.php 83
ERROR - 2017-11-28 13:53:21 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\nutrilab\application\views\backend\reportes\pacientes.php 83
ERROR - 2017-11-28 13:55:06 --> Query error: Table 'nutrilab.compras_cab' doesn't exist - Invalid query: 
                    select
                        a.id,
                        a.fecha_hora as fecha,
                        a.proveedor_id as proveedor,
                        concat(a.tipo_comprobante,' ',a.serie_comprobante,'-',a.nro_comprobante) as comprobante,
                        a.total,
                        a.activo as acciones
                    from
                        compras_cab a
                
ERROR - 2017-11-28 13:55:57 --> Query error: Unknown column 'o.precargar' in 'where clause' - Invalid query: 
            select 
              o.id, 
              o.nombre, 
              o.precio 
            from 
              productos o 
            where 
              o.activo = 'S' 
              and o.precargar = 'S' 
            order by o.nombre asc
ERROR - 2017-11-28 13:56:03 --> Query error: Table 'nutrilab.compras_cab' doesn't exist - Invalid query: 
                    select
                        a.id,
                        a.fecha_hora as fecha,
                        a.proveedor_id as proveedor,
                        concat(a.tipo_comprobante,' ',a.serie_comprobante,'-',a.nro_comprobante) as comprobante,
                        a.total,
                        a.activo as acciones
                    from
                        compras_cab a
                
ERROR - 2017-11-28 13:57:32 --> Query error: Table 'nutrilab.notificaciones' doesn't exist - Invalid query: SELECT *
FROM `notificaciones`
WHERE `notificado` = 'N'
ERROR - 2017-11-28 14:29:18 --> Query error: Unknown column 'precio' in 'field list' - Invalid query: INSERT INTO `pedidos_det` (`pedido_nro`, `pid`, `cantidad_medida`, `subtotal`, `orden`, `precio`) VALUES (1, '1', '0.00', '0.00', 1, '100000.00')
ERROR - 2017-11-28 14:38:06 --> Severity: Notice --> Undefined variable: cals C:\xampp\htdocs\nutrilab\application\views\backend\reportes\pacientes.php 83
ERROR - 2017-11-28 14:38:06 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\nutrilab\application\views\backend\reportes\pacientes.php 83
ERROR - 2017-11-28 14:38:30 --> Query error: Unknown column 'p.precio' in 'field list' - Invalid query: 
        select 
          p.pid,
          o.nombre as descripcion,
          p.precio,
          p.cantidad_medida, 
          p.subtotal 
        from 
          pedidos_det p, 
          productos o 
        where 
          p.pid = o.id 
          and p.pedido_nro = 1
        
ERROR - 2017-11-28 14:44:24 --> Severity: Notice --> Undefined variable: cals C:\xampp\htdocs\nutrilab\application\views\backend\reportes\pacientes.php 83
ERROR - 2017-11-28 14:44:24 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\nutrilab\application\views\backend\reportes\pacientes.php 83
ERROR - 2017-11-28 14:44:27 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 265
ERROR - 2017-11-28 14:44:27 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 265
ERROR - 2017-11-28 14:44:27 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 265
ERROR - 2017-11-28 14:44:27 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 265
ERROR - 2017-11-28 14:44:27 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 265
ERROR - 2017-11-28 14:44:27 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 265
ERROR - 2017-11-28 14:53:38 --> 404 Page Not Found: Img/favicon_1.ico
ERROR - 2017-11-28 14:54:52 --> Query error: Unknown column 'p.precio' in 'field list' - Invalid query: 
        select 
          p.pid,
          o.nombre as descripcion,
          p.precio,
          p.cantidad_medida, 
          p.subtotal 
        from 
          pedidos_det p, 
          productos o 
        where 
          p.pid = o.id 
          and p.pedido_nro = 1
        

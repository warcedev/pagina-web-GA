<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2017-11-26 17:28:32 --> 404 Page Not Found: Img/favicon_1.ico
ERROR - 2017-11-26 17:28:42 --> Query error: Table 'nutrilab.lotes_productos' doesn't exist - Invalid query: 
        select
          p.id,
          p.nombre,
          l.vencimiento as valor
        from
          productos p,
          lotes_productos l
        where
          p.id = l.productos_id
          and l.activo = 'S'
          
ERROR - 2017-11-26 17:28:57 --> Severity: Notice --> Undefined index: did D:\xampp\htdocs\nutrilab\application\views\backend\articulos\index.php 78
ERROR - 2017-11-26 17:28:57 --> Severity: Notice --> Undefined index: did D:\xampp\htdocs\nutrilab\application\views\backend\articulos\index.php 78
ERROR - 2017-11-26 17:28:57 --> Severity: Notice --> Undefined index: did D:\xampp\htdocs\nutrilab\application\views\backend\articulos\index.php 78
ERROR - 2017-11-26 17:28:57 --> Severity: Notice --> Undefined index: did D:\xampp\htdocs\nutrilab\application\views\backend\articulos\index.php 78

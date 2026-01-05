<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2017-12-31 15:00:39 --> Severity: Warning --> mysqli::real_connect():  C:\xampp\htdocs\nutrilab\system\database\drivers\mysqli\mysqli_driver.php 201
ERROR - 2017-12-31 15:00:39 --> Unable to connect to the database
ERROR - 2017-12-31 15:00:49 --> 404 Page Not Found: Img/favicon_1.ico
ERROR - 2017-12-31 15:05:18 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Productos.php 557
ERROR - 2017-12-31 15:05:18 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '' at line 9 - Invalid query: 
		  SELECT
			m.id,
			m.descripcion
		  FROM
		  	medidas m,
		  	medidas_productos mp
		  WHERE
		  	m.id = mp.medidas_id
		  	and mp.productos_id = 
ERROR - 2017-12-31 15:05:25 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Productos.php 557
ERROR - 2017-12-31 15:05:25 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '' at line 9 - Invalid query: 
		  SELECT
			m.id,
			m.descripcion
		  FROM
		  	medidas m,
		  	medidas_productos mp
		  WHERE
		  	m.id = mp.medidas_id
		  	and mp.productos_id = 
ERROR - 2017-12-31 15:05:27 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Productos.php 557
ERROR - 2017-12-31 15:05:27 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '' at line 9 - Invalid query: 
		  SELECT
			m.id,
			m.descripcion
		  FROM
		  	medidas m,
		  	medidas_productos mp
		  WHERE
		  	m.id = mp.medidas_id
		  	and mp.productos_id = 
ERROR - 2017-12-31 15:05:29 --> Severity: Notice --> Undefined property: stdClass::$precio C:\xampp\htdocs\nutrilab\application\models\Productos_model.php 940
ERROR - 2017-12-31 15:05:29 --> Severity: Notice --> Undefined property: stdClass::$precio C:\xampp\htdocs\nutrilab\application\models\Productos_model.php 940
ERROR - 2017-12-31 15:05:29 --> Severity: Notice --> Undefined property: stdClass::$precio C:\xampp\htdocs\nutrilab\application\models\Productos_model.php 940
ERROR - 2017-12-31 15:05:29 --> Severity: Notice --> Undefined property: stdClass::$precio C:\xampp\htdocs\nutrilab\application\models\Productos_model.php 940
ERROR - 2017-12-31 15:05:29 --> Severity: Notice --> Undefined property: stdClass::$precio C:\xampp\htdocs\nutrilab\application\models\Productos_model.php 940
ERROR - 2017-12-31 15:05:29 --> Severity: Notice --> Undefined property: stdClass::$precio C:\xampp\htdocs\nutrilab\application\models\Productos_model.php 940
ERROR - 2017-12-31 15:05:29 --> Severity: Notice --> Undefined property: stdClass::$precio C:\xampp\htdocs\nutrilab\application\models\Productos_model.php 940
ERROR - 2017-12-31 15:05:29 --> Severity: Notice --> Undefined property: stdClass::$precio C:\xampp\htdocs\nutrilab\application\models\Productos_model.php 940
ERROR - 2017-12-31 15:05:29 --> Severity: Notice --> Undefined property: stdClass::$precio C:\xampp\htdocs\nutrilab\application\models\Productos_model.php 940
ERROR - 2017-12-31 15:05:29 --> Severity: Notice --> Undefined property: stdClass::$precio C:\xampp\htdocs\nutrilab\application\models\Productos_model.php 940
ERROR - 2017-12-31 15:16:12 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 777
ERROR - 2017-12-31 15:16:12 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 777
ERROR - 2017-12-31 15:16:44 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 777
ERROR - 2017-12-31 15:16:44 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 777
ERROR - 2017-12-31 15:17:02 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 718
ERROR - 2017-12-31 15:17:02 --> Severity: Warning --> Invalid argument supplied for foreach() C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 718
ERROR - 2017-12-31 15:22:11 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 826
ERROR - 2017-12-31 15:22:11 --> Severity: Notice --> Trying to get property of non-object C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 826
ERROR - 2017-12-31 15:22:11 --> Severity: Notice --> Undefined offset: 0 C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 835
ERROR - 2017-12-31 15:22:11 --> Severity: Notice --> Trying to get property of non-object C:\xampp\htdocs\nutrilab\application\controllers\cms\Reportes.php 835
ERROR - 2017-12-31 15:22:11 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '' at line 11 - Invalid query: 
        SELECT 
        	(select 
        		p.nombre 
        		from 
        		productos p 
        		where p.id = pd.pid) as producto ,
			pd.cantidad_medida 
		FROM 
			pedidos_det pd 
        WHERE 
        	pd.pedido_nro = 
        

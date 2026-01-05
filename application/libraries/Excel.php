<?php
/*********************************************************************************
 * @AUTOR:            CARLOS MARTINEZ.
 * @SISTEMA:          WRAPPER DE IMPLEMENTACION PHPEXCEL CODEIGNITER.
 * @FECHA:            22/05/2016, 10:46:15 PM.
 * @ARCHIVO:          PHPExcel.php
 * @DESCRIPCION:      Libreria propia.
 * @Encoding file:    UTF-8
 * Notas:             Convenciones de nombres de archivos, clases, metodos,
 *                    variables, estructuras de control {}, manejo de operadores,
 *                    etc, son adoptadas segun la guia de referencia de
 *                    CodeIgniter.
 ********************************************************************************/
if ( ! defined('BASEPATH')) exit('No se permite el acceso directo a las p&aacute;ginas de este sitio.');

class Excel {

   function  __construct() {
      // Por si se ejecuta en un servidor Windows
      require_once(str_replace("\\", "/", APPPATH).'libraries/PHPExcel'.EXT);
	  require_once(str_replace("\\", "/", APPPATH).'libraries/PHPExcel/IOFactory'.EXT);

   } // end Constructor

   function index($no_cache) {
   }  // end function

} // end Class

/* End of file excel.php */

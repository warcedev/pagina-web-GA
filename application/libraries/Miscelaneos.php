<?php
/*********************************************************************************
 * @AUTOR:            CARLOS MARTINEZ.
 * @SISTEMA:          WRAPPER DE IMPLEMENTACION CLASE UTILITARIA PARA CODEIGNITER.
 * @FECHA:            29/07/2019, 16:32:15 PM.
 * @ARCHIVO:          Miscelaneos.php
 * @DESCRIPCION:      Libreria propia.
 * @Encoding file:    UTF-8
 * Notas:             Convenciones de nombres de archivos, clases, metodos,
 *                    variables, estructuras de control {}, manejo de operadores,
 *                    etc, son adoptadas segun la guia de referencia de
 *                    CodeIgniter.
 ********************************************************************************/

if ( ! defined('BASEPATH')) exit('No se permite el acceso directo a las p&aacute;ginas de este sitio.');

class Miscelaneos
{
    function  __construct() {
        // Por si se ejecuta en un servidor Windows
        // require_once(str_replace("\\", "/", APPPATH).'Miscelaneos/Respuesta'.EXT);
        require_once(APPPATH.'libraries/Miscelaneos/Respuesta'.EXT);

    } // end Constructor

    function index($no_cache) {
    }  // end function

} // end Class
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Display Debug backtrace
|--------------------------------------------------------------------------
|
| If set to TRUE, a backtrace will be displayed along with php errors. If
| error_reporting is disabled, the backtrace will not display, regardless
| of this setting
|
*/
defined('SHOW_DEBUG_BACKTRACE') OR define('SHOW_DEBUG_BACKTRACE', TRUE);

/*
|--------------------------------------------------------------------------
| File and Directory Modes
|--------------------------------------------------------------------------
|
| These prefs are used when checking and setting modes when working
| with the file system.  The defaults are fine on servers with proper
| security, but you may wish (or even need) to change the values in
| certain environments (Apache running a separate process for each
| user, PHP under CGI with Apache suEXEC, etc.).  Octal values should
| always be used to set the mode correctly.
|
*/
defined('FILE_READ_MODE')  OR define('FILE_READ_MODE'   , 0644);
defined('FILE_WRITE_MODE') OR define('FILE_WRITE_MODE'  , 0666);
defined('DIR_READ_MODE')   OR define('DIR_READ_MODE'    , 0755);
defined('DIR_WRITE_MODE')  OR define('DIR_WRITE_MODE'   , 0755);

/*
|--------------------------------------------------------------------------
| File Stream Modes
|--------------------------------------------------------------------------
|
| These modes are used when working with fopen()/popen()
|
*/
defined('FOPEN_READ')                           OR define('FOPEN_READ', 'rb');
defined('FOPEN_READ_WRITE')                     OR define('FOPEN_READ_WRITE', 'r+b');
defined('FOPEN_WRITE_CREATE_DESTRUCTIVE')       OR define('FOPEN_WRITE_CREATE_DESTRUCTIVE', 'wb'); // truncates existing file data, use with care
defined('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE')  OR define('FOPEN_READ_WRITE_CREATE_DESTRUCTIVE', 'w+b'); // truncates existing file data, use with care
defined('FOPEN_WRITE_CREATE')                   OR define('FOPEN_WRITE_CREATE', 'ab');
defined('FOPEN_READ_WRITE_CREATE')              OR define('FOPEN_READ_WRITE_CREATE', 'a+b');
defined('FOPEN_WRITE_CREATE_STRICT')            OR define('FOPEN_WRITE_CREATE_STRICT', 'xb');
defined('FOPEN_READ_WRITE_CREATE_STRICT')       OR define('FOPEN_READ_WRITE_CREATE_STRICT', 'x+b');

/*
|--------------------------------------------------------------------------
| Exit Status Codes
|--------------------------------------------------------------------------
|
| Used to indicate the conditions under which the script is exit()ing.
| While there is no universal standard for error codes, there are some
| broad conventions.  Three such conventions are mentioned below, for
| those who wish to make use of them.  The CodeIgniter defaults were
| chosen for the least overlap with these conventions, while still
| leaving room for others to be defined in future versions and user
| applications.
|
| The three main conventions used for determining exit status codes
| are as follows:
|
|    Standard C/C++ Library (stdlibc):
|       http://www.gnu.org/software/libc/manual/html_node/Exit-Status.html
|       (This link also contains other GNU-specific conventions)
|    BSD sysexits.h:
|       http://www.gsp.com/cgi-bin/man.cgi?section=3&topic=sysexits
|    Bash scripting:
|       http://tldp.org/LDP/abs/html/exitcodes.html
|
*/
defined('EXIT_SUCCESS')        OR define('EXIT_SUCCESS', 0); // no errors
defined('EXIT_ERROR')          OR define('EXIT_ERROR', 1); // generic error
defined('EXIT_CONFIG')         OR define('EXIT_CONFIG', 3); // configuration error
defined('EXIT_UNKNOWN_FILE')   OR define('EXIT_UNKNOWN_FILE', 4); // file not found
defined('EXIT_UNKNOWN_CLASS')  OR define('EXIT_UNKNOWN_CLASS', 5); // unknown class
defined('EXIT_UNKNOWN_METHOD') OR define('EXIT_UNKNOWN_METHOD', 6); // unknown class member
defined('EXIT_USER_INPUT')     OR define('EXIT_USER_INPUT', 7); // invalid user input
defined('EXIT_DATABASE')       OR define('EXIT_DATABASE', 8); // database error
defined('EXIT__AUTO_MIN')      OR define('EXIT__AUTO_MIN', 9); // lowest automatically-assigned error code
defined('EXIT__AUTO_MAX')      OR define('EXIT__AUTO_MAX', 125); // highest automatically-assigned error code


define('NOMBRE_CLIENTE' , 'Gómez Abente');
define('COPYRIGHT'      , '2019 © KANVAS LAB');

define('PERMISOS', serialize(array(
        'usuarios'	=> '1',
        'catalogo'	=> '2',
        'galerias'	=> '3',
        'articulos'	=> '4',
        'reportes'	=> '5',
        'mensajes'  => '6'
    )
)
);

define('MEDIDAS_PX', serialize(array(
        '1920x700',
        '560x100',
        '250x140',
        '237x120'
    )
)
);

define('MEDIDAS', serialize(array(
        '1400x931' 		=> 'Slider Principal',
        '800x800' 		=> 'Banner Institucional',
        '570x432' 		=> 'Banner Empresa',
        '1400x1031' 	=> 'Banner Video'
    )
)
);

define('DIAS', serialize(array(
        '0'=>'Domingo',
        '1'=>'Lunes',
        '2'=>'Martes',
        '3'=>'Miercoles',
        '4'=>'Jueves',
        '5'=>'Viernes',
        '6'=>'Sábado'
    )
)
);

define('MESES', serialize(array(
        '01'	=>'Enero',
        '02'	=>'Febrero',
        '03'	=>'Marzo',
        '04'	=>'Abril',
        '05'	=>'Mayo',
        '06'	=>'Junio',
        '07'	=>'Julio',
        '08'	=>'Agosto',
        '09'	=>'Setiembre',
        '10'	=>'Octubre',
        '11'	=>'Noviembre',
        '12'	=>'Diciembre'
    )
)
);

define('ACTIVOS', serialize(array(
        'inicio' 		=> false,
        'motocicletas' 	=> false,
        'accesorios' 	=> false,
        'repuestos' 	=> false,
        'servicios' 	=> false,
        'contactos' 	=> false
    )
)
);

define('TIPOS_COMPROBANTES', serialize(array(
            'FCO' 		=> 'Factura Contado',
            'FCR' 	    => 'Factura Crédito',
            'NRS'       => 'Nota de Remisión',
            'OP'        => 'Orden de producción'
        )
    )
);

define('TIPOS_ATRIBUTOS', serialize(array(
            '1' => 'Texto',
            '2' => 'Fecha',
            '3' => 'Hora'
        )
    )
);

define('TIPOS_USUARIOS', serialize(array(
            '0' => 'Administrador',
            '1' => 'Funcionario',
            '2' => 'Supervisor',
            '3' => 'Jefe',
            '4' => 'Gerente',
            '5' => 'Director',
            '6' => 'Auditor'
        )
    )
);

define('TIPOS_REMISION', serialize(array(
            'INTERNA'       => 'Traslado entre depósitos',
            'VENTA'         => 'Entrega de mercaderías'
        )
    )
);

define('SERIES', serialize(array(
            '001-001' 	=> array(
                'min'=>1,
                'max'=>9999999,
                'tipo_comprobante'=>'FCR'
            ),
            '001-002' 	=> array(
                'min'=>1,
                'max'=>9999999,
                'tipo_comprobante'=>'FCO'
            ),
            'A'         => array(
                'min'=>1,
                'max'=>9999999,
                'tipo_comprobante'=>'OP'
            )
        )
    )
);

define('TIPOS_PRODUCTOS', serialize(array(
            '1' => 'Dispositivo Médico',
            '2' => 'Especialidad Farmacéutica'
        )
    )
);

define('TIPOS_INSTITUCIONES', serialize(array(
            'FUNDACION' => 'Fundación',
            'PRIVADA'   => 'Privada',
            'MILITAR'   => 'Militar'
        )
    )
);

define('TIPOS_PRODUCCION_FACTURACION', serialize(array(
            'RANGO'         => 'Rango de precios',
            'INSTITUCION'   => 'Resumen por instituciones'
        )
    )
);

define('TIPOS_USUARIOS_TRAZABILIDAD', serialize(array(
            'CLIENTE'    => 'Cliente',
            'PACIENTE'   => 'Paciente'
        )
    )
);

define('TIPOS_REPORTE_SEGUIMIENTO', serialize(array(
            'FUNDACION'     => 'Fundación',
            'PRIVADA'       => 'Privada',
            'PACIENTE'      => 'Paciente'
        )
    )
);

define('TIPOS_ESTADOS', serialize(array(
            array( 'value' => 'evento', 'text'=>'Evento' ),
            array( 'value' => 'servicio', 'text'=>'Servicio' )
        )
    )
);

define('PROD_THUMB'	, serialize(array('w' => '230','h'	=> '230')));
define('PROD_IMG'	, serialize(array('w' => '600','h'	=> '600')));

define('ART_THUMB'	, serialize(array('w' => '0','h'	=> '200')));
define('ART_IMG'	, serialize(array('w' => '800','h'	=> '0')));

define('DPTO_THUMB'	, serialize(array('w' => '370','h'	=> '262')));
define('DPTO_IMG'	, serialize(array('w' => '710','h'	=> '502')));

define('USR_THUMB'	, serialize(array('w' => '200','h'	=> '200')));
define('USR_IMG'	, serialize(array('w' => '500','h'	=> '500')));

define('CATS_THUMB'	, serialize(array('w' => '200','h'	=> '200')));
define('CATS_IMG'	, serialize(array('w' => '500','h'	=> '500')));

define('MARCA_THUMB', serialize(array('w' => '200','h'	=> '200')));
define('MARCA_IMG'	, serialize(array('w' => '500','h'	=> '500')));

/* --- PEDIDO ---*/
define('PED_DEF_PACIENTE'   , serialize(array('id'=>0,'desc'=>'SIN PACIENTE')));
define('PED_COSTO_FIJO'     , 150000);
define('PED_GANANCIA'     , 50);

define('ITEMS_POR_PAGINA',18);
define('EXT','.php');

define('DEFAULT_QTTY',0);
define('DEFAULT_SUBTTL',0);

/* --- EMAIL NOTIFICATIONS ---*/
define('NOTI_MSG_NAME'                      , 'Gomez Abente');
define('NOTI_MSG_SUBJECT'                   , 'Mensaje del Sitio');
define('NOTI_MSG_TITLE'                   	, 'Nuevo mensaje del Sitio');
define('NOTI_MSG_OK'                      	, 'Tu consulta fue enviada!');
define('NOTI_MSG_ERROR'                    	, 'Ocurrió un error al enviar el mensaje!');
define('NOTI_FROM'                          , 'web@gomezabente.com.py');

define('NOTI_SRV_NAME'                      , 'Gomez Abente');
define('NOTI_SRV_SUBJECT'                   , 'Mensaje del Sitio - Servicios');
define('NOTI_SRV_TITLE'                   	, 'Notificación de servicio');

/* --- SEGUIMIENTO-ESTADOS ---*/
define('DEFAULT_STATUS_ID'                   , 3);

/* --- CONTACTO ---*/
define('MSG_EDITAR_OK'                      , 'Los mensajes fueron correctamente modificados!');
define('MSG_EDITAR_ERROR'                   , 'Ocurrió un error al meodifcar los mensajes!');

/* --- NOTIFICATIONS --- */
define('CONTACTO_NOTI_NAME'             , 'Contacto Gomez Abente');
define('CONTACTO_NOTI_SUBJECT'          , 'Nueva consulta de la web - Gomez Abente');
define('CONTACTO_NOTI_TITLE'            , 'Contacto desde www.gomezabente.com.py');
define('CONTACTO_NOTI_FROM'             , 'web@gomezabente.com.py');
define('CONTACTO_NOTI_OK'               , 'Tu consulta fue enviada! Gracias por tu contacto! Te llamaremos en un plazo no mayor a 48 horas hábiles!');
define('CONTACTO_NOTI_ERROR'            , 'Ocurrió un error al enviar la consulta!');
define('CONTACTO_NOTI_ERROR_CAPTCHA'    , 'Al parecer usted no es humano :/ !');

/* --- CARRITO ---  */
define('CARRITO_PROCESADO'			       	, 'El pedido fue procesado, el personal se estará comunicando en la brevedad para concretar la venta!');
define('CARRITO_ERROR' 				        , 'Lo sentimos no se pudo procesar el pedido!');
define('CARRITO_ITEM_UPDATE_OK'		        , 'Item actualizado!');
define('CARRITO_ITEM_UPDATE_ERROR'	        , 'No se pudo actualizar el dato!');
define('CARRITO_ITEM_NOT_AVAILABLE'	        , 'No se dispone de la cantidad solicitada! Solicitada:%s - Disponible:%s');
define('CARRITO_ITEM_NOT_VALID'		        , 'El item no es válido!');
define('CARRITO_PROD_NOT_VALID'         	, 'El producto no es válido!');
define('CARRITO_ADD_EXISTS'     			, 'El ítem ya existe!');
define('CARRITO_ADD_OK'				        , 'El ítem fue agregado!');
define('CARRITO_ADD_ERROR'			        , 'No se pudo agregar el ítem al carrito!');
define('CARRITO_DEL_OK'				        , 'El ítem fué correctamente eliminado!');
define('CARRITO_DEL_ERROR'		        	, 'No se pudo eliminar el ítem!');
define('CARRITO_NO_ITEM'			        , 'No tiene pedidos pendientes!');
define('CARRITO_PARAM_ERROR'		        , 'El parámetro no es válido!');
define('CARRITO_NO_LOGIN'			        , 'Debe iniciar sesión!');
define('CARRITO_DATA'				        , 'Datos del carrito!');
define('CARRITO_NOT_VALID'			        , 'El carrito no es válido!');
define('CARRITO_NOTI_NAME'                  , 'Notificaciones Gomez Abente');
define('CARRITO_NOTI_FROM'                  , 'web@gomezabente.com.py');
define('CARRITO_NOTI_SUBJECT'               , 'Nuevo pedido de Gomez Abente');
define('CARRITO_NOTI_TITLE'                 , 'Detalles del Pedido!');

/* --- REGISTRO --- */
define('REGISTRO_OK'                         , 'Registro Confirmado');
define('REGISTRO_USUARIO_OK'                 , 'Usuario correctamente registrado, revisa tu cuenta de correo para activar tu cuenta!');
define('REGISTRO_USUARIO_GUEST_OK'           , 'Datos correctamente registrados, redireccionando...!');
define('REGISTRO_USUARIO_UPDATE_OK'          , 'Datos correctamente actualizados...!');
define('REGISTRO_USUARIO_ERROR'              , 'Ocurrió un error al ingresar el usuario al sistema!');
define('REGISTRO_USUARIO_EXISTENTE'          , 'El usuario ya existe');
define('REGISTRO_NOTI_NAME'                  , 'Notificaciones Gomez Abente');
define('REGISTRO_NOTI_FROM'                  , 'web@gomezabente.com.py');
define('REGISTRO_NOTI_SUBJECT'               , 'Confirma tus datos del registro');
define('REGISTRO_NOTI_TITLE'                 , 'Confirmación de registro de usuario!');

/* --- SOLICITUD --- */
define('SOLICITUD_OK'                        , 'Registro Confirmado');
define('SOLICITUD_USUARIO_OK'                , 'Solicitud correctamente registrada!');
define('SOLICITUD_USUARIO_GUEST_OK'          , 'Datos correctamente registrados, redireccionando...!');
define('SOLICITUD_USUARIO_UPDATE_OK'         , 'Datos correctamente actualizados...!');
define('SOLICITUD_USUARIO_ERROR'             , 'Ocurrió un error al registrar la solicitud en el sistema!');
define('SOLICITUD_NOTI_NAME'                 , 'Notificaciones Gomez Abente');
define('SOLICITUD_NOTI_FROM'                 , 'web@gomezabente.com.py');
define('SOLICITUD_NOTI_SUBJECT'              , 'Nueva solicitud de servicio');
define('SOLICITUD_NOTI_TITLE'                , 'Confirmación de solicitud de registro!');

/* --- MENSAJES --- */
define('GENERIC_NO_POST'                     , 'No se enviaron datos!');

/* --- NOTIFICATIOS --- */
define('NOTI_MENSAJE'   , 'MENSAJE');
define('NOTI_EVENTO'    , 'EVENTO');
define('NOTI_AVISO'     , 'AVISO');
define('NOTI_GENERAL'   , 'GENERICO');
define('NOTI_SERVICIO'  , 'SERVICIO');

define('DOMAIN_FQDN'    , 'gomezabente.com.py');

/* ---DOMPDF--- */
define("DOMPDF_DIR", str_replace("\\", "/", APPPATH).'libraries/dompdf/');
define("DOMPDF_INC_DIR", DOMPDF_DIR . "/include");

/**
 * The location of the DOMPDF lib directory
 */
define("DOMPDF_LIB_DIR", DOMPDF_DIR . "/lib");

/* ---REDIRECT--- */
define('AFTER_LOGIN','cms/usuarios');

/* ---NUMBER-HELPER--- */
define('DEFAULT_FLOAT',12);
define('DEFAULT_MIN_FLOAT',0);
define('DEFAULT_MAX_FLOAT',8);
define('DEFAULT_ML_FACTOR',1000);

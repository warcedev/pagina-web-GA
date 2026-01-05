-- phpMyAdmin SQL Dump
-- version 4.2.5
-- http://www.phpmyadmin.net
--
-- Servidor: localhost:8889
-- Tiempo de generación: 25-08-2019 a las 15:38:27
-- Versión del servidor: 5.5.38
-- Versión de PHP: 5.5.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;


DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_delete_galeria`(IN idGaleria INTEGER, OUT vOutput INTEGER)
BEGIN
	
    DECLARE v_has_galerias_asoc INTEGER DEFAULT 0;
    DECLARE v_tablename VARCHAR(60) DEFAULT '';
	DECLARE c_galerias_asoc CURSOR FOR SELECT table_name FROM information_schema.tables WHERE table_schema = 'nexo' AND table_name LIKE '%_galerias';
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_has_galerias_asoc = 1;
	
    SET vOutput = 0;
    
    -- ELIMINAMOS LOS OBJETOS ASOCIADOS
    DELETE FROM objetos WHERE id in (SELECT go.objetos_id as id FROM galerias_objetos go WHERE go.galerias_id = idGaleria);
    
    
    -- ELIMINAMOS RELACION ENTRE LOS OBJETOS Y LA GALERIA
    DELETE FROM galerias_objetos WHERE galerias_id = idGaleria;
    
    -- ELIMINAMOS RELACI?N ENTRE LOS TIPOS DE CONTENIDO Y SUS GALERIAS ASOCIADAS
    OPEN c_galerias_asoc;
    galerias_asoc_loop: LOOP
		FETCH c_galerias_asoc INTO v_tablename;
        IF(v_has_galerias_asoc = 1) THEN
			LEAVE galerias_asoc_loop;
        ELSE
			IF(v_tablename <> 'tipos_galerias') THEN
				SET @tname = v_tablename;
				SET @query_gal_asoc = concat("DELETE FROM ",@tname," WHERE galerias_id = ",idGaleria);
				PREPARE statement FROM @query_gal_asoc;
				EXECUTE statement;
				DEALLOCATE PREPARE statement;
			END IF;
        END IF;
    END LOOP;
    CLOSE c_galerias_asoc;
    
    -- ELIMINAMOS LA GALERIA
    DELETE FROM galerias WHERE id = idGaleria;
    
	SET vOutput = 1;
    
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_delete_mensaje`(in idMensaje integer, out pOutput integer, out pGaleriaAsoc integer)
BEGIN
	
	declare vIdGaleriaAsoc integer default 0;
	
	set pOutput = 0;
	set pGaleriaAsoc = 0;
	
	delete from mensajes_usuarios where mensajes_id = idMensaje;
	select galerias_id into vIdGaleriaAsoc from mensajes_galerias where mensajes_id = idMensaje;
	
	call nexo.sp_delete_galeria(vIdGaleriaAsoc,pGaleriaAsoc);
	
	delete from mensajes where id = idMensaje;
	set pOutput = 1;
	
	
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_planilla_produccion`(IN `pFecha` VARCHAR(12))
BEGIN
	 
	DECLARE vFinished INTEGER DEFAULT 0;
	DECLARE producto VARCHAR(100) DEFAULT "";
	DECLARE nombre VARCHAR(100) DEFAULT "";
	DECLARE cProductos CURSOR FOR SELECT p.codigo,p.nombre FROM productos p WHERE p.precargar = 'S' ORDER BY p.orden DESC;
	DECLARE CONTINUE HANDLER FOR NOT FOUND SET vFinished = 1;
	SET @vProductos = "";
	SET @query = "";
	SET @vColString = "";
	OPEN cProductos;
	loopProductos: LOOP
	FETCH cProductos INTO producto, nombre;
		IF vFinished = 1 THEN 
		LEAVE loopProductos;
		END IF;
		SET @vColString = CONCAT("IFNULL((SELECT d.cantidad_medida FROM pedidos_det d, productos p WHERE p.id = d.pid AND d.pedido_nro = x.id AND p.codigo ='",producto,"'),0) AS '",nombre,"'");
		SET @vProductos = CONCAT(', ',@vColString,@vProductos);
	END LOOP;
	CLOSE cProductos;
	SET @query = CONCAT("SELECT x.lote, fn_nombre_usuario(x.pid) as paciente",@vProductos," FROM pedidos_cab x, pedidos_det y WHERE x.id = y.pedido_nro AND x.fecha_pedido = '",pFecha,"' GROUP BY x.lote");
	-- SET pResult = @query;
	PREPARE stmt FROM @query;
	EXECUTE stmt;
	
END$$

--
-- Funciones
--
CREATE DEFINER=`root`@`%` FUNCTION `fn_continuacion_paciente`(uid INT) RETURNS varchar(80) CHARSET utf8
BEGIN
                DECLARE resultado VARCHAR(80);
                SELECT IFNULL(ad.valor, '---') INTO resultado
                FROM atributos a,
                     usuarios_atributos ad,
                     pedidos_cab c
                WHERE a.id = ad.atributos_id
                  AND ad.usuarios_id = c.pid
                  AND c.pid = 10221
                  AND lower(a.nombre) LIKE lower('%continuacion%')
                LIMIT 1;
                RETURN resultado;
        END$$

CREATE DEFINER=`root`@`%` FUNCTION `fn_fecha_npt`(uid INT, final BOOL) RETURNS varchar(20) CHARSET utf8
BEGIN
                DECLARE resultado VARCHAR(20);
                IF (final)
                THEN
                        SELECT IFNULL(DATE_FORMAT(c.fecha_pedido, '%Y-%m-%d'), '---') INTO resultado
                        FROM pedidos_cab c
                        WHERE c.pid = uid
                        ORDER BY c.id DESC
                        LIMIT 1;
                ELSE
                        SELECT IFNULL(DATE_FORMAT(c.fecha_pedido, '%Y-%m-%d'), '---') INTO resultado
                        FROM pedidos_cab c
                        WHERE c.pid = uid
                        ORDER BY c.id ASC
                        LIMIT 1;
                END IF;

                RETURN resultado;
        END$$

CREATE DEFINER=`root`@`%` FUNCTION `fn_nombre_usuario`(uid INTEGER) RETURNS varchar(80) CHARSET utf8
BEGIN
	DECLARE resultado VARCHAR(80);

SET
resultado = '';

SELECT
	CONCAT( 
		IF(ISNULL(u.prefijo),'',CONCAT(u.prefijo,' ')), 
		u.nombre, ' ', 
		IFNULL(u.apellido,'')) INTO
		resultado
	FROM
		usuarios u
	WHERE
		u.id = uid;

RETURN resultado;
END$$

CREATE DEFINER=`root`@`%` FUNCTION `fn_peso_paciente`(uid INT, final BOOL) RETURNS float(10,2)
BEGIN
                DECLARE resultado FLOAT(10,2);
                IF (final)
                THEN
                        SELECT IFNULL(c.peso_paciente, 0) INTO resultado
                        FROM pedidos_cab c
                        WHERE c.pid = uid
                        ORDER BY c.id DESC
                        LIMIT 1;
                ELSE
                        SELECT IFNULL(c.peso_paciente, 0) INTO resultado
                        FROM pedidos_cab c
                        WHERE c.pid = uid
                        ORDER BY c.id ASC
                        LIMIT 1;
                END IF;

                RETURN resultado;
        END$$

CREATE DEFINER=`root`@`localhost` FUNCTION `fn_split_str`(x VARCHAR(255), delim VARCHAR(12), pos INT) RETURNS varchar(255) CHARSET utf8
    DETERMINISTIC
BEGIN 
    RETURN REPLACE(SUBSTRING(SUBSTRING_INDEX(x, delim, pos),
       LENGTH(SUBSTRING_INDEX(x, delim, pos -1)) + 1),
       delim, '');
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulos`
--

CREATE TABLE `articulos` (
`id` int(11) NOT NULL,
  `titulo` varchar(200) DEFAULT NULL,
  `texto` longtext,
  `fecha` date DEFAULT NULL,
  `activo_desde` datetime DEFAULT NULL,
  `activo_hasta` datetime DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `uid` int(11) DEFAULT '0',
  `did` int(11) DEFAULT '0',
  `tipos_articulos_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulos_galerias`
--

CREATE TABLE `articulos_galerias` (
  `articulos_id` int(11) NOT NULL,
  `galerias_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `atributos`
--

CREATE TABLE `atributos` (
`id` int(11) NOT NULL,
  `nombre` varchar(45) DEFAULT NULL,
  `tipo` int(11) NOT NULL DEFAULT '1',
  `activo` char(1) NOT NULL DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=8 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calendarios`
--

CREATE TABLE `calendarios` (
`id` int(11) NOT NULL,
  `titulo` varchar(200) DEFAULT NULL,
  `texto` longtext,
  `fecha` date DEFAULT NULL,
  `activo_desde` datetime DEFAULT NULL,
  `activo_hasta` datetime DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `uid` int(11) DEFAULT '0'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=2 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `campos`
--

CREATE TABLE `campos` (
`id` int(11) NOT NULL,
  `nombre` varchar(45) DEFAULT NULL,
  `valor` varchar(80) DEFAULT NULL,
  `tipos_campos_id` int(11) NOT NULL,
  `servicios_id` int(11) NOT NULL,
  `meta` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritos`
--

CREATE TABLE `carritos` (
`id` int(11) NOT NULL,
  `fecha_alta` datetime DEFAULT NULL,
  `uid` varchar(255) DEFAULT NULL COMMENT '	',
  `total` decimal(12,5) DEFAULT '0.00000',
  `nombre` varchar(150) DEFAULT NULL,
  `apellido` varchar(150) DEFAULT NULL,
  `telefono` varchar(45) DEFAULT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `barrio` varchar(200) DEFAULT NULL,
  `ciudad` varchar(150) DEFAULT NULL,
  `email` varchar(200) DEFAULT NULL,
  `pais` varchar(200) DEFAULT NULL,
  `observacion` text,
  `delivery` char(1) DEFAULT 'N',
  `desc_estado` varchar(200) DEFAULT NULL,
  `ip` varchar(200) DEFAULT NULL,
  `fecha_proceso` datetime DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `estado` char(1) DEFAULT 'P',
  `fecha_confirma_pedido` datetime DEFAULT NULL,
  `fecha_confirmado` datetime DEFAULT NULL,
  `fecha_anulado` datetime DEFAULT NULL,
  `fecha_entregado` datetime DEFAULT NULL,
  `uid_procesado` int(11) DEFAULT NULL,
  `uid_anulado` int(11) DEFAULT NULL,
  `uid_confirmado` int(11) DEFAULT NULL,
  `uid_entregado` int(11) DEFAULT NULL,
  `usuarios_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
`id` int(10) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `img` varchar(200) DEFAULT NULL,
  `parent` int(10) DEFAULT '0',
  `activo` char(1) DEFAULT 'S',
  `defalt` float(10,2) DEFAULT '0.00'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=7 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_galerias`
--

CREATE TABLE `categorias_galerias` (
  `categorias_id` int(10) NOT NULL,
  `galerias_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ciudades`
--

CREATE TABLE `ciudades` (
`id` int(11) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `departamentos_id` int(11) NOT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=238 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras_cab`
--

CREATE TABLE `compras_cab` (
`id` int(11) NOT NULL,
  `fecha_hora` datetime DEFAULT NULL,
  `tipo_comprobante` varchar(10) DEFAULT NULL,
  `serie_comprobante` varchar(10) DEFAULT NULL,
  `nro_comprobante` varchar(50) DEFAULT NULL,
  `fecha_comprobante` date DEFAULT NULL,
  `total` float(10,2) DEFAULT '0.00',
  `activo` char(1) DEFAULT 'S',
  `proveedor_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compras_det`
--

CREATE TABLE `compras_det` (
`id` int(11) NOT NULL,
  `orden` int(11) DEFAULT NULL,
  `cantidad` float(10,4) DEFAULT '0.0000',
  `cantidad_medida` float(10,4) DEFAULT '0.0000',
  `cantidad_declarada` float(10,4) DEFAULT '0.0000',
  `precio` float(10,2) DEFAULT '0.00',
  `productos_id` int(11) NOT NULL,
  `compras_cab_id` int(11) NOT NULL,
  `subtotal` float(10,2) DEFAULT '0.00',
  `lote_id` int(11) DEFAULT NULL,
  `medidas_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departamentos`
--

CREATE TABLE `departamentos` (
`id` int(11) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=16 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `departamentos_galerias`
--

CREATE TABLE `departamentos_galerias` (
  `departamentos_id` int(11) NOT NULL,
  `galerias_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `depositos`
--

CREATE TABLE `depositos` (
`id` int(11) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `depositos_existencias`
--

CREATE TABLE `depositos_existencias` (
`id` int(11) NOT NULL,
  `cantidad` float(10,4) DEFAULT '0.0000',
  `cantidad_medida` float(10,4) DEFAULT '0.0000',
  `productos_id` int(11) DEFAULT NULL,
  `depositos_id` int(11) DEFAULT NULL,
  `movimientos_id` int(11) DEFAULT NULL,
  `estantes_det_id` int(11) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `depositos_movimientos_cab`
--

CREATE TABLE `depositos_movimientos_cab` (
`id` int(11) NOT NULL,
  `fecha_hora` datetime DEFAULT NULL,
  `proveedor_id` int(11) DEFAULT NULL,
  `clientes_id` int(11) DEFAULT NULL,
  `tipo_comprobante` varchar(10) DEFAULT NULL,
  `serie_comprobante` varchar(10) DEFAULT NULL,
  `nro_comprobante` varchar(50) DEFAULT NULL,
  `tipos_movimientos_id` int(11) NOT NULL,
  `depositos_id` int(11) NOT NULL,
  `pedidos_cab_id` int(11) DEFAULT NULL,
  `compras_cab_id` int(11) DEFAULT NULL,
  `ventas_cab_id` int(11) DEFAULT NULL,
  `remisiones_cab_id` int(11) DEFAULT NULL,
  `cancela_movimientos_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `depositos_movimientos_det`
--

CREATE TABLE `depositos_movimientos_det` (
`id` int(11) NOT NULL,
  `orden` int(11) DEFAULT NULL,
  `cantidad` float(10,2) DEFAULT '0.00',
  `cantidad_medida` float(10,2) DEFAULT '0.00',
  `cantidad_declarada` float(10,2) DEFAULT '0.00',
  `observaciones` text,
  `movimientos_id` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `lote_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dptos`
--

CREATE TABLE `dptos` (
`id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `logo` varchar(150) DEFAULT NULL,
  `header` varchar(150) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `dptos_secciones`
--

CREATE TABLE `dptos_secciones` (
`id` int(11) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `dptos_id` int(11) NOT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidades`
--

CREATE TABLE `especialidades` (
`id` int(11) NOT NULL,
  `descripcion` varchar(80) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=102 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados`
--

CREATE TABLE `estados` (
`id` int(11) NOT NULL,
  `nombre` varchar(45) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=5 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estantes`
--

CREATE TABLE `estantes` (
`id` int(11) NOT NULL,
  `depositos_id` int(11) NOT NULL,
  `nombre` varchar(45) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `filas` int(11) DEFAULT '0',
  `columnas` int(11) DEFAULT '0'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estantes_det`
--

CREATE TABLE `estantes_det` (
`id` int(11) NOT NULL,
  `items` int(11) DEFAULT NULL,
  `x` int(11) DEFAULT NULL,
  `y` int(11) DEFAULT NULL,
  `limite` int(11) DEFAULT NULL,
  `etiqueta` varchar(100) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `estantes_id` int(11) NOT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=51 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventos`
--

CREATE TABLE `eventos` (
`id` int(10) NOT NULL,
  `title` varchar(150) COLLATE utf8_spanish_ci DEFAULT NULL,
  `body` text COLLATE utf8_spanish_ci NOT NULL,
  `url` varchar(150) COLLATE utf8_spanish_ci DEFAULT NULL,
  `class` varchar(45) COLLATE utf8_spanish_ci NOT NULL DEFAULT 'info',
  `start` varchar(20) COLLATE utf8_spanish_ci NOT NULL,
  `end` varchar(20) COLLATE utf8_spanish_ci NOT NULL,
  `src` varchar(20) COLLATE utf8_spanish_ci NOT NULL,
  `activo` char(1) COLLATE utf8_spanish_ci DEFAULT 'S',
  `color` varchar(6) COLLATE utf8_spanish_ci NOT NULL,
  `calendarios_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish_ci AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventos_galerias`
--

CREATE TABLE `eventos_galerias` (
  `galerias_id` int(11) NOT NULL,
  `eventos_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `galerias`
--

CREATE TABLE `galerias` (
`id` int(11) NOT NULL,
  `titulo` varchar(150) DEFAULT NULL,
  `descripcion` text,
  `meta` text,
  `orden` int(11) DEFAULT '1',
  `activo_desde` datetime DEFAULT NULL,
  `activo_hasta` datetime DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `uid` int(11) DEFAULT '0',
  `did` int(11) DEFAULT '0',
  `tipos_galerias_id` int(11) NOT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=62 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `galerias_objetos`
--

CREATE TABLE `galerias_objetos` (
  `galerias_id` int(11) NOT NULL,
  `objetos_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos`
--

CREATE TABLE `grupos` (
`id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grupos_usuarios`
--

CREATE TABLE `grupos_usuarios` (
  `grupos_id` int(11) NOT NULL,
  `usuarios_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lineas`
--

CREATE TABLE `lineas` (
`id` int(11) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `marcas_id` int(11) NOT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lotes_pedidos`
--

CREATE TABLE `lotes_pedidos` (
`id` int(11) NOT NULL,
  `lote` varchar(100) DEFAULT NULL,
  `vencimiento` datetime DEFAULT NULL,
  `cantidad` float(10,2) DEFAULT NULL,
  `elaboracion` datetime DEFAULT NULL,
  `activo` char(1) NOT NULL DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `lotes_productos`
--

CREATE TABLE `lotes_productos` (
`id` int(11) NOT NULL,
  `lote` varchar(100) DEFAULT NULL,
  `vencimiento` datetime DEFAULT NULL,
  `cantidad` float(10,2) DEFAULT NULL,
  `elaboracion` datetime DEFAULT NULL,
  `activo` char(1) NOT NULL DEFAULT 'S',
  `productos_id` int(11) NOT NULL,
  `medidas_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marcas`
--

CREATE TABLE `marcas` (
`id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `logo` varchar(150) DEFAULT NULL,
  `header` varchar(150) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medidas`
--

CREATE TABLE `medidas` (
`id` int(11) NOT NULL,
  `descripcion` varchar(45) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `factor` float(12,6) DEFAULT '1.000000',
  `valor` float(10,2) DEFAULT '1.00'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=19 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medidas_productos`
--

CREATE TABLE `medidas_productos` (
  `medidas_id` int(11) NOT NULL,
  `productos_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes`
--

CREATE TABLE `mensajes` (
`id` int(11) NOT NULL,
  `asunto` varchar(255) NOT NULL,
  `text` text NOT NULL,
  `leido` char(1) DEFAULT 'N',
  `fecha_hora_envio` datetime DEFAULT NULL,
  `fecha_hora_lectura` datetime DEFAULT NULL,
  `uid_sender` int(11) NOT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes_galerias`
--

CREATE TABLE `mensajes_galerias` (
  `mensajes_id` int(11) NOT NULL,
  `galerias_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes_usuarios`
--

CREATE TABLE `mensajes_usuarios` (
  `mensajes_id` int(11) NOT NULL,
  `usuarios_id` int(11) NOT NULL,
  `tipo` varchar(20) DEFAULT NULL COMMENT '	',
  `leido` char(1) DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modulos`
--

CREATE TABLE `modulos` (
`id` int(11) NOT NULL,
  `nombre` varchar(20) DEFAULT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=16 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `monedas`
--

CREATE TABLE `monedas` (
`id` int(11) NOT NULL,
  `codigo` varchar(45) DEFAULT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `simbolo` varchar(5) DEFAULT NULL,
  `compra` decimal(10,2) DEFAULT '0.00' COMMENT '	',
  `venta` decimal(10,2) DEFAULT '0.00',
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `notificaciones`
--

CREATE TABLE `notificaciones` (
`id` int(11) NOT NULL,
  `titulo` varchar(150) DEFAULT NULL,
  `mensaje` text,
  `ts_alta` datetime DEFAULT NULL,
  `ts_notificado` datetime DEFAULT NULL,
  `notificado` char(1) DEFAULT 'N',
  `tipo` varchar(100) DEFAULT NULL,
  `uid` int(11) DEFAULT NULL,
  `url` varchar(200) DEFAULT NULL,
  `ip` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `objetos`
--

CREATE TABLE `objetos` (
`id` int(11) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `src` varchar(150) DEFAULT NULL,
  `meta` text,
  `titulo` varchar(150) DEFAULT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=40 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `opciones`
--

CREATE TABLE `opciones` (
`id` int(11) NOT NULL,
  `name` varchar(200) DEFAULT NULL,
  `value` text,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=24 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos_cab`
--

CREATE TABLE `pedidos_cab` (
`id` int(11) NOT NULL,
  `fecha_pedido` date DEFAULT NULL COMMENT '\n',
  `indicado_por` varchar(100) DEFAULT NULL,
  `recibido_por` varchar(100) DEFAULT NULL,
  `sala` varchar(100) DEFAULT NULL,
  `pid` int(11) NOT NULL COMMENT 'ID Paciente (usuarios_id)',
  `iid` int(11) NOT NULL COMMENT 'ID Institución (usuarios_id)',
  `goteo` float(10,2) DEFAULT '0.00',
  `goteo_real` float(10,8) DEFAULT '0.00000000',
  `lote` varchar(20) DEFAULT NULL,
  `volumen_total` decimal(10,2) DEFAULT '0.00',
  `volumen_total_real` float(10,5) DEFAULT '0.00000',
  `fecha_hora_elaboracion` datetime DEFAULT NULL,
  `uid` int(11) DEFAULT '0',
  `total` float(12,2) DEFAULT '0.00',
  `lotes_pedidos_id` int(11) DEFAULT '0',
  `activo` char(1) DEFAULT 'S',
  `vct` float(10,2) DEFAULT '0.00',
  `n` float(10,2) DEFAULT '0.00',
  `kcal_np_gr_n` float(10,2) DEFAULT '0.00',
  `kcal_np` float(10,2) DEFAULT '0.00',
  `fc` float(10,2) DEFAULT '0.00',
  `descuento` float(10,2) DEFAULT '0.00',
  `pago_doctor` float(10,2) DEFAULT '0.00',
  `iva_5` float(10,2) DEFAULT '0.00',
  `iva_10` float(10,2) DEFAULT '0.00',
  `ganancia` float(10,2) DEFAULT '0.00',
  `costo_fijo` float(10,2) DEFAULT '0.00',
  `subtotal` float(12,2) DEFAULT '0.00',
  `aplica_iva5` char(1) DEFAULT 'N',
  `aplica_iva10` char(1) DEFAULT 'N',
  `tipo_institucion` varchar(45) DEFAULT '',
  `peso_paciente` float(10,2) DEFAULT '0.00',
  `fundacion` char(1) DEFAULT 'N',
  `fecha_vencimiento` datetime DEFAULT NULL,
  `edad_paciente` int(3) DEFAULT '0',
  `codigo_fnd` varchar(30) DEFAULT NULL,
  `fecha_registro` datetime DEFAULT NULL,
  `diagnostico` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos_det`
--

CREATE TABLE `pedidos_det` (
`id` int(11) NOT NULL,
  `orden` int(5) DEFAULT NULL COMMENT '\n',
  `cantidad_medida` float(10,5) DEFAULT '0.00000',
  `cantidad` float(10,2) DEFAULT '0.00',
  `pid` int(11) NOT NULL,
  `pedido_nro` int(11) NOT NULL,
  `precio` float(10,2) DEFAULT '0.00',
  `precio_ml` float(10,2) DEFAULT '0.00',
  `subtotal` float(12,2) DEFAULT '0.00',
  `medidas_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
`id` int(11) NOT NULL,
  `codigo` varchar(50) DEFAULT NULL,
  `nombre` varchar(150) DEFAULT NULL,
  `descripcion` text,
  `destacado` char(1) DEFAULT 'N',
  `activo` char(1) DEFAULT 'S',
  `precio` float(10,2) DEFAULT NULL,
  `cantidad` decimal(10,5) DEFAULT NULL,
  `en_promo` char(1) DEFAULT 'N',
  `proveedor_id` int(11) DEFAULT '0',
  `costo_envio` float(10,2) DEFAULT NULL,
  `tiempo_envio` varchar(50) DEFAULT NULL,
  `zona_entrega` varchar(200) DEFAULT NULL,
  `premium` char(1) DEFAULT 'N',
  `color` varchar(150) DEFAULT NULL,
  `forma` varchar(150) DEFAULT NULL,
  `ancho` decimal(10,5) DEFAULT '0.00000',
  `largo` decimal(10,5) DEFAULT '0.00000',
  `alto` decimal(10,5) DEFAULT '0.00000',
  `cantidad_medida` decimal(10,5) DEFAULT '0.00000',
  `informacion_producto` longtext,
  `envios_devoluciones` longtext,
  `marcas_id` int(11) DEFAULT NULL,
  `lineas_id` int(11) DEFAULT NULL,
  `finaliza_oferta` date DEFAULT NULL,
  `descuento` decimal(10,5) DEFAULT '0.00000',
  `precargar` char(1) DEFAULT 'N',
  `monedas_id` int(11) NOT NULL,
  `unidades_medidas_id` int(11) NOT NULL,
  `tipo` int(11) NOT NULL,
  `orden` int(11) DEFAULT '0'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=46 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_carritos`
--

CREATE TABLE `productos_carritos` (
  `carritos_id` int(11) NOT NULL,
  `productos_id` int(11) NOT NULL,
  `cantidad` int(11) DEFAULT '1',
  `subtotal` decimal(12,5) DEFAULT '0.00000'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_categorias`
--

CREATE TABLE `productos_categorias` (
  `productos_id` int(11) NOT NULL,
  `categorias_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_galerias`
--

CREATE TABLE `productos_galerias` (
  `productos_id` int(11) NOT NULL,
  `galerias_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos_rating`
--

CREATE TABLE `productos_rating` (
  `productos_id` int(11) NOT NULL,
  `usuarios_id` int(11) NOT NULL,
  `img` varchar(200) DEFAULT NULL,
  `parent` int(10) DEFAULT NULL,
  `activo` char(1) DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro_newsletter`
--

CREATE TABLE `registro_newsletter` (
`id` bigint(20) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `fecha_reg` datetime DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro_solicitud`
--

CREATE TABLE `registro_solicitud` (
`id` int(11) NOT NULL,
  `nombre` varchar(150) DEFAULT NULL,
  `apellido` varchar(150) DEFAULT NULL,
  `vin` varchar(100) DEFAULT NULL,
  `patente` varchar(100) DEFAULT NULL,
  `kilometraje` bigint(15) DEFAULT NULL,
  `servicio` text,
  `comentarios` text,
  `telefono` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `fecha_reg` datetime DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `remisiones_cab`
--

CREATE TABLE `remisiones_cab` (
`id` int(11) NOT NULL,
  `fecha_hora` datetime DEFAULT NULL,
  `tipo_comprobante` varchar(10) DEFAULT NULL,
  `serie_comprobante` varchar(10) DEFAULT NULL,
  `nro_comprobante` varchar(50) DEFAULT NULL,
  `fecha_comprobante` date DEFAULT NULL,
  `origen_depositos_id` int(11) DEFAULT NULL,
  `destino_depositos_id` int(11) DEFAULT NULL,
  `direccion_entrega` text,
  `fecha_entrega` date DEFAULT NULL,
  `tipo_remision` varchar(20) DEFAULT NULL,
  `comprobante_asociado` varchar(80) DEFAULT NULL,
  `clientes_id` int(11) DEFAULT NULL,
  `motivo` text,
  `uid` int(11) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `remisiones_det`
--

CREATE TABLE `remisiones_det` (
`id` int(11) NOT NULL,
  `orden` int(11) DEFAULT NULL,
  `cantidad` float(10,4) DEFAULT '0.0000',
  `cantidad_medida` float(10,4) DEFAULT '0.0000',
  `productos_id` int(11) NOT NULL,
  `remisiones_cab_id` int(11) NOT NULL,
  `lote_id` int(11) DEFAULT NULL,
  `medidas_id` int(11) DEFAULT NULL,
  `eid_origen` int(11) DEFAULT '0',
  `eid_destino` int(11) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimientos`
--

CREATE TABLE `seguimientos` (
`id` int(11) NOT NULL,
  `sid` int(11) NOT NULL,
  `texto` text,
  `fecha_reg` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `uid` int(11) DEFAULT NULL,
  `id_estados_actual` int(11) DEFAULT NULL,
  `id_estados_nuevo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimientos_estados`
--

CREATE TABLE `seguimientos_estados` (
`id` int(11) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimientos_pedidos`
--

CREATE TABLE `seguimientos_pedidos` (
`id` int(11) NOT NULL,
  `texto` text,
  `fecha_reg` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `uid` int(11) DEFAULT NULL,
  `id_estados_actual` int(11) DEFAULT NULL,
  `id_estados_nuevo` int(11) DEFAULT NULL,
  `pid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios`
--

CREATE TABLE `servicios` (
`id` int(11) NOT NULL,
  `titulo` varchar(200) DEFAULT NULL,
  `texto` longtext,
  `fecha` date DEFAULT NULL,
  `activo_desde` datetime DEFAULT NULL,
  `activo_hasta` datetime DEFAULT NULL,
  `uid` int(11) DEFAULT '0',
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_calendarios`
--

CREATE TABLE `servicios_calendarios` (
  `calendarios_id` int(11) DEFAULT NULL,
  `servicios_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_datos`
--

CREATE TABLE `servicios_datos` (
`id` int(11) NOT NULL,
  `data` longtext CHARACTER SET utf8,
  `registro` datetime DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `id_estados` int(11) DEFAULT '3',
  `uid` int(11) NOT NULL,
  `sid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_eventos`
--

CREATE TABLE `servicios_eventos` (
  `servicios_id` int(11) NOT NULL,
  `eventos_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `servicios_galerias`
--

CREATE TABLE `servicios_galerias` (
  `servicios_id` int(11) NOT NULL,
  `galerias_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tags_articulos`
--

CREATE TABLE `tags_articulos` (
  `tipos_articulos_id` int(11) NOT NULL,
  `articulos_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tags_calendarios`
--

CREATE TABLE `tags_calendarios` (
  `tipos_articulos_id` int(11) NOT NULL,
  `calendarios_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tags_eventos`
--

CREATE TABLE `tags_eventos` (
  `tipos_articulos_id` int(11) NOT NULL,
  `eventos_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tags_galerias`
--

CREATE TABLE `tags_galerias` (
  `tipos_articulos_id` int(11) NOT NULL,
  `galerias_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tags_servicios`
--

CREATE TABLE `tags_servicios` (
  `servicios_id` int(11) NOT NULL,
  `tipos_articulos_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_articulos`
--

CREATE TABLE `tipos_articulos` (
`id` int(11) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `slug` varchar(150) DEFAULT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=11 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_campos`
--

CREATE TABLE `tipos_campos` (
`id` int(11) NOT NULL,
  `nombre` varchar(45) DEFAULT NULL,
  `codigo` text NOT NULL,
  `activo` varchar(1) NOT NULL DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_galerias`
--

CREATE TABLE `tipos_galerias` (
`id` int(11) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=13 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_movimientos`
--

CREATE TABLE `tipos_movimientos` (
`id` int(11) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `activo` char(1) NOT NULL DEFAULT 'S'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_usuarios`
--

CREATE TABLE `tipos_usuarios` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(100) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidades_medidas`
--

CREATE TABLE `unidades_medidas` (
`id` int(11) NOT NULL,
  `descripcion` varchar(45) DEFAULT NULL,
  `unidad` varchar(10) DEFAULT NULL,
  `activo` char(1) DEFAULT 'S',
  `valor` float(10,2) DEFAULT '0.00'
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=8 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
`id` int(11) NOT NULL,
  `login` varchar(45) DEFAULT NULL,
  `pass` varchar(150) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `prefijo` varchar(10) DEFAULT NULL,
  `nombre` varchar(200) DEFAULT NULL,
  `apellido` varchar(200) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `ci` int(10) DEFAULT NULL,
  `ruc` varchar(45) DEFAULT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `barrio` varchar(100) DEFAULT NULL,
  `ciudad` varchar(150) DEFAULT NULL,
  `referencia` varchar(150) DEFAULT NULL,
  `telefono` varchar(50) DEFAULT NULL,
  `telefono_1` varchar(40) DEFAULT NULL,
  `telefono_2` varchar(40) DEFAULT NULL,
  `movil` varchar(50) DEFAULT NULL,
  `empresa` varchar(150) DEFAULT NULL,
  `cargo` varchar(200) DEFAULT '---',
  `nombre_contacto` varchar(150) DEFAULT NULL,
  `area` varchar(150) DEFAULT NULL,
  `tipo_persona` tinyint(1) DEFAULT '1',
  `tipo` varchar(50) DEFAULT '1',
  `permisos` varchar(200) DEFAULT '0,0,0,0,0',
  `condiciones` char(1) DEFAULT 'N',
  `activo` char(1) DEFAULT 'N' COMMENT '(0) Administrador\n(1) Usuario CMS\n(2) Cliente',
  `last_login_ip` varchar(50) DEFAULT NULL,
  `last_login_ts` datetime DEFAULT NULL,
  `ciudades_id` int(11) DEFAULT NULL,
  `departamentos_id` int(11) DEFAULT NULL,
  `institucion_id` int(11) DEFAULT NULL,
  `admindpto` varchar(1) NOT NULL DEFAULT 'N',
  `tipos_usuarios_id` int(11) NOT NULL,
  `codigo_fnd` varchar(40) DEFAULT NULL,
  `registro_prof` varchar(60) DEFAULT NULL,
  `especialidad` varchar(50) DEFAULT NULL
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=10272 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_atributos`
--

CREATE TABLE `usuarios_atributos` (
  `valor` varchar(45) NOT NULL,
  `atributos_id` int(11) NOT NULL,
  `usuarios_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_aux`
--

CREATE TABLE `usuarios_aux` (
`id` int(11) NOT NULL,
  `login` varchar(20) DEFAULT NULL,
  `nombre_completo` varchar(200) DEFAULT NULL,
  `ingreso` date DEFAULT NULL,
  `cargo` varchar(200) DEFAULT NULL,
  `equipo` varchar(200) DEFAULT NULL,
  `fecha_nacimiento` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_aux_mails`
--

CREATE TABLE `usuarios_aux_mails` (
  `login` varchar(45) NOT NULL,
  `email` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_carritos`
--

CREATE TABLE `usuarios_carritos` (
  `usuarios_id` int(11) NOT NULL,
  `carritos_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_departamentos`
--

CREATE TABLE `usuarios_departamentos` (
  `usuarios_id` int(11) NOT NULL,
  `dptos_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_galerias`
--

CREATE TABLE `usuarios_galerias` (
  `usuarios_id` int(11) NOT NULL,
  `galerias_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios_modulos`
--

CREATE TABLE `usuarios_modulos` (
  `leer` char(1) DEFAULT 'S',
  `crear` char(1) DEFAULT 'N',
  `borrar` char(1) DEFAULT 'N',
  `modulos_id` int(11) NOT NULL,
  `usuarios_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_cab`
--

CREATE TABLE `ventas_cab` (
`id` int(11) NOT NULL,
  `fecha` datetime DEFAULT NULL COMMENT '	',
  `tipo_comprobante` varchar(10) DEFAULT NULL,
  `serie_comprobante` varchar(10) DEFAULT NULL,
  `nro_comprobante` int(11) DEFAULT NULL,
  `total` float(12,2) DEFAULT '0.00',
  `activo` char(1) DEFAULT 'S',
  `cid` int(11) DEFAULT '0',
  `uid` int(11) DEFAULT '0',
  `iva_5` float(12,2) DEFAULT '0.00',
  `iva_10` float(12,2) DEFAULT '0.00',
  `descuento` float(12,2) DEFAULT '0.00',
  `ganancia` float(12,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_det`
--

CREATE TABLE `ventas_det` (
`id` int(11) NOT NULL,
  `orden` int(11) DEFAULT '0',
  `cantidad` int(11) DEFAULT '0',
  `precio` float(12,2) DEFAULT '0.00',
  `iva_5` float(12,2) DEFAULT '0.00',
  `iva_10` float(12,2) DEFAULT '0.00',
  `subtotal` float(12,2) DEFAULT '0.00',
  `ventas_cab_id` int(11) NOT NULL,
  `productos_id` int(11) NOT NULL,
  `medidas_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `articulos`
--
ALTER TABLE `articulos`
 ADD PRIMARY KEY (`id`,`tipos_articulos_id`), ADD KEY `fk_articulos_tipos_articulos1_idx` (`tipos_articulos_id`);

--
-- Indices de la tabla `articulos_galerias`
--
ALTER TABLE `articulos_galerias`
 ADD PRIMARY KEY (`articulos_id`,`galerias_id`), ADD KEY `fk_articulos_has_galerias_galerias1_idx` (`galerias_id`), ADD KEY `fk_articulos_has_galerias_articulos1_idx` (`articulos_id`);

--
-- Indices de la tabla `atributos`
--
ALTER TABLE `atributos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `calendarios`
--
ALTER TABLE `calendarios`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `campos`
--
ALTER TABLE `campos`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_tbl_campo_tipo_campo_idx` (`tipos_campos_id`), ADD KEY `fk_tbl_campo_servicios_idx` (`servicios_id`);

--
-- Indices de la tabla `carritos`
--
ALTER TABLE `carritos`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_carritos_usuarios1_idx` (`usuarios_id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `categorias_galerias`
--
ALTER TABLE `categorias_galerias`
 ADD PRIMARY KEY (`categorias_id`,`galerias_id`), ADD KEY `fk_categorias_has_galerias_galerias1_idx` (`galerias_id`), ADD KEY `fk_categorias_has_galerias_categorias1_idx` (`categorias_id`);

--
-- Indices de la tabla `ciudades`
--
ALTER TABLE `ciudades`
 ADD PRIMARY KEY (`id`,`departamentos_id`), ADD KEY `fk_ciudades_departamentos_idx` (`departamentos_id`);

--
-- Indices de la tabla `compras_cab`
--
ALTER TABLE `compras_cab`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `compras_det`
--
ALTER TABLE `compras_det`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_compras_det_productos1_idx` (`productos_id`), ADD KEY `fk_compras_det_compras_cab1_idx` (`compras_cab_id`), ADD KEY `fk_compras_det_medidas1_idx` (`medidas_id`);

--
-- Indices de la tabla `departamentos`
--
ALTER TABLE `departamentos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `departamentos_galerias`
--
ALTER TABLE `departamentos_galerias`
 ADD PRIMARY KEY (`departamentos_id`,`galerias_id`), ADD KEY `fk_departamentos_has_galerias_galerias1_idx` (`galerias_id`), ADD KEY `fk_departamentos_has_galerias_departamentos1_idx` (`departamentos_id`);

--
-- Indices de la tabla `depositos`
--
ALTER TABLE `depositos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `depositos_existencias`
--
ALTER TABLE `depositos_existencias`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_depositos_existencias_productos1_idx` (`productos_id`), ADD KEY `fk_depositos_existencias_depositos1_idx` (`depositos_id`), ADD KEY `fk_depositos_existencias_estantes_det1_idx` (`estantes_det_id`);

--
-- Indices de la tabla `depositos_movimientos_cab`
--
ALTER TABLE `depositos_movimientos_cab`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_depositos_movimientos_cab_tipos_movimientos1_idx` (`tipos_movimientos_id`), ADD KEY `fk_depositos_movimientos_cab_depositos1_idx` (`depositos_id`), ADD KEY `fk_depositos_movimientos_cab_pedidos_cab1_idx` (`pedidos_cab_id`), ADD KEY `fk_depositos_movimientos_cab_compras_cab1_idx` (`compras_cab_id`), ADD KEY `fk_depositos_movimientos_cab_ventas_cab1_idx` (`ventas_cab_id`), ADD KEY `fk_depositos_movimientos_cab_remisiones_cab1_idx` (`remisiones_cab_id`);

--
-- Indices de la tabla `depositos_movimientos_det`
--
ALTER TABLE `depositos_movimientos_det`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_depositos_movimientos_det_depositos_movimientos_cab1_idx` (`movimientos_id`), ADD KEY `fk_depositos_movimientos_det_productos1_idx` (`pid`);

--
-- Indices de la tabla `dptos`
--
ALTER TABLE `dptos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `dptos_secciones`
--
ALTER TABLE `dptos_secciones`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_secciones_dptos_idx` (`dptos_id`);

--
-- Indices de la tabla `especialidades`
--
ALTER TABLE `especialidades`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `estados`
--
ALTER TABLE `estados`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `estantes`
--
ALTER TABLE `estantes`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_ubicaciones_depositos1_idx` (`depositos_id`);

--
-- Indices de la tabla `estantes_det`
--
ALTER TABLE `estantes_det`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_estantes_det_estantes1_idx` (`estantes_id`);

--
-- Indices de la tabla `eventos`
--
ALTER TABLE `eventos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `eventos_galerias`
--
ALTER TABLE `eventos_galerias`
 ADD PRIMARY KEY (`galerias_id`,`eventos_id`), ADD KEY `fk_galerias_has_eventos_eventos1_idx` (`eventos_id`), ADD KEY `fk_galerias_has_eventos_galerias1_idx` (`galerias_id`);

--
-- Indices de la tabla `galerias`
--
ALTER TABLE `galerias`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_tbl_galerias_tipos_galerias_idx` (`tipos_galerias_id`);

--
-- Indices de la tabla `galerias_objetos`
--
ALTER TABLE `galerias_objetos`
 ADD KEY `fk_galerias_has_objetos_objetos1_idx` (`objetos_id`), ADD KEY `fk_galerias_has_objetos_galerias1_idx` (`galerias_id`);

--
-- Indices de la tabla `grupos`
--
ALTER TABLE `grupos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `grupos_usuarios`
--
ALTER TABLE `grupos_usuarios`
 ADD PRIMARY KEY (`grupos_id`,`usuarios_id`), ADD KEY `fk_grupos_has_usuarios_usuarios1_idx` (`usuarios_id`), ADD KEY `fk_grupos_has_usuarios_grupos1_idx` (`grupos_id`);

--
-- Indices de la tabla `lineas`
--
ALTER TABLE `lineas`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_lineas_marcas1_idx` (`marcas_id`);

--
-- Indices de la tabla `lotes_pedidos`
--
ALTER TABLE `lotes_pedidos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `lotes_productos`
--
ALTER TABLE `lotes_productos`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_lotes_productos_productos1_idx` (`productos_id`), ADD KEY `fk_lotes_productos_medidas1_idx` (`medidas_id`);

--
-- Indices de la tabla `marcas`
--
ALTER TABLE `marcas`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `medidas`
--
ALTER TABLE `medidas`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `medidas_productos`
--
ALTER TABLE `medidas_productos`
 ADD PRIMARY KEY (`medidas_id`,`productos_id`), ADD KEY `fk_tamaños_has_productos_productos1_idx` (`productos_id`), ADD KEY `fk_tamaños_has_productos_tamaños1_idx` (`medidas_id`);

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `mensajes_galerias`
--
ALTER TABLE `mensajes_galerias`
 ADD PRIMARY KEY (`mensajes_id`,`galerias_id`), ADD KEY `fk_tbl_mensajes_galerias_galerias_idx` (`galerias_id`), ADD KEY `fk_tbl_mensajes_galerias_mensajes_idx` (`mensajes_id`);

--
-- Indices de la tabla `mensajes_usuarios`
--
ALTER TABLE `mensajes_usuarios`
 ADD PRIMARY KEY (`mensajes_id`,`usuarios_id`), ADD KEY `fk_mensajes_has_usuarios_usuarios1_idx` (`usuarios_id`), ADD KEY `fk_mensajes_has_usuarios_mensajes1_idx` (`mensajes_id`);

--
-- Indices de la tabla `modulos`
--
ALTER TABLE `modulos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `monedas`
--
ALTER TABLE `monedas`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `objetos`
--
ALTER TABLE `objetos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `opciones`
--
ALTER TABLE `opciones`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedidos_cab`
--
ALTER TABLE `pedidos_cab`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedidos_det`
--
ALTER TABLE `pedidos_det`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_pedidos_detalle_productos1_idx` (`pid`), ADD KEY `fk_pedidos_detalle_pedidos_cabecera1_idx` (`pedido_nro`), ADD KEY `fk_pedidos_det_medidas1_idx` (`medidas_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_productos_monedas1_idx` (`monedas_id`), ADD KEY `fk_productos_unidades_medidas1_idx` (`unidades_medidas_id`);

--
-- Indices de la tabla `productos_carritos`
--
ALTER TABLE `productos_carritos`
 ADD PRIMARY KEY (`carritos_id`,`productos_id`), ADD KEY `fk_productos_carritos_productos1_idx` (`productos_id`);

--
-- Indices de la tabla `productos_categorias`
--
ALTER TABLE `productos_categorias`
 ADD PRIMARY KEY (`productos_id`,`categorias_id`), ADD KEY `fk_productos_has_categorias_categorias1_idx` (`categorias_id`), ADD KEY `fk_productos_has_categorias_productos1_idx` (`productos_id`);

--
-- Indices de la tabla `productos_galerias`
--
ALTER TABLE `productos_galerias`
 ADD PRIMARY KEY (`productos_id`,`galerias_id`), ADD KEY `fk_productos_has_galerias_galerias1_idx` (`galerias_id`), ADD KEY `fk_productos_has_galerias_productos1_idx` (`productos_id`);

--
-- Indices de la tabla `productos_rating`
--
ALTER TABLE `productos_rating`
 ADD PRIMARY KEY (`productos_id`,`usuarios_id`), ADD KEY `fk_productos_has_usuarios_usuarios1_idx` (`usuarios_id`), ADD KEY `fk_productos_has_usuarios_productos1_idx` (`productos_id`);

--
-- Indices de la tabla `registro_newsletter`
--
ALTER TABLE `registro_newsletter`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `registro_solicitud`
--
ALTER TABLE `registro_solicitud`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `remisiones_cab`
--
ALTER TABLE `remisiones_cab`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `remisiones_det`
--
ALTER TABLE `remisiones_det`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_remisiones_det_remisiones_cab1_idx` (`remisiones_cab_id`), ADD KEY `fk_remisiones_det_medidas1_idx` (`medidas_id`), ADD KEY `fk_remisiones_det_productos1_idx` (`productos_id`);

--
-- Indices de la tabla `seguimientos`
--
ALTER TABLE `seguimientos`
 ADD PRIMARY KEY (`id`,`sid`), ADD KEY `fk_seguimientos_servicios1_idx` (`sid`);

--
-- Indices de la tabla `seguimientos_estados`
--
ALTER TABLE `seguimientos_estados`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `seguimientos_pedidos`
--
ALTER TABLE `seguimientos_pedidos`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_seguimientos_copy1_pedidos_cab1_idx` (`pid`);

--
-- Indices de la tabla `servicios`
--
ALTER TABLE `servicios`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `servicios_datos`
--
ALTER TABLE `servicios_datos`
 ADD PRIMARY KEY (`id`,`uid`,`sid`), ADD KEY `fk_tbl_estados_idx` (`id_estados`), ADD KEY `fk_servicios_datos_usuarios1_idx` (`uid`), ADD KEY `fk_servicios_datos_servicios1_idx` (`sid`);

--
-- Indices de la tabla `servicios_eventos`
--
ALTER TABLE `servicios_eventos`
 ADD PRIMARY KEY (`servicios_id`,`eventos_id`), ADD KEY `fk_tbl_servicios_eventos_eventos_idx` (`eventos_id`), ADD KEY `fk_tbl_servicios_eventos_servicios_idx` (`servicios_id`);

--
-- Indices de la tabla `servicios_galerias`
--
ALTER TABLE `servicios_galerias`
 ADD PRIMARY KEY (`servicios_id`,`galerias_id`), ADD KEY `fk_servicios_has_galerias_galerias1_idx` (`galerias_id`), ADD KEY `fk_servicios_has_galerias_servicios1_idx` (`servicios_id`);

--
-- Indices de la tabla `tags_articulos`
--
ALTER TABLE `tags_articulos`
 ADD PRIMARY KEY (`tipos_articulos_id`,`articulos_id`), ADD KEY `fk_tipos_articulos_has_articulos_articulos1_idx` (`articulos_id`), ADD KEY `fk_tipos_articulos_has_articulos_tipos_articulos1_idx` (`tipos_articulos_id`);

--
-- Indices de la tabla `tags_calendarios`
--
ALTER TABLE `tags_calendarios`
 ADD PRIMARY KEY (`tipos_articulos_id`,`calendarios_id`), ADD KEY `fk_tipos_articulos_has_calendarios_calendarios1_idx` (`calendarios_id`), ADD KEY `fk_tipos_articulos_has_calendarios_tipos_articulos1_idx` (`tipos_articulos_id`);

--
-- Indices de la tabla `tags_eventos`
--
ALTER TABLE `tags_eventos`
 ADD PRIMARY KEY (`tipos_articulos_id`,`eventos_id`), ADD KEY `fk_tipos_articulos_has_eventos_eventos1_idx` (`eventos_id`), ADD KEY `fk_tipos_articulos_has_eventos_tipos_articulos1_idx` (`tipos_articulos_id`);

--
-- Indices de la tabla `tags_galerias`
--
ALTER TABLE `tags_galerias`
 ADD PRIMARY KEY (`tipos_articulos_id`,`galerias_id`), ADD KEY `fk_tipos_articulos_has_galerias_galerias1_idx` (`galerias_id`), ADD KEY `fk_tipos_articulos_has_galerias_tipos_articulos1_idx` (`tipos_articulos_id`);

--
-- Indices de la tabla `tags_servicios`
--
ALTER TABLE `tags_servicios`
 ADD PRIMARY KEY (`servicios_id`,`tipos_articulos_id`), ADD KEY `fk_servicios_has_tipos_articulos_tipos_articulos1_idx` (`tipos_articulos_id`), ADD KEY `fk_servicios_has_tipos_articulos_servicios1_idx` (`servicios_id`);

--
-- Indices de la tabla `tipos_articulos`
--
ALTER TABLE `tipos_articulos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_campos`
--
ALTER TABLE `tipos_campos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_galerias`
--
ALTER TABLE `tipos_galerias`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_movimientos`
--
ALTER TABLE `tipos_movimientos`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipos_usuarios`
--
ALTER TABLE `tipos_usuarios`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `unidades_medidas`
--
ALTER TABLE `unidades_medidas`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_usuarios_tipos_usuarios1_idx` (`tipos_usuarios_id`);

--
-- Indices de la tabla `usuarios_atributos`
--
ALTER TABLE `usuarios_atributos`
 ADD PRIMARY KEY (`atributos_id`,`usuarios_id`), ADD KEY `fk_usuarios_atributos_usuarios1_idx` (`usuarios_id`);

--
-- Indices de la tabla `usuarios_aux`
--
ALTER TABLE `usuarios_aux`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios_carritos`
--
ALTER TABLE `usuarios_carritos`
 ADD PRIMARY KEY (`usuarios_id`,`carritos_id`), ADD KEY `fk_usuarios_has_carritos_carritos1_idx` (`carritos_id`), ADD KEY `fk_usuarios_has_carritos_usuarios1_idx` (`usuarios_id`);

--
-- Indices de la tabla `usuarios_departamentos`
--
ALTER TABLE `usuarios_departamentos`
 ADD PRIMARY KEY (`usuarios_id`,`dptos_id`), ADD KEY `fk_usuarios_has_dptos_dptos1_idx` (`dptos_id`), ADD KEY `fk_usuarios_has_dptos_usuarios1_idx` (`usuarios_id`);

--
-- Indices de la tabla `usuarios_galerias`
--
ALTER TABLE `usuarios_galerias`
 ADD PRIMARY KEY (`usuarios_id`,`galerias_id`), ADD KEY `fk_usuarios_has_galerias_galerias1_idx` (`galerias_id`), ADD KEY `fk_usuarios_has_galerias_usuarios1_idx` (`usuarios_id`);

--
-- Indices de la tabla `usuarios_modulos`
--
ALTER TABLE `usuarios_modulos`
 ADD PRIMARY KEY (`modulos_id`,`usuarios_id`), ADD KEY `fk_usuarios_modulos_usuarios1_idx` (`usuarios_id`);

--
-- Indices de la tabla `ventas_cab`
--
ALTER TABLE `ventas_cab`
 ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ventas_det`
--
ALTER TABLE `ventas_det`
 ADD PRIMARY KEY (`id`), ADD KEY `fk_ventas_det_ventas_cab1_idx` (`ventas_cab_id`), ADD KEY `fk_ventas_det_productos1_idx` (`productos_id`), ADD KEY `fk_ventas_det_medidas1_idx` (`medidas_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `articulos`
--
ALTER TABLE `articulos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `atributos`
--
ALTER TABLE `atributos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT de la tabla `calendarios`
--
ALTER TABLE `calendarios`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT de la tabla `campos`
--
ALTER TABLE `campos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `carritos`
--
ALTER TABLE `carritos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
MODIFY `id` int(10) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=7;
--
-- AUTO_INCREMENT de la tabla `ciudades`
--
ALTER TABLE `ciudades`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=238;
--
-- AUTO_INCREMENT de la tabla `compras_cab`
--
ALTER TABLE `compras_cab`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `compras_det`
--
ALTER TABLE `compras_det`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `departamentos`
--
ALTER TABLE `departamentos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=16;
--
-- AUTO_INCREMENT de la tabla `depositos`
--
ALTER TABLE `depositos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT de la tabla `depositos_existencias`
--
ALTER TABLE `depositos_existencias`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `depositos_movimientos_cab`
--
ALTER TABLE `depositos_movimientos_cab`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `depositos_movimientos_det`
--
ALTER TABLE `depositos_movimientos_det`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `dptos`
--
ALTER TABLE `dptos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT de la tabla `dptos_secciones`
--
ALTER TABLE `dptos_secciones`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `especialidades`
--
ALTER TABLE `especialidades`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=102;
--
-- AUTO_INCREMENT de la tabla `estados`
--
ALTER TABLE `estados`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=5;
--
-- AUTO_INCREMENT de la tabla `estantes`
--
ALTER TABLE `estantes`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT de la tabla `estantes_det`
--
ALTER TABLE `estantes_det`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=51;
--
-- AUTO_INCREMENT de la tabla `eventos`
--
ALTER TABLE `eventos`
MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `galerias`
--
ALTER TABLE `galerias`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=62;
--
-- AUTO_INCREMENT de la tabla `grupos`
--
ALTER TABLE `grupos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `lineas`
--
ALTER TABLE `lineas`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `lotes_pedidos`
--
ALTER TABLE `lotes_pedidos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `lotes_productos`
--
ALTER TABLE `lotes_productos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `marcas`
--
ALTER TABLE `marcas`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `medidas`
--
ALTER TABLE `medidas`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=19;
--
-- AUTO_INCREMENT de la tabla `mensajes`
--
ALTER TABLE `mensajes`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `modulos`
--
ALTER TABLE `modulos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=16;
--
-- AUTO_INCREMENT de la tabla `monedas`
--
ALTER TABLE `monedas`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT de la tabla `notificaciones`
--
ALTER TABLE `notificaciones`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `objetos`
--
ALTER TABLE `objetos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=40;
--
-- AUTO_INCREMENT de la tabla `opciones`
--
ALTER TABLE `opciones`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=24;
--
-- AUTO_INCREMENT de la tabla `pedidos_cab`
--
ALTER TABLE `pedidos_cab`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `pedidos_det`
--
ALTER TABLE `pedidos_det`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=46;
--
-- AUTO_INCREMENT de la tabla `registro_newsletter`
--
ALTER TABLE `registro_newsletter`
MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `registro_solicitud`
--
ALTER TABLE `registro_solicitud`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `remisiones_cab`
--
ALTER TABLE `remisiones_cab`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `remisiones_det`
--
ALTER TABLE `remisiones_det`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `seguimientos`
--
ALTER TABLE `seguimientos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `seguimientos_estados`
--
ALTER TABLE `seguimientos_estados`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `seguimientos_pedidos`
--
ALTER TABLE `seguimientos_pedidos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `servicios`
--
ALTER TABLE `servicios`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `servicios_datos`
--
ALTER TABLE `servicios_datos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `tipos_articulos`
--
ALTER TABLE `tipos_articulos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT de la tabla `tipos_campos`
--
ALTER TABLE `tipos_campos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT de la tabla `tipos_galerias`
--
ALTER TABLE `tipos_galerias`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=13;
--
-- AUTO_INCREMENT de la tabla `tipos_movimientos`
--
ALTER TABLE `tipos_movimientos`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=6;
--
-- AUTO_INCREMENT de la tabla `unidades_medidas`
--
ALTER TABLE `unidades_medidas`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=8;
--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,AUTO_INCREMENT=10272;
--
-- AUTO_INCREMENT de la tabla `usuarios_aux`
--
ALTER TABLE `usuarios_aux`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `ventas_cab`
--
ALTER TABLE `ventas_cab`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT de la tabla `ventas_det`
--
ALTER TABLE `ventas_det`
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `articulos_galerias`
--
ALTER TABLE `articulos_galerias`
ADD CONSTRAINT `fk_articulos_has_galerias_articulos1` FOREIGN KEY (`articulos_id`) REFERENCES `articulos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_articulos_has_galerias_galerias1` FOREIGN KEY (`galerias_id`) REFERENCES `galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `campos`
--
ALTER TABLE `campos`
ADD CONSTRAINT `fk_tbl_servicios` FOREIGN KEY (`servicios_id`) REFERENCES `servicios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_tipos_campos` FOREIGN KEY (`tipos_campos_id`) REFERENCES `tipos_campos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `categorias_galerias`
--
ALTER TABLE `categorias_galerias`
ADD CONSTRAINT `fk_categorias_has_galerias_categorias1` FOREIGN KEY (`categorias_id`) REFERENCES `categorias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_categorias_has_galerias_galerias1` FOREIGN KEY (`galerias_id`) REFERENCES `galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `compras_det`
--
ALTER TABLE `compras_det`
ADD CONSTRAINT `fk_compras_det_compras_cab1` FOREIGN KEY (`compras_cab_id`) REFERENCES `compras_cab` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_compras_det_medidas1` FOREIGN KEY (`medidas_id`) REFERENCES `medidas` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_compras_det_productos1` FOREIGN KEY (`productos_id`) REFERENCES `productos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `departamentos_galerias`
--
ALTER TABLE `departamentos_galerias`
ADD CONSTRAINT `fk_departamentos_has_galerias_departamentos1` FOREIGN KEY (`departamentos_id`) REFERENCES `departamentos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_departamentos_has_galerias_galerias1` FOREIGN KEY (`galerias_id`) REFERENCES `galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `depositos_movimientos_cab`
--
ALTER TABLE `depositos_movimientos_cab`
ADD CONSTRAINT `fk_depositos_movimientos_cab_compras_cab1` FOREIGN KEY (`compras_cab_id`) REFERENCES `compras_cab` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_depositos_movimientos_cab_depositos1` FOREIGN KEY (`depositos_id`) REFERENCES `depositos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_depositos_movimientos_cab_pedidos_cab1` FOREIGN KEY (`pedidos_cab_id`) REFERENCES `pedidos_cab` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_depositos_movimientos_cab_remisiones_cab1` FOREIGN KEY (`remisiones_cab_id`) REFERENCES `remisiones_cab` (`id`),
ADD CONSTRAINT `fk_depositos_movimientos_cab_tipos_movimientos1` FOREIGN KEY (`tipos_movimientos_id`) REFERENCES `tipos_movimientos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_depositos_movimientos_cab_ventas_cab1` FOREIGN KEY (`ventas_cab_id`) REFERENCES `ventas_cab` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `depositos_movimientos_det`
--
ALTER TABLE `depositos_movimientos_det`
ADD CONSTRAINT `fk_depositos_movimientos_det_depositos_movimientos_cab1` FOREIGN KEY (`movimientos_id`) REFERENCES `depositos_movimientos_cab` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_depositos_movimientos_det_productos1` FOREIGN KEY (`pid`) REFERENCES `productos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `dptos_secciones`
--
ALTER TABLE `dptos_secciones`
ADD CONSTRAINT `fk_tbl_dptos` FOREIGN KEY (`dptos_id`) REFERENCES `dptos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `estantes`
--
ALTER TABLE `estantes`
ADD CONSTRAINT `fk_ubicaciones_depositos1` FOREIGN KEY (`depositos_id`) REFERENCES `depositos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `estantes_det`
--
ALTER TABLE `estantes_det`
ADD CONSTRAINT `fk_estantes_det_estantes1` FOREIGN KEY (`estantes_id`) REFERENCES `estantes` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `eventos_galerias`
--
ALTER TABLE `eventos_galerias`
ADD CONSTRAINT `fk_tbl_galerias_eventos_eventos` FOREIGN KEY (`eventos_id`) REFERENCES `eventos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_galerias_eventos_galerias` FOREIGN KEY (`galerias_id`) REFERENCES `galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `galerias`
--
ALTER TABLE `galerias`
ADD CONSTRAINT `fk_tbl_galerias_tipos_galerias` FOREIGN KEY (`tipos_galerias_id`) REFERENCES `tipos_galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `galerias_objetos`
--
ALTER TABLE `galerias_objetos`
ADD CONSTRAINT `fk_tbl_galerias_objetos` FOREIGN KEY (`galerias_id`) REFERENCES `galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_objetos_galerias` FOREIGN KEY (`objetos_id`) REFERENCES `objetos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `grupos_usuarios`
--
ALTER TABLE `grupos_usuarios`
ADD CONSTRAINT `fk_tbl_grupos_usuarios_grupos` FOREIGN KEY (`grupos_id`) REFERENCES `grupos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_grupos_usuarios_usuarios` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `lotes_productos`
--
ALTER TABLE `lotes_productos`
ADD CONSTRAINT `fk_lotes_productos_medidas1` FOREIGN KEY (`medidas_id`) REFERENCES `medidas` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_lotes_productos_productos1` FOREIGN KEY (`productos_id`) REFERENCES `productos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `medidas_productos`
--
ALTER TABLE `medidas_productos`
ADD CONSTRAINT `fk_tamaños_has_productos_productos1` FOREIGN KEY (`productos_id`) REFERENCES `productos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tamaños_has_productos_tamaños1` FOREIGN KEY (`medidas_id`) REFERENCES `medidas` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `mensajes_galerias`
--
ALTER TABLE `mensajes_galerias`
ADD CONSTRAINT `fk_tbl_mensajes_galerias_galerias` FOREIGN KEY (`galerias_id`) REFERENCES `galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_mensajes_galerias_mensajes` FOREIGN KEY (`mensajes_id`) REFERENCES `mensajes` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `mensajes_usuarios`
--
ALTER TABLE `mensajes_usuarios`
ADD CONSTRAINT `fk_tbl_mensajes_usuarios_mensajes` FOREIGN KEY (`mensajes_id`) REFERENCES `mensajes` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_mensajes_usuarios_usuarios` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `pedidos_det`
--
ALTER TABLE `pedidos_det`
ADD CONSTRAINT `fk_pedidos_detalle_pedidos_cabecera1` FOREIGN KEY (`pedido_nro`) REFERENCES `pedidos_cab` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_pedidos_detalle_productos1` FOREIGN KEY (`pid`) REFERENCES `productos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_pedidos_det_medidas1` FOREIGN KEY (`medidas_id`) REFERENCES `medidas` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION;

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
ADD CONSTRAINT `fk_productos_unidades_medidas1` FOREIGN KEY (`unidades_medidas_id`) REFERENCES `unidades_medidas` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `productos_carritos`
--
ALTER TABLE `productos_carritos`
ADD CONSTRAINT `fk_tbl_productos_carritos_carritos` FOREIGN KEY (`carritos_id`) REFERENCES `carritos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_productos_carritos_productos` FOREIGN KEY (`productos_id`) REFERENCES `productos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `productos_categorias`
--
ALTER TABLE `productos_categorias`
ADD CONSTRAINT `fk_productos_has_categorias_categorias1` FOREIGN KEY (`categorias_id`) REFERENCES `categorias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_productos_has_categorias_productos1` FOREIGN KEY (`productos_id`) REFERENCES `productos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `productos_galerias`
--
ALTER TABLE `productos_galerias`
ADD CONSTRAINT `fk_tbl_productos_galerias_galerias` FOREIGN KEY (`galerias_id`) REFERENCES `galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_productos_galerias_productos` FOREIGN KEY (`productos_id`) REFERENCES `productos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `productos_rating`
--
ALTER TABLE `productos_rating`
ADD CONSTRAINT `fk_tbl_productos_usuarios_productos` FOREIGN KEY (`productos_id`) REFERENCES `productos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_productos_usuarios_usuarios` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `remisiones_det`
--
ALTER TABLE `remisiones_det`
ADD CONSTRAINT `fk_remisiones_det_medidas1` FOREIGN KEY (`medidas_id`) REFERENCES `medidas` (`id`) ON DELETE SET NULL,
ADD CONSTRAINT `fk_remisiones_det_productos1` FOREIGN KEY (`productos_id`) REFERENCES `productos` (`id`),
ADD CONSTRAINT `fk_remisiones_det_remisiones_cab1` FOREIGN KEY (`remisiones_cab_id`) REFERENCES `remisiones_cab` (`id`);

--
-- Filtros para la tabla `seguimientos`
--
ALTER TABLE `seguimientos`
ADD CONSTRAINT `fk_seguimientos_servicios1` FOREIGN KEY (`sid`) REFERENCES `servicios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `seguimientos_pedidos`
--
ALTER TABLE `seguimientos_pedidos`
ADD CONSTRAINT `fk_seguimientos_copy1_pedidos_cab1` FOREIGN KEY (`pid`) REFERENCES `pedidos_cab` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `servicios_datos`
--
ALTER TABLE `servicios_datos`
ADD CONSTRAINT `fk_servicios_datos_servicios1` FOREIGN KEY (`sid`) REFERENCES `servicios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_servicios_datos_usuarios1` FOREIGN KEY (`uid`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_estados` FOREIGN KEY (`id_estados`) REFERENCES `estados` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `servicios_eventos`
--
ALTER TABLE `servicios_eventos`
ADD CONSTRAINT `fk_tbl_servicios_eventos_eventos` FOREIGN KEY (`eventos_id`) REFERENCES `eventos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_servicios_eventos_servicios` FOREIGN KEY (`servicios_id`) REFERENCES `servicios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `servicios_galerias`
--
ALTER TABLE `servicios_galerias`
ADD CONSTRAINT `fk_tbl_servicios_galerias_galerias` FOREIGN KEY (`galerias_id`) REFERENCES `galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_servicios_galerias_servicios` FOREIGN KEY (`servicios_id`) REFERENCES `servicios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `tags_articulos`
--
ALTER TABLE `tags_articulos`
ADD CONSTRAINT `fk_tipos_articulos_has_articulos_articulos1` FOREIGN KEY (`articulos_id`) REFERENCES `articulos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tipos_articulos_has_articulos_tipos_articulos1` FOREIGN KEY (`tipos_articulos_id`) REFERENCES `tipos_articulos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `tags_calendarios`
--
ALTER TABLE `tags_calendarios`
ADD CONSTRAINT `fk_tipos_articulos_has_calendarios_calendarios1` FOREIGN KEY (`calendarios_id`) REFERENCES `calendarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tipos_articulos_has_calendarios_tipos_articulos1` FOREIGN KEY (`tipos_articulos_id`) REFERENCES `tipos_articulos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `tags_eventos`
--
ALTER TABLE `tags_eventos`
ADD CONSTRAINT `fk_tipos_articulos_has_eventos_eventos1` FOREIGN KEY (`eventos_id`) REFERENCES `eventos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tipos_articulos_has_eventos_tipos_articulos1` FOREIGN KEY (`tipos_articulos_id`) REFERENCES `tipos_articulos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `tags_galerias`
--
ALTER TABLE `tags_galerias`
ADD CONSTRAINT `fk_tipos_articulos_has_galerias_galerias1` FOREIGN KEY (`galerias_id`) REFERENCES `galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tipos_articulos_has_galerias_tipos_articulos1` FOREIGN KEY (`tipos_articulos_id`) REFERENCES `tipos_articulos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `tags_servicios`
--
ALTER TABLE `tags_servicios`
ADD CONSTRAINT `fk_tbl_servicios_tipos_articulos_servicios` FOREIGN KEY (`servicios_id`) REFERENCES `servicios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_servicios_tipos_articulos_tipos_articulos` FOREIGN KEY (`tipos_articulos_id`) REFERENCES `tipos_articulos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
ADD CONSTRAINT `fk_usuarios_tipos_usuarios1` FOREIGN KEY (`tipos_usuarios_id`) REFERENCES `tipos_usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuarios_atributos`
--
ALTER TABLE `usuarios_atributos`
ADD CONSTRAINT `fk_tbl_usuarios_atributos_atributos` FOREIGN KEY (`atributos_id`) REFERENCES `atributos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_usuarios_atributos_usuarios` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuarios_carritos`
--
ALTER TABLE `usuarios_carritos`
ADD CONSTRAINT `fk_tbl_usuarios_carritos_carritos` FOREIGN KEY (`carritos_id`) REFERENCES `carritos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_usuarios_carritos_usuarios` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuarios_departamentos`
--
ALTER TABLE `usuarios_departamentos`
ADD CONSTRAINT `fk_tbl_usuarios_dptos_dptos` FOREIGN KEY (`dptos_id`) REFERENCES `dptos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_usuarios_dptos_usuarios` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuarios_galerias`
--
ALTER TABLE `usuarios_galerias`
ADD CONSTRAINT `fk_tbl_usuarios_galerias_galerias` FOREIGN KEY (`galerias_id`) REFERENCES `galerias` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_usuarios_galerias_usuarios` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuarios_modulos`
--
ALTER TABLE `usuarios_modulos`
ADD CONSTRAINT `fk_tbl_usuarios_modulos_modulos` FOREIGN KEY (`modulos_id`) REFERENCES `modulos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_tbl_usuarios_modulos_usuarios` FOREIGN KEY (`usuarios_id`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `ventas_det`
--
ALTER TABLE `ventas_det`
ADD CONSTRAINT `fk_ventas_det_medidas1` FOREIGN KEY (`medidas_id`) REFERENCES `medidas` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_ventas_det_productos1` FOREIGN KEY (`productos_id`) REFERENCES `productos` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
ADD CONSTRAINT `fk_ventas_det_ventas_cab1` FOREIGN KEY (`ventas_cab_id`) REFERENCES `ventas_cab` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

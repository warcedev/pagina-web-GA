-- phpMyAdmin SQL Dump
-- version 4.2.5
-- http://www.phpmyadmin.net
--
-- Servidor: localhost:8889
-- Tiempo de generación: 25-08-2019 a las 15:42:25
-- Versión del servidor: 5.5.38
-- Versión de PHP: 5.5.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- --------------------------------------------------------

--
-- Volcado de datos para la tabla `ciudades`
--

INSERT INTO `ciudades` (`id`, `descripcion`, `activo`, `departamentos_id`) VALUES
(1, 'Colonia Acaray', 'S', 1),
(2, 'Dr. Juan León Mallorquín', 'S', 1),
(3, 'Domingo Martínez de Irala', 'S', 1),
(4, 'Hernandarias', 'S', 1),
(5, 'Iruña', 'S', 1),
(6, 'Itakyry', 'S', 1),
(7, 'Juan Emilio O''leary', 'S', 1),
(8, 'Los Cedrales', 'S', 1),
(9, 'Mbaracayú', 'S', 1),
(10, 'Minga Guazú', 'S', 1),
(11, 'Minga Porá', 'S', 1),
(12, 'Naranjal', 'S', 1),
(13, 'Presidente Franco', 'S', 1),
(14, 'San Alberto', 'S', 1),
(15, 'San Cristóbal', 'S', 1),
(16, 'Santa Fe del Paraná', 'S', 1),
(17, 'Santa Rita', 'S', 1),
(18, 'Santa Roja del Monday', 'S', 1),
(19, 'Tavapy', 'S', 1),
(20, 'Yguazú', 'S', 1),
(21, 'Ñacunday', 'S', 1),
(22, 'Caaguazú', 'S', 2),
(23, 'Carayaó', 'S', 2),
(24, 'Cecilio Báez', 'S', 2),
(25, 'Coronel Oviedo', 'S', 2),
(26, 'Dr. Juan Eulogio Estigarribia', 'S', 2),
(27, 'Dr. Juan Manuel Frutos', 'S', 2),
(28, 'José Domingo Ocampos', 'S', 2),
(29, 'La Pastora', 'S', 2),
(30, 'Mcal. Francisco Solano López', 'S', 2),
(31, 'Nueva Londres', 'S', 2),
(32, 'R.I. Tres Corrales', 'S', 2),
(33, 'Raúl Arsenio Oviedo', 'S', 2),
(34, 'Repatriación', 'S', 2),
(35, 'San Joaquín', 'S', 2),
(36, 'San José de los Arroyos', 'S', 2),
(37, 'Santa Rosa del Mbutuy', 'S', 2),
(38, 'Simón Bolívar', 'S', 2),
(39, 'Tembiaporá', 'S', 2),
(40, 'Tres de Febrero', 'S', 2),
(41, 'Vaquería', 'S', 2),
(42, 'Yhú', 'S', 2),
(43, 'Yuty', 'S', 2),
(44, 'Abaí', 'S', 3),
(45, 'Buena Vista', 'S', 3),
(46, 'Caazapá', 'S', 3),
(47, 'Dr. Moisés S. Bertoni', 'S', 3),
(48, 'Gral. Higinio Morínigo', 'S', 3),
(49, 'Maciel', 'S', 3),
(50, 'San Juan Nepomuceno', 'S', 3),
(51, 'Tavaí', 'S', 3),
(52, 'Yegros', 'S', 3),
(53, 'Curuguaty', 'S', 4),
(54, 'Corpus Christi', 'S', 4),
(55, 'Gral. Francisco Caballero Álvarez', 'S', 4),
(56, 'Itanará', 'S', 4),
(57, 'Katueté', 'S', 4),
(58, 'La Paloma', 'S', 4),
(59, 'Nueva Esperanza', 'S', 4),
(60, 'Salto del Guairá', 'S', 4),
(61, 'Villa Ygatimí', 'S', 4),
(62, 'Yasy Cañy', 'S', 4),
(63, 'Ybyrarovaná', 'S', 4),
(64, 'Ypejhú', 'S', 4),
(65, 'Aregua', 'S', 5),
(66, 'Capiatá', 'S', 5),
(67, 'Fernando de la Mora', 'S', 5),
(68, 'Guarambaré', 'S', 5),
(69, 'Itaguá', 'S', 5),
(70, 'Itá', 'S', 5),
(71, 'Julián Augusto Saldívar', 'S', 5),
(72, 'Lambaré', 'S', 5),
(73, 'Limpio', 'S', 5),
(74, 'Luque', 'S', 5),
(75, 'Mariano Roque Alonso', 'S', 5),
(76, 'Nueva Italia', 'S', 5),
(77, 'Ñemby', 'S', 5),
(78, 'Piquete Cué', 'S', 5),
(79, 'San Antonio', 'S', 5),
(80, 'San Lorenzo', 'S', 5),
(81, 'Villa Elisa', 'S', 5),
(82, 'Villeta', 'S', 5),
(83, 'Ypacaraí', 'S', 5),
(84, 'Ypané', 'S', 5),
(85, 'Belén', 'S', 6),
(86, 'Concepción', 'S', 6),
(87, 'Horqueta', 'S', 6),
(88, 'Loreto', 'S', 6),
(89, 'San Carlos del Apa', 'S', 6),
(90, 'San Lázaro', 'S', 6),
(91, 'Tevego', 'S', 6),
(92, 'Altos', 'S', 7),
(93, 'Arroyos y Esteros', 'S', 7),
(94, 'Atyrá', 'S', 7),
(95, 'Caacupé', 'S', 7),
(96, 'Caraguatay', 'S', 7),
(97, 'Emboscada', 'S', 7),
(98, 'Eusebio Ayala', 'S', 7),
(99, 'Isla Pucú', 'S', 7),
(100, 'Itacurubí de la Coordillera', 'S', 7),
(101, 'Juan de Mena', 'S', 7),
(102, 'Loma Grande', 'S', 7),
(103, 'Mbocayaty del Yhaguy', 'S', 7),
(104, 'Nueva Colombia', 'S', 7),
(105, 'Piribebuy', 'S', 7),
(106, 'Primero de Marzo', 'S', 7),
(107, 'Puerto Curupayty', 'S', 7),
(108, 'San Bernardino', 'S', 7),
(109, 'San José Obrero', 'S', 7),
(110, 'Santa Elena', 'S', 7),
(111, 'Tobatí', 'S', 7),
(112, 'Valenzuela', 'S', 7),
(113, 'Borja', 'S', 8),
(114, 'Capitán Mauricio José Troche', 'S', 8),
(115, 'Colonio Indepencia', 'S', 8),
(116, 'Coronel Martínez', 'S', 8),
(117, 'Dr. Botrell', 'S', 8),
(118, 'Félix Pérez Cardozo', 'S', 8),
(119, 'Gra. Eugenio A. Garay', 'S', 8),
(120, 'Itapé', 'S', 8),
(121, 'Iturbe', 'S', 8),
(122, 'José A. Fassardi', 'S', 8),
(123, 'Mbocayaty del Guairá', 'S', 8),
(124, 'Natalicio Talavera', 'S', 8),
(125, 'Ñumi', 'S', 8),
(126, 'Paso Yobái', 'S', 8),
(127, 'San Salvador', 'S', 8),
(128, 'Tebicuary', 'S', 8),
(129, 'Villarrica', 'S', 8),
(130, 'Yataity del Guairá', 'S', 8),
(131, 'Alto Verá', 'S', 9),
(132, 'Bella Vista', 'S', 9),
(133, 'Cambyretá', 'S', 9),
(134, 'Capitán Meza', 'S', 9),
(135, 'Capitán Miranda', 'S', 9),
(136, 'Carlos Antonio López', 'S', 9),
(137, 'Carmen del Paraná', 'S', 9),
(138, 'Cnel. José Félix Bogado', 'S', 9),
(139, 'Edelira', 'S', 9),
(140, 'Encarnación', 'S', 9),
(141, 'Fram', 'S', 9),
(142, 'Gral. Artigas', 'S', 9),
(143, 'Gral. Delgado', 'S', 9),
(144, 'Hohenau', 'S', 9),
(145, 'Itapúa Poty', 'S', 9),
(146, 'Jesús', 'S', 9),
(147, 'José Leandro Oviedo', 'S', 9),
(148, 'La Paz', 'S', 9),
(149, 'Mayor Julio Dionisio Otaño', 'S', 9),
(150, 'Natalio', 'S', 9),
(151, 'Nueva Alborada', 'S', 9),
(152, 'Obligado', 'S', 9),
(153, 'Pirapó', 'S', 9),
(154, 'San Cosme y Damián', 'S', 9),
(155, 'San Juan del Paraná', 'S', 9),
(156, 'San Pedro del Paraná', 'S', 9),
(157, 'San Rafael del Paraná', 'S', 9),
(158, 'Tomás Romero Pereira', 'S', 9),
(159, 'Trinidad', 'S', 9),
(160, 'Yatytay', 'S', 9),
(161, 'Ayolas', 'S', 10),
(162, 'San Fernando', 'S', 10),
(163, 'San Ignacio', 'S', 10),
(164, 'San Juan Bautista', 'S', 10),
(165, 'San Miguel', 'S', 10),
(166, 'San Patricio', 'S', 10),
(167, 'Santa María', 'S', 10),
(168, 'Santa Rosa', 'S', 10),
(169, 'Santiago', 'S', 10),
(170, 'Villa Florida', 'S', 10),
(171, 'Yabebyry', 'S', 10),
(172, 'Acahay', 'S', 11),
(173, 'Caapucú', 'S', 11),
(174, 'Carapeguá', 'S', 11),
(175, 'Escobar', 'S', 11),
(176, 'Gral. Bernardino Caballero', 'S', 11),
(177, 'Mbuyapey', 'S', 11),
(178, 'Paraguarí', 'S', 11),
(179, 'Pirayú', 'S', 11),
(180, 'Quiindy', 'S', 11),
(181, 'Quyquyhó', 'S', 11),
(182, 'San Roque González de Santa Cruz', 'S', 11),
(183, 'Sapucai', 'S', 11),
(184, 'Tebicuary-mí', 'S', 11),
(185, 'Valle Apuá', 'S', 11),
(186, 'Yaguarón', 'S', 11),
(187, 'Ybycuí', 'S', 11),
(188, 'Ybytymi', 'S', 11),
(189, 'Benjamín Aceval', 'S', 12),
(190, 'José Falcón', 'S', 12),
(191, 'Nanawa', 'S', 12),
(192, 'Pozo Colorado', 'S', 12),
(193, 'Puerto Pinasco', 'S', 12),
(194, 'Teniente Esteban Martínez', 'S', 12),
(195, 'Teniente 1ro. Manuel Irala Fernández', 'S', 12),
(196, 'Villa Hayes', 'S', 12),
(197, '25 de Diciembre', 'S', 13),
(198, 'Antequera', 'S', 13),
(199, 'Capi''ibary', 'S', 13),
(200, 'Choré', 'S', 13),
(201, 'Gral. Elizardo Aquino', 'S', 13),
(202, 'Gral. Isidoro Resquín', 'S', 13),
(203, 'Guayaibí', 'S', 13),
(204, 'Itacurubí del Rosario', 'S', 13),
(205, 'Liberación', 'S', 13),
(206, 'Lima', 'S', 13),
(207, 'Nueva Germania', 'S', 13),
(208, 'Rosario', 'S', 13),
(209, 'San Estanislao', 'S', 13),
(210, 'San Pablo', 'S', 13),
(211, 'San Pedro del Ycuamandiyú', 'S', 13),
(212, 'Santa Rosa del Aguaray', 'S', 13),
(213, 'Tacuatí', 'S', 13),
(214, 'Unión', 'S', 13),
(215, 'Villa del Rosario', 'S', 13),
(216, 'Yataity del Norte', 'S', 13),
(217, 'Alberdi', 'S', 14),
(218, 'Cerrito', 'S', 14),
(219, 'Desmochados', 'S', 14),
(220, 'Gral. José Eduvigis Díaz', 'S', 14),
(221, 'Guazú Cuá', 'S', 14),
(222, 'Humaitá', 'S', 14),
(223, 'Isla Umbú', 'S', 14),
(224, 'Laureles', 'S', 14),
(225, 'Mayor José Martínez', 'S', 14),
(226, 'Paso de Patria', 'S', 14),
(227, 'Pilar', 'S', 14),
(228, 'San Juan Bautista del Ñeembucú', 'S', 14),
(229, 'Tacuaras', 'S', 14),
(230, 'Villa Oliva', 'S', 14),
(231, 'Yby Yaú', 'S', 6),
(232, 'Asunción', 'S', 5),
(233, 'Bella Vista', 'S', 15),
(234, 'Capitán Bado', 'S', 15),
(235, 'Pedro Juan Caballero', 'S', 15),
(236, 'Zanja Pytá', 'S', 15),
(237, 'Ciudad del Este', 'S', 1);

-- --------------------------------------------------------

--
-- Volcado de datos para la tabla `estados`
--

INSERT INTO `estados` (`id`, `nombre`, `activo`) VALUES
(1, 'CANCELADO', 'S'),
(2, 'CONFIRMADO', 'S'),
(3, 'PENDIENTE', 'S'),
(4, 'MODIFICADO', 'S');

-- --------------------------------------------------------

--
-- Volcado de datos para la tabla `modulos`
--

INSERT INTO `modulos` (`id`, `nombre`, `descripcion`, `activo`) VALUES
(5, 'usuarios', 'Usuarios', 'S'),
(6, 'articulos', 'Artículos', 'S'),
(7, 'galerias', 'Galerías', 'S'),
(8, 'catalogo', 'Catálogo', 'S'),
(9, 'reportes', 'Reportes', 'S'),
(10, 'eventos', 'Eventos', 'S'),
(11, 'opciones', 'Opciones', 'S'),
(12, 'mensajes', 'Mensajes', 'S'),
(13, 'servicios', 'Servicios', 'S'),
(14, 'calendarios', 'Calendarios', 'S'),
(15, 'stock', 'Existencia', 'S');

-- --------------------------------------------------------

--
-- Volcado de datos para la tabla `tipos_articulos`
--

INSERT INTO `tipos_articulos` (`id`, `descripcion`, `activo`, `slug`) VALUES
(1, 'Institucional', 'S', 'institucional'),
(2, 'Novedad', 'S', 'novedad'),
(3, 'Eventos', 'S', 'eventos'),
(4, 'Quiénes Somos', 'S', 'quienes-somos'),
(5, 'Avisos', 'S', 'avisos'),
(6, 'Capacitación', 'S', 'capacitacion'),
(7, 'Revista', 'S', 'revista'),
(8, 'Programas Y Beneficios', 'S', 'programas-y-beneficios'),
(9, 'Solicitudes De Servicio', 'S', 'solicitudes'),
(10, 'Encuesta', 'S', 'encuesta');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipos_campos`
--

--
-- Volcado de datos para la tabla `tipos_campos`
--

INSERT INTO `tipos_campos` (`id`, `nombre`, `codigo`, `activo`) VALUES
(1, 'texto', '<!-- text -->\r\n<div class="form-group" data-field-type="%s" data-name="" data-index="" >\r\n  <button type="button" class="btn btn-xs btn-warning m-b-5 show-atributos">\r\n    <i class="fa fa-edit"></i>\r\n  </button>\r\n  <label>Texto </label>\r\n  <input type="text" class="form-control service-field" name="_fieldName_" />\r\n</div>', 'S'),
(2, 'fecha', '<!-- date -->\r\n<div class="form-group" data-field-type="%s" data-name="" data-index="" >\r\n  <button type="button" class="btn btn-xs btn-warning m-b-5 show-atributos">\r\n  	<i class="fa fa-edit"></i>\r\n  </button>\r\n  <label>Fecha</label>\r\n  	<div class="input-group">\r\n		<input type="text" class="form-control service-field datepicker" name="_fieldName_" id="inputDate" />\r\n    	<span class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>\r\n	</div>\r\n</div>', 'S'),
(3, 'seleccion', '<!-- select -->\r\n<div class="form-group" data-field-type="%s" data-name="" data-index="" >\r\n  <button type="button" class="btn btn-xs btn-warning m-b-5 show-atributos">\r\n    <i class="fa fa-edit"></i>\r\n  </button>\r\n  <label>Selección</label>\r\n  <select class="form-control service-field" name="_fieldName_">\r\n    <option>1</option>\r\n    <option>2</option>\r\n    <option>3</option>\r\n    <option>4</option>\r\n    <option>5</option>\r\n  </select>\r\n</div>', 'S'),
(4, 'texto-largo', '<!-- textarea -->\r\n<div class="form-group" data-field-type="%s" data-name="" data-index="" >\r\n  <button type="button" class="btn btn-xs btn-warning m-b-5 show-atributos">\r\n    <i class="fa fa-edit"></i>\r\n  </button>\r\n  <label>Texto largo</label>\r\n  <textarea class="form-control service-field" name="_fieldName_" rows="5"></textarea>\r\n</div>\r\n  ', 'S'),
(5, 'hora', '<div class="form-group" data-field-type="%s" data-name="" data-index="">\r\n  <button type="button" class="btn btn-xs btn-warning m-b-5 show-atributos">\r\n    <i class="fa fa-edit"></i>\r\n  </button>\r\n  <label>Hora</label>\r\n  <div class="input-group">\r\n    <div class="bootstrap-timepicker"><input type="text" name="_fieldName_" id="inputDate" class="form-control timepicker service-field"/></div>\r\n    <span class="input-group-addon"><i class="glyphicon glyphicon-time"></i></span>\r\n  </div>\r\n</div>', 'S');

-- --------------------------------------------------------

--
-- Volcado de datos para la tabla `tipos_galerias`
--

INSERT INTO `tipos_galerias` (`id`, `descripcion`, `activo`) VALUES
(3, 'ARTICULOS', 'S'),
(5, 'GALERIAS', 'S'),
(7, 'CATEGORIAS', 'S'),
(8, 'DEPARTAMENTOS', 'S'),
(9, 'EVENTOS', 'S'),
(10, 'USUARIOS', 'S'),
(11, 'MENSAJES', 'S'),
(12, 'PRODUCTOS', 'S');

-- --------------------------------------------------------

--
-- Volcado de datos para la tabla `tipos_movimientos`
--

INSERT INTO `tipos_movimientos` (`id`, `descripcion`, `activo`) VALUES
(1, 'Compra', 'S'),
(2, 'Venta', 'S'),
(3, 'Baja', 'S'),
(4, 'Producción', 'S'),
(5, 'Remisión', 'S');

-- --------------------------------------------------------

--
-- Volcado de datos para la tabla `tipos_usuarios`
--

INSERT INTO `tipos_usuarios` (`id`, `descripcion`, `activo`) VALUES
(4, 'Proveedores', 'S'),
(3, 'Clientes', 'S'),
(2, 'Instituciones', 'S'),
(1, 'Usuarios', 'S');

-- --------------------------------------------------------

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `login`, `pass`, `email`, `prefijo`, `nombre`, `apellido`, `fecha_nacimiento`, `ci`, `ruc`, `direccion`, `barrio`, `ciudad`, `referencia`, `telefono`, `telefono_1`, `telefono_2`, `movil`, `empresa`, `cargo`, `nombre_contacto`, `area`, `tipo_persona`, `tipo`, `permisos`, `condiciones`, `activo`, `last_login_ip`, `last_login_ts`, `ciudades_id`, `departamentos_id`, `institucion_id`, `admindpto`, `tipos_usuarios_id`, `codigo_fnd`, `registro_prof`, `especialidad`) VALUES
(9999, 'kanvas', '87900dfbb841c52d3348072a8514965b', 'karlos@kanvaslab.com', NULL, 'Administrador', 'Nutrilab', '1982-07-28', NULL, NULL, NULL, NULL, NULL, NULL, '---', NULL, NULL, '---', NULL, '---', NULL, NULL, 1, '0', '1,0,1,1,1', 'N', 'S', NULL, NULL, 1, 1, NULL, 'S', 8, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Volcado de datos para la tabla `usuarios_modulos`
--

INSERT INTO `usuarios_modulos` (`leer`, `crear`, `borrar`, `modulos_id`, `usuarios_id`) VALUES
('S', 'S', 'S', 5, 9999),
('S', 'S', 'S', 6, 9999),
('S', 'S', 'S', 8, 9999),
('S', 'S', 'S', 9, 9999),
('S', 'S', 'S', 10, 9999),
('S', 'S', 'S', 11, 9999),
('S', 'S', 'S', 13, 9999),
('S', 'S', 'S', 14, 9999),
('S', 'S', 'S', 15, 9999);
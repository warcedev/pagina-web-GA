<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Pedidos extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	pedidos.php
	 * Descripción:	Controlador de pedidos del cms
	 */

	var $data 			    = array();
	var $js 			    = array();
	var $base_modulo 	    = "cms/pedidos";
	var $modulo 		    = "pedidos";
	var $tipo_movimiento    = 0;
	var $out                = null;

	public function __construct()
	{
		parent::__construct();
		//MODELOS

		$this->load->model('productos_model');
		$this->load->model('categorias_model');
		$this->load->model('galerias_model');
		$this->load->model('pedidos_model');
		$this->load->model('estados_model');
        $this->load->model('monedas_model');
		$this->load->model('upload_model');
        $this->load->model('usuarios_model');
        $this->load->model('opciones_model');
        $this->load->model('movimientos_model');
        $this->load->model('depositos_model');
        $this->load->model('atributos_model');
        $this->load->model('seguimientos_estados_model');
        $this->load->model('especialidades_model');
        $this->load->model('tipos_movimientos_model');
        $this->load->model('medidas_model');

		// VARIABLES
        $this->out                          = new Respuesta();
		$this->data['assets']		        = $this->admin_model->assets_cms;
		$this->data['media']		        = $this->admin_model->assets.'media/';
		$this->data['permisos'] 	        = unserialize(PERMISOS);
		$this->data['title'] 		        = "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		        = "Servicios / Pedidos";
		$this->data['current']		        = 'servicios';
		$this->data['modulo']		        = "pedidos";
		$this->data['base_modulo']	        = $this->base_modulo;
		$this->data['cols']			        = array( 'id','PID','fecha','lote','paciente','institucion','total','tipo','estado','acciones' );
		$this->data['cats']			        = $this->categorias_model->get_categorias_sitio();
		$this->data['monedas']		        = $this->monedas_model->get_monedas_sitio();
	    $this->data['pacientes']            = $this->usuarios_model->get_usuarios_by_type('pacientes');
        $this->data['instituciones']        = $this->usuarios_model->get_usuarios_by_type('instituciones');
        $this->data['estados']              = $this->estados_model->get_estados();
        $this->data['tiposUsuarios']        = $this->usuarios_model->get_tipos_usuarios();
        $this->data['ciudades']             = $this->admin_model->get_ciudades();
        $this->data['especialidades']       = $this->especialidades_model->get_especialidades();
        $this->data['tipo_paciente']        = $this->usuarios_model->get_id_tipo_usuario('pacientes');
        $this->data['tipo_institucion']     = $this->usuarios_model->get_id_tipo_usuario('instituciones');
        $this->data['tipo_medico'] 		    = $this->usuarios_model->get_id_tipo_usuario('medicos');
        $this->data['atributos']	        = $this->atributos_model->get_atributos();
		$this->data['misc'] 		        = $this->load->view('backend/inc/miscelaneos',null,true);
		$this->data['def_paciente']         = array2Object(unserialize(PED_DEF_PACIENTE));
        $this->data['tInstitucion'] 	    = unserialize(TIPOS_INSTITUCIONES);
        $this->js['medidasDefault']	        = $this->productos_model->get_medidas_productos_default();
		$this->js['ajax_url']		        = base_url().$this->base_modulo.'/listar';
		$this->js['upload_url']		        = base_url().'cms/galerias/productos';
		$this->js['edit']			        = false;
		$this->js['view'] 			        = false;
		$this->js['media']			        = $this->data['media'];
		$this->js['base_modulo']	        = $this->base_modulo;
		$this->js['modulo']	                = $this->modulo;
		$this->js['rango_fundacion']        = $this->get_rango_descuento_volumen($this->opciones_model->get_opciones_grupo('rango-fundacion'));
		$this->js['rango_militar']    		= $this->get_rango_descuento_volumen($this->opciones_model->get_opciones_grupo('rango-militar'));
		$this->js['rango_militar_adulto']   = $this->get_rango_descuento_volumen($this->opciones_model->get_opciones_grupo('rango-adulto'));
        $this->js['ultimosPedidosColores']  = $this->colorize_pedidos();
        $this->tipo_movimiento              = $this->tipos_movimientos_model->get_tipo_movimiento('producción');
		checkPermiso($this->data['current']);
	}

	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['preloaded']    = $this->productos_model->get_productos_default();
		$this->data['tempID']       = $this->pedidos_model->get_next_id();
		$this->data['modals']       = $this->load->view('backend/inc/modals',$this->data,true);
		$this->data['js']           = $this->load->view('backend/js/pedidos',$this->js,true);
		$this->data['sidebar']      = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	public function rotulo($data)
	{
		$this->admin_model->checkLogin();
		$params = explode('_',$data);
		$puids = $this->pedidos_model->get_pacientes_uid($params);
		$this->data['pacientes'] = $this->usuarios_model->get_usuarios_by_type_attr('pacientes',$puids);
		$this->data['pedidos'] = $this->pedidos_model->get_pedidos($params);
		$this->load->view('backend/'.$this->modulo.'/rotulo',$this->data);
	}

	public function rotuloGrande($data)
	{
		$this->admin_model->checkLogin();
		$params = explode('_',$data);
        $puids = $this->pedidos_model->get_pacientes_uid($params);
        $this->data['pacientes'] = $this->usuarios_model->get_usuarios_by_type_attr('pacientes',$puids);
		$this->data['pedidos'] = $this->pedidos_model->get_pedidos($params);
		$this->load->view('backend/'.$this->modulo.'/rotuloGrande',$this->data);
	}

	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->pedidos_model->get_data();
	}

	public function nuevo()
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->carga_validacion();
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(validation_errors()){
					$this->data['output'] = array('tipo'=>1,'msg'=>(validation_errors()));
				}
				$this->session->set_flashdata($this->data['output']);
				$this->index();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array(
				    'fecha_pedido'  	=> date('Y-m-d'),
                    'fecha_registro'    => date('Y-m-d H:i:s')
                );
                $ex_fields	= array(
                    'detalle',
                    'datatable-editable_length',
                    'picker',
                    'id',
                    'estado',
                    'estado_actual',
                    'texto_estado',
                    'unitario_volumen_doctor',
                    'cantidad_total',
                    'prod_adelantada',
                    'prod_adelantada_fecha',
                    'prod_adelantada_dias'
                );
                foreach($this->input->post() as $key => $var){
                    if(!in_array($key,$ex_fields)){
                        switch($key){
                            case 'volumen_total': $debug[$key]	= formatoNumeroDB((float)$var); break;
                            case 'goteo'        : $debug[$key]	= formatoNumeroDB((float)$var); break;
                            case 'n'		    :
                            case 'vct'          :
                            case 'kcal_np'      :
                            case 'kcal_np_gr_n' : $debug[$key]	= formatoNumeroDB((float)$var); break;
                            case 'costo_fijo'   :
                            case 'iva_5'        :
                            case 'iva_10'       :
                            case 'ganancia'     :
                            case 'pago_doctor'  :
                            case 'subtotal'     :
                            case 'total'	    : $debug[$key]	= formatoNumeroDB($var); break;
                            case 'descuento'	: $debug[$key]	= formatoNumeroDB($var); break;
                            case 'fecha_pedido' : $debug[$key]  = formatoFechaDB($var); break;
                            default			    : $debug[$key]	= $var; break;
                        }
                    }
                }
                /***************************************
                 * GENERAMOS EL LOTE
                 ***************************************/
                $debug['lote'] = $this->pedidos_model->genera_lote($debug['fecha_pedido']);
                if($this->input->post('prod_adelantada')):
                    if($this->input->post('prod_adelantada_fecha')):
                        $fecha = $this->input->post('prod_adelantada_fecha');
                        if($this->input->post('prod_adelantada_dias')):
                            $dia = $this->input->post('prod_adelantada_dias');
                            $paciente = $this->usuarios_model->get_paciente($debug['pid']);
                            $debug['lote'] = $this->pedidos_model->genera_lote($fecha, $paciente, $dia);
                            $debug['fecha_hora_elaboracion'] = formatoFechaDB($fecha) . ' ' . date('H:i:s');
                        endif;
                    endif;
                else:
                    $debug['lote'] = $this->pedidos_model->genera_lote($debug['fecha_pedido'],false,false);
                    $debug['fecha_hora_elaboracion'] = $debug['fecha_pedido'].' '.date('H:i:s');
                endif;
				$detalle = json_decode($this->input->post('detalle'));

				//var_dump($debug['lote']);

                $q = $this->pedidos_model->addCabecera($debug);
				if($q['status']){

                    /***************************************
                     * AGREGAMOS EL DETALLE
                     ***************************************/
					$orden = 1;
					$volumen_total_real = $cantidad_total = 0;
					foreach($detalle as $item):
                        $mid = ($item->mid > 0)?$item->mid:null;
                        $this->pedidos_model->addDetalle(
                            $q['id'],
                            $item->id,
                            ($item->cantidad),
                            ($item->cantidad_medida),
                            ($item->subtotal),
                            $orden,
                            ($item->precio),
                            ($item->precio_ml),
                            $mid
                        );
						$orden++;
						$volumen_total_real += $item->cantidad_medida;
						$cantidad_total += $item->cantidad;
					endforeach;

					/***************************************
                     * update valor total de volumen y goteo
                     ***************************************/
					$postdata = array(
						'volumen_total_real'	=> $volumen_total_real,
						'goteo_real'			=> $cantidad_total/24
					);
					$this->pedidos_model->updateCabecera($q['id'],$postdata);

                    /***************************************
                     * Seguimiento estado del pedido
                     ***************************************/
                    $estado = array(
                        'id_estados_nuevo'  => DEFAULT_STATUS_ID,
                        'id_estados_actual' => DEFAULT_STATUS_ID,
                        'uid'               => $this->session->userdata('usuario_id'),
                        'pid'               => $q['id']
                    );
                    $this->seguimientos_estados_model->addSeguimientoPedido($estado);
                    $this->pedidos_model->set_vencimiento($q['id']);
					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
				}else{
					$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
				}
                $this->session->set_flashdata($this->data['output']);
                redirect($this->agent->referrer());
			}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
			$this->index();
		}
	}

    public function editar($id)
    {
        //INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->data['header'] = "Editar Pedido";
        $this->carga_validacion();
        if($this->input->post())
        {
            if($this->form_validation->run() == FALSE){
                if(validation_errors()){
                    $this->out->setMsg(utf8_encode(validation_errors()));
                    $this->data['id'] = $id;
                }
                $this->session->set_flashdata($this->out->toArray());
                $this->load_edit_view();
            }else{
                // PROCESAMOS LOS DATOS DEL FORM
                $debug		        = array();
                $detalleMovimiento  = array();
                $ex_fields	= array(
                    'detalle',
                    'datatable-editable_length',
                    'picker',
                    'id',
                    'estado',
                    'estado_actual',
                    'texto_estado',
                    'unitario_volumen_doctor',
                    'cantidad_total'
                );
                foreach($this->input->post() as $key => $var){
                    if(!in_array($key,$ex_fields)){
                        switch($key){
                            case 'volumen_total': $debug[$key]	= formatoNumeroDB($var); break;
                            case 'goteo'        : $debug[$key]	= formatoNumeroDB($var); break;
                            case 'n'		    :
                            case 'vct'          :
                            case 'kcal_np'      :
                            case 'kcal_np_gr_n' : $debug[$key]	= formatoNumeroDB((float)$var); break;
                            case 'costo_fijo'   :
                            case 'iva_5'        :
                            case 'iva_10'       :
                            case 'ganancia'     :
                            case 'pago_doctor'  :
                            case 'subtotal'     :
                            case 'total'	    : $debug[$key]	= formatoNumeroDB($var); break;
                            case 'descuento'	: $debug[$key]	= formatoNumeroDB($var); break;
                            case 'fecha_pedido' : $debug[$key]	= formatoFechaDB($var); break;
                            default			    : $debug[$key]	= $var; break;
                        }
                    }
                }

                $debug['fecha_hora_elaboracion'] = date('Y-m-d H:i:s');
                $detalle = json_decode($this->input->post('detalle'));

                // var_dump($detalle);
                // var_dump($debug);

                $q = $this->pedidos_model->updateCabecera($id,$debug);
                if($q['status']){

                    /***************************************
                     * Agregarmos el detalle
                     ***************************************/
                    $orden = 1;
                    $this->pedidos_model->deleteDetalle($id);
                    $volumen_total_real = 0;
                    $cantidad_total = 0;
                    foreach($detalle as $item):
                        $this->pedidos_model->addDetalle(
                            $id,
                            $item->id,
                            ($item->cantidad),
                            ($item->cantidad_medida),
                            ($item->subtotal),
                            $orden,
                            ($item->precio),
                            ($item->precio_ml),
                            $item->mid
                        );
                        $orden++;
                        $volumen_total_real += $item->cantidad_medida;
                        $cantidad_total += $item->cantidad;
                        $detalleMovimiento[] = new DetalleMovimiento($item);
                    endforeach;

                    /***************************************
                     * update valor total de volumen y goteo
                     ***************************************/
                    $postdata = array(
                        'volumen_total_real'	=> $volumen_total_real,
                        'goteo_real'			=> $cantidad_total/24
                    );
                    $this->pedidos_model->updateCabecera($id,$postdata);

                    /***************************************
                     * Seguimiento estado del pedido
                     ***************************************/
                    $estado_nuevo   = $this->input->post('estado');
                    $estado_actual  = $this->input->post('estado_actual');
                    if($estado_nuevo != $estado_actual):

                        $estado = array(
                            'id_estados_nuevo'  => $estado_nuevo,
                            'id_estados_actual' => $estado_actual,
                            'uid'               => $this->session->userdata('usuario_id'),
                            'texto'             => $this->input->post('texto_estado'),
                            'pid'               => $id
                        );
                        $this->seguimientos_estados_model->addSeguimientoPedido($estado);
                        if($this->seguimientos_estados_model->get_nombre_estado($estado_nuevo)=='CONFIRMADO'){
                            /***************************************
                             * creamos un movimiento
                             ***************************************/
                            $this->pedidos_model->set_vencimiento($id);
                            $this->crear_movimiento($q,$debug,$detalleMovimiento,$this->tipo_movimiento); // {TIPO:4}->PRODUCCION
                        }

                    endif;
                    $this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
                }else{
                    $this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
                }

                $this->session->set_flashdata($this->data['output']);
                redirect($this->agent->referrer());

            }
        }else{
            if(isset($id)){ $this->load_form_data($id); }
            $this->load_edit_view();
        }
    }

	public function copiar()
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->carga_validacion_copiar();
        if($this->input->post())
        {
            if($this->form_validation->run() == FALSE){
                if(validation_errors()){
                    $this->data['output'] = array('tipo'=>1,'msg'=>(validation_errors()));
                }
                $this->session->set_flashdata($this->data['output']);
                $this->index();
            }else{
                // PROCESAMOS LOS DATOS DEL FORM
                $cpPedidos  = [];
                $debug		= array(
                    'cp_fecha_pedido' => date('Y-m-d H:i:s')
                );
                $ex_fields	= array(
                    'cp_prod_adelantada',
                    'cp_prod_adelantada_fecha',
                    'cp_prod_adelantada_dias'
                );
                foreach($this->input->post() as $key => $var){
                    if(!in_array($key,$ex_fields)){
                        switch($key){
                            case 'cp_fecha_pedido'    : $debug[$key] = formatoFechaDB($var); break;
                            case 'cp_pedidos'         : $cpPedidos = explode(',',$var); break;
                            default			          : $debug[$key] = $var; break;
                        }
                    }
                }

                /***************************************
                 * OBTENEMOS LOS DATOS DE LOS PEDIDOS
                 ***************************************/

                foreach($cpPedidos as $pid):

                    $cabecera   = $this->pedidos_model->get_full_cabecera($pid);
                    $detalle    = $this->pedidos_model->get_full_detalle($pid);

                    /***************************************
                     * GENERAMOS EL LOTE
                     ***************************************/
                    $cabecera['fecha_registro'] = date('Y-m-d H:i:s');
                    $cabecera['lote'] = $this->pedidos_model->genera_lote($debug['cp_fecha_pedido']);
                    if($this->input->post('cp_prod_adelantada')):
                        if($this->input->post('cp_prod_adelantada_fecha')):
                            $fecha = $this->input->post('cp_prod_adelantada_fecha');
                            if($this->input->post('cp_prod_adelantada_dias')):
                                $dia        = $this->input->post('cp_prod_adelantada_dias');
                                $paciente   = $this->usuarios_model->get_paciente($cabecera['pid']);
                                $cabecera['lote']                   = $this->pedidos_model->genera_lote($fecha,$paciente,$dia);
                                $cabecera['fecha_hora_elaboracion'] = formatoFechaDB($fecha).' '.date('H:i:s');
                                $cabecera['fecha_pedido']           = formatoFechaDB($fecha).' '.date('H:i:s');
                            endif;
                        endif;
                    else:
                        $cabecera['lote']   = $this->pedidos_model->genera_lote($debug['cp_fecha_pedido'],false,false);
                        $cabecera['fecha_hora_elaboracion'] = $debug['cp_fecha_pedido'].' '.date('H:i:s');
                        $cabecera['fecha_pedido']           = $debug['cp_fecha_pedido'];
                    endif;

                    $q = $this->pedidos_model->addCabecera($cabecera);
                    if($q['status']){

                        /***************************************
                         * AGREGAMOS EL DETALLE
                         ***************************************/
                        foreach($detalle as $item):
                            $mid = ($item->medidas_id > 0)?$item->medidas_id:null;
                            $this->pedidos_model->addDetalle(
                                $q['id'],
                                $item->pid,
                                formatoNumeroDB($item->cantidad),
                                formatoNumeroDB($item->cantidad_medida),
                                formatoNumeroDB($item->subtotal),
                                $item->orden,
                                formatoNumeroDB($item->precio),
                                formatoNumeroDB($item->precio_ml),
                                $mid
                            );
                        endforeach;

                        /***************************************
                         * Seguimiento estado del pedido
                         ***************************************/
                        $estado = array(
                            'id_estados_nuevo'  => DEFAULT_STATUS_ID,
                            'id_estados_actual' => DEFAULT_STATUS_ID,
                            'uid'               => $this->session->userdata('usuario_id'),
                            'pid'               => $q['id']
                        );
                        $this->seguimientos_estados_model->addSeguimientoPedido($estado);
                        $this->pedidos_model->set_vencimiento($q['id']);

                        $this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));

                    }else{
                        $this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
                    }

                endforeach;

                $this->session->set_flashdata($this->data['output']);
                redirect($this->agent->referrer());
            }
        }else{
            $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
            $this->index();
        }
    }

    public function seguimiento()
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->carga_validacion_seguimiento();
        if($this->input->post())
        {
            if($this->form_validation->run() == FALSE){
                if(validation_errors()){
                    $this->data['output'] = array('tipo'=>1,'msg'=>(validation_errors()));
                }
            }else{

                // PROCESAMOS LOS DATOS DEL FORM

                $sgmPedidos     = [];
                $ex_fields      = [];
                $debug		    = [];
                $sgmTextoEstado = "";
                $errores        = 0;
                $sgmEstado      = 0;

                foreach($this->input->post() as $key => $var){
                    if(!in_array($key,$ex_fields)){
                        switch($key){
                            case 'sgm_estado'       : $sgmEstado = $var; break;
                            case 'sgm_texto_estado' : $sgmTextoEstado = $var; break;
                            case 'sgm_pedidos'      : $sgmPedidos = explode(',',$var); break;
                            default			        : $debug[$key] = $var; break;
                        }
                    }
                }

                /***************************************
                 * OBTENEMOS LOS DATOS DE LOS PEDIDOS
                 ***************************************/

                foreach($sgmPedidos as $pid):

                    $cabecera       = $this->pedidos_model->get_full_cabecera($pid);
                    $detalle        = $this->pedidos_model->get_full_detalle($pid);

                    /***************************************
                     * Seguimiento estado del pedido
                     ***************************************/

                    $estado_actual  = $this->seguimientos_estados_model->getEstadoPedido($pid);
                    $estado_nuevo   = $sgmEstado;

                    if($estado_nuevo != $estado_actual):

                        $estado = array(
                            'id_estados_nuevo'  => $estado_nuevo,
                            'id_estados_actual' => $estado_actual,
                            'uid'               => $this->session->userdata('usuario_id'),
                            'texto'             => $sgmTextoEstado,
                            'pid'               => $pid
                        );

                        $q = $this->seguimientos_estados_model->addSeguimientoPedido($estado);
                        if(!$q['status']):
                            $errores++;
                        endif;

                        if($this->seguimientos_estados_model->get_nombre_estado($estado_nuevo)=='CONFIRMADO'){

                            /***************************************
                             * seteamos la fecha de vencimiento
                             ***************************************/
                            $this->pedidos_model->set_vencimiento($pid);

                        }

                    endif;

                endforeach;

                if($errores == 0):
                    $this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
                else:
                    $this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
                endif;

                $this->session->set_flashdata($this->data['output']);
                redirect($this->agent->referrer());
            }
        }else{
            $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
            $this->index();
        }
    }

	public function agregarlote()
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->carga_validacion_lote();
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(validation_errors()){
					$this->data['output'] = array('tipo'=>1,'msg'=>(validation_errors()));
				}
				$this->session->set_flashdata($this->data['output']);
				$this->index();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$ex_fields	= array('submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							default				: $debug[$key] = $var; break;
						}
					}
				}
				// LOGO-HEADER
				$q = $this->productos_model->agregarLote($debug);
				if($q['status']){
					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
				}else{
					$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
				}
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());
			}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
			$this->index();
		}
	}

    public function load_form_data($id)
    {
        // OBTENEMOS LOS DATOS DEL ITEM A EDITAR
        $q      = $this->pedidos_model->get_cabecera($id);
        $post   = [];
        if($q->num_rows() > 0){
            foreach($q->result() as $row){
                $post = array();
                foreach($row as $key => $value){
                    switch($key){
                        default : $post[$key] = $value; break;
                    }
                }
            }
            $this->data['paciente']         = $this->usuarios_model->get_paciente($post['pid']);
            $this->data['estado_actual']    = $this->seguimientos_estados_model->getEstadoPedido($id);
            $this->data['seguimiento']      = $this->seguimientos_estados_model->getSeguimientoPedido($id);
            $this->data['detalle']          = $this->pedidos_model->get_detalle($id);
            $this->data['cabecera']	        = $post;
            $this->data['id'] 		        = $id;
        }else{
            $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('Elemento no encontrado!'));
            $this->session->set_flashdata($this->data['output']);
            redirect(base_url().$this->base_modulo);
        }
    }

	function load_edit_view()
	{
		$this->js['edit']	= true;
        $this->data['modals'] = $this->load->view('backend/inc/modals',$this->data,true);
        $this->data['js'] = $this->load->view('backend/js/pedidos',$this->js,true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/editar');
        $this->load->view('backend/inc/footer');
	}

	function carga_validacion()
	{
		// VALIDACION
		$this->form_validation->set_rules('volumen_total', 'Volumen Total', 'trim|required');
		// FIN VALIDACION
	}

    function carga_validacion_copiar()
    {
        // VALIDACION
        $this->form_validation->set_rules('cp_pedidos', 'Pedidos', 'trim|required');
        // FIN VALIDACION
    }

    function carga_validacion_seguimiento()
    {
        // VALIDACION
        $this->form_validation->set_rules('sgm_pedidos', 'Pedidos', 'trim|required');
        // FIN VALIDACION
    }

	function carga_validacion_lote()
	{
		// VALIDACION
		$this->form_validation->set_rules('lote', 'Lote', 'trim|required');
		// FIN VALIDACION
	}

	function activar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->productos_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}

	function desactivar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->productos_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}

	function eliminar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		// ELIMINAMOS LA GALERIA
		if($this->pedidos_model->delete($id))
		{
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);
		}
	}

	function fileArray()
	{
		$files = array();
		if(count($_FILES) > 0){
			foreach($_FILES as $f){
				$i=0;
				if(is_array($f['name'])){
					foreach($f['name'] as $v){
						$ext = explode('/',$f['type'][$i]);
						$files[] = array(
							'name'		=> $v,
							'type'		=> $f['type'][$i],
							'tmp_name'	=> $f['tmp_name'][$i],
							'error'		=> $f['error'][$i],
							'size'		=> $f['size'][$i],
							'mime'		=> (isset($ext[1]))?$ext[1]:NULL
						);
						$i++;
					}
				}
			} // ---> end files each
		}
		return $files;
	}

	function get_rango_descuento_volumen($data)
	{
	    $r = array();
	    foreach($data as $rango){
	        $aux = explode(',',$rango->value);
	        $r[] = array(
	            'min'=>(int)$aux[0],
                'max'=>(int)$aux[1],
                'limitePrecio'=>(float)$aux[2]
            );
        }
        return json_encode($r);
    }

	function crear_movimiento($obj,$cab,$items,$tipo)
	{

        /***************************************
         * CREAMOS LA CABECERA DEL MOVIMIENTO
         ***************************************/

        $tipo_comprobante                   = 'OP';
        $serie                              = array2Object(getSerieTipo($tipo_comprobante));
        $ajuste                             = -1; // RESTA INSUMOS DE EXISTENCIA (PRODUCCION)
        $cabecera['fecha_hora']             = date('Y-m-d H:i:s');
        $cabecera['tipos_movimientos_id']   = $tipo;
        $cabecera['pedidos_cab_id']         = $obj['id'];
        $cabecera['tipo_comprobante']       = $tipo_comprobante;
        $cabecera['serie_comprobante']      = $serie[0]->value;
        $cabecera['nro_comprobante']        = $obj['id'];
        $cabecera['depositos_id']           = $this->depositos_model->get_id_deposito('PRODUCCION');

        $movimiento = new CabeceraMovimiento($cabecera,$tipo);
        $q = $this->movimientos_model->addCabecera($movimiento->toArray());

        if($q['status']):

            /***************************************
             * DETALLE
             ***************************************/
            $orden = 1;
            foreach ($items as $item):

                $mid = ($item->getMedidasId() > 0) ? $item->getMedidasId() : null;
                $valorCantidad = ($ajuste * ($item->cantidad_medida / DEFAULT_ML_FACTOR));
                $valorCantidadMedida = ($ajuste * $item->cantidad_medida);

                $this->movimientos_model->addDetalle(
                    $q['id'],
                    $item->getId(),
                    $valorCantidad,
                    $valorCantidadMedida,
                    $orden,
                    $mid,
                    true
                );

                $estante = $this->movimientos_model->getContenedorProductoDeposito($item->id,$movimiento->getDepositosId());

                $this->movimientos_model->addExistenciaDeposito(
                    $movimiento->getDepositosId(),
                    $valorCantidad,
                    $item->getId(),
                    $mid,
                    $estante,
                    $q['id'],
                    true
                );
                $this->productos_model->update_cantidad_producto($item->id);

                $orden++;

            endforeach;

        endif;
    }

	function get_lote_fecha()
	{
        header('Content-Type: application/json;');
        if ($this->input->post('fecha_pedido')):
            $fecha  = $this->input->post('fecha_pedido');
            $data   = $this->pedidos_model->genera_lote($fecha);
            $this->data['output'] = array('tipo' => 2, 'msg' => utf8_encode('OK!'), 'data' => array('valor' => $data));
        else:
            $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
        endif;
        echo json_encode($this->data['output']);
    }

    function get_lote_fecha_alt($fecha){
        header('Content-Type: application/json;');
        if ($fecha):
            $data = $this->pedidos_model->genera_lote($fecha);
            $this->data['output'] = array('tipo' => 2, 'msg' => utf8_encode('OK!'), 'data' => array('valor' => $data));
        else:
            $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
        endif;
        echo json_encode($this->data['output']);
    }

    function colorize_pedidos(){
	    $data = $this->pedidos_model->get_ultimos_pedidos_fecha();
	    $r = [];
	    $bgOrange = "hsl(24,100%,80%)";
        $bgYellow = "hsl(54,100%,80%)";
        $sw = true;
	    foreach($data as $date):
            $r[$date]=($sw)?$bgYellow:$bgOrange;
            $sw = !$sw;
        endforeach;
        return json_encode($r);
    }

    function getPrevMonthLastDay($fecha){
        header('Content-Type: text/plain; charset=ISO-8859-1');
	    $letras = utf8_decode('ABCDEFGHIJKLMNÑOPQRSTUVWXYZ');
        $arrDias = unserialize(DIAS);
	    $ts = strtotime($fecha);
	    $year = date('Y',$ts);
	    $month = date('m',$ts);
	    $lastDate = date('t',$ts);
	    $idx = 0;
	    $r [] = $letras;
        for ($i = 1; $i <= $lastDate; $i++):
            $date   = sprintf('%s-%s-%s',$year,$month,$i);
            $tsDate = strtotime($date);
            $day    = date('w',$tsDate);
            if($day == 0):
                if($i>1):
                    //$r[] = array('fecha'=>date('Y-m-d',$tsDate), 'dia'=>$arrDias[$day], 'serie'=>(substr($letras,$idx-1,1)));
                    echo date('Y-m-d',$tsDate)." - ".$arrDias[$day]." - ".substr($letras,$idx-1,1).PHP_EOL;
                else:
                    //$r[] = array('fecha'=>date('Y-m-d',$tsDate), 'dia'=>$arrDias[$day], 'serie'=>(substr($letras,$idx,1)));$idx++;
                    echo date('Y-m-d',$tsDate)." - ".$arrDias[$day]." - ".substr($letras,$idx,1).PHP_EOL; $idx++;
                endif;
            else:
                //$r[] = array('fecha'=>date('Y-m-d',$tsDate), 'dia'=>$arrDias[$day], 'serie'=>(substr($letras,$idx,1))); $idx++;
                echo date('Y-m-d',$tsDate)." - ".$arrDias[$day]." - ".substr($letras,$idx,1).PHP_EOL; $idx++;
            endif;
        endfor;

        /*
        echo json_encode($r,JSON_UNESCAPED_UNICODE);
        */
    }

    function getSerie($fecha){
        header('Content-Type: text/plan; charset=ISO-8859-1');
        $letras = utf8_decode('ABCDEFGHIJKLMNÑOPQRSTUVWXYZ');
        $ts = strtotime($fecha);
        $year = date('Y',$ts);
        $month = date('m',$ts);
        $lastDate = date('d',$ts);
        $idx = 0;
        $serie = "A";
        for ($i = 1; $i <= $lastDate; $i++):
            $date   = sprintf('%s-%s-%s',$year,$month,$i);
            $tsDate = strtotime($date);
            $day    = date('w',$tsDate);
            if($day == 0):
                if($i>1):
                    $serie = substr($letras,$idx-1,1);
                else:
                    $serie = substr($letras,$idx,1);$idx++;
                endif;
            elseif($day == 1):
                $serie = substr($letras,$idx,1);$idx++;
            else:
                $serie = substr($letras,$idx,1);$idx++;
            endif;
        endfor;
        echo  $serie;
    }

}
/* End of file pedidos.php */
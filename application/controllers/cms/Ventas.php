<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Ventas extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	ventas.php
	 * Descripción:	Controlador de ventas
	 */

	var $data 			    = array();
	var $js 			    = array();
	var $base_modulo 	    = "cms/ventas";
	var $modulo             = "ventas";
	var $tipo_movimiento    = 0;

	public function __construct()
	{
		parent::__construct();
		//MODELOS

		$this->load->model('productos_model');
		$this->load->model('categorias_model');
		$this->load->model('galerias_model');
		$this->load->model('pedidos_model');
		$this->load->model('ventas_model');
		$this->load->model('estados_model');
        $this->load->model('monedas_model');
		$this->load->model('upload_model');
        $this->load->model('usuarios_model');
        $this->load->model('opciones_model');
        $this->load->model('depositos_model');
        $this->load->model('movimientos_model');
        $this->load->model('seguimientos_estados_model');
        $this->load->model('medidas_model');
        $this->load->model('tipos_movimientos_model');

		// VARIABLES
		$this->data['assets']		        = $this->admin_model->assets_cms;
		$this->data['media']		        = $this->admin_model->assets.'media/';
		$this->data['permisos'] 	        = unserialize(PERMISOS);
		$this->data['title'] 		        = "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		        = "Catálogo del sistema";
		$this->data['current']		        = 'catalogo';
		$this->data['modulo']		        = "ventas";
		$this->data['base_modulo']	        = $this->base_modulo;
		$this->data['cols']			        = array( 'id','fecha','factura','cliente','total','acciones' );
		$this->data['cats']			        = $this->categorias_model->get_categorias_sitio();
		$this->data['monedas']		        = $this->monedas_model->get_monedas_sitio();
	    $this->data['pacientes']            = $this->usuarios_model->get_usuarios_by_type('pacientes');
	    $this->data['clientes']             = $this->usuarios_model->get_usuarios_by_type('clientes');
        $this->data['instituciones']        = $this->usuarios_model->get_usuarios_by_type('instituciones');
        $this->data['unidadesMedida']       = $this->medidas_model->get_medidas();
        $this->data['estados']              = $this->estados_model->get_estados();
		$this->data['misc'] 		        = $this->load->view('backend/inc/miscelaneos',null,true);
        $this->data['tiposComprobantes']    = array2Object(unserialize(TIPOS_COMPROBANTES));
        $this->data['seriesComprobantes']   = array2Object(unserialize(SERIES));
		$this->js['ajax_url']		        = base_url().$this->base_modulo.'/listar';
		$this->js['upload_url']		        = base_url().'cms/galerias/productos';
		$this->js['edit']			        = false;
		$this->js['view'] 			        = false;
		$this->js['media']			        = $this->data['media'];
		$this->js['base_modulo']	        = $this->base_modulo;
		$this->js['modulo']	                = $this->modulo;
		$this->js['rango_ppv']              = $this->get_rango_descuento_volumen($this->opciones_model->get_opciones_grupo('rango-ppv'));
		$this->js['rango_militar']    		= $this->get_rango_descuento_volumen($this->opciones_model->get_opciones_grupo('rango-militar'));
		$this->js['rango_militar_adulto']   = $this->get_rango_descuento_volumen($this->opciones_model->get_opciones_grupo('rango-adulto'));
		$this->tipo_movimiento              = $this->tipos_movimientos_model->get_tipo_movimiento('venta');
		checkPermiso($this->data['current']);
	}

	public function index()
	{
		$this->admin_model->checkLogin();
        $this->data['tempID']       = $this->pedidos_model->get_next_id();
		$this->data['modals']       = $this->load->view('backend/inc/modals',null,true);
		$this->data['js']           = $this->load->view('backend/js/ventas',$this->js,true);
		$this->data['sidebar']      = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	public function rotulo($data)
	{
		$this->admin_model->checkLogin();
		$params = explode('_',$data);
		$this->data['pedidos'] = $this->pedidos_model->get_pedidos($params);
		$this->load->view('backend/'.$this->modulo.'/rotulo',$this->data);
	}

	public function factura($data)
	{
        $this->admin_model->checkLogin();
        $params = explode('_',$data);
        $this->data['ventas'] = $this->ventas_model->get_pedidos($params);
        $this->load->view('backend/'.$this->modulo.'/factura',$this->data);
	}

	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->ventas_model->get_data();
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
				$debug		= array();
                $ex_fields	= array('detalle','datatable-editable_length','picker','id','estado','estado_actual','texto_estado','clientPicker');
                foreach($this->input->post() as $key => $var){
                    if(!in_array($key,$ex_fields)){
                        switch($key){
                            default			    : $debug[$key]	= $var; break;
                        }
                    }
                }
                $debug['uid'] = $this->session->userdata('uid');
                $debug['nro_comprobante'] = $this->ventas_model->get_next_nro_comprobante($debug);
                $debug['fecha'] = date('Y-m-d H:i:s');
				$detalle = json_decode($this->input->post('detalle'));
				$q = $this->ventas_model->addCabecera($debug);
				if($q['status']){

                    /***************************************
                     * Agregarmos el detalle
                     ***************************************/
				    $orden = 1;
				    $detalleMovimiento = array();
				    foreach($detalle as $item):
                        $this->ventas_model->addDetalle(
                            $q['id'],
                            $item->id,
                            $item->cantidad,
                            $item->subtotal,
                            $orden,
                            $item->precio,
                            $item->iva5,
                            $item->iva10,
                            $item->mid
                        );
				        $orden++;
                        $detalleMovimiento[] = new DetalleMovimiento($item);
                    endforeach;

                    /***************************************
                     * creamos un movimiento
                     ***************************************/
                    $this->crear_movimiento($q,$debug,$detalleMovimiento,$this->tipo_movimiento); // {TIPO:2}->VENTA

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
		$q = $this->ventas_model->get_cabecera($id);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						default : $post[$key] = $value; break;
					}
				}
			}
		}

        $cliente                        = $this->usuarios_model->get_user_by_id($post['cid']);
		$post['cliente']                = $cliente[0]->nombre;
		$this->data['detalle']          = $this->ventas_model->get_detalle($id);
		$this->data['cabecera']	        = $post;
		$this->data['id'] 		        = $id;
		$this->js['serie_comprobante']  = $post['serie_comprobante'];
        $this->js['tipo_comprobante']   = $post['tipo_comprobante'];
	}

	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Venta";
		$this->carga_validacion();
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(validation_errors()){
					$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode(validation_errors()));
					$this->data['id'] = $id;
			  	}
				$this->session->set_flashdata($this->data['output']);
				$this->load_edit_view();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
                $debug		= array();
                $ex_fields	= array('detalle','datatable-editable_length','picker','id','estado','estado_actual','texto_estado','unitario_volumen_doctor');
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
							default			    : $debug[$key]	= $var; break;
						}
					}
				}

                $detalle = json_decode($this->input->post('detalle'));
                $q = $this->pedidos_model->updateCabecera($id,$debug);
                if($q['status']){

                    /***************************************
                     * Agregarmos el detalle
                     ***************************************/
                    $orden = 1;
                    $this->pedidos_model->deleteDetalle($id);
                    foreach($detalle as $item):
                        $this->pedidos_model->addDetalle(
                            $id,
                            $item->id,
                            formatoNumeroDB($item->cantidad),
                            formatoNumeroDB($item->subtotal),
                            $orden,
                            formatoNumeroDB($item->precio)
                        );
                        $orden++;
                    endforeach;

                    /***************************************
                     * Seguimiento estado del pedido
                     ***************************************/
                    $estado_nuevo = $this->input->post('estado');
                    $estado_actual = $this->input->post('estado_actual');
                    if($estado_nuevo != $estado_actual):
                        $estado = array(
                            'id_estados_nuevo'  => $estado_nuevo,
                            'id_estados_actual' => $estado_actual,
                            'uid'               => $this->session->userdata('usuario_id'),
                            'texto'             => $this->input->post('texto_estado'),
                            'pid'               => $id
                        );
                        $this->seguimientos_estados_model->addSeguimientoPedido($estado);

                        // agregamos el movimiento de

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

	function load_edit_view()
	{
		$this->js['edit']	= true;
        $this->data['modals'] = $this->load->view('backend/inc/modals',null,true);
        $this->data['js'] = $this->load->view('backend/js/ventas',$this->js,true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/editar');
        $this->load->view('backend/inc/footer');
	}

	function carga_validacion()
	{
		// VALIDACION
		$this->form_validation->set_rules('serie_comprobante', 'Serie comprobante', 'trim|required');
        $this->form_validation->set_rules('tipo_comprobante', 'Condición de venta', 'trim|required');
        $this->form_validation->set_rules('cid', 'Cliente', 'trim|required');
		// FIN VALIDACION
	}

	function carga_validacion_item()
	{
		// VALIDACION
		$this->form_validation->set_rules('galerias_id', 'ID Galería', 'trim|required');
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
		if($this->ventas_model->delete($id))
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

	function uploadImage()
	{

		//$url = realpath(APPPATH . '../assets/media/'.$this->modulo.'/').time()."_".$_FILES['upload']['name'];

		//extensive suitability check before doing anything with the file…
		if (($_FILES['upload'] == "none") OR (empty($_FILES['upload']['name'])) ){
			$message = "No file uploaded.";
		} else if ($_FILES['upload']["size"] == 0) {
			$message = "The file is of zero length.";
		} else if (($_FILES['upload']["type"] != "image/pjpeg") AND ($_FILES['upload']["type"] != "image/jpeg") AND ($_FILES['upload']["type"] != "image/png")) {
			$message = "The image must be in either JPG or PNG format. Please upload a JPG or PNG instead.";
		} else if (!is_uploaded_file($_FILES['upload']["tmp_name"])) {
			$message = "You may be attempting to hack our server. We’re on to you; expect a knock on the door sometime soon.";
		} else {
			$meta 		= array('size'=>'800x600');
			$f_image	= $this->upload_model->proc_img_articulo('upload','articulos', $meta['size']);
			$url = "";
			if($f_image['status']){
				$pd_obj = array(
					'src'			=> $f_image['file']
				);
				$url = base_url()."assets/media/".$this->modulo."/".$f_image['file'];
			}else{
				$message = $f_image['error'];
			}

			/*
			$message = "";
			$move = @ move_uploaded_file($_FILES['upload']['tmp_name'], $url);
			if(!$move)
			{
			 $message = "Error moving uploaded file. Check the script is granted Read/Write/Modify permissions.";
			}
			$url = "../" . $url;
			*/
		}
		$funcNum = $_GET['CKEditorFuncNum'] ;
		echo "<script type=\"text/javascript\">window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', '$message');</script>";
	}

	function testIdLote(){
	    echo $this->pedidos_model->genera_lote();
    }

    function get_rango_descuento_volumen($data){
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

    function get_serie_tipo($tipo){
        $this->admin_model->checkLogin();
        echo json_encode(getSerieTipo($tipo));
    }

    function crear_movimiento($obj,$cab,$items,$tipo){

        /***************************************
         * CREAMOS LA CABECERA DEL MOVIMIENTO
         ***************************************/
        $tipo_comprobante                   = $cab['tipo_comprobante'];
        $ajuste                             = -1; // RESTA INSUMOS DE EXISTENCIA (ESPECIALIDADES FARMACEUTICAS)
        $cabecera['fecha_hora']             = date('Y-m-d H:i:s');
        $cabecera['tipos_movimientos_id']   = $tipo;
        $cabecera['ventas_cab_id']          = $obj['id'];
        $cabecera['tipo_comprobante']       = $tipo_comprobante;
        $cabecera['serie_comprobante']      = $cab['serie_comprobante'];
        $cabecera['nro_comprobante']        = $cab['nro_comprobante'];
        $cabecera['clientes_id']            = $cab['cid'];
        $cabecera['depositos_id']           = $this->depositos_model->get_id_deposito('Especialidades Farmaceuticas');

        $movimiento = new CabeceraMovimiento($cabecera);
        $q = $this->movimientos_model->addCabecera($movimiento->toArray());

        if($q['status']):

            /***************************************
             * DETALLE
             ***************************************/
            $orden = 1;
            foreach ($items as $item):
                $mid = ($item->getMedidasId() > 0) ? $item->getMedidasId() : null;
                $estante = $item->getEstantesDetId();
                if($estante == null):
                    $estante = $this->movimientos_model->getContenedorProductoDeposito($item->getId(),$movimiento->getDepositosId());
                endif;
                $this->movimientos_model->addDetalle(
                    $q['id'],
                    $item->getId(),
                    $ajuste * $item->getCantidad(),
                    $ajuste * $item->getCantidad(),
                    $orden,
                    $mid
                );
                $this->movimientos_model->addExistenciaDeposito(
                    $cabecera['depositos_id'],
                    $ajuste * $item->getCantidad(),
                    $item->getId(),
                    $mid,
                    $estante,
                    $q['id']
                );
                $this->productos_model->update_cantidad_producto($item->getId());
                $orden++;
            endforeach;

        endif;
    }

}
/* End of file ventas.php */

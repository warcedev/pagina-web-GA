<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Servicios extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	servicios.php
	 * Descripción:	Controlador de servicios del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/servicios";
	var $modulo			= "servicios";

	public function __construct()
	{
    	parent::__construct();

		//MODELOS
		$this->load->model('servicios_model');
		$this->load->model('tags_model');
		$this->load->model('upload_model');
		$this->load->model('galerias_model');
		$this->load->model('departamentos_model');
		$this->load->model('estados_model');
		$this->load->model('usuarios_model');
		$this->load->model('mensajes_model');
		$this->load->model('email_model');
		$this->load->model('calendarios_model');
		$this->load->model('eventos_model');

		// VARIABLES
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Listado de servicios";
		$this->data['current']		= 'servicios';
		$this->data['modulo']		= "servicios";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['tipos']		= $this->servicios_model->get_servicios_type();
		$this->data['tipos_campo']	= $this->servicios_model->get_tipos_campo();
		$this->data['dptos'] 		= $this->departamentos_model->get_departamentos();
		$this->data['estados'] 		= $this->estados_model->get_estados();
		$this->data['cals']			= $this->calendarios_model->get_calendarios();
		$this->data['cols']			= array( 'id','titulo','solicitudes','tipo','acciones' );
		$this->data['modals'] 		= $this->load->view('backend/inc/modals',$this->data,true);
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['edit']			= false;
		$this->js['view'] 			= false;
		$this->js['tipoCampo'] 		= false;
		$this->js['media']			= $this->data['media'];
		$this->js['base_modulo']	= $this->base_modulo;
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';
		$this->js['base_modulo']	= $this->base_modulo;
		
		checkPermiso($this->data['current']);

		//INICIO SESSION?
		$this->admin_model->checkLogin();

	}

	public function index()
	{
		
		$this->data['js'] = $this->load->view('backend/js/servicios',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}
	
	public function tipocampos()
	{
		$this->data['header']		= "Listado de campos";
		$this->data['cols']		= array( 'id','tipo','acciones' );
		$this->data['modals'] 	= $this->load->view('backend/inc/modals',null,true);
		$this->data['current']	= 'opciones';
		$this->js['ajax_url']	= base_url().$this->base_modulo.'/listartipos';
		$this->data['js'] 		= $this->load->view('backend/js/servicios',$this->js,true);
		$this->data['sidebar'] 	= $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/tipocampos');
		$this->load->view('backend/inc/footer');
	}

	public function solicitudes($sid)
	{
		$this->js['ajax_url']	= base_url().$this->base_modulo.'/listarsolicitudes/'.$sid;
		$this->data['header']	= "Listado de solicitudes";
		$this->data['cols']		= array( 'id','solicitante','fecha','servicio','acciones' );
		$this->data['modals'] 	= $this->load->view('backend/inc/modals',null,true);
		$this->data['current']	= 'servicios';
		$this->data['js'] 		= $this->load->view('backend/js/servicios',$this->js,true);
		$this->data['sidebar'] 	= $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/solicitudes');
		$this->load->view('backend/inc/footer');
	}

	public function filtrar($tag)
	{
		$this->js['ajax_url']	= base_url().$this->base_modulo.'/listar/'.$tag;
		$this->data['js'] 		= $this->load->view('backend/js/servicios',$this->js,true);
		$this->data['sidebar'] 	= $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index_filtered');
		$this->load->view('backend/inc/footer');
	}

	public function listar($filter = false)
	{
		if(!$filter):
			echo $this->servicios_model->get_data();
		else:
			echo $this->servicios_model->get_data_filtered($filter);
		endif;
		
	}
	
	public function nuevo()
	{
		$this->carga_validacion();
		if (checkPermisoCrear($this->data['modulo'])) {	
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(cleanMessage(validation_errors())){
					$this->data['output'] = array('tipo'=>1,'msg'=>(cleanMessage(validation_errors())));
				}
				$this->session->set_flashdata($this->data['output']);
				$this->index();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$cid		= 0;
				$ex_fields	= array('img-articulo','files','archivos','submit','hour','minute','_fieldName_');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch ($key) {
							case 'from'         	: $from = $var; break;
							case 'from-when'    	: $fromWhen = $var; break;
							case 'to'           	: $to = $var; break;
							case 'to-when'      	: $toWhen = $var; break;
							case 'tags'				: break;
							case 'tag'				: break;
							case 'fields'			: break;
							case 'titulo'			: $debug[$key]	= $var; $evento['title'] = $var; break;
							case 'fecha'			: $debug[$key]	= formatoFechaDB($var); break;
							case 'calendarios_id'	: $cid = $var; break; 
							default					: $debug[$key]	= $var; break;
						}
					}
				}

				// SETEAMOS FECHA DE VALIDADEZ
				$debug['activo_desde'] = formatoFechaDB($from)." ".$fromWhen;
				$debug['activo_hasta'] = formatoFechaDB($to)." ".$toWhen;

				// CREAMOS EL SERVICIO
				$q = $this->servicios_model->add($debug);

				// CREAMOS EL EVENTO
				/*
				$evento['start'] = $this->_formatDate($from, $fromWhen);
				$evento['end'] = (strlen($to . $toWhen) > 0) ? $this->_formatDate($to, $toWhen) : 0;
				$evento['url'] = base_url()."servicios/";
				$qe = $this->eventos_model->add($evento);
				$se = array();
				$se['eventos_id']= $qe['id'];
				$se['servicios_id']= $q['id'];
				$qse = $this->servicios_model->addevento($se);
				*/

				$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
				if($q['status']){

					// ASOCIAMOS EL SERVICIO AL CALENDARIO
					if($cid != 0){
						$this->servicios_model->set_calendario_servicio($cid,$q['id']);
					}					
					
					// PROCESAMOS LOS TAGS
					if($this->input->post('tag')){
						foreach($this->input->post('tag') as $tid){
							$this->tags_model->add_tag_objeto($q['id'],$tid,$this->modulo);
						}
					}

					// PROCESAMOS LOS CAMPOS
					if($this->input->post('fields')){
						$fields = json_decode($this->input->post('fields'));
						foreach($fields as $field){
							$this->servicios_model->add_campo_servicio($field->type,$q['id'],$field);
						}
					}

					$size = array('thumb'=>unserialize(ART_THUMB),'big'=>unserialize(ART_IMG));
					$this->galerias_model->set_galeria($this->modulo,$q['id'],array2Object($size));
					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));

				}
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());
			}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
			$this->index();
		}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('No tiene permiso para realizar esa acción'));
			$this->session->set_flashdata($this->data['output']);
			$this->index();
		}
	}
	
	private function _formatDate($date,$time)
	{
        $vDate = implode('-',array_reverse(explode('/',$date)));
		return strtotime($vDate." ".$time)*1000;
	}

	function carga_validacion()
	{
		// VALIDACION
		$this->form_validation->set_rules('titulo', 'Título', 'trim|required');
		$this->form_validation->set_rules('texto', 'Texto', 'trim|required');
		// FIN VALIDACION
	}
	
	function carga_validacion_tipo()
	{
		// VALIDACION
		$this->form_validation->set_rules('nombre', 'Nombre', 'trim|required');
		// FIN VALIDACION
	}

	function carga_validacion_item()
	{
		// VALIDACION
		$this->form_validation->set_rules('descripcion', 'Descripción', 'trim|required');
		// FIN VALIDACION
	}

	function carga_validacion_guardar()
	{
		// VALIDACION
		$this->form_validation->set_rules('sid', 'ID del Servicio', 'trim|required');
		$this->form_validation->set_rules('uid', 'ID del Usuario', 'trim|required');
		// FIN VALIDACION
	}

	function editar($id)
	{
		$this->data['header'] = "Editar Artículo";
		$this->carga_validacion();
		if (checkPermisoCrear($this->data['modulo'])) {	
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(cleanMessage(validation_errors())){
					$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode(cleanMessage(validation_errors())));
					$this->data['id'] = $id;
			  	}
				$this->session->set_flashdata($this->data['output']);
				$this->load_edit_view();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$meta		= array();
				$ex_fields	= array('img-articulo','files','archivos','submit','hour','minute','_fieldName_');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'from'         	: $from = $var; break;
							case 'from-when'    	: $fromWhen = $var; break;
							case 'to'           	: $to = $var; break;
							case 'to-when'      	: $toWhen = $var; break;
							case 'tags'				: break;
							case 'tag'				: break;
							case 'fields'			: break;
							case 'titulo'			: $debug[$key]	= $var; $evento['title'] = $var; break;
							case 'fecha'			: $debug[$key]	= formatoFechaDB($var); break;
							case 'calendarios_id'	: $evento[$key] = $var; break; 
							default					: $debug[$key]	= $var; break;
						}
					}
				}
				$e=$this->servicios_model->get_eventos_servicio($id);
				// SETEAMOS FECHA DE VALIDADEZ
				$debug['activo_desde'] = formatoFechaDB($from)." ".$fromWhen;
				$debug['activo_hasta'] = formatoFechaDB($to)." ".$toWhen;

				$q = $this->servicios_model->edit($debug,$id);

				$evento['start'] = $this->_formatDate($from, $fromWhen);
				$evento['end'] = (strlen($to . $toWhen) > 0) ? $this->_formatDate($to, $toWhen) : 0;
				$evento['url'] = base_url()."servicios/";
				$qe = $this->eventos_model->edit($evento,$e['eventos_id']);

				// GUARDAMOS LOS DATOS
				$this->data['output'] = array('tipo'=>1,'msg'=>('Ocurrió un error al actualizar los datos!'));
				if($q['status']){

					// PROCESAMOS LOS TAGS
					$this->tags_model->delete_tags_objeto($id,$this->modulo);
					if($this->input->post('tag')){
						foreach($this->input->post('tag') as $tid){
							$this->tags_model->add_tag_objeto($id,$tid,$this->modulo);
						}
					}

					// PROCESAMOS LOS CAMPOS
					if($this->input->post('fields')){
						$this->servicios_model->delete_campos_servicio($id);
						$fields = json_decode($this->input->post('fields'));
						foreach($fields as $field){
							$this->servicios_model->add_campo_servicio($field->type,$id,$field);
						}
					}

					$size = array('thumb'=>unserialize(ART_THUMB),'big'=>unserialize(ART_IMG));
					$this->galerias_model->set_galeria($this->modulo,$id,array2Object($size));

					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));

				}
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());
			}
		}else{
			if(isset($id)){ $this->load_form_data($id); }
			$this->load_edit_view();
		}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('No tiene permiso para realizar esa acción'));
			$this->session->set_flashdata($this->data['output']);
			$this->index();
		}
	}

	function load_form_data_solicitud($id)
	{
		//	OBTENEMOS LOS DATOS DE LA SOLICITUD
		$q = $this->servicios_model->get_solicitud($id);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$solicitud = array();
				foreach($row as $key => $value){
					switch($key){
						default: $solicitud[$key] = $value; break;
					}
				}
			}
		}
		// OBTENEMOS LOS DATOS DEL FORMULARIO
		$q = $this->servicios_model->get($solicitud['sid']);
		$post = array();
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				foreach($row as $key => $value){
					switch($key){
						default: $post[$key] = $value; break;
					}
				}
			}
		}
		// OBTENEMOS LOS ITEMS DE LA GALERIA
		$items = $this->galerias_model->get_galeria_tipo($solicitud['sid'],$this->modulo);

		$this->js['archivos']		= $items;
		$this->data['seguimiento']	= $this->servicios_model->get_seguimiento_solicitud($id);
		$this->data['solicitud']	= $solicitud;
		$this->data['sdata']		= json_decode($solicitud['data']);
		$this->data['tags']			= $this->tags_model->get_tags_by_objeto($solicitud['sid'],$this->modulo);
		$this->data['campos']		= $this->servicios_model->get_campos_servicio($solicitud['sid']);
		$this->data['data']			= $post;
		$this->data['items']		= $items;
		$this->data['id'] 			= $id;

		//var_dump($this->data['sdata']);
	}

	function load_form_data($id)
	{
		// OBTENEMOS LOS DATOS DEL ITEM A EDITAR
		$q = $this->servicios_model->get($id);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						default: $post[$key] = $value; break;
					}
				}
			}
		}

		// OBTENEMOS LOS ITEMS DE LA GALERIA
		$items = $this->galerias_model->get_galeria_tipo($id,$this->modulo);

		$this->js['archivos']		= $items;
		$this->data['tags']			= $this->tags_model->get_tags_by_objeto($id,$this->modulo);
		$this->data['campos']		= $this->servicios_model->get_campos_servicio($id);
		$this->data['cid']			= $this->servicios_model->get_calendario_servicio($id);
		$this->data['data']			= $post;
		$this->data['items']		= $items;
		$this->data['id'] 			= $id;
	}

	function load_edit_view()
	{
		$this->js['edit'] = true;
		$this->data['js'] = $this->load->view('backend/js/servicios',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}

	function load_view()
	{
		$this->js['edit'] = true;
		$this->js['view'] = true;
		$this->data['js'] = $this->load->view('backend/js/servicios',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/ver');
		$this->load->view('backend/inc/footer');
	}

	function load_view_cargar()
	{
		$this->js['edit'] = true;
		$this->js['view'] = true;
		$this->data['js'] = $this->load->view('backend/js/servicios',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/cargar');
		$this->load->view('backend/inc/footer');
	}

	function activar($id)
	{
		$this->servicios_model->set_status($id,1);
		$this->data['output'] = array('tipo' => 2, 'msg' => ('Elemento activado!'));
		$this->session->set_flashdata($this->data['output']);
		redirect(base_url().$this->base_modulo);
	}

	function desactivar($id)
	{
		$this->servicios_model->set_status($id,0);
		$this->data['output'] = array('tipo' => 2, 'msg' => ('Elemento desactivado!'));
		$this->session->set_flashdata($this->data['output']);
		redirect(base_url().$this->base_modulo);
	}

	function eliminar($id)
	{
		if($this->servicios_model->delete($id)) {
			$this->data['output'] = array('tipo' => 2, 'msg' => ('El ítem fue correctamente eliminado!'));
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('No se pudo eliminar el objeto!'));
		}
		$this->session->set_flashdata($this->data['output']);
		redirect(base_url().$this->base_modulo);
	}

	// DATOS SERVICIO

	public function guardar($id)
	{
		$this->carga_validacion_guardar();
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(cleanMessage(validation_errors())){
					$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode(cleanMessage(validation_errors())));
					$this->data['id'] = $id;
				}
				$this->session->set_flashdata($this->data['output']);
				$this->load_edit_view();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$postdata	= array();
				$ex_fields	= array('submit','hour','minute');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'sid'	: $postdata['sid'] = $var; break;
							case 'uid'	: $postdata['uid'] = $var; break;
							default		: $debug[$key]	= $var; break;
						}
					}
				}

				// SETEAMOS FECHA DE VALIDADEZ
				$postdata['data'] = json_encode($debug);
				$postdata['registro'] = date('Y-m-d H:i:s');

				$q = $this->servicios_model->save($postdata);

				// GUARDAMOS LOS DATOS
				$this->data['output'] = array('tipo'=>1,'msg'=>('Ocurrió un error al guardar el formulario!'));
				if($q['status']){
					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
				}
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());
			}
		}else{
			if(isset($id)){ $this->load_form_data($id); }
			$this->load_edit_view();
		}
	}

	public function guardarSeguimiento($id)
	{
		$this->carga_validacion_guardar();
		if (checkPermisoCrear($this->data['modulo'])) {	
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(cleanMessage(validation_errors())){
					$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode(cleanMessage(validation_errors())));
					$this->data['id'] = $id;
				}
				$this->session->set_flashdata($this->data['output']);
				$this->load_edit_view();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$postdata	= array();
				$seguimiento = array('sid'=>$id);
				$ex_fields	= array('submit','hour','minute');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'fuid'					: $fuid = $var; break;
							case 'id'					: $fid = $var; break;
							case 'sid'					: $sid = $var; break;
							case 'uid'					: $postdata['uid'] = $seguimiento['uid'] = $var;  break;
							case 'id_estados_actual' 	: $seguimiento['id_estados_actual'] = $var; break;
							case 'texto' 				: $seguimiento['texto'] = $var; break;
							case 'id_estados_nuevo' 	: $seguimiento['id_estados_nuevo'] = $var; $postdata['id_estados'] = $var; break;
							default						: $debug[$key] = $var; break;
						}
					}
				}

				// GUARDAMOS LOS DATOS
				$postdata['data'] = json_encode($debug);

				/*var_dump($debug);
				var_dump($seguimiento);*/

				$q = $this->servicios_model->saveSeguimiento($fid,$postdata);

				if($seguimiento['id_estados_actual'] != $seguimiento['id_estados_nuevo']){
					$this->servicios_model->set_estado($seguimiento);
				}

				// CARGAMOS EL EVENTO AL CALENDARIO SI EL CAMBIO DE ESTADO ES CONFIRMADO (2)
				$servicio = false;
				$calendario = $this->servicios_model->get_calendario_servicio($sid);
				if($calendario['status']){
					if($seguimiento['id_estados_nuevo'] == 2){
						$evento = array();
						$from = $to = '';
						$fromWhen = $toWhen = '';
						foreach($debug as $value):
							if(preg_match('/^[0-9]{1,2}\/[0-9]{1,2}\/[0-9]{4}$/',$value)){
								$from = formatoFechaDB($value);
							}else if (preg_match('/^[0-9]{1,2}:[0-9]{1,2}$/',$value)){
								$fromWhen = $value;
							}
						endforeach;
						if(strlen($from) > 0 && strlen($fromWhen) > 0){

							$servicio = $this->servicios_model->get($sid);
							$servicio = $servicio->result()[0];
							$user = $this->get_contactos($fuid);
							$user = array2Object($user[0]);
							$evento['start'] = $this->_formatDate($from, $fromWhen);
							$evento['end'] = (strlen($to . $toWhen) > 0) ? $this->_formatDate($to, $toWhen) : 0;
							$evento['title'] = $user->name.' - '.$calendario['desc'];
							$evento['body'] = 'Evento confirmado en el calendario '.$calendario['desc']." del servicio [".$servicio->titulo."]";
							$evento['calendarios_id'] = $calendario['cid'];
							$this->eventos_model->add($evento);
							
						}
					}
				}

				// NOTIFICACION - EMAIL
				$postdata['id'] = $id;
				$destinatarios['to'] = $this->get_contactos($postdata['uid']);
				$destinatarios['cc'] = $this->get_contactos($fuid);
				$destinatarios['bcc'] = array();

				$this->notificar($destinatarios,$postdata);

				// NOTIFICACON - BROWSER
				$sender = $this->usuarios_model->get_contacts_by_id($seguimiento['uid']);
				$urlMensaje = base_url().$this->base_modulo.'/versolicitud/'.$postdata['id'];
				$n = new Notificacion(
					'NOTIFICACION DE SERVICIO',
					NULL,
					date('Y-m-d H:i:s'),
					NOTI_SERVICIO,
					NULL,
					$urlMensaje
				);

				if($servicio){
					// CREAMOS UN MENSAJE PARA EL USUARIO
					$debug	= array(
						'fecha_hora_envio' 	=> date('Y-m-d H:i:s'),
						'uid_sender'		=> $postdata['uid'],
						'asunto'			=> 'NOTIFICACIÓN DE SERVICIO #'.$sid,
						'text'				=> "Evento confirmado en el calendario ".$calendario['desc']." del servicio [".$servicio->titulo."]"
					);
					$m = $this->mensajes_model->add($debug);

					if($m['status']){
						foreach($destinatarios as $key => $value):
							foreach($value as $row):

								$contact = array2Object($row);
								$this->mensajes_model->add_usuario_mensaje($m['id'],$contact->id,strtoupper($key));

								// AGREGAMOS LA ENTRADA AL PULL DE NOTIFICACIONES
								$n->setMensaje('Tienes un nuevo mensaje de '.$sender->nombre);
								$n->setUid($contact->id);
								$this->admin_model->add_notificacion($n);

							endforeach;
						endforeach;
					}
				}

				$this->data['output'] = array('tipo'=>1,'msg'=>('Ocurrió un error al guardar el formulario!'));
				if($q['status']){
					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
				}
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());
			}
		}else{
			if(isset($id)){ $this->load_form_data($id); }
			$this->load_edit_view();
		}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('No tiene permiso para realizar esa acción'));
			$this->session->set_flashdata($this->data['output']);
			$this->index();
		}
	}

	// MISCELANEOS

	function versolicitud($id){
		
		if(isset($id)){ 
			$this->load_form_data_solicitud($id);
			$this->load_view();
		}else{
			redirect($this->agent->referrer());
		}
		
	}

	function ver($id){
		
		if(isset($id)){ 
			$this->load_form_data($id);
			$this->load_view_cargar();
		}else{
			redirect($this->agent->referrer());
		}
		
	}
	
	function setOpcion(){
		$result = array('status'=>false,'msg'=>'no se enviaron datos!');
		if($this->input->post('pk') && $this->input->post('value')):
			$pk = $this->input->post('pk');
			$value = $this->input->post('value');
			$this->servicios_model->set_tipo_campo($pk,$value);
			$result = $this->servicios_model->set_tipo_campo($pk,$value);
		endif;
		echo json_encode($result);
	}

	function eliminarArchivo(){
		
		$output = array();
		if($this->galerias_model->removeObjeto($this->input->post('key'),'servicios')){
			$output = array('tipo' => 2, 'msg' => ('Elemento correctamente eliminado!'));
		}else{
			$output = array('tipo' => 1, 'msg' => ('Ocurrió un error al eliminar el elemento!'));
		}
		echo json_encode($output);
	}
	
	function desactivarCaducos(){
		echo $this->servicios_model->desactivarCaducos();
	}
	
	function eliminarSolicitud($sid){
		$output = array('tipo' => 1, 'msg' => ('Ocurrió un error al eliminar el elemento!'));
		$param = xss_clean($sid);
		if($this->servicios_model->delete_formulario($param)){
			$output = array('tipo' => 2, 'msg' => ('Elemento correctamente eliminado!'));
			$this->session->set_flashdata($output);
		}
		redirect($this->agent->referrer());

	}
	
	//SOLICITUDES
	
	public function listarsolicitudes($sid,$filter = false)
	{
		echo $this->servicios_model->get_data_solicitudes($sid);

	}
	
	// TIPOS DE CAMPOS

	public function listartipos($filter = false)
	{
		echo $this->servicios_model->get_data_tipos();


	}

	public function nuevoTipo()
	{
		$this->carga_validacion_tipo();
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(cleanMessage(validation_errors())){
					$this->data['output'] = array('tipo'=>1,'msg'=>(cleanMessage(validation_errors())));
				}
				$this->session->set_flashdata($this->data['output']);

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
				$q = $this->servicios_model->addtipo($debug);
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

		}
	}

	public function editarTipoCampo($id)
	{
		$this->data['header'] = "Editar tipo de campo";
		$this->carga_validacion_tipo();
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(cleanMessage(validation_errors())){
					$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode(cleanMessage(validation_errors())));
					$this->data['id'] = $id;
				}
				$this->session->set_flashdata($this->data['output']);
				$this->load_edit_view_tipo_campo();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$meta		= array();
				$ex_fields	= array('submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							default : $debug[$key]	= $var; break;
						}
					}
				}

				$q = $this->servicios_model->edit_tipo_campo($debug,$id);

				// GUARDAMOS LOS DATOS
				if($q['status']){
					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
				}else{
					$this->data['output'] = array('tipo'=>1,'msg'=>('Ocurrió un error al actualizar los datos!'));
				}
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());
			}
		}else{
			if(isset($id)){ $this->load_form_data_tipo_campo($id); }
			$this->load_edit_view_tipo_campo();
		}
	}

	public function load_form_data_tipo_campo($id)
	{
		// OBTENEMOS LOS DATOS DEL ITEM A EDITAR
		$q = $this->servicios_model->get_tipo_campo($id);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						default: $post[$key] = $value; break;
					}
				}
			}
		}
		
		$this->data['data']			= $post;
		$this->data['id'] 			= $id;
	}

	function load_edit_view_tipo_campo()
	{
		$this->js['edit'] = true;
		$this->js['tipoCampo'] = true;
		$this->data['js'] = $this->load->view('backend/js/servicios',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar-tipocampos');
		$this->load->view('backend/inc/footer');
	}

	// NOTIFICACIONES

	function notificar($dest,$postdata)
	{
		if(count($dest) > 0 && count($postdata) > 0 ){

			$params = array2Object($postdata);
			$dest = array2Object($dest);
			$senderUser = $this->usuarios_model->get_contacts_by_id($this->session->userdata('uid'));
			$data = array(
				'name' 		=> NOTI_SRV_NAME,
				'from' 		=> NOTI_FROM,
				'subject' 	=> NOTI_SRV_SUBJECT,
				'title' 	=> NOTI_SRV_TITLE." de ".$senderUser->nombre,
				'body'		=> 'Sigue el siguiente enlace para ver los detalles del servicio',
				'action' 	=> array2Object(
					array(
						'url'	=> base_url().$this->modulo.'versolicitud/'.$params->id,
						'label'	=>'Ver detalles de la solicitud'
					)
				)
			);
			$body = $this->load->view('mail/tpl',$data,true);
			$data = array2Object($data);
			$notificado = $this->email_model->send_mail_intranet($dest,$data,$body);

			// ---> FIN-MENSAJE
			if($notificado->status){
				$this->data['output'] = array( 'tipo' => 2, 'msg' => NOTI_MSG_OK );
			}else{
				$this->data['output'] = array('tipo' => 1, 'msg' => (NOTI_MSG_ERROR.' '.$notificado->msg));
			}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode(GENERIC_NO_POST));
		}

	}

	function get_contactos($userID) {
		$user = $this->usuarios_model->get_contacts_by_id($userID);
		$result[] = wrapUser($user);
		return $result;
	}

}
/* End of file servicios.php */

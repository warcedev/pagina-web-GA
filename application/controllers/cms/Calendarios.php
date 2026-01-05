<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Calendarios extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	calendarios.php
	 * Descripción:	Controlador de calendarios del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/calendarios";
	var $modulo			= "calendarios";

	public function __construct()
	{
    	parent::__construct();
		//MODELOS

		$this->load->model('calendarios_model');
		$this->load->model('tags_model');
		$this->load->model('upload_model');
		$this->load->model('galerias_model');
		//LIBRERIAS

		// VARIABLES
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Calendarios de la intranet";
		$this->data['current']		= 'eventos';
		$this->data['modulo']		= "calendarios";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['tipos']		= $this->calendarios_model->get_calendarios_type();
		$this->data['cols']			= array( 'id','titulo','act. desde','act. hasta','tipo','acciones' );
		$this->data['modals'] 		= $this->load->view('backend/inc/modals',$this->data,true);
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['edit']			= false;
		$this->js['view'] 			= false;
		$this->js['media']			= $this->data['media'];
		$this->js['base_modulo']	= $this->base_modulo;
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';
		$this->js['base_modulo']	= $this->base_modulo;
		//MEDIDAS-SLIDERS
		$this->data['medidas']		= unserialize(MEDIDAS);
		checkPermiso($this->data['current']);
    }

	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['js'] = $this->load->view('backend/js/calendarios',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->calendarios_model->get_data();
	}

	public function nuevo()
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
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
				$ex_fields	= array('img-articulo','files','archivos','hour','minute','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch ($key) {
							case 'from'         : $from = $var; break;
							case 'from-when'    : $fromWhen = $var; break;
							case 'to'           : $to = $var; break;
							case 'to-when'      : $toWhen = $var; break;
							case 'tags'			: break;
							case 'tag'			: break;
							case 'titulo'		: $debug[$key]	= $var; break;
							case 'fecha'		: $debug[$key]	= implode('/',array_reverse(explode('/',$var))); break;
							default				: $debug[$key]	= $var; break;
						}
					}
				}

				// SETEAMOS FECHA DE VALIDADEZ
				$debug['activo_desde'] = formatoFechaDB($from)." ".$fromWhen;
				$debug['activo_hasta'] = formatoFechaDB($to)." ".$toWhen;

				// CREAMOS EL ARTICULO
				$q = $this->calendarios_model->add($debug);
				if($q['status']){

					// PROCESAMOS LOS TAGS
					if($this->input->post('tag')){
						foreach($this->input->post('tag') as $tid){
							$this->tags_model->add_tag_calendario($q['id'],$tid);
						}
					}

					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
					$this->session->set_flashdata($this->data['output']);

				}else{

					$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
					$this->session->set_flashdata($this->data['output']);

				}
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

	function carga_validacion()
	{
		// VALIDACION
		$this->form_validation->set_rules('titulo', 'Título', 'trim|required');
		$this->form_validation->set_rules('texto', 'Texto', 'trim|required');
		// FIN VALIDACION
	}

	function carga_validacion_item()
	{
		// VALIDACION
		$this->form_validation->set_rules('descripcion', 'Descripción', 'trim|required');
		// FIN VALIDACION
	}

	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Calendario";
		$this->carga_validacion();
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
				$ex_fields	= array('submit','hour','minute');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'from'         : $from = $var; break;
							case 'from-when'    : $fromWhen = $var; break;
							case 'to'           : $to = $var; break;
							case 'to-when'      : $toWhen = $var; break;
							case 'tags'			: break;
							case 'tag'			: break;
							case 'titulo'		: $debug[$key]	= ($var); break;
							case 'fecha'		: $debug[$key]	= formatoFechaDB($var); break;
							default				: $debug[$key]	= $var; break;
						}
					}
				}

				// SETEAMOS FECHA DE VALIDADEZ
				$debug['activo_desde'] = formatoFechaDB($from)." ".$fromWhen;
				$debug['activo_hasta'] = formatoFechaDB($to)." ".$toWhen;

				$q = $this->calendarios_model->edit($debug,$id);

				// GUARDAMOS LOS DATOS
				if($q['status']){

					// PROCESAMOS LOS TAGS
					$this->tags_model->delete_tags_calendario($id);
					if($this->input->post('tag')){
						foreach($this->input->post('tag') as $tid){
							$this->tags_model->add_tag_calendario($id,$tid);
						}
					}

					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
					$this->session->set_flashdata($this->data['output']);

				}else{

					$this->data['output'] = array('tipo'=>1,'msg'=>('Ocurrió un error al actualizar los datos!'));
					$this->session->set_flashdata($this->data['output']);

				}
				redirect($this->agent->referrer());
			}
		}else{
			if(isset($id)){ $this->load_form_data($id); }
			$this->load_edit_view();
		}
	}

	public function load_form_data($id)
	{
		// OBTENEMOS LOS DATOS DEL ITEM A EDITAR
		$q = $this->calendarios_model->get($id);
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
		$items = array();

		$this->js['archivos']		= $items;
		$this->js['cid']			= $id;
		$this->data['tags']			= $this->tags_model->get_tags_by_calendario($id);
		$this->data['data']			= $post;
		$this->data['items']		= $items;
		$this->data['id'] 			= $id;
	}

	function load_edit_view()
	{
		$this->js['edit'] = true;
		$this->data['js'] = $this->load->view('backend/js/calendarios',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}

	function load_view()
	{
		$this->js['edit'] = true;
		$this->js['view'] = true;
		$this->data['js'] = $this->load->view('backend/js/calendarios',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/ver');
		$this->load->view('backend/inc/footer');
	}

	function activar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->calendarios_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}

	function desactivar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->calendarios_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}

	function eliminar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->calendarios_model->delete($id))
		{
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);
		}
	}

	function eliminarItem($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->galerias_model->removeObjeto($id,'sliders')){
			$this->data['output'] = array('tipo' => 2, 'msg' => ('Elemento correctamente eliminado!'));
			$this->session->set_flashdata($this->data['output']);
			redirect($this->agent->referrer());
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al eliminar el elemento!'));
			$this->session->set_flashdata($this->data['output']);
			redirect($this->agent->referrer());
		}
	}

	//MISCELANEOS
	
	function ver($id){
		
		if(isset($id)){ 
			$this->load_form_data($id);
			$this->load_view();
		}else{
			redirect($this->agent->referrer());
		}
		
	}

	function eliminarArchivo(){
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$output = array();
		if($this->galerias_model->removeObjeto($this->input->post('key'),'articulos')){
			$output = array('tipo' => 2, 'msg' => ('Elemento correctamente eliminado!'));
		}else{
			$output = array('tipo' => 1, 'msg' => ('Ocurrió un error al eliminar el elemento!'));
		}
		echo json_encode($output);
	}

	function desactivarCaducos(){
		echo $this->calendarios_model->desactivarCaducos();
	}

}
/* End of file calendarios.php */

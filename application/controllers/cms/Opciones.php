<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Opciones extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	opciones.php
	 * Descripción:	Controlador de opciones del cms
	 */
	 
	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/opciones";
	var $modulo			= "opciones";

	public function __construct()
	{
    	parent::__construct();
		//MODELOS
		$this->load->model('admin_model');
		$this->load->model('opciones_model');
		$this->load->model('upload_model');
		//LIBRERIAS
		$this->load->library('class_upload');
		//VARIABLES
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Parametrizaciones del sistema";
		$this->data['current']		= 'opciones';
		$this->data['modulo']		= "modulos";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['cols']			= array( 'id','Parámetro','Valor','acciones' );
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['edit']			= false;
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';

		checkPermiso($this->data['current']);
    }
	
	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['modals'] = $this->load->view('backend/inc/modals',null,true);
		$this->data['js'] = $this->load->view('backend/js/opciones',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}
	
	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->opciones_model->get_data();
	}
	
	public function nuevo()
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->carga_validacion();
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
				$ex_fields	= array('submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							default				: $debug[$key] = $var; break;
						}
					}
				}
				// LOGO-HEADER
				$q = $this->opciones_model->add($debug);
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
	
	function carga_validacion()
	{
		// VALIDACION
		$this->form_validation->set_rules('value', 'Valor', 'trim|required');
		$this->form_validation->set_rules('name', 'Nombre parámetro', 'trim|required');
		// FIN VALIDACION
	}
	
	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Parametro";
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
				$ex_fields	= array('img-logo','img-header','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							default				: $debug[$key] = $var; break;
						}
					}
				}
				// LOGO-HEADER
				if($query = $this->opciones_model->edit($debug,$id)){	
					$this->data['output'] = array('tipo'=>2,'msg'=>utf8_encode('Datos correctamente actualizados!'));
					$this->session->set_flashdata($this->data['output']);
					redirect($this->agent->referrer());
				}else{
					$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode('Ocurrió un error al actualizar los datos!'));
					$this->session->set_flashdata($this->data['output']);
					redirect($this->agent->referrer());
				}
			}
		}else{		
			if(isset($id)){ $this->load_form_data($id); }
			$this->load_edit_view();
		}
	}
	
	public function load_form_data($id)
	{
		// OBTENEMOS LOS DATOS DEL ITEM A EDITAR
		$query = $this->opciones_model->get($id);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						case 'latitud': $post['lat']=$value; break;
						case 'longitud': $post['long']=$value; break;
						default:  $post[$key]=$value; break;
					}
				}	
			}	
		}
		$this->data['data'] = $post;
		$this->data['id'] = $id;
		$this->js['data'] = $post;
	}
	
	function load_edit_view()
	{
		$this->js['edit'] = true;
		$this->data['js'] = $this->load->view('backend/js/opciones',$this->js,true);
	}

	function activar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();		
		$this->opciones_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}
	
	function desactivar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();		
		$this->opciones_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}
	
	function eliminar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->opciones_model->delete($id)) {
			$this->data['output'] = array('tipo' => 2, 'msg' => ('El ítem fue correctamente eliminado!'));
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('No se pudo eliminar el objeto!'));
		}
		$this->session->set_flashdata($this->data['output']);
		redirect(base_url().$this->base_modulo);
	}
	
	function checkPermiso()
	{
		$permisos = $this->session->userdata('permisos');
		if(!$permisos[$this->data['current']]){
			redirect(base_url().'cms/main');	
		}
	}
}
/* End of file opciones.php */
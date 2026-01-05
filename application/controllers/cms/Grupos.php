<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Grupos extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	departamentos.php
	 * Descripción:	Controlador de departamentos del cms
	 */
	 
	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/grupos";
	var $modulo			= "grupos";
	
	public function __construct()
	{
    	parent::__construct();
		
		//MODELOS
		$this->load->model('departamentos_model');
		$this->load->model('usuarios_model');
		$this->load->model('grupos_model');
		$this->load->model('upload_model');
		
		// LIBRERIAS
		
		// VARIABLES
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Grupos";
		$this->data['current']		= 'mensajes';
		$this->data['modulo']		= "grupos";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['cols']			= array( 'nombre','acciones' );
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['edit']			= false;
		$this->js['view'] 			= false;
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';
		$this->js['base_modulo']	= $this->base_modulo;
		checkPermiso($this->data['current']);
    }
	
	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['js'] = $this->load->view('backend/js/mensajes',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}
	
	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->grupos_model->get_data($this->session->userdata('uid'));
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
				$ex_fields	= array('img-logo','submit');
				$debug['id_usuario'] = $this->session->userdata('uid');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'nombre'		: $debug[$key] = ucwords($var); break;
							case 'integrantes'	: break;
							default				: $debug[$key] = $var; break;
						}
					}
				}
				$q = $this->grupos_model->add($debug);
				if($q['status']){
					//PROCESAMOS LOS INTEGRANTES
					foreach($this->input->post('integrantes') as $tid){
						if (strpos($tid, '_') === 0) {

							$tid = (int) substr($tid, 1, strlen($tid)-1);
							$contacts = $this->usuarios_model->get_contacts_by_dpto($tid);
							
							foreach($contacts as $contact){
								$this->grupos_model->add_users($q['id'],$contact->id);
							}
						}else{
							$tid = (int) $tid;
							$user = $this->usuarios_model->get_contacts_by_id($tid);
							$this->grupos_model->add_users($q['id'],$user->id);
							
						}
					}

					$size = array('thumb'=>unserialize(DPTO_THUMB),'big'=>unserialize(DPTO_IMG));
					$this->galerias_model->set_galeria($this->modulo,$q['id'],array2Object($size));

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
		$this->form_validation->set_rules('nombre', 'Nombre', 'trim|required');
		// FIN VALIDACION	
	}
	
	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Grupo";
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
				$debug['id_usuario'] = $this->session->userdata('uid');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'nombre'		: $debug[$key] = ucfirst($var); break;
							case 'integrantes'	: break;
							default				: $debug[$key] = $var; break;
						}
					}
				}
				if($query = $this->grupos_model->edit($debug,$id)){

					$size = array('thumb'=>unserialize(DPTO_THUMB),'big'=>unserialize(DPTO_IMG));
					$this->grupos_model->delete_users($id);
					foreach($this->input->post('integrantes') as $tid){
						if (strpos($tid, '_') === 0) {
							$tid = substr($tid, 1, strlen($tid)-1);
							$contacts = $this->usuarios_model->get_contacts_by_dpto($tid);
							foreach($contacts as $contact){
								$this->grupos_model->add_users($id,$contact->id);
							}
						}else{
							$tid = (int) $tid;
							$user = $this->usuarios_model->get_contacts_by_id($tid);
							$this->grupos_model->add_users($id,$user->id);
							
						}
					}
					$this->data['output'] = array('tipo'=>2,'msg'=>utf8_encode('Datos correctamente actualizados!'));
					
				}else{
					
					$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode('Ocurrió un error al actualizar los datos!'));
					
				}
				$this->session->set_flashdata($this->data['output']);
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
		$query = $this->grupos_model->get($id);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					$post[$key] = $value;
				}	
			}	
		}
		// OBTENEMOS LOS ITEMS DE LA GALERIA
		

		$this->js['modulo']			= $this->modulo;
		
		$this->js['base_modulo']	= $this->base_modulo;
		$this->data['integrantes']				= $this->grupos_model->get_users($id);
		$this->data['data'] = $post;
		$this->data['id'] = $id;	
	}
	
	function load_edit_view()
	{
		$this->js['edit'] = true;
		$this->data['js'] = $this->load->view('backend/js/mensajes',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');	
	}
	
	function activar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();		
		$this->grupos_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}
	
	function desactivar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();		
		$this->grupos_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}
	
	function eliminar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->grupos_model->delete($id))
		{
			$this->grupos_model->delete_users($id);
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);	
		}
	}
	
	//MISCELANEOS

	function eliminarArchivo(){
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$output = array();
		if($this->galerias_model->removeObjeto($this->input->post('key'),$this->modulo)){
			$output = array('tipo' => 2, 'msg' => ('Elemento correctamente eliminado!'));
		}else{
			$output = array('tipo' => 1, 'msg' => ('Ocurrió un error al eliminar el elemento!'));
		}
		echo json_encode($output);
	}

	function getDepartamentos()
	{
		$data = array();
		if ($this->input->post()) {
			$search = $this->input->post('q');
			$data = $this->departamentos_model->get_dptos_by_search($search);
		}
		echo json_encode($data);
	}

}
/* End of file departamentos.php */
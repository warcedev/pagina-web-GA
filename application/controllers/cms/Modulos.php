<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @property $load
 * @property $input
 * @property Modulos_model $modulos_model
 * @property Admin_model $admin_model
 */
class Modulos extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	modulos.php
	 * Descripción:	Controlador de modulos del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/modulos";
	var $modulo			= "modulos";

	public function __construct()
	{
    	parent::__construct();
		
		// MODELOS
		$this->load->model('modulos_model');
		$this->load->model('upload_model');
		$this->load->model('galerias_model');
		
		// VARIABLES
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Modulos del sistema";
		$this->data['current']		= 'opciones';
		$this->data['modulo']		= "modulos";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['cols']			= array( 'id','descripcion','acciones' );
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';

		checkPermiso($this->data['current']);

    }

	public function index()
	{
		isLogged();
		$this->data['js'] = $this->load->view('backend/js/modulos',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	public function listar()
	{
		isLogged();
		echo $this->modulos_model->get_data();
	}

	public function nuevo()
	{
		// INICIO SESSION?
		isLogged();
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
				$debug			= array();
				$ex_fields	= array('img-categoria','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							default				: $debug[$key] = $var; break;
						}
					}
				}
				// GUARDAMOS LA CATEGORIA
				if($query = $this->modulos_model->add($debug)){
					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
					$this->session->set_flashdata($this->data['output']);
					redirect($this->agent->referrer());
				}else{
					$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
					$this->session->set_flashdata($this->data['output']);
					redirect($this->agent->referrer());
				}
			}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
			$this->index();
		}
	}

	function carga_validacion()
	{
		// VALIDACION
		$this->form_validation->set_rules('descripcion', 'Descripción', 'trim|required');
		// FIN VALIDACION
	}

	public function editar($id)
	{
		//INICIO SESSION?
		isLogged();
		$this->data['header'] = "Editar Modulo";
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
				$ex_fields	= array('img-categoria','img','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							default				: $debug[$key] = $var; break;
						}
					}
				}
				if($query = $this->modulos_model->edit($debug,$id)){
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
		$query = $this->modulos_model->get($id);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					$post[$key]=$value;
				}
			}
		}
		$this->data['data'] = $post;
		$this->data['id'] = $id;
	}

	function load_edit_view()
	{
		$this->data['js'] = $this->load->view('backend/js/modulos',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}

	function activar($id)
	{
		// INICIO SESSION?
		isLogged();
		$this->modulos_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}

	function desactivar($id)
	{
		// INICIO SESSION?
		isLogged();
		$this->modulos_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}

	function eliminar($id)
	{
		// INICIO SESSION?
		isLogged();
		// ELIMINAR TAGS ASOCIADOS A ARTICULOS
		// $this->modulos_model->delete_usuarios_tag($id);
		if($this->modulos_model->delete($id))
		{
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);
		}
	}

	// MISCELANEOS
    function getModulos()
    {
        $data = array();
        if ($this->input->post()) {
            $search = $this->input->post('q');
            $data = $this->modulos_model->get_modulos_by_search($search);
        }
        echo json_encode($data);
    }

}
/* End of file modulos.php */

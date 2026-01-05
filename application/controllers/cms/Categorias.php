<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Categorias extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	categorias.php
	 * Descripción:	Controlador de categorias del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/categorias";
	var $modulo			= "categorias";

	public function __construct()
	{
  	    parent::__construct();
		//MODELOS
		$this->load->model('categorias_model');
		$this->load->model('upload_model');
		$this->load->model('galerias_model');

		// VARIABLES
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Categorías del sistema";
		$this->data['current']		= 'catalogo';
		$this->data['modulo']		= "Categorías";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['cols']			= array( 'id','descripcion','superior','acciones' );
		$this->data['cats']			= $this->categorias_model->get_categorias_type(0);
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';
        $this->js['parents']		= array();

		checkPermiso($this->data['current']);
    }

	public function index()
	{
		$this->admin_model->checkLogin();
        $this->data['js'] = $this->load->view('backend/js/categorias',$this->js,true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/index');
        $this->load->view('backend/inc/footer');
	}

	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->categorias_model->get_data();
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
				$debug			= array();
				$ex_fields	= array('img-categoria','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
                            case 'scats'        : break;
							case 'descripcion'	: $debug[$key] = ($var); break;
							default				: $debug[$key] = $var; break;
						}
					}
				}
				// GUARDAMOS LA CATEGORIA
				if($query = $this->categorias_model->add($debug)){
					// PROCESAMOS LA GALERIA DE LA CATEGORIA
                    $size = array('thumb'=>unserialize(USR_THUMB),'big'=>unserialize(USR_IMG));
                    $this->galerias_model->set_galeria($this->modulo,$query['id'],array2Object($size));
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
		$this->form_validation->set_rules('descripcion', 'Descripción', 'trim|required');
		// FIN VALIDACION
	}

	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Categoría";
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
							case 'scats'        : break;
							case 'descripcion'	: $debug[$key] = ($var); break;
							default				: $debug[$key] = $var; break;
						}
					}
				}
				if($query = $this->categorias_model->edit($debug,$id)){

                    // PROCESAMOS LA GALERIA DE LA CATEGORIA
                    $size = array('thumb'=>unserialize(USR_THUMB),'big'=>unserialize(USR_IMG));
                    $this->galerias_model->set_galeria($this->modulo,$id,array2Object($size));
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
		$query = $this->categorias_model->get($id);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					$post[$key]=$value;
				}
			}
		}
        $this->js['parents'] = $this->categorias_model->get_parents($id);
		$this->data['data'] = $post;
		$this->data['id'] = $id;
	}

	function load_edit_view()
	{
		$this->data['js'] = $this->load->view('backend/js/categorias',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}

	function activar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->categorias_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}

	function desactivar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->categorias_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}

	function eliminar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->categorias_model->delete($id))
		{
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);
		}
	}

	// MISCELANEOS

    function getTags()
    {
        $data = array();
        if ($this->input->post()) {
            $search = $this->input->post('phrase');
            $data = $this->categorias_model->get_tags_by_search($search);
        }
        echo json_encode($data);
    }

}
/* End of file categorias.php */
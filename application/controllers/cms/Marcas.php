<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Marcas extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	Marcas.php
	 * Descripción:	Controlador de marcas del cms
	 */
	 
	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/marcas";
	var $modulo			= "marcas";
	var $out            = null;
	
	public function __construct()
	{
    	parent::__construct();

    	//MODELOS
		$this->load->model('marcas_model');
        $this->load->model('galerias_model');

		// VARIABLES
        $this->out                  = new Respuesta();
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Marcas";
		$this->data['current']		= "catalogo";
		$this->data['modulo']		= "Marcas";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['cols']			= array( 'id','nombre','descripcion','acciones' );
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';
        $this->js['edit']			= false;
        $this->js['view'] 			= false;
        $this->js['media']			= $this->data['media'];
        $this->js['base_modulo']	= $this->base_modulo;
        $this->js['modulo']	        = $this->modulo;

		checkPermiso($this->data['current']);
		
    }
	
	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['js'] = $this->load->view('backend/js/marcas',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}
	
	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->marcas_model->get_data();
	}
	
	public function nuevo()
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->carga_validacion();
		if(checkPermisoCrear($this->data['current'])) {
			if($this->input->post())
			{
				if($this->form_validation->run() == FALSE){
					if(cleanMessage(validation_errors())){
					    $this->out->setMsg(cleanMessage(validation_errors()));
					}
					$this->session->set_flashdata($this->out->toArray());
					$this->index();
				}else{			
					// PROCESAMOS LOS DATOS DEL FORM
					$debug		= array();
					$ex_fields	= array('img-categoria','submit');
					foreach($this->input->post() as $key => $var){
						if(!in_array($key,$ex_fields)){
							switch($key){
								default : $debug[$key] = $var; break;
							}
						}
					}
					// GUARDAMOS LA CATEGORIA
                    $this->out->setMsg(Respuesta::DEFAULT_MSG_NUEVO);
					if($query = $this->marcas_model->add($debug)){

                        $size = array('thumb'=>unserialize(MARCA_THUMB),'big'=>unserialize(MARCAS_IMG));
                        $this->galerias_model->set_galeria($this->modulo,$query['id'],array2Object($size));

					    $this->out->setTipo(Respuesta::SUCCESS);
					    $this->out->setMsg(Respuesta::MSG_NUEVO_OK);
					}
                    $this->session->set_flashdata($this->data['output']);
                    redirect($this->agent->referrer());
				}
			}else{
			    $this->out->setMsg(Respuesta::MSG_NO_DATA);
                $this->session->set_flashdata($this->out->toArray());
				$this->index();
			}
		}else{
            $this->out->setMsg(Respuesta::MSG_FORBIDDEN);
			$this->session->set_flashdata($this->out->toArray());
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
		$this->data['header'] = "Editar Marca";
		$this->carga_validacion();
		if (checkPermisoCrear($this->data['current'])) {
			if($this->input->post())
			{
				if($this->form_validation->run() == FALSE){
					if(cleanMessage(validation_errors())){
                        $this->out->setMsg(cleanMessage(validation_errors()));
						$this->data['id'] = $id;
				  	}
					$this->session->set_flashdata($this->out->toArray());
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
					if($query = $this->marcas_model->edit($debug,$id)){

                        $size = array('thumb'=>unserialize(MARCA_THUMB),'big'=>unserialize(MARCA_IMG));
                        $this->galerias_model->set_galeria($this->modulo,$id,array2Object($size));

                        $this->out->setTipo(Respuesta::SUCCESS);
                        $this->out->setMsg(Respuesta::MSG_EDITAR_OK);
					}

					$this->session->set_flashdata($this->out->toArray());
                    redirect($this->agent->referrer());
				}
			}else{		
				if(isset($id)){ $this->load_form_data($id); }
				$this->load_edit_view();
			}
		}else{
            $this->out->setMsg(Respuesta::MSG_FORBIDDEN);
            $this->session->set_flashdata($this->out->toArray());
			$this->index();
		}
	}
	
	public function load_form_data($id)
	{
		// OBTENEMOS LOS DATOS DEL ITEM A EDITAR
        $post = array();
		$query = $this->marcas_model->get($id);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					$post[$key]=$value;	
				}	
			}	
		}
        $items = $this->galerias_model->get_galeria_tipo($id,$this->modulo);
		$this->data['data'] = $post;
		$this->data['id'] = $id;
		$this->js['id'] 						= $id;
        $this->js['media']						= $this->data['media'];
        $this->js['base_modulo']				= $this->base_modulo;
        $this->js['archivos']					= $items;
	}
	
	function load_edit_view()
	{
		$this->data['js'] = $this->load->view('backend/js/marcas',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}
	
	function activar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();		
		$this->marcas_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}
	
	function desactivar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();		
		$this->marcas_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}
	
	function eliminar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->marcas_model->delete($id))
		{
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);	
		}
	}

	// MISCELANEOS

	function getMarcas()
	{
		$data = array();
		if ($this->input->post()) {
			$search = $this->input->post('q');
			$data = $this->marcas_model->get_marcas_by_search($search);
		}
		echo json_encode($data);
	}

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

}
/* End of file marcas.php */
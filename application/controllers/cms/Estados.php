<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Estados extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	estados.php
	 * Descripción:	Controlador de estados de servicios
	 */
	 
	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/estados";
	var $modulo			= "estados";
	var $out            = null;

	public function __construct()
	{
    	parent::__construct();

    	//MODELOS
		$this->load->model('admin_model');
		$this->load->model('opciones_model');
		$this->load->model('estados_model');
		$this->load->model('upload_model');

		//VARIABLES
		$this->out                  = new Respuesta();
        $this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Intranet - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Opciones del sistema";
		$this->data['current']		= 'opciones';
		$this->data['modulo']		= "estados";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['cols']			= array( 'id','estado','tipo','acciones' );
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->data['tipos_estado'] = array2Object(unserialize(TIPOS_ESTADOS));
		$this->js['edit']			= false;
		$this->js['estados']		= json_encode(unserialize(TIPOS_ESTADOS));
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';

		checkPermiso($this->data['current']);
    }
	
	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['modals'] = $this->load->view('backend/inc/modals',$this->data,true);
		$this->data['js'] = $this->load->view('backend/js/estados',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}
	
	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->estados_model->get_data();
	}
	
	public function nuevo()
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->carga_validacion();
        if (checkPermisoCrear($this->data['current'])) {
            if($this->input->post())
            {
                if($this->form_validation->run() == FALSE){
                    if(validation_errors()){
                        $this->out->setMsg(validation_errors());
                    }
                    $this->session->set_flashdata($this->out->toArray());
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
                    $q = $this->estados_model->add($debug);
                    if($q['status']){
                        $this->out->setTipo(Respuesta::SUCCESS);
                        $this->out->setMsg(Respuesta::MSG_NUEVO_OK);
                    }else{
                        $this->out->setMsg(Respuesta::DEFAULT_MSG_NUEVO);
                    }
                    $this->session->set_flashdata($this->out->toArray());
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
		//$this->form_validation->set_rules('value', 'Valor', 'trim|required');
		$this->form_validation->set_rules('nombre', 'Estado', 'trim|required');
		// FIN VALIDACION
	}
	
	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Parametro";
		$this->carga_validacion();
        if (checkPermisoCrear($this->data['current'])) {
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
		$this->load->view('cms/inc/header',$this->data);
		$this->load->view('cms/inc/sidebar');
		$this->load->view($this->base_modulo.'/editar');
		$this->load->view('cms/inc/nav');
		$this->load->view('cms/inc/footer');	
	}
	
	function activar($id)
	{
        $this->admin_model->checkLogin();
        if(checkPermisoCrear($this->data['current'])){
            $this->estados_model->set_status($id,1);
            redirect(base_url($this->base_modulo));
        }else{
            $this->out->setMsg(Respuesta::MSG_FORBIDDEN);
            $this->session->set_flashdata($this->out->toArray());
            redirect(base_url($this->base_modulo));
        }
	}
	
	function desactivar($id)
	{
        $this->admin_model->checkLogin();
        if(checkPermisoCrear($this->data['current'])){
            $this->estados_model->set_status($id,0);
            redirect(base_url($this->base_modulo));
        }else{
            $this->out->setMsg(Respuesta::MSG_FORBIDDEN);
            $this->session->set_flashdata($this->out->toArray());
            redirect(base_url($this->base_modulo));
        }
	}
	
	function eliminar($id)
	{
        $this->admin_model->checkLogin();
        if(checkPermisoEliminar($this->data['current'])){
            if($this->estados_model->delete($id)) {
                $this->out->setTipo(Respuesta::SUCCESS);
                $this->out->setMsg(Respuesta::MSG_ELIMINAR_OK);
            }else{
                $this->out->setMsg(Respuesta::DEFAULT_MSG_ELIMINAR);
            }
            $redirectUrl = base_url($this->base_modulo);
        }else{
            $this->out->setMsg(Respuesta::MSG_FORBIDDEN);
            $redirectUrl = base_url($this->base_modulo);
        }
        $this->session->set_flashdata($this->out->toArray());
        redirect($redirectUrl);
	}

	function checkPermiso()
	{
		$permisos = $this->session->userdata('permisos');
		if(!$permisos[$this->data['current']]){
			redirect(base_url().'cms/main');	
		}
	}
	
	function setEstado(){
		$result = array('status'=>false,'msg'=>'no se enviaron datos!');
		if($this->input->post('pk') && $this->input->post('value')):
			$pk = $this->input->post('pk');
			$value = $this->input->post('value');
			$result = $this->estados_model->set_estado($pk,$value);
		endif;
		echo json_encode($result);
	}

    function setEstadoTipo(){
        $result = array('status'=>false,'msg'=>'no se enviaron datos!');
        if($this->input->post('pk') && $this->input->post('value')):
            $pk = $this->input->post('pk');
            $value = $this->input->post('value');
            $result = $this->estados_model->set_estado_tipo($pk,$value);
        endif;
        echo json_encode($result);
    }
}
/* End of file estados.php */
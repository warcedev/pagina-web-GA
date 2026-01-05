<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Estantes extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	estantes.php
	 * Descripción:	Controlador de estatos del sistema
	 */
	 
	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/estantes";
	var $modulo			= "estantes";
	var $out            = null;

	public function __construct()
	{
    	parent::__construct();

    	//MODELOS
		$this->load->model('admin_model');
		$this->load->model('opciones_model');
		$this->load->model('estantes_model');
        $this->load->model('depositos_model');
		$this->load->model('upload_model');
		//LIBRERIAS

        //VARIABLES
        $this->out                  = new Respuesta();
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Estantes del sistema";
		$this->data['current']		= 'stock';
		$this->data['modulo']		= "estantes";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['depositos']    = $this->depositos_model->get_depositos();
		$this->data['cols']			= array( 'id','nombre','deposito','filas','columnas','acciones' );
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
        $this->data['modals']       = $this->load->view('backend/inc/modals',$this->data,true);
        $this->js['id']             = 0;
		$this->js['edit']			= false;
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';

		checkPermiso($this->data['current']);
    }
	
	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['js'] = $this->load->view('backend/js/estantes',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}
	
	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->estantes_model->get_data();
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
				    $this->out->setMsg(cleanMessage(validation_errors()));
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
							default : $debug[$key] = $var; break;
						}
					}
				}
				// LOGO-HEADER
				$q = $this->estantes_model->add($debug);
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
			$this->index();
		}
	}

    public function nuevoContenedor()
    {
        // INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->carga_validacion_contenedor();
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
                $debug		= array('limite'=>100,'items'=>0);
                $ex_fields	= array('submit');
                foreach($this->input->post() as $key => $var){
                    if(!in_array($key,$ex_fields)){
                        switch($key){
                            case 'eid'  : $debug['estantes_id'] = $var; break;
                            case 'x'    : $debug['x'] = limpiarUbicacion($var); break;
                            case 'y'    : $debug['y'] = limpiarUbicacion($var); break;
                            default     : $debug[$key] = $var; break;
                        }
                    }
                }
                $contenedorValido = $this->estantes_model->validar_contenedor($debug);
                if($contenedorValido):
                    $q = $this->estantes_model->add_contenedor($debug);
                    if($q['status']){
                        $this->out->setTipo(Respuesta::SUCCESS);
                        $this->out->setMsg(Respuesta::MSG_NUEVO_OK);
                    }else{
                        $this->out->setMsg(Respuesta::DEFAULT_MSG_NUEVO);
                    }
                else:
                    $this->out->setMsg('Los parametros para el contenedor no son válidos!');
                endif;
                $this->session->set_flashdata($this->out->toArray());
                redirect($this->agent->referrer());
            }
        }else{
            $this->out->setMsg(Respuesta::MSG_NO_DATA);
            redirect($this->agent->referrer());
            $this->index();
        }
    }
	
	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Estante";
		$this->carga_validacion();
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
				$ex_fields	= array('submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							default : $debug[$key] = $var; break;
						}
					}
				}
				// LOGO-HEADER
				if($query = $this->estantes_model->edit($debug,$id)){
                    $this->out->setTipo(Respuesta::SUCCESS);
                    $this->out->setMsg(Respuesta::MSG_EDITAR_OK);
				}else{
                    $this->out->setMsg(Respuesta::DEFAULT_MSG);
				}

                $this->session->set_flashdata($this->out->toArray());
                redirect($this->agent->referrer());
			}
		}else{		
			if(isset($id)){ $this->load_form_data($id); }
			$this->load_edit_view();
		}
	}

    public function editarContenedor()
    {
        //INICIO SESSION?
        $this->admin_model->checkLogin();
        $this->carga_validacion_contenedor();
        if($this->input->post('id'))
        {
            $id = $this->input->post('id');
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
                $ex_fields	= array('estante','id','submit');
                foreach($this->input->post() as $key => $var){
                    if(!in_array($key,$ex_fields)){
                        switch($key){
                            case 'x'    : $debug['x'] = limpiarUbicacion($var); break;
                            case 'y'    : $debug['y'] = limpiarUbicacion($var); break;
                            default     : $debug[$key] = $var; break;
                        }
                    }
                }
                $query = $this->estantes_model->edit_contenedor($debug,$id);
                if($query){
                    $this->out->setTipo(Respuesta::SUCCESS);
                    $this->out->setMsg(Respuesta::MSG_EDITAR_OK);
                }else{
                    $this->out->setMsg(Respuesta::DEFAULT_MSG);
                }
            }
        }else{
            $this->out->setMsg(Respuesta::MSG_NO_DATA);
        }
        $this->session->set_flashdata($this->out->toArray());
        redirect($this->agent->referrer());
    }

    function carga_validacion()
    {
        // VALIDACION
        $this->form_validation->set_rules('filas', 'Filas', 'trim|required');
        $this->form_validation->set_rules('nombre', 'Nombre parámetro', 'trim|required');
        // FIN VALIDACION
    }

    function carga_validacion_contenedor()
    {
        // VALIDACION
        $this->form_validation->set_rules('etiqueta', 'Etiqueta', 'trim|required');
        // FIN VALIDACION
    }
	
	function load_form_data($id)
	{
		// OBTENEMOS LOS DATOS DEL ITEM A EDITAR
		$query = $this->estantes_model->get($id);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						default:  $post[$key]=$value; break;
					}
				}	
			}	
		}
		$this->data['data'] = $post;
		$this->data['matriz'] = $this->estantes_model->get_matriz($id);
        $this->data['contenedores'] = $this->estantes_model->get_contenedores($id);
		$this->data['id'] = $id;
        $this->js['id'] = $id;
		$this->js['data'] = $post;
	}

    function load_edit_view()
    {
        $this->js['edit'] = true;
        $this->js['base_modulo'] = $this->base_modulo;
        $this->data['js'] = $this->load->view('backend/js/estantes',$this->js,true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/editar');
        $this->load->view('backend/inc/footer');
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
		if($this->estantes_model->delete($id)) {
            $this->out->setTipo(Respuesta::SUCCESS);
            $this->out->setMsg('El ítem fue correctamente eliminado!');
		}else{
            $this->out->setMsg('No se pudo eliminar el objeto!');
		}
        $this->session->set_flashdata($this->out->toArray());
		redirect(base_url().$this->base_modulo);
	}

	function getContenedor(){
        $data = array('status'=>false,'msg'=>'No se enviaron datos');
	    if($this->input->post()){
	        $cid = $this->input->post('cid');
            $data = $this->estantes_model->get_contenedor($cid);
        }
	    echo json_encode($data);
    }

    function getContenedoresDeposito(){
        $data = array('status'=>false,'msg'=>'No se enviaron datos');
        if($this->input->post()){
            $did = $this->input->post('did');
            $data = $this->estantes_model->get_contenedores_deposito($did);
        }
        echo json_encode($data);
    }
	
	function checkPermiso()
	{
		$permisos = $this->session->userdata('permisos');
		if(!$permisos[$this->data['current']]){
			redirect(base_url().'cms/main');	
		}
	}

	function vaciarContenedor($cid = false){
        $this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode('No se enviaron datos!'));
	    if($cid):
            $contenedor = array2Object($this->estantes_model->get_contenedor($cid));
            if($contenedor->status){
                $this->estantes_model->vaciar_contenedor($cid);
                $this->data['output'] = array('tipo'=>2,'msg'=>('Contenedor vacío!'));
            }else{
                $this->data['output'] = array('tipo'=>1,'msg'=>('Parámetro no válido!'));
            }
        endif;
        $this->session->set_flashdata($this->data['output']);
        redirect($this->agent->referrer());
    }

    function eliminarContenedor($cid = false){
        $this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode('No se enviaron datos!'));
        if($cid):
            $contenedor = array2Object($this->estantes_model->get_contenedor($cid));
            if($contenedor->data->items > 0){
                $this->data['output'] = array('tipo'=>1,'msg'=>('El contenedor no está vació!'));
            }else{
                $this->estantes_model->delete_contenedor($cid);
                $this->data['output'] = array('tipo'=>2,'msg'=>('Contenedor eliminado!'));
            }
        endif;
        $this->session->set_flashdata($this->data['output']);
        redirect($this->agent->referrer());
    }
}
/* End of file estantes.php */
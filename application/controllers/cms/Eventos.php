<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Eventos extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	eventos.php
	 * Descripción:	Controlador de eventos del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/eventos";
	var $modulo			= "eventos";

	public function __construct()
	{
    	parent::__construct();

		//MODELOS
		$this->load->model('admin_model');
		$this->load->model('galerias_model');
		$this->load->model('upload_model');
		$this->load->model('eventos_model');
		$this->load->model('calendarios_model');

		//LIBRERIAS

		// VARIABLES
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Módulo de eventos";
		$this->data['current']		= 'eventos';
		$this->data['modulo']		= "eventos";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['cals']			= $this->calendarios_model->get_calendarios();
		$this->data['cols']			=  array( 'id','titulo','inicio','final','acciones' );
		$this->data['modals'] 		= $this->load->view('backend/inc/modals',$this->data,true);
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->data['size']			= unserialize(PROD_IMG);
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';
		$this->js['upload_url']		= base_url().'cms/galerias/eventos';
		$this->js['edit']			= false;

		checkPermiso($this->data['current']);

  }

	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['js'] = $this->load->view('backend/js/eventos',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->eventos_model->get_data();
	}

    function random_color_part() {
        return str_pad( dechex( mt_rand( 0, 255 ) ), 2, '0', STR_PAD_LEFT);
    }

    function random_color() {
        return $this->random_color_part() . $this->random_color_part() . $this->random_color_part();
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
			}else {
				// PROCESAMOS LOS DATOS DEL FORM

				$debug = array();
				$meta = array();
				$ex_fields = array('img','hour','minute', 'submit');
				foreach ($this->input->post() as $key => $var) {
					if (!in_array($key, $ex_fields)) {
						switch ($key) {
							case 'from'         :
								$from = $var;
								break;
							case 'from-when'    :
								$fromWhen = $var;
								break;
							case 'to'           :
								$to = $var;
								break;
							case 'to-when'      :
								$toWhen = $var;
								break;
							default :
								$debug[$key] = $var;
								break;
						}
					}
				}

				// formateo de fecha desde / hasta del evento
				$debug['start'] = $this->_formatDate($from, $fromWhen);
				$debug['end'] = (strlen($to . $toWhen) > 0) ? $this->_formatDate($to, $toWhen) : 0;

				$q = $this->eventos_model->add($debug);

				if ($q['status']) {

					$size = array('thumb' => unserialize(ART_THUMB), 'big' => unserialize(ART_IMG));
					$this->galerias_model->set_galeria($this->modulo, $q['id'], array2Object($size));

					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
					$this->session->set_flashdata($this->data['output']);

				} else {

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

	private function _formatDate($date,$time)
	{
        $vDate = implode('-',array_reverse(explode('/',$date)));
		return strtotime($vDate." ".$time)*1000;
	}

    public function load_form_data($id)
    {
        // OBTENEMOS LOS DATOS DEL ITEM A EDITAR
        $q = $this->eventos_model->get($id);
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

		$this->js['media']			= $this->data['media'];
		$this->js['base_modulo']	= $this->base_modulo;
		$this->js['modulo']			= $this->modulo;
		$this->js['archivos']		= $items;
        $this->data['data']		= $post;
        $this->data['items']	= $items;
        $this->data['id'] 		= $id;
    }

	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Evento";
		$this->carga_validacion();
		if(isset($id)){ $this->load_form_data($id); }
			
			if($this->input->post())
			{
				if (checkPermisoCrear($this->data['modulo'])) {	
						if($this->form_validation->run() == FALSE){
							if(cleanMessage(validation_errors())){
								$this->data['output'] = array('tipo'=>1,'msg'=>(cleanMessage(validation_errors())));
								$this->data['id'] = $id;
						  	}
							$this->session->set_flashdata($this->data['output']);
							$this->load_edit_view();
						}else{
							// PROCESAMOS LOS DATOS DEL FORM
			                $debug		= array();
			                $meta		= array();
			                $to = $toWhen = "";
			                $ex_fields	= array('img','hour','minute','submit');
			                foreach($this->input->post() as $key => $var){
			                    if(!in_array($key,$ex_fields)){
			                        switch($key){
			                            case 'from'         : $from = $var; break;
			                            case 'from-when'    : $fromWhen = $var; break;
			                            case 'to'           : $to = $var; break;
			                            case 'to-when'      : $toWhen = $var; break;
			                            default : $debug[$key] = $var; break;
			                        }
			                    }
			                }

			                // formateo de fecha desde / hasta del evento
			                $debug['start'] = $this->_formatDate($from,$fromWhen);
			                $debug['end'] = (strlen($to.$toWhen) > 0)?$this->_formatDate($to,$toWhen):0;


							$q = $this->eventos_model->edit($debug,$id);
							// GUARDAMOS LOS DATOS
							if($q['status']){

								$size = array('thumb' => unserialize(ART_THUMB), 'big' => unserialize(ART_IMG));
								$this->galerias_model->set_galeria($this->modulo, $id, array2Object($size));

								$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
							}else{
								$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
							}
							$this->session->set_flashdata($this->data['output']);
							redirect($this->agent->referrer());
						}
				}else{
				$this->data['output'] = array('tipo' => 1, 'msg' => ('No tiene permiso para realizar esa acción'));
				$this->session->set_flashdata($this->data['output']);
				$this->index();
			}
			}else{

				$this->load_edit_view();
			}
	}

	function load_edit_view()
	{
		$this->js['edit']	= true;
		$this->js['data'] 	= $this->data['data'];
		$this->data['js'] 	= $this->load->view('backend/js/eventos',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}

	function carga_validacion()
	{
		// VALIDACION
		$this->form_validation->set_rules('title', 'Título', 'trim|required');
		$this->form_validation->set_rules('body', 'Información del evento', 'trim|required');
        $this->form_validation->set_rules('from', 'Fecha del evento', 'trim|required');
        $this->form_validation->set_rules('from-when', 'Hora del evento', 'trim|required');
		// FIN VALIDACION
	}

	function carga_validacion_item()
	{
		// VALIDACION
		$this->form_validation->set_rules('galerias_id', 'ID Galería', 'trim|required');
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
		if($this->eventos_model->delete($id))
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
		if($this->galerias_model->removeObjeto($id,'productos')){
			$this->data['output'] = array('tipo' => 2, 'msg' => ('Elemento correctamente eliminado!'));
			$this->session->set_flashdata($this->data['output']);
			redirect($this->agent->referrer());
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al eliminar el elemento!'));
			$this->session->set_flashdata($this->data['output']);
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

	function getEventos(){
		echo json_encode(array_merge($this->eventos_model->getcumpleanhos(),$this->eventos_model->getVencimientos()));
	}

}
/* End of file eventos.php */

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Main extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	main.php
	 * Descripción:	Controlador del dashboard de la intranet
	 */

	var $data 			= array();
 	var $js 			= array();
 	var $base_modulo 	= "cms/dashboard";
 	var $modulo			= "dashboard";

	public function __construct()
	{
    	parent::__construct();

		//MODELOS
		$this->load->model('usuarios_model');
		$this->load->model('atributos_model');
		$this->load->model('eventos_model');
		$this->load->model('mensajes_model');
		$this->load->model('opciones_model');

		//LIBRERIAS

		// VARIABLES
		$this->data['assets']		= $this->admin_model->assets;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos']		= $this->session->userdata('permisos');
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Dashboard";
		$this->data['modulo']		= "modulos";
		$this->data['fecha']		= $this->admin_model->fecha_larga();
		$this->data['current']		= 'main';
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		
		// LOADERS

  }

	public function index()
	{
		$this->admin_model->checkLogin();

		// OBTENEMOS LOS DATOS PARA EL DASHBOARD

		$this->js['tabPortada'] = $this->opciones_model->get_opcion_by_name('tab-portada');
		$this->js['tabInstitucional'] = $this->opciones_model->get_opcion_by_name('tab-institucional');

		$this->data['tabPortada'] = $this->js['tabPortada'];
		$this->data['tabInstitucional'] = $this->js['tabInstitucional'];

		// OBTENEMOS LAS GALERIAS PARA LA PORTADA INSTITUCIONAL
		$this->data['galInstitucional'] = $this->galerias_model->get_galeria_by_title('Banner portada institucional');

		$this->data['cumpleanhos'] = $this->usuarios_model->get_usuarios_cumpleanhos();
		$this->data['aniversarios'] = $this->usuarios_model->get_aniversarios();
		$this->data['avisos'] = $this->articulos_model->get_articulos_by_tag('avisos',$this->session->userdata('did'));
		$this->data['about'] = $this->articulos_model->get_articulos_by_tag('quienes somos');
		$this->data['mensajes'] = $this->mensajes_model->get_mensajes_usuario_bandeja($this->session->userdata('uid'));

		$this->data['js'] = $this->load->view('backend/js/dashboard',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	function checkAccess(){

		if($this->session->userdata('permisos')){
			$p = $this->session->userdata('permisos');
			ksort($p);
			$next_path = false;
			foreach($p as $granted){
				if($granted){
					$next_path = base_url().'cms/'.$granted;
					break;
				}
			}
			if($next_path):
				redirect($next_path);
			else:
				redirect(base_url().'admin/logout');
			endif;
		}else{
			redirect(base_url().'admin/logout');
		}

	}

	/*****************************
	 * MÉTODOS PUBLICOS
	 *****************************/

	function getContacts()
	{
		isLogged();
		$data = array();
		if ($this->input->post()) {
			$search = $this->input->post('q');
			$data = $this->usuarios_model->get_contacts_by_search($search);
		}
		echo json_encode($data);
	}
	
	function getIntegrantes()
	{
		isLogged();
		$data = array();
		if ($this->input->post()) {
			$search = $this->input->post('q');
			$data = $this->usuarios_model->get_integrantes_by_search($search);
		}
		echo json_encode($data);
	}

	function buscar()
	{
		isLogged();
		$result = array();
		$data = array();
		if ($this->input->post()) {
			$search = $this->input->post('q');
			$data = $this->usuarios_model->get_contacts_by_search($search);
			
		}
		echo json_encode($data);
	}

	function checkNotificaciones(){
		echo json_encode($this->admin_model->check_notificaciones());
	}

	function getEventos(){
		echo json_encode($this->eventos_model->get_eventos());
	}

	function getEventosCalendario($idCalendario){
		echo json_encode($this->eventos_model->get_eventos_calendario((int)$idCalendario));
	}

	function setOpcion(){
		$result = array('status'=>false,'msg'=>'no se enviaron datos!');
		if($this->input->post('pk') && $this->input->post('value')):
			$pk = $this->input->post('pk');
			$value = $this->input->post('value');
			$this->opciones_model->set_opcion($pk,$value);
			$result = $this->opciones_model->set_opcion($pk,$value);
		endif;
		echo json_encode($result);
	}

	function setAtributo(){
		$result = array('status'=>false,'msg'=>'no se enviaron datos!');
		if($this->input->post()):
			$pk = $this->input->post('pk');
			$value = $this->input->post('value');
			$this->atributos_model->set_opcion($pk,$value);
			$result = $this->atributos_model->set_opcion($pk,$value);
		endif;
		echo json_encode($result);
	}

	function checkContentByDate(){
		$output = $this->articulos_model->desactivarCaducos();
		file_put_contents(realpath(str_replace("\\", "/", APPPATH). 'logs/update-contenido.txt'), $output.PHP_EOL, FILE_APPEND);
		header('Content-type: text/plain');
		header('Connection: close');
		echo $output;
	}
	
	function debug(){
		$usuarios = array();
		$udata = $this->usuarios_model->get_usuarios_avatar();
		foreach($udata as $row){
			$galeria = $this->galerias_model->get_galeria_tipo($row->id,'usuarios');
			$usuarios[] = array(
				'data'=>$row,
				'gal'=>$galeria
			);
		}
		$this->data['usuarios']=$usuarios;
		$this->load->view('backend/debug',$this->data);
	}
	
}
/* End of file main.php */
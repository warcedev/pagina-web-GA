<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Admin extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	login.php
	 * Descripción:	Controlador de autenticación del sistema
	 */

	var $permisos = array();
	var $data = array();

	public function __construct()
	{
    	parent::__construct();

		// MODELOS

		// LIBRERIAS

		// VARIABLES
		$this->data['assets']			= $this->admin_model->assets_cms;
		$this->data['assetsPath']		= $this->admin_model->assets_backend;
		$this->permisos 				= $this->session->userdata('permisos');
		$this->data['title'] 			= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']			= "Iniciar sesión";
		$this->data['hide_buttons'] 	= true;
		$this->data['error'] 			= "Datos incorrectos!";
		$this->data['post'] 			= array();
		$this->data['output'] 			= array('tipo'=>0);
        $this->data['fecha']		= $this->admin_model->fecha_larga();
		$this->data['permisos'] 		= array(
			'usuarios'	=> '1',
			'catalogo'	=> '2',
			'galerias'	=> '3',
			'articulos'	=> '4',
			'reportes'	=> '5',
			'mensajes'	=> '6'
		);

  }

	public function loginLDAP(){
		if($this->input->post()){
			if(!$this->auth_ldap->is_authenticated()) {
					// Set up rules for form validation
					$rules = $this->form_validation;
					$rules->set_rules('username', 'Username', 'required|alpha_dash');
					$rules->set_rules('password', 'Password', 'required');

					// Do the login...
					if($rules->run() && $this->auth_ldap->login( $rules->set_value('username'), $rules->set_value('password'))) {
							// Login WIN!
							redirect(base_url().'cms/main');
					}else {
							// Login FAIL
							redirect(base_url().'cms/login');
					}
			}else {
					// Already logged in...
					redirect(base_url().'cms/main');
			}
		}else{
			redirect(base_url().'cms/login');
		}
	}

	public function index()
	{
		if($this->input->post()){
			$query = $this->admin_model->validate();
			if($query->status){ // ---> DATOS CORRECTOS
				$modulos = $this->modulos_model->get_modulos_usuario($query->user_data->id);
				$data = array(
					'username'		=> $this->input->post('username'),
					'nombre' 		=> $query['user_data']['nombre'],
					'permisos'		=> $modulos,
					'usuario_id'	=> $query['user_data']['id'],
					'did'			=> $query['user_data']['did'],
					'admindpto'		=> $query['user_data']['admindpto'],
					'logged'		=> true
				);
				$this->session->set_userdata($data);
				$fecha_nacimiento = $this->usuarios_model->get_cumpleanho($this->session->userdata('usuario_id'));
				if (isToday($fecha_nacimiento[0]->fecha_nacimiento)) {
					$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('Feliz cumpleaños'));
					$this->session->set_flashdata($this->data['output']);
				}
				redirect(base_url().AFTER_LOGIN);
			}else{ // ---> DATOS INCORRECTOS
				$this->load->view('backend/login',$this->data);
			}
		}else{
			$this->load->view('backend/login',$this->data);
		}
	}
	
	public function logout()
	{
		$this->session->sess_destroy();
		redirect(base_url().'admin','location');
	}
	
	public function open($nid){
		$notificacion = $this->admin_model->get_notificacion($nid);
		if($notificacion):
			$this->admin_model->close_notificacion($nid);
			redirect($notificacion->url);
		else:
			redirect(base_url()."admin");
		endif;
	}
}

/* End of file admin.php */

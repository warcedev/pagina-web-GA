<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Login extends CI_Controller {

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
		
		//MODELOS
		$this->load->model('modulos_model');
		$this->load->model('departamentos_model');
		$this->load->model('mensajes_model');
		$this->load->model('usuarios_model');
		
		//LIBRERIAS
		
		// VARIABLES
		$this->permisos 			= $this->session->userdata('permisos');
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Iniciar sesión";
		$this->data['hide_buttons'] = true;
		$this->data['error'] 		= "Datos incorrectos!";
		$this->data['post'] 		= array();	
		$this->data['output'] 		= array('tipo'=>0);
		$this->data['permisos'] 	= unserialize(PERMISOS);
    }
	
	public function index()
	{
		$query = $this->admin_model->validate();
		if($query->status){
			// ---> DATOS CORRECTOS
			$modulos = $this->modulos_model->get_modulos_usuario($query->user_data->id);
			$data = array(
				'username'		=> $this->input->post('username'),
				'nombre' 		=> $query->user_data->nombre,
				'permisos'		=> $modulos,
				'usuario_id'	=> $query->user_data->id,
				'uid'			=> $query->user_data->id,
				'did'			=> $this->departamentos_model->get_departamentos_user($query->user_data->id),
				'admindpto'		=> $query->user_data->admindpto,
				'logged'		=> true,
				'mensajes'		=> $this->mensajes_model->get_mensajes_no_leidos($query->user_data->id)
			);
			$this->session->set_userdata($data);
			$fecha_nacimiento = $this->usuarios_model->get_cumpleanho($this->session->userdata('usuario_id'));
			if (happyBirthday($fecha_nacimiento[0]->fecha_nacimiento)) {
				$this->data['output'] = array('tipo' => 2, 'msg' => ('FELIZ CUMPLEAÑOS!'));
				$this->session->set_flashdata($this->data['output']);
			}
			redirect(base_url().AFTER_LOGIN);
			
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('Los datos de acceso no son correctos'));
			$this->session->set_flashdata($this->data['output']);
			redirect(base_url().'admin');
		}
	}
	
	public function logout()
	{
		$this->session->sess_destroy();
		redirect(base_url('/cms/login'),'location');
	}

}

/* End of file login.php */
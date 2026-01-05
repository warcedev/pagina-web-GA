<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @property $load
 * @property $input
 * @property $agent
 * @property $session
 * @property $form_validation
 * @property Admin_model $admin_model
 * @property Usuarios_model $usuarios_model
 * @property Departamentos_model $departamentos_model
 * @property Especialidades_model $especialidades_model
 * @property Atributos_model $atributos_model
 * @property Galerias_model $galerias_model
 * @property Modulos_model $modulos_model
 */
class Usuarios extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	usuarios.php
	 * Descripción:	Controlador de usuarios del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/usuarios";
	var $modulo			= "usuarios";

	public function __construct()
	{
    	parent::__construct();

		// MODELOS
		$this->load->model('usuarios_model');
		$this->load->model('departamentos_model');
		$this->load->model('modulos_model');
		$this->load->model('atributos_model');
		$this->load->model('galerias_model');
		$this->load->model('upload_model');
		$this->load->model('especialidades_model');

		// VARIABLES
		$this->data['assets']		    = $this->admin_model->assets_cms;
		$this->data['media']		    = $this->admin_model->assets.'media/';
		$this->data['permisos'] 	    = unserialize(PERMISOS);
		$this->data['title'] 		    = "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		    = "Usuarios del sistema";
		$this->data['current']		    = 'usuarios';
		$this->data['modulo']		    = 'usuarios';
		$this->data['atributos']	    = $this->atributos_model->get_atributos();
		$this->data['base_modulo']	    = $this->base_modulo;
		$this->data['dptos']		    = $this->departamentos_model->get_departamentos();
		$this->data['tiposUsuarios']    = $this->usuarios_model->get_tipos_usuarios();
        $this->data['ciudades']         = $this->admin_model->get_ciudades();
        $this->data['especialidades']   = $this->especialidades_model->get_especialidades();
        $this->data['cols']			    = array( 'id','login','nombre','apellido','email','tipo','acciones' );
		$this->data['misc'] 		    = $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['ajax_url']		    = base_url().$this->data['base_modulo'].'/listar';
        $this->js['edit']			    = false;
        $this->js['view'] 			    = false;
        $this->js['media']			    = $this->data['media'];
        $this->js['base_modulo']	    = $this->base_modulo;
        $this->js['modulo']	            = $this->modulo;

    }

	public function index()
	{
		isLogged();
		$this->data['js'] = $this->load->view('backend/js/usuarios',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	public function pacientes()
	{
		isLogged();
        $this->data['modulo']		        = 'pacientes';
        $this->data['cols']		            = array( 'id','nombre','apellido','email','telefono','institucion','acciones' );
        $this->data['tipos_usuarios_id']    = $this->usuarios_model->get_id_tipo_usuario('pacientes');
		$this->js['ajax_url']               = base_url().$this->data['base_modulo'].'/filtrar/pacientes';
        $this->data['js']                   = $this->load->view('backend/js/usuarios',$this->js,true);
        $this->data['sidebar']              = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/pacientes');
        $this->load->view('backend/inc/footer');
	}

    public function medicos()
    {
        isLogged();
        $this->data['modulo']		        = 'medicos';
        $this->data['cols']		            = array( 'id','nombre','apellido','email','telefono','fecha de nac','acciones' );
        $this->data['tipos_usuarios_id']    = $this->usuarios_model->get_id_tipo_usuario('medicos');
        $this->js['ajax_url']               = base_url().$this->data['base_modulo'].'/filtrar/medicos';
        $this->data['js']                   = $this->load->view('backend/js/usuarios',$this->js,true);
        $this->data['sidebar']              = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/medicos');
        $this->load->view('backend/inc/footer');
    }

	public function clientes()
	{
		isLogged();
        $this->data['modulo']		        = 'clientes';
        $this->data['cols']		            = array( 'id','nombre','email','ruc','telefono','acciones' );
        $this->data['tipos_usuarios_id']    = $this->usuarios_model->get_id_tipo_usuario('clientes');
		$this->js['ajax_url']               = base_url().$this->data['base_modulo'].'/filtrar/clientes';
        $this->data['js']                   = $this->load->view('backend/js/usuarios',$this->js,true);
        $this->data['sidebar']              = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/clientes');
        $this->load->view('backend/inc/footer');
	}

    public function proveedores()
    {
        isLogged();
        $this->data['modulo']		        = 'proveedores';
        $this->js['ajax_url']               = base_url().$this->data['base_modulo'].'/filtrar/proveedores';
        $this->data['tipos_usuarios_id']    = $this->usuarios_model->get_id_tipo_usuario('proveedores');
        $this->data['cols']		            = array( 'id','denominacion','email','telefono','ruc','acciones' );
        $this->data['js']                   = $this->load->view('backend/js/usuarios',$this->js,true);
        $this->data['sidebar']              = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/proveedores');
        $this->load->view('backend/inc/footer');
    }

    public function instituciones()
    {
        isLogged();
        $this->data['modulo']		        = 'instituciones';
        $this->js['ajax_url']               = base_url().$this->data['base_modulo'].'/filtrar/instituciones';
        $this->data['tipos_usuarios_id']    = $this->usuarios_model->get_id_tipo_usuario('instituciones');
        $this->data['cols']		            = array( 'id','denominacion','telefono','direccion','ciudad','acciones' );
        $this->data['js']                   = $this->load->view('backend/js/usuarios',$this->js,true);
        $this->data['sidebar']              = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/instituciones');
        $this->load->view('backend/inc/footer');
    }

	public function listar()
	{
		isLogged();
		echo $this->usuarios_model->get_data_filtered();
	}

	public function listar_registrados()
	{
		isLogged();
		echo $this->usuarios_model->get_data_filtered(2);
	}

    public function filtrar($tipo)
    {
        isLogged();
        echo $this->usuarios_model->get_data_filtered($tipo);
    }

	public function nuevo()
	{
		// INICIO SESSION?
		isLogged();
		$tipoUsuario = $this->input->post('tipos_usuarios_id');
		$this->load_validation_by_type($tipoUsuario);

		if (checkPermisoCrear($this->data['modulo']) or $this->checkAdminDpto($this->input->post('departamento'))) {	
			if($this->input->post())
			{
				if($this->form_validation->run() == FALSE){
					if(cleanMessage(validation_errors())){
						$this->data['output'] = array('tipo'=>1,'msg'=>(cleanMessage(validation_errors())));
					}
					$this->session->set_flashdata($this->data['output']);
                    redirect($this->agent->referrer());
				}else{
					// PROCESAMOS LOS DATOS DEL FORM
					$debug			= array();
					foreach($this->input->post() as $key => $var){
						switch($key){
							case 'submit'			:
							case 'modulos'			:
							case 'aa'		        :
							case 'mm'		        :
							case 'dd'		        :
							case 'departamento'		:
							case 'atributo'			: break;
							case 'usuario'			: $debug['login'] = $var; break;
							case 'clave'			: $debug['pass'] = md5($var); break;
							case 'fecha_nacimiento'	: $debug[$key] = formatoFechaDB($var); break;
							default					: $debug[$key] = $var; break;
						}
					}
					$query = $this->usuarios_model->add_user($debug);
					if($query['status']){
						
						// PROCESAMOS LOS MODULOS
						if($this->input->post('modulos')){
                            $modulos = $this->modulos_model->get_modulos();
                            foreach($modulos as $mid){
                                $this->modulos_model->add_modulo_usuario($query['id'],$mid->id);
                            }
							foreach($this->input->post('modulos') as $mid){
								$this->modulos_model->set_permiso_usuario($query['id'],$mid);
							}
						}

						// PROCESAMOS DEPARTAMENTO
                        if($this->input->post('departamento')) {
                            $this->departamentos_model->add_departamento_usuario($query['id'], $this->input->post('departamento'));
                        }

						// PROCESAMOS LOS ATRIBUTOS EXTRA
						if($this->input->post('atributo')){
							foreach($this->input->post('atributo') as $key => $val){
								$this->atributos_model->add_atributo_usuario($query['id'],$key,$val);
							}
						}

						$size = array('thumb'=>unserialize(USR_THUMB),'big'=>unserialize(USR_IMG));
						$this->galerias_model->set_galeria($this->modulo,$query['id'],array2Object($size));

						$this->data['output'] = array('tipo' => 2, 'msg' => utf8_encode('Usuario correctamente registrado'));

					}else{
						$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('Ocurrió un error al insertar el usuario en el sistema!'));
					}
                    $this->session->set_flashdata($this->data['output']);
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

    public function addUsuario(){

        // INICIO SESSION?
        isLogged();
        $tipoUsuario = $this->input->post('tipos_usuarios_id');
        $this->load_validation_by_type($tipoUsuario);

        if($this->input->post())
        {
            if($this->form_validation->run() == FALSE){
                if(cleanMessage(validation_errors())){
                    $this->data['output'] = array('tipo'=>1,'msg'=>(cleanMessage(validation_errors())));
                }
            }else{
                // PROCESAMOS LOS DATOS DEL FORM
                $debug			= array();
                foreach($this->input->post() as $key => $var){
                    switch($key){
                        case 'submit'			:
                        case 'modulos'			:
                        case 'aa'		        :
                        case 'mm'		        :
                        case 'dd'		        :
                        case 'departamento'		:
                        case 'edad_dias'		:
                        case 'atributo'			: break;
                        case 'usuario'			: $debug['login'] = $var; break;
                        case 'clave'			: $debug['pass'] = md5($var); break;
                        case 'fecha_nacimiento'	: $debug[$key] = formatoFechaDB($var); break;
                        default					: $debug[$key] = $var; break;
                    }
                }
                $query = $this->usuarios_model->add_user($debug);
                if($query['status']){

                    // PROCESAMOS LOS ATRIBUTOS EXTRA
                    if($this->input->post('atributo')){
                        foreach($this->input->post('atributo') as $key => $val){
                            $this->atributos_model->add_atributo_usuario($query['id'],$key,$val);
                        }
                    }

                    // PROCESAMOS LOS ARCHIVOS
                    $size = array('thumb'=>unserialize(USR_THUMB),'big'=>unserialize(USR_IMG));
                    $this->galerias_model->set_galeria($this->modulo,$query['id'],array2Object($size));

                    $this->data['output'] = array('tipo' => 2, 'msg' => utf8_encode('Usuario correctamente registrado'));
                }else{
                    $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('Ocurrió un error al insertar el usuario en el sistema!'));
                }

            }
        }else{
            $this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
        }
        echo json_encode($this->data['output']);

    }

	public function load_form_data($id)
	{
		// OBTENEMOS LOS DATOS DEL USUARIO PARA EDITAR
		$query = $this->usuarios_model->get_user($id);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					$post[$key]=$value;
				}
			}
		}
		// OBTENEMOS LOS ITEMS DE LA GALERIA
		$items = $this->galerias_model->get_galeria_tipo($id,$this->modulo);
		$this->data['adm']						= $this->usuarios_model->get_admindpto($id);
		$this->data['modulos_usuario'] 			= $this->modulos_model->get_modulos_by_usuario($id);
		$this->data['departamentos_usuario'] 	= $this->usuarios_model->get_departamentos_usuario($id);
		$this->data['atributos_usuario'] 		= $this->atributos_model->get_atributos_usuario($id);
		$this->data['data'] 					= $post;
		$this->data['id'] 						= $id;
		$this->js['id'] 						= $id;
		$this->js['media']						= $this->data['media'];
		$this->js['base_modulo']				= $this->base_modulo;
		$this->js['archivos']					= $items;
		$this->js['modulos_usuario']			= $this->data['modulos_usuario'];
	}

	public function checkAdminDpto($dpto)
	{
			$did = $this->session->userdata('did');
			if (($dpto == $did[0]->id or $dpto[0] == $did[0]->id) and $this->session->userdata('admindpto')==="S") {
				return true;
			}else{
				return false;
			}
	}

	public function editar($id,$tipo='usuarios')
	{
		//INICIO SESSION?
		isLogged();
		$this->data['header'] = "Editar Usuario";
        $tipoUsuario = $this->input->post('tipos_usuarios_id');
        $this->load_validation_by_type($tipoUsuario);
		if ( checkPermisoCrear($this->data['modulo']) ) {
			if($this->input->post()) {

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
					foreach($this->input->post() as $key => $var){
						switch($key){
							case 'leer'				:
							case 'crear'			:
							case 'borrar'			:
							case 'submit'			:
							case 'modulos'			:
							case 'departamento'		:
							case 'atributo'			:
							case 'aa'		        :
							case 'mm'		        :
							case 'dd'		        : break;
							case 'usuario'			: $debug['login'] = $var; break;
							case 'clave'			:
								if(strlen($var)>0):
									$debug['pass'] = md5($var);
								endif;
								break;
							case 'fecha_nacimiento'	: $debug[$key] = formatoFechaDB($var); break;
							default					: $debug[$key] = $var; break;
						}
					}

					if($this->usuarios_model->edit_user($debug,$id)){

						// PROCESAMOS LOS MODULOS
						if($this->input->post('modulos')){
                            $this->modulos_model->delete_modulos_usuario($id);
                            foreach($this->input->post('modulos') as $mid){
                                $this->modulos_model->add_modulo_usuario($id,$mid);
                                $this->modulos_model->set_permiso_usuario($id,$mid);
                            }
                        }

						// PROCESAMOS LOS PERMISOS
                        if($this->input->post('leer')){
                            $leer = $this->input->post('leer');
                            $crear = $this->input->post('crear');
                            $borrar = $this->input->post('borrar');
                            if(count($leer)>0){
                                foreach($leer[$id] as $mid => $permiso):
                                    $pd = array(
                                        'leer'=>$permiso,
                                        'crear'=>$crear[$id][$mid],
                                        'borrar'=>$borrar[$id][$mid]
                                    );
                                    $this->modulos_model->set_permisos_modulo_usuario($id,$mid,$pd);
                                endforeach;
                            }
                        }

                        // PROCESAMOS LOS ATRIBUTOS
						if($this->input->post('atributo')){
                            $this->atributos_model->delete_atributos_usuario($id);
							foreach($this->input->post('atributo') as $key => $val){
							    $val = (is_numeric($val))?formatoNumeroDB($val):$val;
								$this->atributos_model->add_atributo_usuario($id,$key,$val);
							}
						}

						// PROCESAMOS DEPARTAMENTO
						$this->departamentos_model->delete_departamentos_usuario($id);
                        if($this->input->post('departamento')) {
                            $this->departamentos_model->add_departamento_usuario($id, $this->input->post('departamento'));
                        }

						$size = array('thumb'=>unserialize(USR_THUMB),'big'=>unserialize(USR_IMG));
						$this->galerias_model->set_galeria($this->modulo,$id,array2Object($size));

						$this->data['output'] = array('tipo'=>2,'msg'=>utf8_encode('Datos correctamente actualizados!'));

					}else{
						$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode('Ocurrió un error al actualizar los datos!'));
					}
                    $this->session->set_flashdata($this->data['output']);

				}
				redirect($this->agent->referrer());
			}else{
				if(isset($id)){ $this->load_form_data($id); }
                $this->load_view_by_type($tipo);
			}
		}else{
			if ($id === $this->session->userdata('uid')) {
				if($this->input->post())
				{
                    // PROCESAMOS LOS DATOS DEL FORM
                    $debug		= array();
                    foreach($this->input->post() as $key => $var){
                        switch($key){
                            case 'clave':
                                if(strlen($var)>0):
                                    $debug['pass'] = md5($var);
                                endif;
                                break;
                            default: break;
                        }
                    }

                    if($query = $this->usuarios_model->edit_user($debug,$id)){
                        $this->data['output'] = array('tipo'=>2,'msg'=>utf8_encode('Datos correctamente actualizados!'));
                    }else{
                        $this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode('Ocurrió un error al actualizar los datos!'));
                    }
                    $this->session->set_flashdata($this->data['output']);
				}else{
                    if(isset($id)){ $this->load_form_data($id); }
                    $this->load_view_by_type($tipo);
				}
				
			}else{
				$this->data['output'] = array('tipo' => 1, 'msg' => ('No tiene permiso para realizar esa acción'));
				$this->session->set_flashdata($this->data['output']);
				$this->index();
			}
		}
	}

	function load_view_by_type($type)
	{
        switch($type){
            case 'pacientes'        : $this->load_edit_pacientes_view(); break;
            case 'proveedores'      : $this->load_edit_proveedores_view(); break;
            case 'instituciones'    : $this->load_edit_instituciones_view(); break;
            case 'clientes'         : $this->load_edit_clientes_view(); break;
            case 'medicos'          : $this->load_edit_medicos_view(); break;
            default                 : $this->load_edit_view(); break;
        }
    }

	function load_edit_view()
	{
		$this->js['editar']	= true;
		$this->data['js'] 	= $this->load->view('backend/js/usuarios',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}

    function load_edit_pacientes_view()
    {
        $this->js['editar']	                = true;
        $this->data['modulo']               = 'pacientes';
        $this->data['tipos_usuarios_id']    = $this->usuarios_model->get_id_tipo_usuario($this->data['modulo']);
        $this->data['js'] 	                = $this->load->view('backend/js/usuarios',$this->js,true);
        $this->data['sidebar']              = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/editar-pacientes');
        $this->load->view('backend/inc/footer');
    }

    function load_edit_proveedores_view()
    {
        $this->js['editar']	                = true;
        $this->data['modulo']               = 'proveedores';
        $this->data['tipos_usuarios_id']    = $this->usuarios_model->get_id_tipo_usuario($this->data['modulo']);
        $this->data['js'] 	                = $this->load->view('backend/js/usuarios',$this->js,true);
        $this->data['sidebar']              = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/editar-proveedores');
        $this->load->view('backend/inc/footer');
    }

    function load_edit_instituciones_view()
    {
        $this->js['editar']	                = true;
        $this->data['modulo']               = 'instituciones';
        $this->data['tipos_usuarios_id']    = $this->usuarios_model->get_id_tipo_usuario($this->data['modulo']);
        $this->data['js'] 	                = $this->load->view('backend/js/usuarios',$this->js,true);
        $this->data['sidebar']              = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/editar-instituciones');
        $this->load->view('backend/inc/footer');
    }

    function load_edit_clientes_view()
    {
        $this->js['editar']	                = true;
        $this->data['modulo']               = 'clientes';
        $this->data['tipos_usuarios_id']    = $this->usuarios_model->get_id_tipo_usuario($this->data['modulo']);
        $this->data['js'] 	                = $this->load->view('backend/js/usuarios',$this->js,true);
        $this->data['sidebar']              = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/editar-clientes');
        $this->load->view('backend/inc/footer');
    }

    function load_edit_medicos_view()
    {
        $this->js['editar']	                = true;
        $this->data['modulo']               = 'medicos';
        $this->data['tipos_usuarios_id']    = $this->usuarios_model->get_id_tipo_usuario($this->data['modulo']);
        $this->data['js'] 	                = $this->load->view('backend/js/usuarios',$this->js,true);
        $this->data['sidebar']              = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/editar-medicos');
        $this->load->view('backend/inc/footer');
    }

	function load_validation_by_type($type)
	{
	    if($this->usuarios_model->get_tipo_usuario($type) == 'PACIENTES'){
            $this->carga_validacion_pacientes();
        } else if($this->usuarios_model->get_tipo_usuario($type) == 'PROVEEDORES') {
            $this->carga_validacion_proveedores();
        } else if($this->usuarios_model->get_tipo_usuario($type) == 'INSTITUCIONES') {
            $this->carga_validacion_instituciones();
        } else if($this->usuarios_model->get_tipo_usuario($type) == 'CLIENTES') {
			$this->carga_validacion_clientes();
		} else if($this->usuarios_model->get_tipo_usuario($type) == 'MEDICOS') {
			$this->carga_validacion_pacientes();
        } else {
            $this->carga_validacion();
        }
    }

	function carga_validacion()
	{
		// VALIDACION
		$this->form_validation->set_rules('nombre'  , 'Nombre'              , 'trim|required');
		$this->form_validation->set_rules('apellido', 'Apellido'            , 'trim|required');
		$this->form_validation->set_rules('email'   , 'Dirección de email'  , 'trim|required|valid_email');
		if ($this->session->userdata('adm')==="S") {
			$this->form_validation->set_rules('departamento','Departamento','');
		}
		// FIN VALIDACION
        // $this->form_validation->set_rules('usuario','Nombre de usuario','trim|required|min_length[3]|max_length[50]');
	}

    function carga_validacion_pacientes()
    {
        // VALIDACION
        $this->form_validation->set_rules('nombre'  , 'Nombre'              , 'trim|required');
        $this->form_validation->set_rules('apellido', 'Apellido'            , 'trim|required');
        // FIN VALIDACION
    }

    function carga_validacion_proveedores()
    {
        // VALIDACION
        $this->form_validation->set_rules('nombre'  , 'Nombre'              , 'trim|required');
        $this->form_validation->set_rules('ruc'     , 'RUC'                 , 'trim|required');
        // FIN VALIDACION
    }

    function carga_validacion_clientes()
    {
        // VALIDACION
        $this->form_validation->set_rules('nombre'  , 'Nombre'              , 'trim|required');
        // $this->form_validation->set_rules('ruc'     , 'RUC'                 , 'trim|required');
        // FIN VALIDACION
    }

    function carga_validacion_instituciones()
    {
        // VALIDACION
        $this->form_validation->set_rules('nombre'      , 'Nombre'                  , 'trim|required');
        $this->form_validation->set_rules('telefono'    , 'Telefono'                , 'trim|required');
        // FIN VALIDACION
    }

	function activar($id)
	{
		// INICIO SESSION?
		isLogged();
		$this->usuarios_model->set_status($id,'S');
        redirect(($this->agent->referrer())?$this->agent->referrer():base_url().$this->base_modulo);
	}

	function desactivar($id)
	{
		// INICIO SESSION?
		isLogged();
		$this->usuarios_model->set_status($id,'N');
        redirect(($this->agent->referrer())?$this->agent->referrer():base_url().$this->base_modulo);
	}

	function eliminar($id)
	{
		// eliminamos los datos asociados
		if($this->usuarios_model->delete($id))
		{
			redirect(($this->agent->referrer())?$this->agent->referrer():base_url().$this->base_modulo);
		}else{
            redirect(($this->agent->referrer())?$this->agent->referrer():base_url().$this->base_modulo);
		}
	}

	function genera_xls()
	{
		// >> FILE HEADER <<
		$file_name = "db_registrados_".date('d-m-Y_his').".csv";
		$export_file = realpath(APPPATH . '../assets/media/reportes/').'/'.$file_name;
		ob_start();
		// >> VARS <<
		$loop = $this->usuarios_model->get_usuarios_rows();
		$cols = $this->usuarios_model->get_usuarios_cols();
		//opciones para el valor limite
		if($loop == 1){
			$limit = 1;
		}else if($loop<=1000){
			$limit = $loop;
		}else{
			$limit = 1000;
		}
		$for_limit = ($loop/$limit);
		// >> HEADER <<
		$aux = array();
		$filter = array('id','permisos','ciudades_id','departamentos_id','pass');
		foreach($cols as $col){
			if(!in_array($col, $filter)){
				$aux[] = strtoupper(str_replace('_',' ',$col));
			}
		}
		echo implode(";",$aux).PHP_EOL;
		$offset = 0;
		// >> DATA <<
		for($i = 0;$i<$for_limit;$i++){
			$contactos = $this->usuarios_model->get_usuarios_paged($offset,$limit);
			foreach($contactos['data'] as $row){
				$aux=array();
				foreach($row as $key => $value){
					if(!in_array($key,$filter)){
						switch($key){
							case 'tipo': $aux[] = ($value == 0)?'ADMIN':'USUARIO';break;
							case 'tipo_persona': $aux[] = ($value == 1)?'FISICA':'JURIDICA';break;
							case 'condiciones':
							case 'activo': $aux[] = ($value == 'S')?'SI':'NO';break;
							default: $aux[] = utf8_decode($value);

						}
					}
				}
				echo implode(";",$aux).PHP_EOL;
			}
			$offset+=$limit;
		}
		file_put_contents($export_file, ob_get_clean());
		redirect(base_url().'assets/media/reportes/'.$file_name);
	}

	function eliminarArchivo()
	{
		// INICIO SESSION?
		isLogged();
		$output = array();
		if($this->galerias_model->removeObjeto($this->input->post('key'),$this->modulo)){
			$output = array('tipo' => 2, 'msg' => ('Elemento correctamente eliminado!'));
		}else{
			$output = array('tipo' => 1, 'msg' => ('Ocurrió un error al eliminar el elemento!'));
		}
		echo json_encode($output);
	}
		
	function getContacts()
	{
		$data = array();
		if ($this->input->post()) {
			$search = $this->input->post('q');
			$data = $this->usuarios_model->get_contacts_by_search($search);
		}
		echo json_encode($data);
	}

    function getClientes()
    {
        $data = array();
        if ($this->input->post()) {
            $search = $this->input->post('phrase');
            $data = $this->usuarios_model->get_clientes_by_search($search);
        }
        echo json_encode($data);
    }

    function getListaClientes()
    {
        $data = array();
        if ($this->input->post()) {
            $search = $this->input->post('q');
            $data = $this->usuarios_model->get_clientes_by_obra($search);
        }
        echo json_encode($data);
    }

    function getPacientes()
    {
        $data = array();
        if ($this->input->post()) {
            $search = $this->input->post('q');
            $data = $this->usuarios_model->get_pacientes_by_search($search);
        }
        echo json_encode($data);
	}
	
	function getMedicos()
    {
        $data = array();
        if ($this->input->post()) {
            $search = $this->input->post('q');
            $data = $this->usuarios_model->get_medicos_by_search($search);
        }
        echo json_encode($data);
    }

    function getInstituciones()
    {
        $data = array();
        if ($this->input->post()) {
            $search = $this->input->post('q');
            $data = $this->usuarios_model->get_instituciones_by_search($search);
        }
        echo json_encode($data);
    }

}
/* End of file usuarios.php */
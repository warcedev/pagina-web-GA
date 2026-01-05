<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Galerias extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	galerias.php
	 * Descripción:	Controlador de galerias del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/galerias";
	var $modulo			= "galerias";

	public function __construct()
	{
    	parent::__construct();

		//MODELOS
		$this->load->model('sliders_model');
		$this->load->model('upload_model');
		$this->load->model('galerias_model');
		$this->load->model('departamentos_model');
		$this->load->model('tags_model');

		// VARIABLES
		$this->data['assets']			= $this->admin_model->assets_cms;
		$this->data['media']			= $this->admin_model->assets.'media/';
		$this->data['permisos'] 		= unserialize(PERMISOS);
		$this->data['title'] 			= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']			= "Galerías del sitio";
		$this->data['current']			= 'galerias';
		$this->data['modulo']			= "galerias";
		$this->data['base_modulo']		= $this->base_modulo;
		$this->data['tipos']			= $this->galerias_model->get_tipos_galerias();
		$this->data['dptos'] 			= $this->departamentos_model->get_departamentos_user($this->session->userdata('uid'));
		$this->data['cols']				= array( 'id','titulo','descripción','items','acciones' );
		$this->data['misc'] 			= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['edit']				= false;
		$this->js['view'] 				= false;
		$this->js['media']				= $this->data['media'];
		$this->js['base_modulo']		= $this->base_modulo;
		$this->js['ajax_url']			= base_url().$this->base_modulo.'/listar';
		$this->js['vinculos_url']		= base_url().'cms/vinculos';

		checkPermiso($this->data['current']);
  }

	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['js'] = $this->load->view('backend/js/galerias',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->galerias_model->get_data();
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
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$lg			= unserialize(ART_IMG);
				$sm			= unserialize(ART_THUMB);
				$ex_fields	= array('archivos','hour','minute','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'from'         : $from = $var; break;
							case 'from-when'    : $fromWhen = $var; break;
							case 'to'           : $to = $var; break;
							case 'to-when'      : $toWhen = $var; break;
							case 'tags'			: break;
							case 'tag'			: break;
							case 'lg_w'			: if(strlen($var)>0):$lg['w'] = $var; endif; break;
							case 'lg_h'			: if(strlen($var)>0):$lg['h'] = $var; endif; break;
							case 'sm_w'			: if(strlen($var)>0):$sm['w'] = $var; endif; break;
							case 'sm_h'			: if(strlen($var)>0):$sm['h'] = $var; endif; break;
							case 'titulo'		: $debug[$key]	= $var; break;
							default				: $debug[$key]	= $var; break;
						}
					}
				}

				// SETEAMOS LAS MEDIDAS
				$size = json_encode(
					array(
						'big' 	=> (count($lg)>0)?$lg:unserialize(ART_IMG),
						'thumb' => (count($sm)>0)?$sm:unserialize(ART_THUMB),
					)
				);
				$debug['meta'] = $size;

				// SETEAMOS FECHA DE VALIDADEZ
				$debug['activo_desde'] = formatoFechaDB($from)." ".$fromWhen;
				$debug['activo_hasta'] = formatoFechaDB($to)." ".$toWhen;

				// AGREGAMOS GALERIA DE SLIDER
				$q = $this->galerias_model->add($debug);
				if($q['status']){

					// PROCESAMOS LOS TAGS
					if($this->input->post('tag')){
						foreach($this->input->post('tag') as $tid){
							$this->tags_model->add_tag_galeria($q['id'],$tid);
						}
					}

					$size = array('thumb'=>$sm,'big'=>$lg);
					$tipo = $this->galerias_model->get_tipo($debug['tipos_galerias_id']);
					$this->galerias_model->set_galeria($tipo,$q['id'],array2Object($size),true);

					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
					$this->session->set_flashdata($this->data['output']);

				}else{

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
		$this->data['header'] = "Editar Galería";
		$this->carga_validacion();
		if (checkPermisoCrear($this->data['modulo'])) {	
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
				$debug	= array();
				$lg			= unserialize(ART_IMG);
				$sm			= unserialize(ART_THUMB);
				$ex_fields	= array('archivos','hour','minute','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'from'         : $from = $var; break;
							case 'from-when'    : $fromWhen = $var; break;
							case 'to'           : $to = $var; break;
							case 'to-when'      : $toWhen = $var; break;
							case 'tags'					: break;
							case 'tag'					: break;
							case 'lg_w'					: if(strlen($var)>0):$lg['w'] = $var; endif; break;
							case 'lg_h'					: if(strlen($var)>0):$lg['h'] = $var; endif; break;
							case 'sm_w'					: if(strlen($var)>0):$sm['w'] = $var; endif; break;
							case 'sm_h'					: if(strlen($var)>0):$sm['h'] = $var; endif; break;
							case 'titulo'				: $debug[$key]	= strtoupper($var); break;
							default							: $debug[$key]	= $var; break;
						}
					}
				}

				// SETEAMOS LAS MEDIDAS
				$size = json_encode(
					array(
						'big' 	=> (count($lg)>0)?$lg:unserialize(ART_IMG),
						'thumb' => (count($sm)>0)?$sm:unserialize(ART_THUMB),
					)
				);
				$debug['meta'] = $size;

				// SETEAMOS FECHA DE VALIDADEZ
				$debug['activo_desde'] = formatoFechaDB($from)." ".$fromWhen;
				$debug['activo_hasta'] = formatoFechaDB($to)." ".$toWhen;

				$q = $this->galerias_model->edit($debug,$id);
				// GUARDAMOS LOS DATOS
				if($q['status']){

					// PROCESAMOS LOS TAGS
					if($this->input->post('tag')){
						$this->tags_model->delete_tags_galeria($id);
						foreach($this->input->post('tag') as $tid){
							$this->tags_model->add_tag_galeria($id,$tid);
						}
					}

					$size = array('thumb'=>$sm,'big'=>$lg);
					$tipo = $this->galerias_model->get_tipo($debug['tipos_galerias_id']);
					$this->galerias_model->set_galeria($tipo,$id,array2Object($size),true);

					$this->data['output'] = array('tipo'=>2,'msg'=>('Datos correctamente actualizados!'));
					$this->session->set_flashdata($this->data['output']);

				}else{
					$this->data['output'] = array('tipo'=>1,'msg'=>('Ocurrió un error al actualizar los datos!'));
					$this->session->set_flashdata($this->data['output']);
				}
				redirect($this->agent->referrer());
			}
		}else{
			if(isset($id)){ $this->load_form_data($id); }
			$this->load_edit_view();
		}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('No tiene permiso para realizar esa acción'));
			$this->session->set_flashdata($this->data['output']);
			$this->index();
		}
	}

	public function subir()
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Galería";
		// VALIDACION
		$this->form_validation->set_rules('galerias_id', 'ID Galería', 'trim|required');
		// FIN VALIDACION
		if($this->input->post())
		{
			if($this->form_validation->run() == FALSE){
				if(cleanMessage(validation_errors())){
					$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode(cleanMessage(validation_errors())));
			  	}
				$this->session->set_flashdata($this->data['output']);
				$this->load_edit_view();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$meta		= array();
				$ex_fields	= array('file_upload','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'link'				: $meta[$key] = $var; break;
							case 'size'				: $meta[$key] = $var; break;
							case 'descripcion'		: $debug[$key] = strtoupper($var); break;
							case 'tipo'				: $tipo = $var; break;
							case 'tipos_galerias_id': $tipo_galeria = $var; break;
							default					: $debug[$key] = $var; break;
						}
					}
				}
				// CODDIFICAR-META
				$debug['meta'] = json_encode($meta);

				// PROC-IMG
				switch ($tipo_galeria) {
					case 1:
						$f_image = $this->upload_model->proc_slider('file_upload',$tipo, $meta['size']); break;
					case 2:
						$f_image = $this->upload_model->proc_img_producto('file_upload',$tipo, $meta['size']); break;
					case 3:
						$f_image = $this->upload_model->proc_img_articulo('file_upload',$tipo, $meta['size']); break;
					case 5:
						$f_image = $this->upload_model->proc_img_galeria('file_upload',$tipo, $meta['size']); break;
					default:
						$f_image = $this->upload_model->proc_slider('file_upload',$tipo, $meta['size']); break;
				}

				if($f_image['status']){
					$debug['src'] = $f_image['file'];
				}

				if($query = $this->galerias_model->addObjeto($debug)){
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

	function load_form_data($id)
	{
		// OBTENEMOS LOS DATOS DEL ITEM A EDITAR
		$q = $this->galerias_model->get($id);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						case 'meta':
							$post[$key]=json_decode($value,true);break;
						default:
							$post[$key]=$value;	break;
					}
				}
			}
		}

		// OBTENEMOS LOS ITEMS DE LA GALERIA
		$items = $this->galerias_model->get_galeria($id);
		$tipo = $this->galerias_model->get_tipo_galeria($id);

		$this->js['tipo']			= $tipo;
		$this->js['archivos']		= $items;
		$this->data['tags']			= $this->tags_model->get_tags_by_galeria($id);
		$this->data['tipo'] 		= $tipo;
		$this->data['data']			= $post;
		$this->data['items']		= $items;
		$this->data['id'] 			= $id;
	}

	function load_edit_view()
	{
		$this->js['edit'] = true;
		$this->data['js'] = $this->load->view('backend/js/galerias',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}

	function ver($id)
	{
		$gid = (is_numeric($id))?$id:$this->galerias_model->get_id_by_title($id);
		if($this->galerias_model->check_galeria_id($gid) && $gid != false):
			$this->load_form_data($gid);
		else:
			redirect($this->agent->referrer());
		endif;
		$this->js['view'] = true;
		$this->js['edit'] = true;
		$this->data['js'] = $this->load->view('backend/js/galerias-ver',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/ver');
		$this->load->view('backend/inc/footer');
	}

	function activar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->galerias_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}

	function desactivar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->galerias_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}

	function eliminar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->galerias_model->delete($id))
		{
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);
		}
	}

	//MISCELANEOS

	function eliminarObjeto($id,$tipo)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->galerias_model->removeObjeto($id,$tipo)){
			$this->data['output'] = array('tipo' => 2, 'msg' => ('Elemento correctamente eliminado!'));
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al eliminar el elemento!'));
		}
		$this->session->set_flashdata($this->data['output']);
		redirect($this->agent->referrer());
	}
	
	function eliminarArchivo($tipo){
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$output = array();
		if($this->galerias_model->removeObjeto($this->input->post('key'),$tipo)){
			$output = array('tipo' => 2, 'msg' => ('Elemento correctamente eliminado!'));
		}else{
			$output = array('tipo' => 1, 'msg' => ('Ocurrió un error al eliminar el elemento!'));
		}
		echo json_encode($output);
	}

}
/* End of file galerias.php */

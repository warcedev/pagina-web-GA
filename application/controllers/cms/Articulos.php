<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Articulos extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	articulos.php
	 * Descripción:	Controlador de articulos del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/articulos";
	var $modulo			= "articulos";
	var $out			= null;

	public function __construct()
	{
    	parent::__construct();

		//MODELOS
		$this->load->model('articulos_model');
		$this->load->model('tags_model');
		$this->load->model('upload_model');
		$this->load->model('galerias_model');
		$this->load->model('departamentos_model');
		$this->load->model('usuarios_model');

		// VARIABLES
        $this->out                  = new Respuesta();
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Artículos del sitio";
		$this->data['current']		= 'articulos';
		$this->data['modulo']		= "articulos";
		$this->data['formdata']		= array();
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['tipos']		= $this->articulos_model->get_articulos_type();
		$this->data['dptos'] 		= $this->departamentos_model->get_departamentos();
		$this->data['cols']			= array( 'id','titulo','fecha','tipo','acciones' );
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['edit']			= false;
		$this->js['view'] 			= false;
		$this->js['media']			= $this->data['media'];
		$this->js['ajax_url']		= base_url("$this->base_modulo/listar");
		$this->js['base_modulo']	= $this->base_modulo;

		//MEDIDAS-SLIDERS
		$this->data['medidas']		= unserialize(MEDIDAS);
		checkPermiso($this->data['current']);
    }

	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['js'] = $this->load->view('backend/js/articulos',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	public function filtrar($tag)
	{
		$this->admin_model->checkLogin();
		$this->js['ajax_url']	= base_url().$this->base_modulo.'/listar/'.$tag;
		$this->data['js'] 		= $this->load->view('backend/js/articulos',$this->js,true);
		$this->data['sidebar'] 	= $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index_filtered');
		$this->load->view('backend/inc/footer');
	}

    public function proyectos($tag)
    {
        $this->admin_model->checkLogin();
        $this->js['ajax_url']	= base_url().$this->base_modulo.'/listar/'.$tag;
        $this->data['js'] 		= $this->load->view('backend/js/articulos',$this->js,true);
        $this->data['sidebar'] 	= $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/obras');
        $this->load->view('backend/inc/footer');
    }

	public function listar($filter = false)
	{
		$this->admin_model->checkLogin();
		if(!$filter):
			echo $this->articulos_model->get_data();
		else:
			echo $this->articulos_model->get_data_filtered($filter);
		endif;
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
					    $this->out->setMsg(cleanMessage(validation_errors()));
					}
					$debug		= [];
					$ex_fields	= array('img-articulo','files','archivos','hour','minute','submit');
					foreach($this->input->post() as $key => $var){
						if(!in_array($key,$ex_fields)){
							switch ($key) {
								default : $debug[$key]	= $var; break;
							}
						}
					}
					$debug['tags'] = array();
					if($this->input->post('tags')){
						$tags  = array();
							foreach($this->input->post('tag') as $tid){
								 $tag= $this->tags_model->get($tid); 
								 $tags[] = $tag->result();
							
							}
						$debug['tag'] = $tags;
						}
					$this->data['formdata'] = $debug;
					$this->session->set_flashdata($this->out->toArray());
					$this->index();
				}else{
					// PROCESAMOS LOS DATOS DEL FORM
					$debug		= array('fecha'=>date('Y-m-d'));
					$ex_fields	= array('img-articulo','files','archivos','hour','minute','submit');
					foreach($this->input->post() as $key => $var){
						if(!in_array($key,$ex_fields)){
							switch ($key) {
								case 'from'         : $from = $var; break;
								case 'from-when'    : $fromWhen = $var; break;
								case 'to'           : $to = $var; break;
								case 'to-when'      : $toWhen = $var; break;
								case 'tags'			: break;
								case 'tag'			: break;
								case 'titulo'		: $debug[$key]	= $var; break;
								case 'fecha'		: $debug[$key]	= implode('/',array_reverse(explode('/',$var))); break;
								default				: $debug[$key]	= $var; break;
							}
						}
					}

					// SETEAMOS FECHA DE VALIDADEZ
					$debug['activo_desde'] = formatoFechaDB($from)." ".$fromWhen;
					$debug['activo_hasta'] = formatoFechaDB($to)." ".$toWhen;

					// CREAMOS EL ARTICULO
					$q = $this->articulos_model->add($debug);
					$this->out->setMsg(Respuesta::DEFAULT_MSG_NUEVO);
					if($q['status']){

						// PROCESAMOS LOS TAGS
						if($this->input->post('tags')){
							foreach($this->input->post('tags') as $tid){
								$this->tags_model->add_tag_articulo($q['id'],$tid);
							}
						}

						$size = array('thumb'=>unserialize(ART_THUMB),'big'=>unserialize(ART_IMG));
						$this->galerias_model->set_galeria($this->modulo,$q['id'],array2Object($size));

						$this->out->setTipo(Respuesta::SUCCESS);
						$this->out->setMsg(Respuesta::MSG_NUEVO_OK);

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
		$this->form_validation->set_rules('titulo', 'Título', 'trim|required');
		$this->form_validation->set_rules('texto', 'Texto', 'trim|required');
		// FIN VALIDACION
	}

	function carga_validacion_item()
	{
		// VALIDACION
		$this->form_validation->set_rules('descripcion', 'Descripción', 'trim|required');
		// FIN VALIDACION
	}

	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Artículo";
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
					$debug		= array();
					$meta		= array();
					$ex_fields	= array('submit','hour','minute');
					foreach($this->input->post() as $key => $var){
						if(!in_array($key,$ex_fields)){
							switch($key){
								case 'from'         : $from = $var; break;
								case 'from-when'    : $fromWhen = $var; break;
								case 'to'           : $to = $var; break;
								case 'to-when'      : $toWhen = $var; break;
								case 'tags'			: break;
								case 'tag'			: break;
								case 'titulo'		: $debug[$key]	= ($var); break;
								case 'fecha'		: $debug[$key]	= formatoFechaDB($var); break;
								default				: $debug[$key]	= $var; break;
							}
						}
					}

					// SETEAMOS FECHA DE VALIDADEZ
					$debug['activo_desde'] = formatoFechaDB($from)." ".$fromWhen;
					$debug['activo_hasta'] = formatoFechaDB($to)." ".$toWhen;

					$q = $this->articulos_model->edit($debug,$id);
					// GUARDAMOS LOS DATOS
                    $this->out->setMsg(Respuesta::DEFAULT_MSG);
					if($q['status']){

						// PROCESAMOS LOS TAGS
						$this->tags_model->delete_tags_articulo($id);
						if($this->input->post('tags')){
							foreach($this->input->post('tags') as $tid){
								$this->tags_model->add_tag_articulo($id,$tid);
							}
						}

						$size = array('thumb'=>unserialize(ART_THUMB),'big'=>unserialize(ART_IMG));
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

	public function obra($id){
        if(isset($id)){ $this->load_form_data($id); }
        $this->load_edit_obra_view();
    }

	public function subir()
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Artículo";
		// VALIDACION
		$this->form_validation->set_rules('articulos_id', 'ID Artículo', 'trim|required');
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
							case 'link'			: $meta[$key] = $var; break;
							case 'descripcion'	: $debug[$key] = strtoupper($var); break;
							default				: $debug[$key] = $var; break;
						}
					}
				}
				// CODIFICAR-META
				$meta = array('size'=>'800xN');
				// GALERIA DEL ARTÍCULO
				$galeria = $this->articulos_model->check_galeria_articulo($debug['articulos_id']);
				if(!$galeria['status']){
					// CREAMOS LA GALERIA PARA EL ARTICULO
					$pd = array(
						'titulo' 			=> $debug['titulo'],
						'descripcion'		=> 'Galería de artículo',
						'tipos_galerias_id'	=> 3,
						'meta'				=> json_encode($meta)
					);
					$query_galeria = $this->galerias_model->add($pd);
					$this->galerias_model->addGaleria(
						array(
							'articulos_id'	=> $debug['articulos_id'],
							'galerias_id'	=> $query_galeria['id']
						),
						'articulos_galerias'
					);
					if($query_galeria['status']){
						// AGREGAMOS OBJETOS A LA GALERIA
						$f_image = $this->upload_model->proc_img_articulo('file_upload','articulos', $meta['size']);
						if($f_image['status']){
							$pd_obj = array(
								'src'			=> $f_image['file'],
								'galerias_id'	=> $query_galeria['id'],
								'descripcion'	=> 'IMAGEN DE ARTICULO',
								'meta'			=> json_encode( array( 'link' => '#', 'size' => $meta['size'] ) )
							);
							$this->galerias_model->addObjeto($pd_obj);
						}
					}else{
						$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode('Ocurrió un error al agregar la galería!'));
						$this->session->set_flashdata($this->data['output']);
						redirect($this->agent->referrer());
					}
				}else{
					// AGREGAMOS OBJETOS A LA GALERIA
					$f_image = $this->upload_model->proc_img_articulo('file_upload','articulos', $meta['size']);
					if($f_image['status']){
						$pd_obj = array(
							'src'			=> $f_image['file'],
							'galerias_id'	=> $galeria['id'],
							'descripcion'	=> 'IMAGEN DE ARTICULO',
							'meta'			=> json_encode( array( 'link' => '#', 'size' => $meta['size'] ) )
						);
						$this->galerias_model->addObjeto($pd_obj);
					}else{
						$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode('Ocurrió un error al agregar item a la galería!'));
						$this->session->set_flashdata($this->data['output']);
						redirect($this->agent->referrer());
					}
				}
				$this->data['output'] = array('tipo'=>2,'msg'=>utf8_encode('Datos correctamente actualizados!'));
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
		$q = $this->articulos_model->get($id);
        $post = [];
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				foreach($row as $key => $value){
					switch($key){
						default: $post[$key] = $value; break;
					}
				}
			}
		}
		// OBTENEMOS LOS ITEMS DE LA GALERIA
		$items = $this->galerias_model->get_galeria_tipo($id,$this->modulo);
		$cliente = $this->usuarios_model->get_user_by_id($post['cid']);

		$this->js['archivos']		= $items;
		$this->data['tags']			= $this->tags_model->get_tags_by_articulo($id);
		$this->data['cliente']      = $cliente;
		$this->data['data']			= $post;
		$this->data['items']		= $items;
		$this->data['id'] 			= $id;
	}

	function load_edit_view()
	{
		$this->js['edit'] = true;
		$this->data['js'] = $this->load->view('backend/js/articulos',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}

    function load_edit_obra_view()
    {
        $this->js['edit'] = true;
        $this->data['js'] = $this->load->view('backend/js/articulos',$this->js,true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/obra');
        $this->load->view('backend/inc/footer');
    }

	function load_view()
	{
		$this->js['edit'] = true;
		$this->js['view'] = true;
		$this->data['js'] = $this->load->view('backend/js/articulos',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/ver');
		$this->load->view('backend/inc/footer');
	}

	function activar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->articulos_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}

	function desactivar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->articulos_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}

	function eliminar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		if($this->articulos_model->delete($id))
		{
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);
		}
	}

	function uploadImage(){

		//$url = realpath(APPPATH . '../assets/media/'.$this->modulo.'/').time()."_".$_FILES['upload']['name'];

		//extensive suitability check before doing anything with the file…
		if (($_FILES['upload'] == "none") OR (empty($_FILES['upload']['name'])) ){
			$message = "No file uploaded.";
		} else if ($_FILES['upload']["size"] == 0) {
			$message = "The file is of zero length.";
		} else if (($_FILES['upload']["type"] != "image/pjpeg") AND ($_FILES['upload']["type"] != "image/jpeg") AND ($_FILES['upload']["type"] != "image/png")) {
			$message = "The image must be in either JPG or PNG format. Please upload a JPG or PNG instead.";
		} else if (!is_uploaded_file($_FILES['upload']["tmp_name"])) {
			$message = "You may be attempting to hack our server. We’re on to you; expect a knock on the door sometime soon.";
		} else {
			$meta 		= array('size'=>'800xN');
			$f_image	= $this->upload_model->proc_img_articulo('upload','articulos', $meta['size']);
			$url = "";
			if($f_image['status']){
				$pd_obj = array(
					'src'			=> $f_image['file']
				);
				$url = base_url()."assets/media/".$this->modulo."/".$f_image['file'];
			}else{
				$message = $f_image['error'];
			}

			/*
			$message = "";
			$move = @ move_uploaded_file($_FILES['upload']['tmp_name'], $url);
			if(!$move)
			{
			 $message = "Error moving uploaded file. Check the script is granted Read/Write/Modify permissions.";
			}
			$url = "../" . $url;
			*/
		}
		$funcNum = $_GET['CKEditorFuncNum'] ;
		echo "<script type=\"text/javascript\">window.parent.CKEDITOR.tools.callFunction($funcNum, '$url', '$message');</script>";
	}

	//MISCELANEOS
	
	function ver($id){
		
		if(isset($id)){ 
			$this->load_form_data($id);
			$this->load_view();
		}else{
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

	function desactivarCaducos(){
		echo $this->articulos_model->desactivarCaducos();
	}

}
/* End of file articulos.php */

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Productos extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	productos.php
	 * Descripción:	Controlador de productos del cms
	 */

	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/productos";
	var $modulo 		= "productos";

	public function __construct()
	{
		parent::__construct();
		//MODELOS

		$this->load->model('productos_model');
		$this->load->model('categorias_model');
		$this->load->model('galerias_model');
        $this->load->model('marcas_model');
        $this->load->model('monedas_model');
        $this->load->model('medidas_model');
        $this->load->model('unidades_medidas_model');
        $this->load->model('usuarios_model');
		$this->load->model('upload_model');
		$this->load->model('lotes_model');

		// VARIABLES
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['tiposProd']    = unserialize(TIPOS_PRODUCTOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Catálogo del sistema";
		$this->data['current']		= 'catalogo';
		$this->data['modulo']		= "productos";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['cols']			= array( 'id','orden','código','nombre','precio','cantidad','imagen','acciones' );
		$this->data['cats']			= $this->categorias_model->get_categorias_sitio();
		$this->data['marcas']		= $this->marcas_model->get_marcas();
		$this->data['monedas']		= $this->monedas_model->get_monedas_sitio();
        $this->data['uMedidas']		= $this->unidades_medidas_model->get_unidades_medidas();
        $this->data['proveedores']	= $this->usuarios_model->get_usuarios_by_type('proveedores');
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';
		$this->js['upload_url']		= base_url().'cms/galerias/productos';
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
		$this->data['modals']       = $this->load->view('backend/inc/modals',null,true);
		$this->data['js']           = $this->load->view('backend/js/productos',$this->js,true);
		$this->data['sidebar']      = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}

	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->productos_model->get_data();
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
					$this->data['output'] = array('tipo'=>1,'msg'=>(cleanMessage(validation_errors())));
				}
				$this->session->set_flashdata($this->data['output']);
				$this->index();
			}else{
				// PROCESAMOS LOS DATOS DEL FORM
				$debug		= array();
				$meta		= array();
				$ex_fields	= array('img','categorias','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'tags'				:
							case 'tag'				:
							case 'medidas'			:
							case 'medida'			: break;
							case 'finaliza_oferta'	: $debug[$key]	= (strlen($var)>0)?implode('-',array_reverse(explode('-',$var))):date('Y-m-d'); break;
							case 'size'				: $meta[$key]	= $var; break;
							case 'texto'			: $debug["descripcion"] = $var; break;
							case 'codigo'			: $debug[$key]	= strtoupper($var); break;
							case 'nombre'			: $debug[$key]	= strtoupper($var); break;
							default					: $debug[$key]	= $var; break;
						}
					}
				}

				$q = $this->productos_model->add($debug);
				if($q['status']){

					// PROCESAMOS LAS CATEGORIAS
					if($this->input->post('medida')){
						foreach($this->input->post('medida') as $id => $cat){
							$this->medidas_model->add_medida_producto($q['id'],$cat);
						}
					}

                    // PROCESAMOS LA GALERIA DE LA CATEGORIA
                    $size = array('thumb'=>unserialize(PROD_THUMB),'big'=>unserialize(PROD_IMG));
                    $this->galerias_model->set_galeria($this->modulo,$q['id'],array2Object($size));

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
	}

	public function agregarlote()
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->carga_validacion_lote();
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
				$ex_fields	= array('submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							default				: $debug[$key] = $var; break;
						}
					}
				}
				// LOGO-HEADER
				$q = $this->productos_model->agregarLote($debug);
				if($q['status']){
					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
				}else{
					$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
				}
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());
			}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => utf8_encode('No se enviaron datos!'));
			$this->index();
		}
	}

	public function load_form_data($id)
	{
		// OBTENEMOS LOS DATOS DEL ITEM A EDITAR
		$q = $this->productos_model->get($id);
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					switch($key){
						case 'finaliza_oferta'	: $post[$key] = (strlen($value)>0)?implode('-',array_reverse(explode('-',$value))):date('Y-m-d'); break;
						default					: $post[$key] = $value; break;
					}
				}
			}
		}
		// OBTENEMOS LOS ITEMS DE LA GALERIA
		$this->js['archivos']   = $this->galerias_model->get_galeria_tipo($id,$this->modulo);
		$this->data['medidas']	= $this->medidas_model->get_medidas_by_producto($id);
		$this->data['lineas']	= $this->marcas_model->get_lineas_marca($post['marcas_id']);
		$this->data['data']		= $post;
		$this->data['id'] 		= $id;
	}

	public function editar($id)
	{
		//INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->data['header'] = "Editar Producto";
		$this->carga_validacion();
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
				$debug		= array('precargar'=>'N');
				$meta		= array();
				$ex_fields	= array('img','categorias','submit');
				foreach($this->input->post() as $key => $var){
					if(!in_array($key,$ex_fields)){
						switch($key){
							case 'medidas'			: ;
							case 'medida'			: break;
							case 'finaliza_oferta'	: $debug[$key]	= (strlen($var)>0)?implode('-',array_reverse(explode('-',$var))):date('Y-m-d'); break;
							case 'size'				: $meta[$key]	= $var; break;
							case 'codigo'			: $debug[$key]	= strtoupper($var); break;
							case 'nombre'			: $debug[$key]	= strtoupper($var); break;
							default					: $debug[$key]	= $var; break;
						}
					}
				}

				$q = $this->productos_model->edit($debug,$id);
				// GUARDAMOS LOS DATOS
				if($q['status']){

					// PROCESAMOS LAS CATEGORIAS
					if($this->input->post('medida')){
						$this->medidas_model->delete_medida_producto($id);
						foreach($this->input->post('medida') as $key => $cat){
							$this->medidas_model->add_medida_producto($id,$cat);
						}
					}

                    // PROCESAMOS LA GALERIA DE LA CATEGORIA
                    $size = array('thumb'=>unserialize(PROD_THUMB),'big'=>unserialize(PROD_IMG));
                    $this->galerias_model->set_galeria($this->modulo,$id,array2Object($size));
					$this->data['output'] = array('tipo' => 2, 'msg' => ('Datos correctamente registrados'));
				}else{
					$this->data['output'] = array('tipo' => 1, 'msg' => ('Ocurrió un error al registrar los datos!'));
				}
				$this->session->set_flashdata($this->data['output']);
				redirect($this->agent->referrer());
			}
		}else{
			if(isset($id)){ $this->load_form_data($id); }
			$this->load_edit_view();
		}
	}

	function load_edit_view()
	{
		$this->js['edit']	= true;
		$this->js['data']	= $this->data['data'];
        $this->data['modals'] = $this->load->view('backend/inc/modals',null,true);
        $this->data['js'] = $this->load->view('backend/js/productos',$this->js,true);
        $this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
        $this->load->view('backend/inc/header',$this->data);
        $this->load->view('backend/'.$this->modulo.'/editar');
        $this->load->view('backend/inc/footer');
	}

	function carga_validacion()
	{
		// VALIDACION
        $this->form_validation->set_rules('nombre', 'Nombre', 'trim|required');
        //$this->form_validation->set_rules('codigo', 'Código', 'trim|required');
		//$this->form_validation->set_rules('monedas_id', 'Moneda', 'trim|required');
		// FIN VALIDACION
	}

	function carga_validacion_item()
	{
		// VALIDACION
		$this->form_validation->set_rules('galerias_id', 'ID Galería', 'trim|required');
		// FIN VALIDACION
	}

	function carga_validacion_lote()
	{
		// VALIDACION
		$this->form_validation->set_rules('lote', 'Lote', 'trim|required');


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
		if($this->productos_model->delete($id))
		{
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);
		}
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

	function fileArray()
	{
		$files = array();
		if(count($_FILES) > 0){
			foreach($_FILES as $f){
				$i=0;
				if(is_array($f['name'])){
					foreach($f['name'] as $v){
						$ext = explode('/',$f['type'][$i]);
						$files[] = array(
							'name'		=> $v,
							'type'		=> $f['type'][$i],
							'tmp_name'	=> $f['tmp_name'][$i],
							'error'		=> $f['error'][$i],
							'size'		=> $f['size'][$i],
							'mime'		=> (isset($ext[1]))?$ext[1]:NULL
						);
						$i++;
					}
				}
			} // ---> end files each
		}
		return $files;
	}

	function uploadImage()
	{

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
			$meta 		= array('size'=>'800x600');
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

    function getProductos()
    {
        $result = array();
        if ($this->input->post()) {
            $search = $this->input->post('phrase');
            $data = $this->productos_model->get_productos_search($search);
            foreach($data as $p):
                $p['medidas']   = $this->productos_model->get_medidas_producto($p['id']);
                $result[]       = $p;
            endforeach;
        }
        echo json_encode($result);
    }

    function getProductosRemision()
    {
        $result = array();
        if ($this->input->post()) {
            $search = $this->input->post('phrase');
            $data = $this->productos_model->get_productos_search($search);
            foreach($data as $p):
                $p['medidas']   = $this->productos_model->get_medidas_producto($p['id']);
                $p['lotes']     = $this->lotes_model->get_lotes_producto($p['id']);
                $result[]       = $p;
            endforeach;
        }
        echo json_encode($result);
    }

    function getProductosVentas()
    {
        $data = array();
        if ($this->input->post()) {
            $search = $this->input->post('phrase');
            $data = $this->productos_model->get_productos_search($search);
        }
        echo json_encode($data);
    }

    function getProductosProveedor($pid)
    {
        $result = array();
        if ($this->input->post()) {
            $search = $this->input->post('phrase');
            $data = $this->productos_model->get_productos_proveedor_search($search, $pid);
            foreach ($data as $p):
                $p['medidas'] = $this->productos_model->get_medidas_producto($p['id']);
                $result[] = $p;
            endforeach;
        }
        echo json_encode($result);
    }

   	function getMedidasProducto($pid)
    {
        $data = [];
        $data = $this->productos_model->get_medidas_producto($pid);
        echo json_encode($data);
    }

    function getProductosList()
    {
            $data = array();
            $data = $this->productos_model->get_productos();
            
            echo json_encode($data);
    }

    function setOrder(){
        if($this->input->post())
        {
            if(!$this->input->post('orden')){
                $this->data['output'] = array('tipo'=>1,'msg'=>'No se enviaron datos!');
            }else{
                $orden  = array2Object($this->input->post('orden'));
                foreach($orden as $obj){
                    $pd = array('orden'=>$obj->value);
                    $this->productos_model->edit($pd,$obj->id);
                }
            }
            $this->data['output'] = array('tipo' => 2, 'msg' => ('OK!'));
        }else{
            $this->data['output'] = array('tipo' => 1, 'msg' => ('No se enviaron datos!'));
        }
        echo json_encode($this->data['output']);
    }

}
/* End of file productos.php */

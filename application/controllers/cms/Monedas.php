<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Monedas extends CI_Controller {

	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	monedas.php
	 * Descripción:	Controlador de monedas del sistema
	 */
	 
	var $data 			= array();
	var $js 			= array();
	var $base_modulo 	= "cms/monedas";
	var $modulo			= "monedas";
	
	public function __construct()
	{
    	parent::__construct();
		//MODELOS
		
		$this->load->model('monedas_model');
		$this->load->model('upload_model');
		$this->load->model('galerias_model');
		// VARIABLES
		$this->data['assets']		= $this->admin_model->assets_cms;
		$this->data['media']		= $this->admin_model->assets.'media/';
		$this->data['permisos'] 	= unserialize(PERMISOS);
		$this->data['title'] 		= "Administrador de contenido - ".NOMBRE_CLIENTE;
		$this->data['header']		= "Unidades de Medida";
		$this->data['current']		= 'opciones';
		$this->data['modulo']		= "Unidades de Medida";
		$this->data['base_modulo']	= $this->base_modulo;
		$this->data['cols']			= array( 'id','código','descripcion','compra','venta','acciones' );
		$this->data['misc'] 		= $this->load->view('backend/inc/miscelaneos',null,true);
		$this->js['ajax_url']		= base_url().$this->base_modulo.'/listar';

		checkPermiso($this->data['current']);
		
    }
	
	public function index()
	{
		$this->admin_model->checkLogin();
		$this->data['js'] = $this->load->view('backend/js/depositos',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/index');
		$this->load->view('backend/inc/footer');
	}
	
	public function listar()
	{
		$this->admin_model->checkLogin();
		echo $this->monedas_model->get_data();
	}
	
	public function nuevo()
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		$this->carga_validacion();
		if(checkPermisoCrear($this->data['current'])) {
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
					$debug			= array();
					$ex_fields	= array('img-categoria','submit');
					foreach($this->input->post() as $key => $var){
						if(!in_array($key,$ex_fields)){
							switch($key){
								case 'descripcion'	: $debug[$key] = ($var); break;
								default				: $debug[$key] = $var; break;
							}
						}
					}
					// GUARDAMOS LA CATEGORIA
					if($query = $this->monedas_model->add($debug)){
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
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('No tiene permiso para modificar un tipo de articulo'));
			$this->session->set_flashdata($this->data['output']);
			//$this->index();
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
		$this->data['header'] = "Editar Tag";
		$this->carga_validacion();
		if (checkPermisoCrear($this->data['current'])) {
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
					$ex_fields	= array('img-categoria','img','submit');
					foreach($this->input->post() as $key => $var){
						if(!in_array($key,$ex_fields)){
							switch($key){
								case 'descripcion'	: $debug[$key] = ($var); break;
								default				: $debug[$key] = $var; break;
							}
						}
					}
					if($query = $this->monedas_model->edit($debug,$id)){
						$this->data['output'] = array('tipo'=>2,'msg'=>utf8_encode('Datos correctamente actualizados!'));
					}else{
						$this->data['output'] = array('tipo'=>1,'msg'=>utf8_encode('Ocurrió un error al actualizar los datos!'));
					}
                    $this->session->set_flashdata($this->data['output']);
                    redirect($this->agent->referrer());
				}
			}else{		
				if(isset($id)){ $this->load_form_data($id); }
				$this->load_edit_view();
			}
		}else{
			$this->data['output'] = array('tipo' => 1, 'msg' => ('No tiene permiso para modificar un tipo de articulo'));
			$this->session->set_flashdata($this->data['output']);
			$this->index();
	}
}
	
	public function load_form_data($id)
	{
		// OBTENEMOS LOS DATOS DEL ITEM A EDITAR
		$query = $this->monedas_model->get($id);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$post = array();
				foreach($row as $key => $value){
					$post[$key]=$value;	
				}	
			}	
		}
		$this->data['data'] = $post;
		$this->data['id'] = $id;	
	}
	
	function load_edit_view()
	{
		$this->data['js'] = $this->load->view('backend/js/depositos',$this->js,true);
		$this->data['sidebar'] = $this->load->view('backend/inc/sidebar',$this->data,true);
		$this->load->view('backend/inc/header',$this->data);
		$this->load->view('backend/'.$this->modulo.'/editar');
		$this->load->view('backend/inc/footer');
	}
	
	function activar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();		
		$this->monedas_model->set_status($id,1);
		redirect(base_url().$this->base_modulo);
	}
	
	function desactivar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();		
		$this->monedas_model->set_status($id,0);
		redirect(base_url().$this->base_modulo);
	}
	
	function eliminar($id)
	{
		// INICIO SESSION?
		$this->admin_model->checkLogin();
		// ELIMINAR TAGS ASOCIADOS A ARTICULOS
		if($this->monedas_model->delete($id))
		{
			redirect(base_url().$this->base_modulo);
		}else{
			redirect(base_url().$this->base_modulo);	
		}
	}
	
	function checkPermiso()
	{
		$permisos = $this->session->userdata('permisos');
		if(!$permisos[$this->data['current']]){
			redirect(base_url().'cms/main');	
		}
	}

	// MISCELANEOS

	function getDepositos()
	{
		$data = array();
		if ($this->input->post()) {
			$search = $this->input->post('phrase');
			$data = $this->monedas_model->get_tags_by_search($search);
		}
		echo json_encode($data);
	}

    function updateMonedas(){
        $url = 'http://www.cambioschaco.com.py/api/branch_office/1/exchange';
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER,array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        $monedas = json_decode($result);
        $output = "";
        foreach($monedas->items as $item):
            $cod_moneda = $this->monedas_model->check_moneda_by_code($item->isoCode);
            if($cod_moneda):
                $pd = array(
                    'compra'=>$item->purchasePrice,
                    'venta'=>$item->salePrice
                );
                if($this->monedas_model->edit($pd,$cod_moneda)):
                    $output.= "$cod_moneda actualizado a las ".date('d-m-Y H:i:s').PHP_EOL;
                else:
                    $output.="no se pudo actualizar $cod_moneda".date('d-m-Y H:i:s').PHP_EOL;
                endif;
            endif;
            // var_dump($item);
            // echo "<br><br>";
        endforeach;
        $output.= ">>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>".PHP_EOL;
        file_put_contents(realpath(str_replace("\\", "/", APPPATH). 'logs/update-monedas.txt'), $output, FILE_APPEND);
        curl_close($ch);
        /*
        header('Content-type: text/plain');
        header('Connection: close');
        echo $output;
        */
        redirect($this->agent->referrer());
    }

}
/* End of file monedas.php */
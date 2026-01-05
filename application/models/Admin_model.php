<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Admin_model extends CI_Model {
	
	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	admin_model.php
	 * Descripción:	Modelo de autenticación del sistema
	 */
	var $dias	= array();
	var $assets	= "";
	var $assets_backend = "";
	var $base	= "";
	var $media	= "";
	
	function __construct()
    {
        parent::__construct();
		$this->load->database();
		// MODELOS
		$this->load->model('articulos_model');
		$this->load->model('categorias_model');
		$this->load->model('productos_model');
		// VARIABLES
		$this->dias 			= unserialize(DIAS);
		$this->meses 			= unserialize(MESES);
		$this->assets_cms 		= base_url().'assets/cms/';
		$this->assets 			= base_url().'assets/';
		$this->assets_backend 	= base_url().'assets/backend/';
		$this->media 			= base_url().'assets/media/';
    }

	/**********************************
	 * VALIDACIONES
	 **********************************/
	
	function validate()
	{
		$this->db->where('login', $this->input->post('username'));
		$this->db->where('pass', md5($this->input->post('password')));
		$this->db->where('activo','S');
		$query = $this->db->get('usuarios');
		
		if($query->num_rows() > 0){
			$userdata = $query->result_array();
			$return_data = array('status'=>true,'user_data'=>$userdata[0]);
		}else{
			$return_data = array('status'=>false);
		}
		return array2Object($return_data);
	}
	
	function validate_user()
	{
		
		$this->db->where('email', $this->input->post('lemail'));
		$this->db->where('pass', md5($this->input->post('lpassword')));
		$query = $this->db->get('usuarios');
		if($query->num_rows == 1)
		{
			$userdata = $query->result();
			$return_data = array('status'=>true,'user_data'=>$userdata[0]);
		}else{
			$return_data = array('status'=>false);
		}
		return $return_data;
	}
	
	function checkLogin()
	{
		if(!$this->session->userdata('logged')){
			redirect(base_url().'admin','location');	
		}
	}

	/**********************************
	 * MISCELANEOS
	 **********************************/
	
	function fecha_larga()
	{
		$output = sprintf(
			"%s, %s de %s de %s",
			$this->dias[date('w')],
			date('d'),
			$this->meses[date('m')],
			date('Y')
		);
		return $output;	
	}
	
	function get_vinculos()
	{
		// ARTICULOS
		$articulos = array();
		$data = $this->articulos_model->get_articulos();
		foreach($data as $a){
			$articulos[] = array(
				'id'=>$a->id,
				'label'=>$a->titulo,
				'url'=>base_url().'articulo/'.$a->id
			);	
		}
		// CATEGORIAS
		$categorias = array();
		$data = $this->categorias_model->get_categorias();
		foreach($data as $a){
			$categorias[] = array(
				'id'=>$a->id,
				'label'=>$a->descripcion,
				'url'=>base_url().'categoria/'.$a->id
			);	
		}
		
		// PRODUCTOS
		$productos = array();
		$data = $this->productos_model->get_productos();
		foreach($data as $a){
			$productos[] = array(
				'id'=>$a->id,
				'label'=>$a->nombre,
				'url'=>base_url().'articulo/'.$a->id
			);	
		}
		
		return array(
			'articulos'		=> $articulos,
			'categorias'	=> $categorias,
			'productos'		=> $productos
		);
	}

	/**********************************
	 * SOLICITUDES
	 **********************************/
	
	function add_solicitud($postdata)
	{
		$query = $this->db->insert('registro_solicitud',$postdata);
		return $query;
	}

	/**********************************
	 * NEWSLETTERS
	 **********************************/
	
	function check_newsletter($email)
	{
		$sql = sprintf("select * from registro_newsletter where upper(email) = upper('%s')",$email);
		$q = $this->db->query($sql);
		return ($q->num_rows()>0)?true:false;
	}
	
	function add_newsletter($postdata)
	{
		$query = $this->db->insert('registro_newsletter',$postdata);
		return $query;
	}

	/**********************************
	 * NOTIFICACIONES
	 **********************************/
	
	function check_notificaciones(){
		$result = array();
		$this->db->where('notificado','N');
		$query = $this->db->get('notificaciones');
		if($query->num_rows() > 0):
			$result = $this->wrapper_notificacion($query->result());
		endif;
		return $result;
	}

	function add_notificacion(Notificacion $noti){
		$query = $this->db->insert('notificaciones',$noti->toArray());
		return $query;
	}

	function close_notificacion($nid){
		$pd = array('notificado'=>'S','ts_notificado'=>date('Y-m-d H:i:s'));
		$this->db->where('md5(id)',$nid);
		$query = $this->db->update('notificaciones',$pd);
		return $query;
	}

	function wrapper_notificacion($rs,$checkSingle = false){
		$result = array();
		foreach($rs as $noti){
			$result[] = array(
				'uid' => $noti->uid,
				'titulo' => $noti->titulo,
				'mensaje' => $noti->mensaje,
				'url' => base_url()."notificacion/".md5($noti->id),
				'tipo' => $noti->tipo,
				'hash' => md5($noti->uid),
				'icon' => backend_assets().'img/web-notification-icon.png'
			);
		}
		if($checkSingle):
			$result = (count($result)>1)?$result:$result[count($result)-1];
		endif;
		return $result;
	}

	function get_notificacion($nid){
		$result = false;
		$this->db->where('md5(id)',$nid);
		$q = $this->db->get('notificaciones');
		if($q->num_rows() > 0){
			foreach($q->result() as $row){
				$result = $row;
			}
		}
		return $result;
	}

    /**********************************
     * ATRIBUTOS
     **********************************/

	function get_ciudades(){
	    $r = [];
	    $this->db->where('activo','S');
	    $this->db->order_by('descripcion asc');
	    $query = $this->db->get('ciudades');
	    foreach($query->result() as $row):
            $r[]=array(
                'id'=>$row->id,
                'name'=>$row->descripcion,
            );
        endforeach;
        return array2Object($r);
    }

    /**********************************
     * CIUDADES
     **********************************/

    function get_ciudad_by_id($id){
        $this->db->where('activo','S');
        $this->db->where('id',$id);
        $query = $this->db->get('ciudades');
        $query = $query->result();
        $r = (count($query)>0)?$query[0]->descripcion:'---';
        return $r;
    }

}

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Departamentos_model extends CI_Model {
	
	/**
	 * Autor: 		Carlos Martínez para KANVAS
	 * Archivo: 	departamentos_model.php
	 * Descripción:	Modelo del modulo de departamentos
	 */
	var $data			= array();
	var $tabla			= "";
	var $tabla_lineas	= "";
	var $base_modulo 	= "";
	var $base_modulo_l	= "";
	var $assets			= "";
	var $modulo			= "";
	
	function __construct()
    {
        parent::__construct();
		$this->load->database();
		// MODELOS
		
		// VARIABLES
		$this->tabla 			= 'dptos';
		$this->tabla_secciones 	= "dptos_secciones";
		$this->modulo			= 'departamentos';
		$this->base_modulo		= 'cms/departamentos';
		$this->base_modulo_l	= 'cms/secciones';
		$this->assets			= $this->admin_model->assets;
    }
	
	function get_data()
	{	
		//inicializamos las variables
		$columnas = array();
		$sw = false;
		$sql = sprintf("
			select 
				o.id,
				o.nombre,
				o.descripcion,
				ifnull(( select count(*) from dptos_secciones l where l.dptos_id = o.id),0) as secciones,
				o.activo as acciones
			from
				%s as o
		",$this->tabla);
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			$results = $query->result_array();
			foreach($results as $user){
				$valores = array();
				$id = $user['id'];
				foreach($user as $key => $value){
					switch($key){
						case 'acciones':
							if($value == 'S'){
								$value = setActionButtons(base_url().$this->base_modulo,'desactivar',$id,'fa-toggle-off','Desactivar');
							}else{
								$value = setActionButtons(base_url().$this->base_modulo,'activar',$id,'fa-toggle-on','Activar');
							}
							$value .= setActionButtons(base_url().$this->base_modulo,'editar',$id,'fa-pencil','Editar');
							$value .= setActionButtons(base_url().$this->base_modulo,'eliminar',$id,'fa-remove','Eliminar');
							$value = '<div class="center-block">'.$value.'</div>';		
							break;
						case 'logo':
							$file 	= (strlen($value) > 0)?$value:'default.jpg'; 
							$path 	= sprintf('%smedia/%s/%s',$this->assets,$this->modulo,$file);
							$value 	= sprintf('<img src="%s" />',$path);
							break;
						default:							
							break;
					}
					$valores[]=($value);
					if(!$sw){$columnas[] = array('sTitle'=>$key,'sClass'=>'center');}
				}
				if(!$sw){$sw = true;}
				$data[] = $valores;	
			}
		}else{
			$data = array();
		}
		$result_data = array(
			'aaData'=>$data
		);
		return json_encode($result_data);
	}
	
	function add($postdata)
	{	
		$query = $this->db->insert($this->tabla,$postdata);
		return $query;	
	}
	
	function get($id)
	{
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		return $query;
	}
	
	function edit($postdata,$id)
	{	
		$this->db->where('id',$id);
		$query = $this->db->update($this->tabla, $postdata); 
		return $query;
	}
	
	function delete($id)
	{
		$this->db->select('id');
		$this->db->where('id',$id);
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			$this->db->where('id',$id);
			$query = $this->db->delete($this->tabla);
			return $query;
		}else{
			return false;		
		}
	}
	
	function set_status($id,$value)
	{	
		$this->db->where('id',$id);
		$data = array( 'activo' => ($value == 0)?'N':'S' );
		$query = $this->db->update($this->tabla,$data);
		return $query;
	}
	
	// ---> MISCELANEOS - INTEGRACIÓN

	function clean_dpto_img($id,$field)
	{
		$sql = sprintf("select %s as file from %s where id = %s", $field, $this->tabla, $id );
		$q = $this->db->query($sql);
		$q = $q->result();
		$q[0]->file;	
	}

	function get_total_items(){
		$result = 0;
		$sql = "select count(*) total from dptos";
		$query = $this->db->query($sql);
		foreach($query->result() as $row){
			$result = $row->total;
		}
		return $result;
	}

	function get_dptos_by_search($squery)
	{
		$data = array();
		$sql = " select d.* from ".$this->tabla." d where d.activo = 'S' and ( d.descripcion like '%".$squery."%' or d.nombre like '%".$squery."%' ) order by d.nombre, d.descripcion asc";
		$query = $this->db->query($sql);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$data[]=array(
					'id'=>$row->id,
					'descripcion'=>$row->descripcion,
					'name'=>$row->nombre
				);
			}
		}
		return array('items'=>$data,'total_count'=>$this->get_total_items());
	}
	
	function get_departamentos(){
		$data = array();
		$this->db->where('activo','S');
		$query = $this->db->get($this->tabla);
		if($query->num_rows() > 0){
			foreach($query->result() as $row){
				$data[]=array(
					'id'=>$row->id,
					'descripcion'=>$row->descripcion,
					'name'=>$row->nombre
				);
			}
		}
		return array2Object($data);
	}

	function get_departamentos_user($uid)
	{
		$data = array();
		$sql = sprintf("select d.* from dptos d, usuarios_departamentos ud where d.id = ud.dptos_id and ud.usuarios_id = %s",$uid);
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$data[] = array(
					'id' => $row->id,
					'descripcion' => $row->descripcion,
					'name' => $row->nombre
				);
			}
		}
		return array2Object($data);
	}

	function delete_departamentos_usuario($uid)
	{
		$this->db->where('usuarios_id',$uid);
		$q = $this->db->delete('usuarios_departamentos');
		return $q;
	}

	function add_departamento_usuario($uid,$mid)
	{
		if(!$this->check_departamento_usuario($uid,$mid)){
			$pd = array(
				'usuarios_id'=>$uid,
				'dptos_id'=>$mid
			);
			$q = $this->db->insert('usuarios_departamentos',$pd);
		}
	}

	function check_departamento_usuario($uid,$mid)
	{
		$this->db->where('usuarios_id',$uid);
		$this->db->where('dptos_id',$mid);
		$q = $this->db->get('usuarios_departamentos');
		return ($q->num_rows() > 0)?true:false;
	}
	
}